@php
$menu = config('menu');
@endphp

<header>
    <img width="80" src="{{ asset('img/dc-logo.png') }}" alt="DC Logo" />
    <nav class="nav justify-content-center">
        @foreach ($menu as $item)
        <a class="nav-link {{ request()->is(trim($item['link'], '/')) || request()->is(trim($item['link'], '/').'/*') ? 'current' : '' }}" href="{{ $item['link'] }}">
            <strong>{{ $item['text'] }}</strong>
        </a>
        @endforeach
    </nav>
</header>