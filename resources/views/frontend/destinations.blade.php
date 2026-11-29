@extends('layouts.frontend')
@section('title', 'Safari Destinations & Packages | JAYBRITT SAFARIS')
@section('meta_description', 'Explore private safari packages across Kenya, from the Maasai Mara and Amboseli to the Indian Ocean coast.')
@section('content')
<main class="inner-content safari-destinations">
    <section class="page-hero destinations-hero">
        <img src="{{ \App\Support\SiteContent::get('destinations_image') }}" alt="Elephants crossing the African savannah">
        <div class="page-hero-shade"></div>
        <div class="container page-hero-copy"><span class="eyebrow">{{ \App\Support\SiteContent::get('destinations_eyebrow') }}</span><h1>{!! nl2br(e(\App\Support\SiteContent::get('destinations_title'))) !!}</h1><p>{{ \App\Support\SiteContent::get('destinations_body') }}</p></div>
    </section>
    <section class="destination-intro"><div class="container destination-intro-grid"><span class="section-index">A journey made personal</span><div><span class="eyebrow">Choose your own adventure</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('destinations_intro_title'))) !!}</h2></div><p>{{ \App\Support\SiteContent::get('destinations_intro_body') }}</p></div></section>
    <section class="package-list" id="packages"><div class="container"><div class="package-list-heading"><div><span class="section-index">Our safari packages</span><h2>Where would you like to begin?</h2></div><span class="package-note">Each journey can be tailored to you.</span></div>
        <div class="package-grid">
        @foreach($packages as $index => $package)
            <article class="package-card"><a class="package-photo" href="{{ route('safaris.show', $package['slug']) }}"><img src="{{ $package['image'] }}" alt="{{ $package['title'] }}"><span class="package-number">0{{ $index + 1 }}</span><span class="package-arrow">↗</span></a><div class="package-card-copy"><span class="eyebrow">{{ $package['tag'] }}</span><h3><a href="{{ route('safaris.show', $package['slug']) }}">{{ $package['title'] }}</a></h3><div class="package-meta"><span>{{ $package['region'] }}</span></div><p>{{ $package['excerpt'] }}</p><div class="package-facts"><div><span>Duration</span><strong>{{ $package['duration'] }}</strong></div><div><span>Group</span><strong>{{ $package['group'] }}</strong></div></div><div class="package-availability">{{ $package['availability'] }}</div><div class="package-price"><strong>{{ $package['price'] }}</strong><span>per person</span></div><a class="text-link" href="{{ route('safaris.show', $package['slug']) }}">View package details <span>↗</span></a></div></article>
        @endforeach
        </div>
    </div></section>
    <section class="destination-cta" style="--destination-cta-image: url('{{ \App\Support\SiteContent::get('destinations_cta_image') }}')"><div class="container destination-cta-inner"><span class="eyebrow">Something else in mind?</span><h2>Your Africa doesn’t<br>have to fit a template.</h2><p>Tell us what you’re dreaming of. We’ll help you shape the rest.</p><a class="safari-button safari-button-light" href="{{ route('quote') }}">Let’s plan together <span>↗</span></a></div></section>
</main>
@endsection
