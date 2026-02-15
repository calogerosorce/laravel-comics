<div class="card col-12 col-md-4 col-lg-2 align-items-center mb-3">
    <img src="{{ $comic['thumb'] }}" alt="{{ $comic['title'] }}">

    <h5>{{ $comic['series'] }}</h5>
    <p>{{request()->is(trim('/shops', '/')) ? $comic['price'] : '' }}</p>
</div>