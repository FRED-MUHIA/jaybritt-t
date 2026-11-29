@extends('layouts.frontend')
@section('title', 'Safari Stories | JAYBRITT SAFARIS')
@section('content')
<section class="section soft"><div class="container"><span class="eyebrow">Safari stories</span><h2>{{ \App\Support\SiteContent::get('projects_title') }}</h2><p class="lead">{{ \App\Support\SiteContent::get('projects_body') }}</p></div></section>
<section class="section"><div class="container"><div class="grid grid-3">@include('frontend.partials.cards', ['items' => $projects, 'route' => 'projects.show'])</div>{{ $projects->links() }}</div></section>
@endsection
