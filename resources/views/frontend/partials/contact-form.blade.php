<form class="panel" method="post" action="{{ route('contact.store') }}">
    @csrf
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <div class="form-grid">
        <div class="field"><label>Name</label><input class="input" name="name" value="{{ old('name') }}" required></div>
        <div class="field"><label>Email</label><input class="input" type="email" name="email" value="{{ old('email') }}"></div>
        <div class="field full"><label>Phone</label><input class="input" name="phone" value="{{ old('phone') }}"></div>
        <div class="field full"><label>Message</label><textarea class="input" name="message" required>{{ old('message') }}</textarea></div>
        <button class="btn btn-primary full">Send Message</button>
    </div>
</form>
