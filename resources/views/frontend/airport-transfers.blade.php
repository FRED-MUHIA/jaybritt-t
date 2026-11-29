@extends('layouts.frontend')
@section('title', 'Airport Transfers | JAYBRITT SAFARIS')
@section('meta_description', 'Arrange a private airport pickup and comfortable transfers across Nairobi and East Africa with JAYBRITT SAFARIS.')
@section('content')
<main class="inner-content airport-transfers-page">
    <section class="page-hero transfer-hero">
        <img src="{{ \App\Support\SiteContent::get('airport_transfers_image') }}" alt="A private vehicle ready for an airport transfer">
        <div class="page-hero-shade"></div>
        <div class="container page-hero-copy"><span class="eyebrow">JAYBRITT SAFARIS · PRIVATE TRANSFERS</span><h1>{!! nl2br(e(\App\Support\SiteContent::get('airport_transfers_title'))) !!}</h1><p>{{ \App\Support\SiteContent::get('airport_transfers_body') }}</p><a class="safari-button safari-button-light" href="#transfer-packages">View transfer options <span>↓</span></a></div>
    </section>

    <section class="transfer-packages" id="transfer-packages">
        <div class="container">
            <div class="transfer-packages-heading"><div><span class="section-index">Arrive and travel with ease</span><h2>{{ \App\Support\SiteContent::get('airport_transfers_packages_title') }}</h2></div><p>{{ \App\Support\SiteContent::get('airport_transfers_packages_intro') }}</p></div>
            @php
                $transferWhatsApp = preg_replace('/\D+/', '', \App\Models\Setting::get('whatsapp', '254700000000'));
            @endphp
            <div class="transfer-grid">
                @foreach($packages as $package)
                    <article class="transfer-card">
                        <div class="transfer-card-image"><img src="{{ $package['image'] }}" alt="{{ $package['title'] }} vehicle" loading="lazy"></div>
                        <div class="transfer-card-copy">
                            <span class="eyebrow">{{ $package['capacity'] }}</span>
                            <h3>{{ $package['title'] }}</h3>
                            <p>{{ $package['excerpt'] }}</p>
                            <dl class="transfer-facts"><div><dt>Route</dt><dd>{{ $package['route_label'] }}</dd></div><div><dt>Vehicle</dt><dd>{{ $package['vehicle'] }}</dd></div>@if(!empty($package['duration']))<div><dt>Timing</dt><dd>{{ $package['duration'] }}</dd></div>@endif<div><dt>Price</dt><dd>{{ $package['price'] }}</dd></div></dl>
                            <a class="safari-button" href="https://wa.me/{{ $transferWhatsApp }}?text={{ urlencode('Hello JAYBRITT SAFARIS, I would like to ask about '.$package['title'].' ('.$package['route_label'].').') }}" target="_blank" rel="noopener noreferrer">Enquire about this transfer <span>↗</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="transfer-help"><div class="container transfer-help-inner"><div><span class="eyebrow">Travelling with a group or special plans?</span><h2>We can arrange a transfer around your itinerary.</h2></div><a class="safari-button safari-button-light" href="{{ route('contact') }}">Talk to our team <span>↗</span></a></div></section>
</main>
@endsection
