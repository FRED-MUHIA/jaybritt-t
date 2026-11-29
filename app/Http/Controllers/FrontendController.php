<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\Solution;
use App\Models\Testimonial;
use App\Support\SiteContent;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        return view('frontend.home', [
            'services' => Service::where('is_active', true)->orderBy('sort_order')->take(10)->get(),
            'products' => Product::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->take(8)->get(),
            'solutions' => Solution::where('is_active', true)->where('is_featured', true)->take(4)->get(),
            'projects' => Project::where('is_active', true)->where('is_featured', true)->latest()->take(3)->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(6)->get(),
            'posts' => BlogPost::where('is_published', true)->latest('published_at')->take(3)->get(),
            'packages' => $this->safariPackages(),
        ]);
    }

    public function destinations()
    {
        return view('frontend.destinations', ['packages' => $this->safariPackages()]);
    }

    public function airportTransfers()
    {
        return view('frontend.airport-transfers', ['packages' => SiteContent::transferPackages()]);
    }

    public function safariPackage(string $slug)
    {
        $package = collect($this->safariPackages())->firstWhere('slug', $slug);
        abort_unless($package, 404);

        return view('frontend.safari-package', compact('package'));
    }

    private function safariPackages(): array
    {
        return SiteContent::packages();
    }

    public static function defaultSafariPackages(): array
    {
        return [
            [
                'slug' => 'maasai-mara-classic', 'title' => 'The Maasai Mara, Slowly', 'region' => 'Maasai Mara · Kenya', 'duration' => '4 days / 3 nights', 'tag' => 'Signature safari', 'group' => 'Private group', 'availability' => 'Dates arranged on request', 'price' => 'Custom quote',
                'image' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [['image' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=85', 'caption' => 'Elephants crossing the Mara plains'], ['image' => 'https://images.unsplash.com/photo-1535338454770-8be927b5a00b?auto=format&fit=crop&w=1200&q=85', 'caption' => 'A quiet moment in lion country']],
                'excerpt' => 'A private, unhurried introduction to the Mara: open plains, rich wildlife and evenings beneath a vast African sky.',
                'highlights' => ['Private game drives with a local guide', 'Three nights in a tented Mara camp', 'Sunrise breakfast in the bush'],
                'itinerary' => [['Day 1', 'Arrive in the Mara', 'Meet your guide and settle into camp as the afternoon light softens over the plains.'], ['Day 2', 'A day on the open plains', 'Set out at first light for a privately guided game drive, with time to pause for a bush breakfast.'], ['Day 3', 'Follow the wild', 'Choose an early drive, a visit with a local host, or a slower morning at camp before an evening drive.'], ['Day 4', 'One last sunrise', 'Take in a final view of the Mara before your onward journey.']],
            ],
            [
                'slug' => 'great-migration', 'title' => 'The Great Migration', 'region' => 'Maasai Mara · Kenya', 'duration' => '6 days / 5 nights', 'tag' => 'Seasonal favourite', 'group' => 'Private group', 'availability' => 'Seasonal dates on request', 'price' => 'Custom quote',
                'image' => 'https://images.unsplash.com/photo-1519659528534-7fd733a832a0?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [['image' => 'https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=1200&q=85', 'caption' => 'Wildlife beneath the Mara sky'], ['image' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=85', 'caption' => 'Wide-open country in East Africa']],
                'excerpt' => 'Spend meaningful time in migration country, following the season and the extraordinary movement of the herds.',
                'highlights' => ['Five nights in a private conservancy camp', 'Flexible drives with an expert guide', 'Season-led route planning'],
                'itinerary' => [['Day 1', 'Welcome to the Mara', 'Arrive at your camp and meet the guide who will share the landscape with you.'], ['Day 2', 'Into migration country', 'Travel out across the reserve, reading the plains and following the season.'], ['Day 3', 'A full day in the wild', 'Choose your own pace with a picnic lunch and time to stay with the moments that move you.'], ['Day 4', 'Across the conservancy', 'Explore quieter corners of the ecosystem and learn about the people protecting it.'], ['Day 5', 'Your favourite view', 'Return to a special stretch of country or simply take a restorative day at camp.'], ['Day 6', 'Farewell, for now', 'Enjoy a final breakfast before departing the Mara.']],
            ],
            [
                'slug' => 'amboseli-and-tsavo', 'title' => 'Elephants & Kilimanjaro', 'region' => 'Amboseli & Tsavo · Kenya', 'duration' => '7 days / 6 nights', 'tag' => 'Two wild worlds', 'group' => 'Private group', 'availability' => 'Dates arranged on request', 'price' => 'Custom quote',
                'image' => 'https://images.unsplash.com/photo-1549366021-9f761d450615?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [['image' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=85', 'caption' => 'Elephants moving through the open plains'], ['image' => 'https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=1200&q=85', 'caption' => 'An acacia-dotted savannah at sunset']],
                'excerpt' => 'Pair big-sky Amboseli with the wide, red-earth wilderness of Tsavo for a varied southern Kenya safari.',
                'highlights' => ['Views of Mount Kilimanjaro', 'Amboseli and Tsavo landscapes', 'A private guide throughout'],
                'itinerary' => [['Day 1', 'Arrive in Amboseli', 'Settle into camp and enjoy a first glimpse of the mountain and its surrounding plains.'], ['Day 2', 'Amboseli elephants', 'Explore wetlands and open country on a privately guided game drive.'], ['Day 3', 'A slower Amboseli morning', 'Spend another day with the wildlife and the ever-changing mountain views.'], ['Day 4', 'Journey to Tsavo', 'Travel south through changing landscapes to your Tsavo camp.'], ['Day 5', 'Red earth, open country', 'Discover Tsavo’s vast spaces and look for elephants, big cats and more.'], ['Day 6', 'Choose your own adventure', 'Enjoy another day of game drives, time at camp or a guided nature walk.'], ['Day 7', 'Onward from the wild', 'After breakfast, continue your journey refreshed by the bush.']],
            ],
            [
                'slug' => 'kenya-family-safari', 'title' => 'A Family Safari in Kenya', 'region' => 'Laikipia & Maasai Mara · Kenya', 'duration' => '8 days / 7 nights', 'tag' => 'Made for sharing', 'group' => 'Families & private groups', 'availability' => 'Dates arranged on request', 'price' => 'Custom quote',
                'image' => 'https://images.unsplash.com/photo-1523805009345-7448845a9e53?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [['image' => asset('images/jaybritt-why-safari.png'), 'caption' => 'A family morning on safari'], ['image' => 'https://images.unsplash.com/photo-1549366021-9f761d450615?auto=format&fit=crop&w=1200&q=85', 'caption' => 'Giraffes in the Kenyan bush']],
                'excerpt' => 'A thoughtful family journey with wildlife, hands-on discovery and room for everyone to enjoy the adventure.',
                'highlights' => ['Family-friendly private camps', 'Gentle, flexible daily rhythm', 'Time with local naturalists and hosts'],
                'itinerary' => [['Day 1', 'Arrive in Laikipia', 'Settle in and meet the camp team who will help bring the landscape to life.'], ['Day 2', 'Discover the bush together', 'Join a family-friendly nature walk and look for wildlife around the conservancy.'], ['Day 3', 'Make a day of it', 'Choose between a game drive, a relaxed camp day or an activity tailored to your family.'], ['Day 4', 'On to the Mara', 'Travel to the Mara and settle into your next camp.'], ['Day 5', 'Wildlife for every age', 'Explore the plains with a guide who keeps the day engaging and at your pace.'], ['Day 6', 'A family adventure', 'Enjoy a day designed around your family’s interests and energy.'], ['Day 7', 'One more morning out', 'Return to a favourite sighting or simply enjoy a final slow day together.'], ['Day 8', 'Until next time', 'Share a last breakfast before your onward travels.']],
            ],
            [
                'slug' => 'mara-and-diani', 'title' => 'Safari & Indian Ocean', 'region' => 'Maasai Mara & Diani · Kenya', 'duration' => '9 days / 8 nights', 'tag' => 'Bush to beach', 'group' => 'Private group', 'availability' => 'Dates arranged on request', 'price' => 'Custom quote',
                'image' => 'https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [['image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1200&q=85', 'caption' => 'The Indian Ocean at Diani'], ['image' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=85', 'caption' => 'An elephant crossing the savannah']],
                'excerpt' => 'Trade the golden plains for the Indian Ocean, pairing a private safari with a few restorative days by the water.',
                'highlights' => ['Three nights in the Maasai Mara', 'Coast time in Diani', 'Seamless private transfers'],
                'itinerary' => [['Day 1', 'Arrive in the Mara', 'Settle into your camp and enjoy a first evening in the bush.'], ['Day 2', 'The Mara at first light', 'Spend the day on private game drives and pause for lunch out on the plains.'], ['Day 3', 'A day your own', 'Choose another day of exploring or enjoy a slower morning at camp.'], ['Day 4', 'From bush to coast', 'Fly south to the coast and settle into your beach retreat.'], ['Day 5', 'The Indian Ocean', 'Take a swim, sail or spend a quiet day enjoying the shore.'], ['Day 6', 'A little more room to breathe', 'Enjoy an unhurried day at the coast, with optional local experiences.'], ['Day 7', 'Coastal discoveries', 'Explore the coastline or keep the day open for the sea and sun.'], ['Day 8', 'One final beach day', 'Make the most of your last full day by the ocean.'], ['Day 9', 'Safe travels', 'Depart refreshed for your journey home.']],
            ],
        ];
    }

    public function page(string $view)
    {
        return view("frontend.$view");
    }

    public function services()
    {
        return view('frontend.services', ['services' => Service::where('is_active', true)->orderBy('sort_order')->paginate(12)]);
    }

    public function service(Service $service)
    {
        abort_unless($service->is_active, 404);
        return view('frontend.detail', ['item' => $service, 'type' => 'service']);
    }

    public function products(Request $request)
    {
        $products = Product::where('is_active', true)
            ->when($request->q, fn ($q, $term) => $q->where(fn ($inner) => $inner->where('name', 'like', "%$term%")->orWhere('category', 'like', "%$term%")))
            ->orderBy('sort_order')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.products', compact('products'));
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);
        return view('frontend.detail', ['item' => $product, 'type' => 'product']);
    }

    public function solutions()
    {
        return view('frontend.solutions', ['solutions' => Solution::where('is_active', true)->orderBy('sort_order')->paginate(12)]);
    }

    public function solution(Solution $solution)
    {
        abort_unless($solution->is_active, 404);
        return view('frontend.detail', ['item' => $solution, 'type' => 'solution']);
    }

    public function projects()
    {
        return view('frontend.projects', ['projects' => Project::where('is_active', true)->latest('completed_at')->paginate(9)]);
    }

    public function project(Project $project)
    {
        abort_unless($project->is_active, 404);
        return view('frontend.detail', ['item' => $project, 'type' => 'project']);
    }

    public function blog(Request $request)
    {
        $posts = BlogPost::where('is_published', true)
            ->when($request->q, fn ($q, $term) => $q->where(fn ($inner) => $inner->where('title', 'like', "%$term%")->orWhere('excerpt', 'like', "%$term%")))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.blog', compact('posts'));
    }

    public function post(BlogPost $post)
    {
        abort_unless($post->is_published, 404);
        return view('frontend.post', compact('post'));
    }

    public function quote()
    {
        return view('frontend.quote');
    }

    public function storeQuote(Request $request)
    {
        $details = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'property_type' => ['nullable', 'string', 'max:255'],
            'service_needed' => ['nullable', 'string', 'max:255'],
            'budget_range' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:3000'],
            'preferred_month' => ['nullable', 'string', 'max:80'],
        ]);

        if (! empty($details['preferred_month'])) {
            $details['message'] = trim(($details['message'] ?? '')."\nPreferred travel month: ".$details['preferred_month']);
            unset($details['preferred_month']);
        }

        QuoteRequest::create($details);

        return back()->with('success', 'Thank you for your safari enquiry. Our team will be in touch shortly.');
    }

    public function storeContact(Request $request)
    {
        ContactMessage::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:3000'],
        ]));

        return back()->with('success', 'Thank you for contacting JAYBRITT SAFARIS. We’ll be in touch soon.');
    }
}
