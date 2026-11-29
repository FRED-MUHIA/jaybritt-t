<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@greenspeedhomes.co.ke'],
            ['name' => 'JAYBRITT SAFARIS Admin', 'password' => Hash::make('password'), 'is_admin' => true]
        );

        foreach ([
            'company_name' => 'JAYBRITT SAFARIS',
            'phone' => '+254 700 000 000',
            'email' => 'hello@jaybritt.co.ke',
            'whatsapp' => '254700000000',
            'address' => 'Nairobi, Kenya',
            'homepage_headline' => 'Wild Africa. Wonderfully yours.',
            'homepage_subtitle' => 'Private journeys shaped around the places, people and moments you’ll remember for a lifetime.',
        ] as $key => $value) {
            Setting::put($key, $value);
        }

        foreach ([
            [
                'title' => 'A slower morning in the Maasai Mara',
                'excerpt' => 'A few gentle ways to make the most of the first light on safari.',
                'content' => 'The Mara changes with the light. An early start can bring cool air, quiet tracks and time to watch the plains wake up. Let your guide set an unhurried pace, pause when something catches your eye, and leave room for the small moments between sightings.',
            ],
            [
                'title' => 'What to pack for an East African safari',
                'excerpt' => 'A practical guide to packing light and feeling comfortable on the journey.',
                'content' => 'Choose comfortable layers, neutral colours, a sun hat and shoes you can wear all day. A light jacket is useful for early drives, while a small day bag keeps water, sun protection and a camera close at hand. Your JAYBRITT safari team can tailor a packing list to your route and season.',
            ],
            [
                'title' => 'From open plains to the Indian Ocean',
                'excerpt' => 'Pair time in the bush with a few restorative days beside the sea.',
                'content' => 'A bush and beach journey brings two very different rhythms together. Spend unhurried days exploring with a local guide, then travel to the coast for warm water and time to rest. We can shape the route around your dates, interests and preferred pace.',
            ],
        ] as $story) {
            BlogPost::updateOrCreate(['slug' => Str::slug($story['title'])], [
                ...$story,
                'user_id' => $admin->id,
                'is_published' => true,
                'published_at' => now(),
                'meta_title' => $story['title'].' | JAYBRITT SAFARIS',
                'meta_description' => $story['excerpt'],
            ]);
        }
    }
}
