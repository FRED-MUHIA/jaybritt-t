<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\QuoteRequest;

class MessageController extends Controller
{
    public function quotes()
    {
        QuoteRequest::whereNull('read_at')->update(['read_at' => now()]);
        return view('admin.messages.quotes', ['quotes' => QuoteRequest::latest()->paginate(30)]);
    }

    public function messages()
    {
        ContactMessage::whereNull('read_at')->update(['read_at' => now()]);
        return view('admin.messages.contacts', ['messages' => ContactMessage::latest()->paginate(30)]);
    }

    public function destroyQuote(QuoteRequest $quote)
    {
        $quote->delete();
        return back()->with('success', 'Safari enquiry removed.');
    }

    public function destroyMessage(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Guest message removed.');
    }
}
