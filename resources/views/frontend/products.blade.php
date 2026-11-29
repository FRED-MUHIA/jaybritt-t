@extends('layouts.frontend')
@section('title', 'Safari Experiences | JAYBRITT SAFARIS')
@section('content')
<section class="section soft"><div class="container"><span class="eyebrow">Safari collections</span><h2>{{ \App\Support\SiteContent::get('products_title') }}</h2><p class="lead">{{ \App\Support\SiteContent::get('products_body') }}</p><form style="margin-top:22px" method="get"><input class="input" name="q" value="{{ request('q') }}" placeholder="Search collections"></form></div></section>
<section class="section"><div class="container"><div class="grid grid-4">@include('frontend.partials.cards', ['items' => $products, 'route' => 'products.show'])</div>{{ $products->links() }}</div></section>
@endsection
