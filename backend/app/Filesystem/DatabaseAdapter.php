<?php

namespace App\Filesystem;

use Illuminate\Database\ConnectionInterface;
use League\Flysystem\Config;
use League\Flysystem\DirectoryAttributes;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\MimeTypeDetection\FinfoMimeTypeDetector;

/**
 * Keeps files in the database, for hosts whose disk is wiped on every restart.
 * Contents are split into rows small enough for a BLOB column.
 */
class DatabaseAdapter implements FilesystemAdapter
{
    private const CHUNK_BYTES = 60000;

    private const CHUNKS_PER_INSERT = 16;

    private FinfoMimeTypeDetector $mimes;

    /**
     * @param  string  $scope  Prefix that keeps each disk's files apart in the shared table.
     */
    public function __construct(private ConnectionInterface $db, private string $scope, private string $visibility)
    {
        $this->mimes = new FinfoMimeTypeDetector;
    }

    public function fileExists(string $path): bool
    {
        return $this->files()->where('path', $this->key($path))->exists();
    }

    public function directoryExists(string $path): bool
    {
        return $this->filesUnder($path)->isNotEmpty();
    }

    public function write(string $path, string $contents, Config $config): void
    {
        $stream = fopen('php://temp', 'w+b');
        fwrite($stream, $contents);
        rewind($stream);
        $this->writeStream($path, $stream, $config);
        fclose($stream);
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        $this->db->transaction(function () use ($path, $contents) {
            $this->delete($path);
            $now = now();
            $id = $this->files()->insertGetId(['path' => $this->key($path), 'size' => 0, 'created_at' => $now, 'updated_at' => $now]);
            $size = 0;
            $seq = 0;
            $mime = null;
            $rows = [];
            while (($chunk = stream_get_contents($contents, self::CHUNK_BYTES)) !== false && $chunk !== '') {
                $mime ??= $this->mimes->detectMimeType($path, $chunk);
                $size += strlen($chunk);
                $rows[] = ['stored_file_id' => $id, 'seq' => $seq++, 'data' => $chunk];
                if (count($rows) === self::CHUNKS_PER_INSERT) {
                    $this->chunks()->insert($rows);
                    $rows = [];
                }
            }
            if ($rows) {
                $this->chunks()->insert($rows);
            }
            $this->files()->where('id', $id)->update(['size' => $size, 'mime_type' => $mime ?? $this->mimes->detectMimeTypeFromPath($path)]);
        });
    }

    public function read(string $path): string
    {
        $stream = $this->readStream($path);
        $contents = stream_get_contents($stream);
        fclose($stream);

        return $contents;
    }

    public function readStream(string $path)
    {
        $file = $this->file($path) ?? throw UnableToReadFile::fromLocation($path, 'File not found.');
        $stream = fopen('php://temp', 'w+b');
        $this->chunks()->where('stored_file_id', $file->id)->orderBy('seq')->select('seq', 'data')
            ->lazy(32)->each(fn ($chunk) => fwrite($stream, $chunk->data));
        rewind($stream);

        return $stream;
    }

    public function delete(string $path): void
    {
        $this->remove($this->files()->where('path', $this->key($path))->pluck('id')->all());
    }

    public function deleteDirectory(string $path): void
    {
        $this->remove($this->filesUnder($path)->pluck('id')->all());
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Directories exist only as path prefixes.
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Visibility is fixed per disk.
    }

    public function visibility(string $path): FileAttributes
    {
        return new FileAttributes($path, null, $this->visibility);
    }

    public function mimeType(string $path): FileAttributes
    {
        $file = $this->file($path) ?? throw UnableToRetrieveMetadata::mimeType($path, 'File not found.');

        return new FileAttributes($path, null, null, null, $file->mime_type);
    }

    public function lastModified(string $path): FileAttributes
    {
        $file = $this->file($path) ?? throw UnableToRetrieveMetadata::lastModified($path, 'File not found.');

        return new FileAttributes($path, null, null, strtotime($file->updated_at));
    }

    public function fileSize(string $path): FileAttributes
    {
        $file = $this->file($path) ?? throw UnableToRetrieveMetadata::fileSize($path, 'File not found.');

        return new FileAttributes($path, (int) $file->size);
    }

    public function listContents(string $path, bool $deep): iterable
    {
        $base = $this->directory($path);
        $directories = [];
        foreach ($this->filesUnder($path) as $file) {
            $relative = substr($file->path, strlen($this->scope) + 1);
            $rest = substr($relative, strlen($base));
            if ($deep || ! str_contains($rest, '/')) {
                yield new FileAttributes($relative, (int) $file->size, $this->visibility, strtotime($file->updated_at), $file->mime_type);
            }
            $parts = explode('/', $rest);
            array_pop($parts);
            foreach ($deep ? array_keys($parts) : (count($parts) ? [0] : []) as $i) {
                $directories[$base.implode('/', array_slice($parts, 0, $i + 1))] = true;
            }
        }
        foreach (array_keys($directories) as $directory) {
            yield new DirectoryAttributes($directory);
        }
    }

    public function move(string $source, string $destination, Config $config): void
    {
        $this->db->transaction(function () use ($source, $destination) {
            $this->delete($destination);
            $this->files()->where('path', $this->key($source))->update(['path' => $this->key($destination), 'updated_at' => now()]);
        });
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        $stream = $this->readStream($source);
        $this->writeStream($destination, $stream, $config);
        fclose($stream);
    }

    private function key(string $path): string
    {
        return $this->scope.'/'.ltrim($path, '/');
    }

    private function directory(string $path): string
    {
        $path = trim($path, '/');

        return $path === '' ? '' : $path.'/';
    }

    private function file(string $path): ?object
    {
        return $this->files()->where('path', $this->key($path))->first();
    }

    private function filesUnder(string $path)
    {
        $prefix = $this->scope.'/'.$this->directory($path);

        // LIKE treats "_" and "%" as wildcards, so the prefix is checked again here.
        return $this->files()->where('path', 'like', $prefix.'%')->orderBy('path')->get()
            ->filter(fn ($file) => str_starts_with($file->path, $prefix))->values();
    }

    private function remove(array $ids): void
    {
        if ($ids) {
            $this->chunks()->whereIn('stored_file_id', $ids)->delete();
            $this->files()->whereIn('id', $ids)->delete();
        }
    }

    private function files()
    {
        return $this->db->table('stored_files');
    }

    private function chunks()
    {
        return $this->db->table('stored_file_chunks');
    }
}
