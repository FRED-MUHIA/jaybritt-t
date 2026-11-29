@extends('layouts.frontend')
@section('title', 'Safari Experiences | JAYBRITT SAFARIS')
@section('content')
<section class="section soft"><div class="container"><span class="eyebrow">Experiences</span><h2>{{ \App\Support\SiteContent::get('services_title') }}</h2><p class="lead">{{ \App\Support\SiteContent::get('services_body') }}</p></div></section>
<section class="section"><div class="container"><div class="grid grid-3">@include('frontend.partials.cards', ['items' => $services, 'route' => 'services.show'])</div>{{ $services->links() }}</div></section>
@endsection
