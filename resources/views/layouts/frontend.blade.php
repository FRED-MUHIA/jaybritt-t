@php
    $company = \App\Support\SiteContent::get('brand_name');
    $mainLogoValue = \App\Models\Setting::get('logo_main', \App\Models\Setting::get('logo'));
    $alternateLogoValue = \App\Models\Setting::get('logo_alt');
    $logoUrl = fn ($value) => $value ? (\Illuminate\Support\Str::startsWith($value, ['http://', 'https://', '/']) ? $value : asset('storage/'.$value)) : null;
    $mainLogo = $logoUrl($mainLogoValue);
    $alternateLogo = $logoUrl($alternateLogoValue);
    $footerLogo = $logoUrl(\App\Models\Setting::get('footer_logo'));
    $singleLogo = $mainLogo ?: $alternateLogo;
    $favicon = $logoUrl(\App\Models\Setting::get('favicon'));
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if($favicon)<link rel="icon" href="{{ $favicon }}">@endif
    <title>@yield('title', $company)</title>
    <meta name="description" content="@yield('meta_description', 'Thoughtfully designed private safaris and journeys across East Africa with JAYBRITT SAFARIS.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ request()->routeIs('home') ? 'home-page' : 'inner-page' }}">
<nav class="safari-nav {{ request()->routeIs('home') ? '' : 'is-scrolled' }}" aria-label="Main navigation">
    <div class="container safari-nav-top"><a class="safari-brand" href="{{ route('home') }}" aria-label="{{ $company }} home">@if($mainLogo && $alternateLogo)<img class="safari-brand-logo safari-brand-logo-main" src="{{ $mainLogo }}" alt="{{ $company }}"><img class="safari-brand-logo safari-brand-logo-alt" src="{{ $alternateLogo }}" alt="{{ $company }}">@elseif($singleLogo)<img class="safari-brand-logo safari-brand-logo-single" src="{{ $singleLogo }}" alt="{{ $company }}">@else<span class="safari-brand-symbol">J<span>.</span></span><span class="safari-brand-wordmark">{{ $company }}</span>@endif</a><div class="safari-nav-contact"><a class="safari-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('phone', '+254 700 000 000')) }}">{{ \App\Models\Setting::get('phone', '+254 700 000 000') }} <span>{{ \App\Support\SiteContent::get('header_advisor') }}</span></a><a href="{{ route('contact') }}">✉ &nbsp;Contact Us</a></div><button class="mobile-nav-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="safari-navigation-links" data-mobile-nav-toggle><span class="mobile-nav-icon" aria-hidden="true"><span></span><span></span><span></span></span></button></div>
    <div class="safari-nav-bottom"><div class="container safari-nav-links" id="safari-navigation-links">
        <button class="mega-trigger" type="button" aria-expanded="false" aria-controls="mega-journeys" data-mega-toggle="mega-journeys">{{ \App\Support\SiteContent::get('nav_journeys') }} <span class="mega-chevron" aria-hidden="true"></span></button>
        <button class="mega-trigger" type="button" aria-expanded="false" aria-controls="mega-destinations" data-mega-toggle="mega-destinations">{{ \App\Support\SiteContent::get('nav_destinations') }} <span class="mega-chevron" aria-hidden="true"></span></button>
        <button class="mega-trigger" type="button" aria-expanded="false" aria-controls="mega-inspiration" data-mega-toggle="mega-inspiration">{{ \App\Support\SiteContent::get('nav_journal') }} <span class="mega-chevron" aria-hidden="true"></span></button>
        <button class="mega-trigger" type="button" aria-expanded="false" aria-controls="mega-about" data-mega-toggle="mega-about">{{ \App\Support\SiteContent::get('nav_about') }} <span class="mega-chevron" aria-hidden="true"></span></button>
        <a class="nav-direct-link" href="{{ route('transfers.index') }}">Airport transfers</a>
        <div class="nav-actions"><a class="nav-expert" href="{{ route('quote') }}">{{ \App\Support\SiteContent::get('nav_cta') }}</a></div>
    </div></div>

    <section class="mega-menu" id="mega-journeys" aria-label="Safari journeys menu" hidden>
        <div class="mega-menu-inner"><div class="mega-categories"><span class="eyebrow">Find your journey</span><a href="{{ route('destinations.index') }}#packages">Classic safaris <span>↗</span></a><a href="{{ route('destinations.index') }}#packages">Private safaris <span>↗</span></a><a href="{{ route('destinations.index') }}#packages">Family safaris <span>↗</span></a><a href="{{ route('destinations.index') }}#packages">Bush &amp; beach <span>↗</span></a></div><div class="mega-links"><span class="eyebrow">Journeys to inspire you</span><a href="{{ route('safaris.show', 'maasai-mara-classic') }}"><span>The Maasai Mara, Slowly</span><small>4 days · Kenya</small></a><a href="{{ route('safaris.show', 'great-migration') }}"><span>The Great Migration</span><small>6 days · Kenya</small></a><a href="{{ route('safaris.show', 'kenya-family-safari') }}"><span>A Family Safari in Kenya</span><small>8 days · Kenya</small></a><a class="mega-all-link" href="{{ route('destinations.index') }}">View all safari packages&nbsp; ↗</a></div><a class="mega-feature" href="{{ route('safaris.show', 'maasai-mara-classic') }}"><img src="{{ \App\Support\SiteContent::get('nav_journeys_image') }}" alt="Safari vehicle on the Maasai Mara"><span class="eyebrow">A JAYBRITT favourite</span><strong>The Maasai Mara,<br>slowly.</strong><small>Discover this journey ↗</small></a><button class="mega-close" type="button" aria-label="Close menu">×</button></div>
    </section>

    <section class="mega-menu" id="mega-destinations" aria-label="Destinations menu" hidden>
        <div class="mega-menu-inner"><div class="mega-categories"><span class="eyebrow">Explore East Africa</span><a href="{{ route('destinations.index') }}#packages">Kenya <span>↗</span></a><a href="{{ route('destinations.index') }}#packages">Tanzania <span>↗</span></a><a href="{{ route('destinations.index') }}#packages">Indian Ocean <span>↗</span></a><a href="{{ route('destinations.index') }}#packages">Beyond the Mara <span>↗</span></a></div><div class="mega-links"><span class="eyebrow">Places to begin</span><a href="{{ route('safaris.show', 'maasai-mara-classic') }}"><span>Maasai Mara</span><small>Golden plains &amp; wildlife</small></a><a href="{{ route('safaris.show', 'amboseli-and-tsavo') }}"><span>Amboseli &amp; Tsavo</span><small>Elephants beneath Kilimanjaro</small></a><a href="{{ route('safaris.show', 'mara-and-diani') }}"><span>Diani Coast</span><small>From the bush to the ocean</small></a><a class="mega-all-link" href="{{ route('destinations.index') }}">Explore all destinations&nbsp; ↗</a></div><a class="mega-feature" href="{{ route('destinations.index') }}"><img src="{{ \App\Support\SiteContent::get('nav_destinations_image') }}" alt="Elephants in East Africa"><span class="eyebrow">Wide-open country</span><strong>Find your<br>wild place.</strong><small>Explore our destinations ↗</small></a><button class="mega-close" type="button" aria-label="Close menu">×</button></div>
    </section>

    <section class="mega-menu" id="mega-inspiration" aria-label="Inspiration and journal menu" hidden>
        <div class="mega-menu-inner"><div class="mega-categories"><span class="eyebrow">A little inspiration</span><a href="{{ route('blog.index') }}">Field notes <span>↗</span></a><a href="{{ route('blog.index') }}">Wildlife encounters <span>↗</span></a><a href="{{ route('blog.index') }}">People &amp; places <span>↗</span></a><a href="{{ route('blog.index') }}">Travel well <span>↗</span></a></div><div class="mega-links"><span class="eyebrow">Stories from out there</span><a href="{{ route('blog.index') }}"><span>The beautiful patience of a safari morning</span><small>Wild encounters</small></a><a href="{{ route('blog.index') }}"><span>A slower way to see the Mara</span><small>Places &amp; people</small></a><a href="{{ route('blog.index') }}"><span>Evenings made for being together</span><small>Camp life</small></a><a class="mega-all-link" href="{{ route('blog.index') }}">Read the journal&nbsp; ↗</a></div><a class="mega-feature" href="{{ route('blog.index') }}"><img src="{{ \App\Support\SiteContent::get('nav_journal_image') }}" alt="A lion resting in golden grass"><span class="eyebrow">From the field</span><strong>Stories from<br>out there.</strong><small>Read our field notes ↗</small></a><button class="mega-close" type="button" aria-label="Close menu">×</button></div>
    </section>

    <section class="mega-menu" id="mega-about" aria-label="About JAYBRITT menu" hidden>
        <div class="mega-menu-inner"><div class="mega-categories"><span class="eyebrow">The JAYBRITT way</span><a href="{{ route('about') }}#story">Our story <span>↗</span></a><a href="{{ route('about') }}#hosts">Our local hosts <span>↗</span></a><a href="{{ route('about') }}#care">Travel with care <span>↗</span></a><a href="{{ route('about') }}#team">Meet our team <span>↗</span></a></div><div class="mega-links"><span class="eyebrow">Good journeys start here</span><a href="{{ route('about') }}#story"><span>East Africa, experienced with care</span><small>Get to know JAYBRITT SAFARIS</small></a><a href="{{ route('about') }}#hosts"><span>Rooted in place</span><small>Local knowledge, shared generously</small></a><a href="{{ route('about') }}#care"><span>Travel with intention</span><small>Leave a little good behind</small></a><a class="mega-all-link" href="{{ route('about') }}">Our story&nbsp; ↗</a></div><a class="mega-feature" href="{{ route('about') }}#hosts"><img src="{{ \App\Support\SiteContent::get('nav_about_image') }}" alt="Giraffes in the African bush"><span class="eyebrow">Our Africa</span><strong>Thoughtful by<br>nature.</strong><small>Why travel with us ↗</small></a><button class="mega-close" type="button" aria-label="Close menu">×</button></div>
    </section>
</nav>

@yield('content')

<footer class="footer">
    <div class="container footer-grid">
        <div>
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $company }} home">@if($footerLogo || $mainLogo || $singleLogo)<img class="footer-brand-logo" src="{{ $footerLogo ?: ($mainLogo ?: $singleLogo) }}" alt="{{ $company }}">@else<span class="brand-mark">J.</span><span>{{ $company }}</span>@endif</a>
            <p class="lead">{{ \App\Support\SiteContent::get('footer_tagline') }}</p>
            @php
                $socialLinks = [
                    ['name' => 'TikTok', 'url' => \App\Support\SiteContent::get('social_tiktok_url'), 'icon' => 'tiktok'],
                    ['name' => 'Facebook', 'url' => \App\Support\SiteContent::get('social_facebook_url'), 'icon' => 'facebook'],
                    ['name' => 'WhatsApp', 'url' => 'https://wa.me/'.preg_replace('/\D+/', '', \App\Models\Setting::get('whatsapp', '254700000000')), 'icon' => 'whatsapp'],
                    ['name' => 'Instagram', 'url' => \App\Support\SiteContent::get('social_instagram_url'), 'icon' => 'instagram'],
                    ['name' => 'YouTube', 'url' => \App\Support\SiteContent::get('social_youtube_url'), 'icon' => 'youtube'],
                    ['name' => 'X', 'url' => \App\Support\SiteContent::get('social_x_url'), 'icon' => 'x'],
                ];
            @endphp
            @if(collect($socialLinks)->contains(fn ($social) => filled($social['url'])))
                <nav class="footer-social" aria-label="Social media">
                    @foreach($socialLinks as $social)
                        @if(filled($social['url']))
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow JAYBRITT SAFARIS on {{ $social['name'] }}">
                                @if($social['icon'] === 'instagram')
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle class="social-icon-dot" cx="18" cy="6" r="1"></circle></svg>
                                @elseif($social['icon'] === 'facebook')
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.4 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.2V13H10v8z"></path></svg>
                                @elseif($social['icon'] === 'whatsapp')
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 3.5A11.7 11.7 0 0 0 2 17.6L.8 23.2l5.7-1.5a11.7 11.7 0 0 0 14-18.2ZM12 21a9.5 9.5 0 0 1-4.8-1.3l-.4-.2-3.4.9.9-3.3-.2-.4A9.5 9.5 0 1 1 12 21Zm5.2-7.1c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.2l-.9 1.1c-.2.2-.3.2-.6.1a7.7 7.7 0 0 1-2.3-1.4 8.6 8.6 0 0 1-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5c.1-.2.1-.4 0-.6l-.9-2.1c-.2-.5-.5-.4-.7-.4H7.8c-.2 0-.6.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.1 3 .2.4.4.7a10.9 10.9 0 0 0 4.2 3.7c.6.3 1 .5 1.4.6.6.2 1.1.2 1.5.1.5-.1 1.7-.7 1.9-1.3.2-.6.2-1.1.2-1.3s-.2-.3-.5-.5Z"></path></svg>
                                @elseif($social['icon'] === 'youtube')
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.6 3.6 12 3.6 12 3.6s-7.6 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.8.5 9.4.5 9.4.5s7.6 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6z"></path></svg>
                                @elseif($social['icon'] === 'x')
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.9 2h3.1l-6.8 7.8L23.2 22h-6.3l-5-7.6L5.3 22H2.1l7.3-8.4L1.6 2H8l4.5 6.9L18.9 2zm-1.1 18h1.7L7.2 3.9H5.4z"></path></svg>
                                @else
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.8 3h-3.2v11.5a3.1 3.1 0 1 1-2.7-3.1V8.2a6.4 6.4 0 1 0 5.9 6.3V8.7a7.7 7.7 0 0 0 4.3 1.3V6.8a4.5 4.5 0 0 1-4.3-3.8z"></path></svg>
                                @endif
                                <span class="social-link-label">{{ $social['name'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>
            @endif
        </div>
        <div><strong>{{ \App\Support\SiteContent::get('footer_company_heading') }}</strong><p><a href="{{ route('about') }}">Our Story</a></p><p><a href="{{ route('destinations.index') }}">Destinations</a></p><p><a href="{{ route('blog.index') }}">Field Notes</a></p></div>
        <div><strong>{{ \App\Support\SiteContent::get('footer_explore_heading') }}</strong><p><a href="{{ route('destinations.index') }}#packages">Safari Packages</a></p><p><a href="{{ route('transfers.index') }}">Airport Transfers</a></p><p><a href="{{ route('home') }}#journeys">Experiences</a></p><p><a href="{{ route('quote') }}">Plan a Safari</a></p></div>
        <div><strong>{{ \App\Support\SiteContent::get('footer_contact_heading') }}</strong><p><a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::get('phone', '+254 700 000 000')) }}">{{ \App\Models\Setting::get('phone', '+254 700 000 000') }}</a></p><p><a href="mailto:{{ \App\Support\SiteContent::get('footer_email') }}">{{ \App\Support\SiteContent::get('footer_email') }}</a></p><p>{{ \App\Models\Setting::get('address', 'Nairobi, Kenya') }}</p></div>
    </div>
    <div class="container footer-bottom">© {{ date('Y') }} {{ $company }}. All rights reserved.<span>{{ \App\Support\SiteContent::get('footer_signoff') }}</span></div>
</footer>

@php($wa = preg_replace('/\D+/', '', \App\Models\Setting::get('whatsapp', '254700000000')))
<a class="whatsapp" href="https://wa.me/{{ $wa }}" aria-label="WhatsApp">WA</a>
</body>
</html>
