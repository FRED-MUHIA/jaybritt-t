<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin | JAYBRITT SAFARIS</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="brand"><span class="brand-mark">J.</span><span>JAYBRITT Admin</span></div>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}">Safari dashboard</a>
            <a href="{{ route('admin.content.edit') }}">Website content</a>
            <a href="{{ route('admin.content.edit') }}#packages-editor">Safari packages</a>
            <a href="{{ route('admin.testimonials.index') }}">Guest stories</a>
            <a href="{{ route('admin.blog-posts.index') }}">Field notes</a>
            <a href="{{ route('admin.quotes.index') }}">Safari enquiries</a>
            <a href="{{ route('admin.messages.index') }}">Guest messages</a>
            <a href="{{ route('admin.settings.edit') }}">Safari contact details</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-light" style="margin-top:18px;width:100%">Logout</button></form>
        </nav>
    </aside>
    <main class="admin-main">
        @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
