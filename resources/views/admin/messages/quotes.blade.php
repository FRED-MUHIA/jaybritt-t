@extends('layouts.admin')
@section('content')
<div class="section-head"><div><span class="eyebrow">Guest inbox</span><h2>Safari enquiries</h2><p class="lead">Enquiries sent from the website’s safari planning form.</p></div></div>
<table class="table"><thead><tr><th>Guest</th><th>Journey details</th><th>Message</th><th></th></tr></thead><tbody>
@forelse($quotes as $quote)<tr><td><strong>{{ $quote->name }}</strong><br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $quote->phone) }}">{{ $quote->phone }}</a>@if($quote->email)<br><a href="mailto:{{ $quote->email }}">{{ $quote->email }}</a>@endif</td><td>{{ $quote->location ?: 'Destination not specified' }}<br>{{ $quote->property_type ?: 'Travellers not specified' }}<br>{{ $quote->service_needed ?: 'Safari package not specified' }}<br>{{ $quote->budget_range ? 'Budget: '.$quote->budget_range : '' }}</td><td>{{ $quote->message ?: 'No additional message.' }}</td><td><form method="post" action="{{ route('admin.quotes.destroy', $quote) }}">@csrf @method('DELETE')<button class="btn btn-light" onclick="return confirm('Remove this enquiry?')">Delete</button></form></td></tr>
@empty<tr><td colspan="4">Safari enquiries from the planning form will appear here.</td></tr>@endforelse
</tbody></table>{{ $quotes->links() }}
@endsection
