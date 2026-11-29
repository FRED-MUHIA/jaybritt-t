@extends('layouts.frontend')
@section('title', 'Field Notes | JAYBRITT SAFARIS')
@section('content')
<section class="section soft"><div class="container"><span class="eyebrow">Field notes</span><h2>{{ \App\Support\SiteContent::get('journal_title') }}</h2><p class="lead">{{ \App\Support\SiteContent::get('journal_body') }}</p><form style="margin-top:22px" method="get"><input class="input" name="q" value="{{ request('q') }}" placeholder="Search stories"></form></div></section>
<section class="section"><div class="container"><div class="grid grid-3">@include('frontend.partials.cards', ['items' => $posts, 'route' => 'blog.show'])</div>{{ $posts->links() }}</div></section>
@endsection
