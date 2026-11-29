<?php

namespace App\Support;

use App\Http\Controllers\FrontendController;
use App\Models\Setting;

class SiteContent
{
    public static function fields(): array
    {
        $sections = [
            'Header' => [
                'brand_name' => ['label' => 'Brand name', 'default' => 'JAYBRITT SAFARIS'],
                'header_advisor' => ['label' => 'Advisor contact text', 'default' => 'or Contact your Safari Advisor'],
                'nav_journeys' => ['label' => 'Safari journeys menu label', 'default' => 'Safari Journeys'],
                'nav_destinations' => ['label' => 'Destinations menu label', 'default' => 'Destinations'],
                'nav_journal' => ['label' => 'Journal menu label', 'default' => 'Inspiration & Journal'],
                'nav_about' => ['label' => 'About menu label', 'default' => 'Why JAYBRITT'],
                'nav_cta' => ['label' => 'Header button label', 'default' => 'Meet with an expert'],
                'logo_main' => ['label' => 'Main logo (header on light backgrounds and footer)', 'type' => 'image', 'setting_key' => 'logo_main', 'default' => ''],
                'logo_alt' => ['label' => 'Alternative logo (header over hero images)', 'type' => 'image', 'setting_key' => 'logo_alt', 'default' => ''],
                'site_favicon' => ['label' => 'Favicon (browser tab icon)', 'type' => 'image', 'setting_key' => 'favicon', 'default' => '', 'help' => 'A square PNG, at least 32 × 32 pixels, works best.'],
                'nav_journeys_image' => ['label' => 'Safari journeys menu image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1000&q=82'],
                'nav_destinations_image' => ['label' => 'Destinations menu image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1000&q=82'],
                'nav_journal_image' => ['label' => 'Journal menu image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1535338454770-8be927b5a00b?auto=format&fit=crop&w=1000&q=82'],
                'nav_about_image' => ['label' => 'About menu image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1549366021-9f761d450615?auto=format&fit=crop&w=1000&q=82'],
            ],
            'Footer' => [
                'footer_logo' => ['label' => 'Footer logo (independent from header)', 'type' => 'image', 'setting_key' => 'footer_logo', 'default' => '', 'help' => 'Upload a separate footer version. A transparent PNG works well on the dark footer background.'],
                'footer_tagline' => ['label' => 'Footer introduction', 'type' => 'textarea', 'default' => 'Private journeys, extraordinary wildlife and the warmth of East Africa. Made personal, from the very first hello.'],
                'footer_company_heading' => ['label' => 'Company column heading', 'default' => 'JAYBRITT'],
                'footer_explore_heading' => ['label' => 'Explore column heading', 'default' => 'Explore'],
                'footer_contact_heading' => ['label' => 'Contact column heading', 'default' => 'Contact'],
                'footer_signoff' => ['label' => 'Footer signoff', 'default' => 'Made for the wild, with care.'],
                'footer_email' => ['label' => 'Footer email', 'default' => 'hello@jaybritt.co.ke'],
                'social_instagram_url' => ['label' => 'Instagram profile URL', 'type' => 'url', 'default' => ''],
                'social_facebook_url' => ['label' => 'Facebook profile URL', 'type' => 'url', 'default' => ''],
                'social_tiktok_url' => ['label' => 'TikTok profile URL', 'type' => 'url', 'default' => ''],
                'social_youtube_url' => ['label' => 'YouTube channel URL', 'type' => 'url', 'default' => ''],
                'social_x_url' => ['label' => 'X profile URL', 'type' => 'url', 'default' => ''],
            ],
            'Homepage slider' => [
                'home_slide1_kicker' => ['label' => 'Slide 1 eyebrow', 'default' => 'Your story begins in Africa'],
                'home_slide1_title' => ['label' => 'Slide 1 heading', 'default' => 'Wild Africa.\nWonderfully yours.'],
                'home_slide1_body' => ['label' => 'Slide 1 paragraph', 'type' => 'textarea', 'default' => 'Private journeys shaped around the places, people and moments you’ll remember for a lifetime.'],
                'home_slide1_cta' => ['label' => 'Slide 1 button', 'default' => 'Plan your safari'],
                'home_slide1_image' => ['label' => 'Slide 1 image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=2400&q=90'],
                'home_slide2_kicker' => ['label' => 'Slide 2 eyebrow', 'default' => 'The wild, at your own pace'],
                'home_slide2_title' => ['label' => 'Slide 2 heading', 'default' => 'Make room\nfor wonder.'],
                'home_slide2_body' => ['label' => 'Slide 2 paragraph', 'type' => 'textarea', 'default' => 'Follow the rhythm of the plains with a private guide and time to take it all in.'],
                'home_slide2_cta' => ['label' => 'Slide 2 button', 'default' => 'Explore our safaris'],
                'home_slide2_image' => ['label' => 'Slide 2 image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=2400&q=90'],
                'home_slide3_kicker' => ['label' => 'Slide 3 eyebrow', 'default' => 'A different kind of together'],
                'home_slide3_title' => ['label' => 'Slide 3 heading', 'default' => 'Find your\nwild place.'],
                'home_slide3_body' => ['label' => 'Slide 3 paragraph', 'type' => 'textarea', 'default' => 'From first light in the bush to quiet evenings under an open sky, make this journey yours.'],
                'home_slide3_cta' => ['label' => 'Slide 3 button', 'default' => 'Discover destinations'],
                'home_slide3_image' => ['label' => 'Slide 3 image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=2400&q=90'],
            ],
            'Homepage sections' => [
                'home_why_kicker' => ['label' => 'Why JAYBRITT eyebrow', 'default' => 'Why JAYBRITT?'],
                'home_why_title' => ['label' => 'Why JAYBRITT heading', 'default' => 'Why safari with us.'],
                'home_why_body' => ['label' => 'Why JAYBRITT paragraph', 'type' => 'textarea', 'default' => 'From guides who know the land by heart to the quiet details that make you feel at home, we take care of every part of your journey. Thoughtful, personal, and always rooted in East Africa.'],
                'home_why_cta' => ['label' => 'Why JAYBRITT button label', 'default' => 'Read our story'],
                'home_why_image' => ['label' => 'Why JAYBRITT image', 'type' => 'image', 'default' => '/images/jaybritt-why-safari.png'],
                'home_intro_kicker' => ['label' => 'Journey section eyebrow', 'default' => 'The art of going further'],
                'home_intro_title' => ['label' => 'Journey section heading', 'default' => 'Come for the wild.\nStay for how it makes you feel.'],
                'home_intro_body' => ['label' => 'Journey section paragraph', 'type' => 'textarea', 'default' => 'From the first golden morning to stories around the fire, we make every detail feel like it was made just for you.'],
                'home_editorial_kicker' => ['label' => 'Our Africa eyebrow', 'default' => 'Made for the moment'],
                'home_editorial_title' => ['label' => 'Our Africa heading', 'default' => 'Africa, at your own pace.'],
                'home_editorial_body' => ['label' => 'Our Africa paragraph', 'type' => 'textarea', 'default' => 'Track wildlife with people who know these lands by heart. Find stillness in the bush, share a meal under the stars, and let the day unfold around you.'],
                'home_editorial_image' => ['label' => 'Our Africa image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1549366021-9f761d450615?auto=format&fit=crop&w=1600&q=85'],
                'home_quote' => ['label' => 'Homepage quote', 'type' => 'textarea', 'default' => 'The best journeys take you somewhere\nnew — and bring you closer together.'],
                'home_quote_credit' => ['label' => 'Quote credit', 'default' => 'The JAYBRITT way'],
                'home_destination_kicker' => ['label' => 'Destination feature eyebrow', 'default' => 'Kenya · Tanzania · Beyond'],
                'home_destination_title' => ['label' => 'Destination feature heading', 'default' => 'Find your\nwild place.'],
                'home_destination_body' => ['label' => 'Destination feature paragraph', 'type' => 'textarea', 'default' => 'From the great plains of the Mara to the quiet shores of the Indian Ocean, your Africa is waiting.'],
                'home_destination_image' => ['label' => 'Destination feature image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=2200&q=88'],
                'home_promise_title' => ['label' => 'Promise section heading', 'default' => 'Small details.\nWide open possibilities.'],
                'home_promise_intro' => ['label' => 'Promise section eyebrow', 'default' => 'Thoughtful by nature'],
                'home_promise_1_title' => ['label' => 'Promise 1 title', 'default' => 'Made around you'],
                'home_promise_1_body' => ['label' => 'Promise 1 copy', 'type' => 'textarea', 'default' => 'Every itinerary begins with what you love and grows from there.'],
                'home_promise_2_title' => ['label' => 'Promise 2 title', 'default' => 'Rooted in place'],
                'home_promise_2_body' => ['label' => 'Promise 2 copy', 'type' => 'textarea', 'default' => 'Local hosts and guides bring their home to life in a way no map can.'],
                'home_promise_3_title' => ['label' => 'Promise 3 title', 'default' => 'Here for the good'],
                'home_promise_3_body' => ['label' => 'Promise 3 copy', 'type' => 'textarea', 'default' => 'We travel with care for the wild places and communities that welcome us.'],
                'home_journal_title' => ['label' => 'Journal section heading', 'default' => 'Stories from out there.'],
                'home_journal_intro' => ['label' => 'Journal section eyebrow', 'default' => 'From the journey'],
                'home_closing_title' => ['label' => 'Closing call-to-action heading', 'default' => 'Let’s make it\nyour Africa.'],
                'home_closing_intro' => ['label' => 'Closing call-to-action eyebrow', 'default' => 'There’s a place for you here'],
            ],
            'Destinations' => [
                'destinations_eyebrow' => ['label' => 'Page eyebrow', 'default' => 'Kenya · Tanzania · East Africa'],
                'destinations_title' => ['label' => 'Page heading', 'default' => 'Find your\nway into the wild.'],
                'destinations_body' => ['label' => 'Page introduction', 'type' => 'textarea', 'default' => 'Thoughtful safari journeys, shaped around the places and moments that call to you.'],
                'destinations_image' => ['label' => 'Page hero image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=2200&q=88'],
                'destinations_intro_title' => ['label' => 'Intro heading', 'default' => 'Every safari starts\nwith a feeling.'],
                'destinations_intro_body' => ['label' => 'Intro paragraph', 'type' => 'textarea', 'default' => 'Maybe it’s the stillness of the plains, elephants against a mountain skyline, or the promise of warm sand after days in the bush. Explore a few ways in. We’ll make the journey yours.'],
                'destinations_cta_image' => ['label' => 'Closing feature image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1800&q=82'],
            ],
            'Fleet' => [
                'fleet_sedan_image' => ['label' => 'Sedan photo', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=900&q=82'],
                'fleet_minivan_image' => ['label' => 'Minivan photo', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=900&q=82'],
                'fleet_van_image' => ['label' => 'Safari van photo', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=900&q=82'],
                'fleet_bus_image' => ['label' => 'Coaster bus photo', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&w=900&q=82'],
            ],
            'About JAYBRITT' => [
                'about_hero_title' => ['label' => 'Hero heading', 'default' => 'The JAYBRITT\nway.'],
                'about_hero_body' => ['label' => 'Hero introduction', 'type' => 'textarea', 'default' => 'Travel with curiosity. Meet the people who make a place feel like home. Leave room for the unexpected.'],
                'about_hero_image' => ['label' => 'Hero image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=2200&q=88'],
                'about_story_title' => ['label' => 'Our story heading', 'default' => 'Africa is more than a destination.'],
                'about_story_body' => ['label' => 'Our story copy', 'type' => 'textarea', 'default' => 'It is the welcome at a camp gate, the hush before sunrise, the stories shared between one place and the next. JAYBRITT SAFARIS brings these moments together in journeys that feel personal from the very beginning.\n\nWe are based in East Africa and plan each safari around what matters to you: the wildlife you hope to see, the people you are travelling with, and the pace that feels right.'],
                'about_story_image' => ['label' => 'Our story image', 'type' => 'image', 'default' => '/images/jaybritt-why-safari.png'],
                'about_hosts_title' => ['label' => 'Local hosts heading', 'default' => 'Know a place\nthrough its people.'],
                'about_hosts_body' => ['label' => 'Local hosts copy', 'type' => 'textarea', 'default' => 'Our local guides and hosts bring the landscapes to life. They know where to pause, what to look for, and how to make space for the moments that become your favourite stories.\n\nWe work closely with people who call this region home, so your days are shaped by local knowledge and genuine hospitality.'],
                'about_hosts_image' => ['label' => 'Local hosts image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1549366021-9f761d450615?auto=format&fit=crop&w=1400&q=85'],
                'about_care_title' => ['label' => 'Travel with care heading', 'default' => 'Thoughtful travel,\nat every step.'],
                'about_care_body' => ['label' => 'Travel with care introduction', 'type' => 'textarea', 'default' => 'We believe a wonderful journey can also be a considered one. We keep care for people, wildlife and place in view as we plan.'],
                'about_care_local_title' => ['label' => 'Care card 1 title', 'default' => 'Choose local'],
                'about_care_local_body' => ['label' => 'Care card 1 copy', 'type' => 'textarea', 'default' => 'We seek out locally rooted guides, hosts and experiences, keeping your journey connected to the people who know it best.'],
                'about_care_wild_title' => ['label' => 'Care card 2 title', 'default' => 'Respect the wild'],
                'about_care_wild_body' => ['label' => 'Care card 2 copy', 'type' => 'textarea', 'default' => 'We encourage unhurried wildlife viewing and experiences that respect animals, habitats and the quiet rhythms of nature.'],
                'about_care_thoughtful_title' => ['label' => 'Care card 3 title', 'default' => 'Travel thoughtfully'],
                'about_care_thoughtful_body' => ['label' => 'Care card 3 copy', 'type' => 'textarea', 'default' => 'We help you make considered choices along the way, from where you stay to how you move through the landscape.'],
                'about_team_title' => ['label' => 'Meet our team heading', 'default' => 'Your people\non the ground.'],
                'about_team_body' => ['label' => 'Meet our team copy', 'type' => 'textarea', 'default' => 'From the first conversation to your last morning in the bush, our safari team is here to help bring your plans together and make the details feel easy.'],
                'about_team_image' => ['label' => 'Meet our team image', 'type' => 'image', 'default' => '/images/jaybritt-why-safari.png'],
            ],
            'Contact' => [
                'contact_title' => ['label' => 'Contact heading', 'default' => 'We’d love to hear what you’re dreaming of.'],
                'contact_body' => ['label' => 'Contact introduction', 'type' => 'textarea', 'default' => 'Tell us what you have in mind and our East Africa safari team will be glad to help.'],
                'quote_title' => ['label' => 'Safari enquiry heading', 'default' => 'Your safari starts here.'],
                'quote_body' => ['label' => 'Safari enquiry introduction', 'type' => 'textarea', 'default' => 'Tell us a little about the journey you have in mind. Our safari team will be in touch to start shaping it with you.'],
            ],
            'Airport Transfers' => [
                'airport_transfers_title' => ['label' => 'Page heading', 'default' => 'A smooth start to your journey.'],
                'airport_transfers_body' => ['label' => 'Page introduction', 'type' => 'textarea', 'default' => 'From airport pickup to your hotel, lodge or next safari stop, travel with a trusted local driver and a vehicle suited to your group.'],
                'airport_transfers_image' => ['label' => 'Page hero image', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=2200&q=88'],
                'airport_transfers_packages_title' => ['label' => 'Packages section heading', 'default' => 'Choose your transfer.'],
                'airport_transfers_packages_intro' => ['label' => 'Packages section introduction', 'type' => 'textarea', 'default' => 'Choose a route to get started. We’ll confirm your pickup details, timing and a clear quote before you travel.'],
            ],
            'Field Notes & Other Safari Pages' => [
                'journal_title' => ['label' => 'Journal heading', 'default' => 'Stories from out there.'],
                'journal_body' => ['label' => 'Journal introduction', 'type' => 'textarea', 'default' => 'Field notes, wildlife encounters and inspiration from East Africa.'],
                'services_title' => ['label' => 'Experiences heading', 'default' => 'Safari experiences'],
                'services_body' => ['label' => 'Experiences introduction', 'type' => 'textarea', 'default' => 'Find a way to experience East Africa that feels like your own.'],
                'products_title' => ['label' => 'Safari collections heading', 'default' => 'Safari collections'],
                'products_body' => ['label' => 'Safari collections introduction', 'type' => 'textarea', 'default' => 'Explore journeys and ideas for your time in the wild.'],
                'projects_title' => ['label' => 'Stories heading', 'default' => 'Journeys we remember'],
                'projects_body' => ['label' => 'Stories introduction', 'type' => 'textarea', 'default' => 'A few moments from journeys across East Africa.'],
                'solutions_title' => ['label' => 'Journey ideas heading', 'default' => 'Safari journeys'],
                'solutions_body' => ['label' => 'Journey ideas introduction', 'type' => 'textarea', 'default' => 'Thoughtful ideas for couples, families and friends travelling together.'],
            ],
        ];

        return [
            'Header' => $sections['Header'],
            'Footer' => $sections['Footer'],
            'Homepage' => array_merge($sections['Homepage slider'], $sections['Homepage sections']),
            'Destinations' => $sections['Destinations'],
            'Fleet' => $sections['Fleet'],
            'About JAYBRITT' => $sections['About JAYBRITT'],
            'Field Notes' => array_intersect_key($sections['Field Notes & Other Safari Pages'], array_flip(['journal_title', 'journal_body'])),
            'Contact' => $sections['Contact'],
            'Airport Transfers' => $sections['Airport Transfers'],
            'Experiences' => array_intersect_key($sections['Field Notes & Other Safari Pages'], array_flip(['services_title', 'services_body'])),
            'Safari Collections' => array_intersect_key($sections['Field Notes & Other Safari Pages'], array_flip(['products_title', 'products_body'])),
            'Safari Stories' => array_intersect_key($sections['Field Notes & Other Safari Pages'], array_flip(['projects_title', 'projects_body'])),
            'Journey Ideas' => array_intersect_key($sections['Field Notes & Other Safari Pages'], array_flip(['solutions_title', 'solutions_body'])),
        ];
    }

    public static function get(string $key): string
    {
        foreach (self::fields() as $fields) {
            if (isset($fields[$key])) {
                $settingKey = $fields[$key]['setting_key'] ?? 'site_'.$key;
                return str_replace('\\n', "\n", Setting::get($settingKey, $fields[$key]['default']));
            }
        }

        return '';
    }

    public static function values(): array
    {
        $values = [];
        foreach (self::fields() as $fields) {
            foreach ($fields as $key => $field) {
                $settingKey = $field['setting_key'] ?? 'site_'.$key;
                $values[$key] = str_replace('\\n', "\n", Setting::get($settingKey, $field['default']));
            }
        }

        return $values;
    }

    public static function packages(): array
    {
        $stored = Setting::get('site_safari_packages');
        if ($stored) {
            $packages = json_decode($stored, true);
            if (is_array($packages) && count($packages)) {
                return $packages;
            }
        }

        return FrontendController::defaultSafariPackages();
    }

    public static function transferPackages(): array
    {
        $stored = Setting::get('site_transfer_packages');
        if ($stored) {
            $packages = json_decode($stored, true);
            if (is_array($packages) && count($packages)) {
                return $packages;
            }
        }

        return [
            [
                'slug' => 'jkia-to-nairobi', 'title' => 'JKIA to Nairobi', 'route_label' => 'Jomo Kenyatta Airport ↔ Nairobi city',
                'vehicle' => 'Executive sedan', 'capacity' => '1–3 passengers', 'duration' => 'Journey time varies',
                'price' => 'Request a quote', 'excerpt' => 'A private pickup for solo travellers, couples and small groups heading into Nairobi.',
                'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1000&q=82',
            ],
            [
                'slug' => 'airport-to-lodge', 'title' => 'Airport to safari lodge', 'route_label' => 'Airport pickup to your Nairobi lodge or hotel',
                'vehicle' => 'Safari van', 'capacity' => '1–7 passengers', 'duration' => 'Planned around your arrival',
                'price' => 'Request a quote', 'excerpt' => 'A comfortable transfer with room for your luggage and an easy start to your safari.',
                'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=1000&q=82',
            ],
            [
                'slug' => 'private-group-transfer', 'title' => 'Private group transfer', 'route_label' => 'Airport ↔ Nairobi and safari destinations',
                'vehicle' => 'Minivan or coaster bus', 'capacity' => 'Up to 25 passengers', 'duration' => 'Arranged for your itinerary',
                'price' => 'Request a quote', 'excerpt' => 'Keep your group together with a vehicle matched to your party size and travel plans.',
                'image' => 'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&w=1000&q=82',
            ],
        ];
    }
}
