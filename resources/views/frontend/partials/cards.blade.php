@foreach($items as $item)
    @php($title = $item->title ?? $item->name ?? $item->client_name)
    <article class="card">
        @if(!empty($item->image))
            <img class="thumb" src="{{ asset('storage/'.$item->image) }}" alt="{{ $title }}">
        @endif
        <div class="card-body">
            <h3>{{ $title }}</h3>
            <p>{{ $item->excerpt ?? $item->quote ?? Str::limit(strip_tags($item->description ?? ''), 120) }}</p>
            @isset($route)
                <a class="btn btn-light" href="{{ route($route, $item) }}">View details</a>
            @endisset
        </div>
    </article>
@endforeach
