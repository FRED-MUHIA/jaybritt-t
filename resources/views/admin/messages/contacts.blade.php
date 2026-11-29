@extends('layouts.admin')
@section('content')
<div class="section-head"><div><span class="eyebrow">Guest inbox</span><h2>Guest messages</h2><p class="lead">Messages sent from the website’s contact page.</p></div></div>
<table class="table"><thead><tr><th>Guest</th><th>Message</th><th></th></tr></thead><tbody>
@forelse($messages as $message)<tr><td><strong>{{ $message->name }}</strong>@if($message->phone)<br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">{{ $message->phone }}</a>@endif @if($message->email)<br><a href="mailto:{{ $message->email }}">{{ $message->email }}</a>@endif</td><td>{{ $message->message }}</td><td><form method="post" action="{{ route('admin.messages.destroy', $message) }}">@csrf @method('DELETE')<button class="btn btn-light" onclick="return confirm('Remove this message?')">Delete</button></form></td></tr>
@empty<tr><td colspan="3">Messages from the website contact page will appear here.</td></tr>@endforelse
</tbody></table>{{ $messages->links() }}
@endsection
