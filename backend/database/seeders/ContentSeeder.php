<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Headline;
use App\Models\Package;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! Setting::exists()) {
            foreach ([
                'support_email' => 'support@biomedmarket.test',
                'support_phone' => '03001234567',
                'support_whatsapp' => '03001234567',
                'max_ad_images' => '8',
                'privacy_policy' => "BioMed Market stores the details you give us (name, email, phone, store details and ads) to run the marketplace.\n\nID card pictures are used only to verify sellers and are never shown publicly.\n\nYou can delete your account and all of its data at any time from the Account screen.",
            ] as $key => $value) {
                Setting::create(['key' => $key, 'value' => $value]);
            }
        }
        if (! Package::exists()) {
            foreach ([
                ['Single Ad', 'A single ad, no strings attached.', 'Contact for price', "1 ad\nReviewed within 24 hours", 0],
                ['Ad Bundle', 'Bundle up, pay less.', 'Contact for price', "50 ads\nPriority review", 1],
                ['Verified Store', 'Get the verified badge.', 'Contact for price', "Verified badge on your store\nShown first in the Stores list", 0],
                ['Homepage Banner', 'Featured front and center on the home screen.', 'Contact for price', "Your store and latest products at the top of Home\nLinks to your store and ads", 0],
            ] as $i => [$name, $tagline, $price, $features, $featured]) {
                Package::create(['name' => $name, 'tagline' => $tagline, 'price' => $price, 'features' => $features, 'is_featured' => $featured, 'sort_order' => $i + 1]);
            }
        }
        if (! Faq::exists()) {
            foreach ([
                ['How do I sell on BioMed Market?', 'Open Account, start your own store and submit it for review. Once it is approved you can post ads.'],
                ['Why is my ad not visible?', 'Every ad is reviewed before it is published. You get a notification when it is approved or rejected.'],
                ['How do I contact a seller?', 'Open the ad and use the Call, WhatsApp or Email buttons.'],
            ] as $i => [$question, $answer]) {
                Faq::create(['question' => $question, 'answer' => $answer, 'sort_order' => $i + 1]);
            }
        }
        if (! Headline::exists()) {
            Headline::create(['text' => 'Welcome to BioMed Market - buy and sell medical equipment']);
            Headline::create(['text' => 'Sellers: register your store to start posting ads']);
        }
    }
}
