<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Engineer extends Model
{
    protected $guarded = [];

    protected $casts = ['emergency' => 'boolean', 'is_verified' => 'boolean'];

    protected $appends = ['has_qualification'];

    protected $hidden = ['id_card_front', 'id_card_back', 'qualification_doc'];

    /** Machine types engineers pick from; anything else was typed in under "Others". */
    public const SPECIALITIES = ['Ultrasound', 'X-ray & Radiology', 'CT & MRI', 'Patient Monitoring', 'ICU & Ventilators', 'Laboratory', 'Dental', 'Cardiology (ECG, Echo)', 'Operation Theatre', 'General Biomedical'];

    /** Admin document viewer: URL side => column. */
    public const DOCS = ['front' => 'id_card_front', 'back' => 'id_card_back', 'qualification' => 'qualification_doc'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getHasQualificationAttribute(): bool
    {
        return (bool) $this->qualification_doc;
    }
}
