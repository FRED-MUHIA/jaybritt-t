@extends('layouts.admin')
@section('content')
<div class="safari-admin-dashboard">
    <div class="admin-page-heading">
        <div><span class="eyebrow">JAYBRITT SAFARIS</span><h1>Safari dashboard</h1><p>Manage the journeys, stories and guest enquiries shown across your website.</p></div>
        <a class="btn btn-primary" href="{{ route('home') }}" target="_blank" rel="noopener">View website ↗</a>
    </div>

    <div class="admin-stat-grid">
        @foreach($stats as $stat)
            <a class="admin-stat-card" href="{{ $stat['href'] }}"><span>{{ $stat['label'] }}</span><strong>{{ $stat['count'] }}</strong><small>Manage ↗</small></a>
        @endforeach
    </div>

    <section class="admin-quick-actions">
        <div><span class="eyebrow">Keep your safari website current</span><h2>What would you like to update?</h2></div>
        <div class="admin-action-links">
            <a href="{{ route('admin.content.edit') }}#packages-editor">Edit safari packages <span>↗</span></a>
            <a href="{{ route('admin.testimonials.create') }}">Add a guest story <span>↗</span></a>
            <a href="{{ route('admin.blog-posts.create') }}">Write a field note <span>↗</span></a>
            <a href="{{ route('admin.quotes.index') }}">Review safari enquiries <span>↗</span></a>
        </div>
    </section>

    <div class="admin-inbox-grid">
        <section class="panel">
            <div class="admin-panel-heading"><div><span class="eyebrow">Plan their journey</span><h2>Recent safari enquiries</h2></div><a href="{{ route('admin.quotes.index') }}">View all ↗</a></div>
            @forelse($enquiries as $enquiry)
                <article class="admin-inbox-item"><div><strong>{{ $enquiry->name }}</strong><span>{{ $enquiry->service_needed ?: 'Safari enquiry' }}{{ $enquiry->location ? ' · '.$enquiry->location : '' }}</span></div><a href="tel:{{ preg_replace('/[^0-9+]/', '', $enquiry->phone) }}">{{ $enquiry->phone }}</a></article>
            @empty
                <p class="admin-empty-state">New safari enquiries from the website will appear here.</p>
            @endforelse
        </section>

        <section class="panel">
            <div class="admin-panel-heading"><div><span class="eyebrow">Stay in touch</span><h2>Guest messages</h2></div><a href="{{ route('admin.messages.index') }}">View all ↗</a></div>
            @forelse($messages as $message)
                <article class="admin-inbox-item"><div><strong>{{ $message->name }}</strong><span>{{ Str::limit($message->message, 80) }}</span></div>@if($message->email)<a href="mailto:{{ $message->email }}">Reply ↗</a>@endif</article>
            @empty
                <p class="admin-empty-state">Messages from the contact page will appear here.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
