@extends('layouts.frontend')
@php($title = $item->title ?? $item->name)
@section('title', ($item->meta_title ?: $title).' | JAYBRITT SAFARIS')
@section('meta_description', $item->meta_description ?: ($item->excerpt ?? 'Smart automation in Kenya'))
@section('content')
<section class="section soft"><div class="container split"><div><span class="eyebrow">{{ ucfirst($type) }}</span><h2>{{ $title }}</h2><p class="lead">{{ $item->excerpt }}</p><a class="btn btn-primary" href="{{ route('quote') }}">Request Quote</a></div>@if($item->image)<img class="thumb" style="border-radius:8px;aspect-ratio:5/4" src="{{ asset('storage/'.$item->image) }}" alt="{{ $title }}">@endif</div></section>
<section class="section"><div class="container"><div class="lead">{!! nl2br(e($item->description ?? 'Our team can design, install and support this automation solution for your property.')) !!}</div></div></section>
@endsection
