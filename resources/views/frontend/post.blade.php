@extends('layouts.frontend')
@section('title', ($post->meta_title ?: $post->title).' | JAYBRITT SAFARIS')
@section('meta_description', $post->meta_description ?: $post->excerpt)
@section('content')
<article class="section soft"><div class="container"><span class="eyebrow">Blog</span><h2>{{ $post->title }}</h2><p class="lead">{{ $post->excerpt }}</p>@if($post->image)<img class="thumb" style="margin-top:28px;border-radius:8px;aspect-ratio:16/8" src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}">@endif</div></article>
<section class="section"><div class="container"><div class="lead">{!! nl2br(e($post->content)) !!}</div></div></section>
@endsection
