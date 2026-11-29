@extends('layouts.frontend')
@section('title', 'Safari Journeys | JAYBRITT SAFARIS')
@section('content')
<section class="section soft"><div class="container"><span class="eyebrow">Journey ideas</span><h2>{{ \App\Support\SiteContent::get('solutions_title') }}</h2><p class="lead">{{ \App\Support\SiteContent::get('solutions_body') }}</p></div></section>
<section class="section"><div class="container"><div class="grid grid-3">@include('frontend.partials.cards', ['items' => $solutions, 'route' => 'solutions.show'])</div>{{ $solutions->links() }}</div></section>
@endsection
