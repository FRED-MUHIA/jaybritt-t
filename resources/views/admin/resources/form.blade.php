@extends('layouts.admin')
@section('content')
@php($editing = $item->exists)
@php($fieldLabels = $resource === 'testimonials' ? ['client_name' => 'Guest name', 'role' => 'Trip or guest detail', 'location' => 'Guest location', 'rating' => 'Guest rating (1–5)', 'quote' => 'Guest story'] : ['title' => 'Field note title', 'published_at' => 'Publish date', 'excerpt' => 'Introduction', 'content' => 'Story'])
<div class="section-head"><div><span class="eyebrow">{{ $editing ? 'Edit' : 'Create' }}</span><h2>{{ $title }}</h2></div></div>
<form class="panel" method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.'.$resource.'.update', $item) : route('admin.'.$resource.'.store') }}">@csrf @if($editing)@method('PUT')@endif
@if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
@if($resource === 'testimonials')<p class="admin-form-note">Guest stories marked to show on the website appear in the homepage testimonial slider.</p>@else<p class="admin-form-note">Published field notes appear in the website journal.</p>@endif
<div class="form-grid">@foreach($fields as $name=>$type)<div class="field {{ in_array($type, ['textarea']) ? 'full' : '' }}"><label>{{ $fieldLabels[$name] ?? Str::headline($name) }}</label>@if($type === 'textarea')<textarea class="input" name="{{ $name }}">{{ old($name, $item->{$name}) }}</textarea>@else<input class="input" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $type === 'datetime-local' && $item->{$name} ? $item->{$name}->format('Y-m-d\TH:i') : $item->{$name}) }}">@endif</div>@endforeach
<div class="field"><label>{{ $resource === 'testimonials' ? 'Guest photo (optional)' : 'Field note cover image (optional)' }}</label><input class="input" type="file" name="image">@if($editing && $item->image)<small>A photo is already saved. Leave this empty to keep it.</small>@endif</div>
<label class="field"><span>{{ !empty($publish) ? 'Published on journal' : 'Show on website' }}</span><input type="checkbox" name="{{ !empty($publish) ? 'is_published' : 'is_active' }}" value="1" {{ old(!empty($publish) ? 'is_published' : 'is_active', !empty($publish) ? ($item->is_published ?? true) : ($item->is_active ?? true)) ? 'checked' : '' }}></label>
<button class="btn btn-primary full">Save {{ $title }}</button></div></form>
@endsection
