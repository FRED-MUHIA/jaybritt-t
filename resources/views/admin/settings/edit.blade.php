@extends('layouts.admin')
@section('content')
<div class="section-head"><div><span class="eyebrow">JAYBRITT SAFARIS</span><h2>Safari contact details</h2><p class="lead">These details appear on the public website so guests can reach your safari team. Edit header and footer logos in <a href="{{ route('admin.content.edit') }}#content-group-header">Website Content → Header &amp; navigation</a>, and update the public email address under Website Content → Footer.</p></div></div>
<form class="panel" method="post" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
@if($errors->any())<div class="alert" role="alert">{{ $errors->first() }}</div>@endif
<div class="form-grid">
<div class="field"><label for="phone">Safari team phone</label><input id="phone" class="input" name="phone" value="{{ old('phone', $settings['phone']) }}"></div>
<div class="field"><label for="whatsapp">WhatsApp number (include country code)</label><input id="whatsapp" class="input" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp']) }}"></div>
<div class="field full"><label for="address">Safari office location</label><input id="address" class="input" name="address" value="{{ old('address', $settings['address']) }}"></div>
<button class="btn btn-primary full">Save safari contact details</button>
</div></form>
@endsection
