@php
$comics = config('comics');
@endphp

@extends('layouts.layouts')

@section('content')
<main>
    <div class="jumb">

        <div class="title">
            <h2>{{ request()->is(trim('/shops', '/')) ? 'SHOPS' : 'CURRENT SERIES' }}</h2>
        </div>
    </div>
    <div class="content p-5">
        <div class="container d-flex flex-wrap justify-content-center">
            @foreach ($comics as $comic)
            <x-card>
                @slot('comic', $comic)
            </x-card>
            @endforeach
        </div>
        <button class="btn px-5 m-1"><strong>LOAD MORE</strong></button>
    </div>
    <div class="content_azzurro">
        <a href=""><img src="{{ asset('img/buy-comics-digital-comics.png') }}" alt="" /> DIGITAL COMICS</a>
        <a href=""><img src="{{ asset('img/buy-comics-merchandise.png') }}" alt="" /> DC MERCHANDAISE</a>
        <a href=""><img src="{{ asset('img/buy-comics-subscriptions.png') }}" alt="" /> SUBSCRIPTIONS</a>
        <a href=""><img class="locator" src="{{ asset('img/buy-comics-shop-locator.png') }}" alt="" /> COMIC SHOP LOCATOR</a>
        <a href=""><img src="{{ asset('img/buy-dc-power-visa.svg') }}" alt="" /> DC POWER VISA</a>
    </div>

</main>
@endsection