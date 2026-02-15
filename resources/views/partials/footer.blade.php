@php
$list_one = config('list_one');
$list_two = config('list_two');
@endphp

<footer>
    <div class="all">
        <div class="up">
            <div></div>
            <div class="">
                @foreach ($list_one as $list)
                <ul>
                    <h3>{{ $list['title'] }}</h3>
                    @foreach ($list['links'] as $link)
                    <a href="">
                        <li>{{ $link['text'] }}</li>
                    </a>
                    @endforeach
                </ul>
                @endforeach
            </div>
            @foreach ($list_two as $list)
            <ul>
                <h3>{{ $list['title'] }}</h3>
                @foreach ($list['links'] as $link)
                <a href="">
                    <li>{{ $link['text'] }}</li>
                </a>
                @endforeach
            </ul>
            @endforeach
        </div>
        <div>
            <img width="480" src="{{ asset('img/dc-logo-bg.png') }}" alt="" />
        </div>
    </div>
    </div>
    <div class="low">
        <button>SING-UP NOW!</button>
        <div class="social">
            <a href="" class="follow"><strong>FOLLOW US</strong></a>
            <a href=""><img src="{{ asset('img/footer-facebook.png') }}" alt="" /></a>
            <a href=""><img src="{{ asset('img/footer-twitter.png') }}" alt="" /></a>
            <a href=""><img src="{{ asset('img/footer-youtube.png') }}" alt="" /></a>
            <a href=""><img src="{{ asset('img/footer-pinterest.png') }}" alt="" /></a>
            <a href=""><img src="{{ asset('img/footer-periscope.png') }}" alt="" /></a>
        </div>
    </div>
</footer>