<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\QuoteRequest;
use App\Models\Testimonial;
use App\Support\SiteContent;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $packages = SiteContent::packages();

        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Safari packages', 'count' => count($packages), 'href' => route('admin.content.edit').'#packages-editor'],
                ['label' => 'Guest stories', 'count' => Testimonial::where('is_active', true)->count(), 'href' => route('admin.testimonials.index')],
                ['label' => 'Field notes', 'count' => BlogPost::where('is_published', true)->count(), 'href' => route('admin.blog-posts.index')],
                ['label' => 'New safari enquiries', 'count' => QuoteRequest::where('status', 'new')->count(), 'href' => route('admin.quotes.index')],
            ],
            'enquiries' => QuoteRequest::latest()->take(6)->get(),
            'messages' => ContactMessage::latest()->take(6)->get(),
        ]);
    }
}
