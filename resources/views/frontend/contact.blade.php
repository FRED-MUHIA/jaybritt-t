@extends('layouts.frontend')
@section('title', 'Contact JAYBRITT SAFARIS')
@section('content')
<main class="inner-content"><section class="section soft"><div class="container split"><div><span class="eyebrow">Contact our safari team</span><h2>{{ \App\Support\SiteContent::get('contact_title') }}</h2><p>{{ \App\Support\SiteContent::get('contact_body') }}</p><p class="lead"><a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('phone', '+254 700 000 000')) }}">{{ \App\Models\Setting::get('phone', '+254 700 000 000') }}</a><br><a href="mailto:{{ \App\Support\SiteContent::get('footer_email') }}">{{ \App\Support\SiteContent::get('footer_email') }}</a><br>{{ \App\Models\Setting::get('address', 'Nairobi, Kenya') }}</p></div>@include('frontend.partials.contact-form')</div></section>
@php($office = \App\Models\Setting::get('address', 'Nairobi, Kenya'))
<section class="section"><div class="container"><div class="panel safari-office-card"><span class="eyebrow">Based in East Africa</span><h2>Meet your safari team.</h2><p>{{ $office }}</p><a class="safari-button" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($office) }}" target="_blank" rel="noopener noreferrer">Get directions <span>↗</span></a></div></div></section>
</main>
@endsection
