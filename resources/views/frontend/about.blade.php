@extends('layouts.frontend')
@section('title', 'The JAYBRITT Way | JAYBRITT SAFARIS')
@section('meta_description', 'Meet the people and values behind JAYBRITT SAFARIS. Locally rooted, thoughtfully planned journeys through East Africa.')
@section('content')
<main class="inner-content jaybritt-way">
    <section class="way-hero">
        <img src="{{ \App\Support\SiteContent::get('about_hero_image') }}" alt="Elephants moving across the East African savannah">
        <div class="way-hero-shade"></div>
        <div class="container way-hero-copy"><span class="eyebrow">A little about us</span><h1>{!! nl2br(e(\App\Support\SiteContent::get('about_hero_title'))) !!}</h1><p>{{ \App\Support\SiteContent::get('about_hero_body') }}</p><a class="safari-button safari-button-light" href="#story">Get to know us <span>↓</span></a></div>
        <span class="way-hero-note">East Africa, close to the heart</span>
    </section>

    <nav class="way-subnav" aria-label="The JAYBRITT Way sections"><a href="#story">Our story</a><a href="#hosts">Our local hosts</a><a href="#care">Travel with care</a><a href="#team">Meet our team</a></nav>

    <section class="way-story" id="story"><div class="way-story-image"><img src="{{ \App\Support\SiteContent::get('about_story_image') }}" alt="A safari host and guests share a morning on the savannah"><span>A warm welcome, wherever the trail leads.</span></div><div class="way-story-copy"><span class="section-index">01 / Our story</span><span class="eyebrow">Born of a love for this place</span><h2>{{ \App\Support\SiteContent::get('about_story_title') }}</h2>@foreach(preg_split('/\n\s*\n/', \App\Support\SiteContent::get('about_story_body')) as $paragraph)<p>{{ $paragraph }}</p>@endforeach<a class="text-link" href="{{ route('destinations.index') }}">Explore our destinations <span>↗</span></a></div></section>

    <section class="way-hosts" id="hosts"><div class="container way-hosts-grid"><div class="way-hosts-copy"><span class="section-index">02 / Our local hosts</span><span class="eyebrow">Good company makes a journey</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('about_hosts_title'))) !!}</h2>@foreach(preg_split('/\n\s*\n/', \App\Support\SiteContent::get('about_hosts_body')) as $paragraph)<p>{{ $paragraph }}</p>@endforeach<a class="safari-button" href="{{ route('destinations.index') }}">Meet East Africa <span>↗</span></a></div><div class="way-hosts-image"><img src="{{ \App\Support\SiteContent::get('about_hosts_image') }}" alt="Giraffes beneath the acacia trees of East Africa"><span class="way-image-stamp">Locally<br>rooted</span></div></div></section>

    <section class="way-care" id="care"><div class="container"><div class="way-care-heading"><span class="section-index">03 / Travel with care</span><span class="eyebrow">Leave a little good behind</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('about_care_title'))) !!}</h2><p>{{ \App\Support\SiteContent::get('about_care_body') }}</p></div><div class="way-care-grid"><article><span class="way-care-icon">01</span><h3>{{ \App\Support\SiteContent::get('about_care_local_title') }}</h3><p>{{ \App\Support\SiteContent::get('about_care_local_body') }}</p></article><article><span class="way-care-icon">02</span><h3>{{ \App\Support\SiteContent::get('about_care_wild_title') }}</h3><p>{{ \App\Support\SiteContent::get('about_care_wild_body') }}</p></article><article><span class="way-care-icon">03</span><h3>{{ \App\Support\SiteContent::get('about_care_thoughtful_title') }}</h3><p>{{ \App\Support\SiteContent::get('about_care_thoughtful_body') }}</p></article></div></div></section>

    <section class="way-team" id="team"><img src="{{ \App\Support\SiteContent::get('about_team_image') }}" alt="A safari host welcoming guests to the open plains"><div class="way-team-shade"></div><div class="container way-team-copy"><span class="section-index">04 / Meet our team</span><span class="eyebrow">Here, whenever you need us</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('about_team_title'))) !!}</h2><p>{{ \App\Support\SiteContent::get('about_team_body') }}</p><a class="safari-button safari-button-light" href="{{ route('contact') }}">Say hello <span>↗</span></a></div></section>

    <section class="way-next"><span class="eyebrow">Ready when you are</span><h2>Let’s find your<br>way into the wild.</h2><a class="safari-button" href="{{ route('destinations.index') }}">Explore safari packages <span>↗</span></a></section>
</main>
@endsection
