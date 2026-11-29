@extends('layouts.frontend')
@section('title', 'Plan Your Safari | JAYBRITT SAFARIS')
@section('content')
<main class="inner-content"><section class="section soft"><div class="container"><span class="eyebrow">Let’s plan together</span><h2>{{ \App\Support\SiteContent::get('quote_title') }}</h2><p class="lead">{{ \App\Support\SiteContent::get('quote_body') }}</p></div></section>
<section class="section"><div class="container"><form class="panel" method="post" action="{{ route('quote.store') }}">@csrf @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
<div class="form-grid">
@foreach(['name'=>'Your name','phone'=>'Phone number','email'=>'Email address','location'=>'Where would you like to go?','property_type'=>'Who is travelling?','service_needed'=>'Safari package','budget_range'=>'Approximate budget (optional)'] as $name=>$label)<div class="field"><label>{{ $label }}</label><input class="input" name="{{ $name }}" value="{{ old($name, $name === 'service_needed' ? request('package') : '') }}" {{ in_array($name, ['name','phone']) ? 'required' : '' }}></div>@endforeach
<div class="field full"><label>Anything else we should know?</label><textarea class="input" name="message">{{ old('message') }}</textarea></div><button class="btn btn-primary full">Send a safari enquiry</button></div></form></div></section></main>
@endsection
