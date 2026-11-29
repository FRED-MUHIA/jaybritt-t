@extends('layouts.frontend')
@section('title', 'JAYBRITT SAFARIS | Africa, beautifully discovered')
@section('meta_description', 'Private safaris, extraordinary wildlife and thoughtfully designed journeys across East Africa with JAYBRITT SAFARIS.')
@section('content')
<main class="safari-home">
    <section class="safari-hero" id="home" aria-label="Featured safari journeys" aria-roledescription="carousel">
        <div class="hero-slides">
            <article class="hero-slide is-active" aria-hidden="false" aria-label="1 of 3">
                <img src="{{ \App\Support\SiteContent::get('home_slide1_image') }}" alt="Safari vehicle beneath an African sunset">
                <div class="hero-scrim"></div>
                <div class="container hero-copy"><span class="hero-kicker">{{ \App\Support\SiteContent::get('home_slide1_kicker') }}</span><h1>{!! nl2br(e(\App\Support\SiteContent::get('home_slide1_title'))) !!}</h1><p>{{ \App\Support\SiteContent::get('home_slide1_body') }}</p><a class="safari-button safari-button-light" href="{{ route('quote') }}">{{ \App\Support\SiteContent::get('home_slide1_cta') }} <span>↗</span></a></div>
            </article>
            <article class="hero-slide" aria-hidden="true" aria-label="2 of 3">
                <img src="{{ \App\Support\SiteContent::get('home_slide2_image') }}" alt="Elephants crossing a vast East African landscape">
                <div class="hero-scrim"></div>
                <div class="container hero-copy"><span class="hero-kicker">{{ \App\Support\SiteContent::get('home_slide2_kicker') }}</span><h1>{!! nl2br(e(\App\Support\SiteContent::get('home_slide2_title'))) !!}</h1><p>{{ \App\Support\SiteContent::get('home_slide2_body') }}</p><a class="safari-button safari-button-light" href="{{ route('destinations.index') }}">{{ \App\Support\SiteContent::get('home_slide2_cta') }} <span>↗</span></a></div>
            </article>
            <article class="hero-slide" aria-hidden="true" aria-label="3 of 3">
                <img src="{{ \App\Support\SiteContent::get('home_slide3_image') }}" alt="Giraffes in the golden evening light of the savannah">
                <div class="hero-scrim"></div>
                <div class="container hero-copy"><span class="hero-kicker">{{ \App\Support\SiteContent::get('home_slide3_kicker') }}</span><h1>{!! nl2br(e(\App\Support\SiteContent::get('home_slide3_title'))) !!}</h1><p>{{ \App\Support\SiteContent::get('home_slide3_body') }}</p><a class="safari-button safari-button-light" href="{{ route('destinations.index') }}">{{ \App\Support\SiteContent::get('home_slide3_cta') }} <span>↗</span></a></div>
            </article>
        </div>
        <a class="hero-scroll" href="#journeys" aria-label="Scroll to discover"><span></span> Discover</a>
        <span class="hero-location">East Africa · Your way</span>
    </section>

    <section class="why-safari-feature" id="why-jaybritt">
        <div class="why-safari-image"><img src="{{ \App\Support\SiteContent::get('home_why_image') }}" alt="A safari host welcomes horseback riders to breakfast on the savannah"><span class="image-caption">A morning made for the Mara</span></div>
        <div class="why-safari-copy"><span class="section-index">A JAYBRITT difference</span><span class="why-safari-kicker"><span>✺</span> {{ \App\Support\SiteContent::get('home_why_kicker') }}</span><h2>{{ \App\Support\SiteContent::get('home_why_title') }}</h2><p>{{ \App\Support\SiteContent::get('home_why_body') }}</p><a class="safari-button" href="{{ route('about') }}">{{ \App\Support\SiteContent::get('home_why_cta') }} <span>↗</span></a></div>
    </section>

    <section class="intro-strip" id="journeys">
        <div class="container intro-inner">
            <span class="section-index">01 / The journey</span>
            <div><span class="eyebrow">{{ \App\Support\SiteContent::get('home_intro_kicker') }}</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('home_intro_title'))) !!}</h2></div>
            <p>{{ \App\Support\SiteContent::get('home_intro_body') }}</p>
        </div>
    </section>

    <section class="journey-slider-section" aria-label="Safari packages" aria-roledescription="carousel" data-journey-slider>
        <div class="journey-slider-window"><div class="journey-slider-track" role="list">
            @foreach($packages as $index => $package)
                <a class="journey-card" role="listitem" href="{{ route('safaris.show', $package['slug']) }}"><img src="{{ $package['image'] }}" alt="{{ $package['title'] }}"><span class="card-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><span class="journey-label"><small>{{ $package['region'] }} · {{ $package['duration'] }}</small><strong>{{ $package['title'] }}</strong><i>Discover this safari ↗</i></span></a>
            @endforeach
        </div></div>
        <div class="journey-slider-more"><a class="safari-button" href="{{ route('destinations.index') }}">View more safari packages <span>↗</span></a></div>
    </section>

    @php
        $fleet = [
            ['name' => 'Sedan', 'capacity' => '1–3 passengers', 'image' => \App\Support\SiteContent::get('fleet_sedan_image'), 'alt' => 'Comfortable sedan for a small group'],
            ['name' => 'Minivan', 'capacity' => '1–5 passengers', 'image' => \App\Support\SiteContent::get('fleet_minivan_image'), 'alt' => 'Spacious vehicle for a family or small group'],
            ['name' => 'Safari van', 'capacity' => '1–9 passengers', 'image' => \App\Support\SiteContent::get('fleet_van_image'), 'alt' => 'Safari vehicle ready for the road'],
            ['name' => 'Coaster bus', 'capacity' => '1–25 passengers', 'image' => \App\Support\SiteContent::get('fleet_bus_image'), 'alt' => 'Bus for larger groups and transfers'],
        ];
        $fleetWhatsapp = preg_replace('/\D+/', '', \App\Models\Setting::get('whatsapp', '254700000000'));
    @endphp
    <section class="fleet-section" id="fleet" aria-labelledby="fleet-title">
        <div class="container">
            <div class="fleet-heading">
                <div>
                    <span class="section-index">03 / Travel together</span>
                    <span class="eyebrow">Comfort from the first mile</span>
                    <h2 id="fleet-title">Our fleet</h2>
                </div>
                <p>Clean, well-maintained vehicles make every transfer comfortable. Choose from a sedan for a small group to a coaster bus for up to 25 passengers.</p>
            </div>
            <div class="fleet-grid">
                @foreach($fleet as $vehicle)
                    <article class="fleet-card">
                        <div class="fleet-card-image"><img src="{{ $vehicle['image'] }}" alt="{{ $vehicle['alt'] }}" loading="lazy"></div>
                        <div class="fleet-card-body">
                            <h3>{{ $vehicle['name'] }}</h3>
                            <p>{{ $vehicle['capacity'] }}</p>
                            <a class="safari-button" href="https://wa.me/{{ $fleetWhatsapp }}?text={{ urlencode('Hello, I would like to enquire about booking a '.$vehicle['name'].'.') }}" target="_blank" rel="noopener noreferrer" aria-label="Enquire about booking the {{ $vehicle['name'] }}">Enquire <span>↗</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="editorial-block reverse" id="about">
        <div class="editorial-image"><img src="{{ \App\Support\SiteContent::get('home_editorial_image') }}" alt="Giraffes and wildlife in an acacia-dotted landscape"><span class="image-caption">A quiet morning in the Mara</span></div>
        <div class="editorial-copy"><span class="section-index">02 / Our Africa</span><span class="eyebrow">{{ \App\Support\SiteContent::get('home_editorial_kicker') }}</span><h2>{{ \App\Support\SiteContent::get('home_editorial_title') }}</h2><p>{{ \App\Support\SiteContent::get('home_editorial_body') }}</p><a class="safari-button" href="{{ route('about') }}">Get to know us <span>↗</span></a><span class="editorial-mark">J<span>.</span></span></div>
    </section>

    @if($testimonials->isNotEmpty())
        <section class="testimonial-section" aria-labelledby="testimonial-title" data-testimonial-slider>
            <div class="container testimonial-inner">
                <span class="section-index">Kind words from our guests</span>
                <h2 id="testimonial-title">Stories worth sharing.</h2>
                <div class="testimonial-viewport">
                    <div class="testimonial-track">
                        @foreach($testimonials as $index => $testimonial)
                            <article class="testimonial-slide" role="group" aria-roledescription="slide" aria-label="{{ $index + 1 }} of {{ $testimonials->count() }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                                <div class="testimonial-rating" aria-label="Rated {{ $testimonial->rating }} out of 5">
                                    @for($star = 1; $star <= 5; $star++)<span class="{{ $star <= $testimonial->rating ? 'is-filled' : '' }}" aria-hidden="true">★</span>@endfor
                                </div>
                                <span class="testimonial-ornament" aria-hidden="true">“</span>
                                <blockquote>{{ $testimonial->quote }}</blockquote>
                                <div class="testimonial-author">
                                    @if($testimonial->image)
                                        @php($testimonialImage = \Illuminate\Support\Str::startsWith($testimonial->image, ['http://', 'https://', '/']) ? $testimonial->image : asset('storage/'.$testimonial->image))
                                        <img src="{{ $testimonialImage }}" alt="" loading="lazy">
                                    @else
                                        <span class="testimonial-initial" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($testimonial->client_name, 0, 1)) }}</span>
                                    @endif
                                    <span><strong>{{ $testimonial->client_name }}</strong><small>{{ collect([$testimonial->role, $testimonial->location])->filter()->implode(' · ') }}</small></span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                @if($testimonials->count() > 1)
                    <div class="testimonial-controls" aria-label="Testimonial controls">
                        <button class="testimonial-arrow" type="button" data-testimonial-prev aria-label="Previous testimonial">←</button>
                        <div class="testimonial-dots" aria-label="Choose a testimonial">
                            @foreach($testimonials as $index => $testimonial)
                                <button type="button" data-testimonial-dot="{{ $index }}" aria-label="Show testimonial {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                            @endforeach
                        </div>
                        <button class="testimonial-arrow" type="button" data-testimonial-next aria-label="Next testimonial">→</button>
                    </div>
                @endif
            </div>
        </section>
    @else
        <section class="quote-band"><span class="quote-ornament">“</span><blockquote>{!! nl2br(e(\App\Support\SiteContent::get('home_quote'))) !!}</blockquote><span class="quote-credit">{{ \App\Support\SiteContent::get('home_quote_credit') }}</span></section>
    @endif

    <section class="destination-feature" id="destinations">
        <img src="{{ \App\Support\SiteContent::get('home_destination_image') }}" alt="A herd of elephants beneath a wide African sky">
        <div class="destination-shade"></div><div class="destination-copy"><span class="eyebrow">{{ \App\Support\SiteContent::get('home_destination_kicker') }}</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('home_destination_title'))) !!}</h2><p>{{ \App\Support\SiteContent::get('home_destination_body') }}</p><a class="safari-button safari-button-light" href="{{ route('destinations.index') }}">Explore our destinations <span>↗</span></a></div><span class="destination-note">01 — Eastern Africa</span>
    </section>

    <section class="promise-section"><div class="container promise-inner"><span class="section-index">03 / In good hands</span><span class="eyebrow">{{ \App\Support\SiteContent::get('home_promise_intro') }}</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('home_promise_title'))) !!}</h2><div class="promise-grid"><article><span>01</span><h3>{{ \App\Support\SiteContent::get('home_promise_1_title') }}</h3><p>{{ \App\Support\SiteContent::get('home_promise_1_body') }}</p></article><article><span>02</span><h3>{{ \App\Support\SiteContent::get('home_promise_2_title') }}</h3><p>{{ \App\Support\SiteContent::get('home_promise_2_body') }}</p></article><article><span>03</span><h3>{{ \App\Support\SiteContent::get('home_promise_3_title') }}</h3><p>{{ \App\Support\SiteContent::get('home_promise_3_body') }}</p></article></div></div></section>

    @if($posts->isNotEmpty())
        <section class="journal-section" id="journal"><div class="container"><div class="journal-heading"><div><span class="section-index">04 / Field notes</span><span class="eyebrow">{{ \App\Support\SiteContent::get('home_journal_intro') }}</span><h2>{{ \App\Support\SiteContent::get('home_journal_title') }}</h2></div><a class="safari-button" href="{{ route('blog.index') }}">Read the journal <span>↗</span></a></div><div class="journal-grid">
            @foreach($posts as $post)
                <a class="journal-card" href="{{ route('blog.show', $post->slug) }}">
                    @if($post->image)@php($postImage = \Illuminate\Support\Str::startsWith($post->image, ['http://', 'https://', '/']) ? $post->image : asset('storage/'.$post->image))<img src="{{ $postImage }}" alt="{{ $post->title }}" loading="lazy">@endif
                    <span>Field note</span><h3>{{ $post->title }}</h3><i>Read the story ↗</i>
                </a>
            @endforeach
        </div></div></section>
    @endif

    <section class="closing-call"><img src="{{ \App\Support\SiteContent::get('home_slide3_image') }}" alt="A giraffe in warm evening light"><div class="closing-shade"></div><div class="closing-copy"><span class="eyebrow">{{ \App\Support\SiteContent::get('home_closing_intro') }}</span><h2>{!! nl2br(e(\App\Support\SiteContent::get('home_closing_title'))) !!}</h2><a class="safari-button safari-button-light" href="{{ route('quote') }}">Start planning <span>↗</span></a></div></section>
</main>
@endsection
