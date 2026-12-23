@extends('layouts.consulting')

@section('title') | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content=""/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">

    <link rel="stylesheet" href="/embed/consulting/font-awesome.css">
    <link rel="stylesheet" href="/embed/consulting/jquery.mCustomScrollbar.min.css">
    <link rel="stylesheet" href="/embed/consulting/lightbox.css">
    <link rel="stylesheet" href="/embed/consulting/menu.css">
    <link rel="stylesheet" href="/embed/consulting/icons.css">
    <link rel="stylesheet" href="/embed/consulting/footer.css">
    <link rel="stylesheet" href="/embed/consulting/main.css">
    <link rel="stylesheet" href="/embed/consulting/fonts.css">
    <link rel="stylesheet" href="/embed/consulting/konsalding.css">
    <link rel="stylesheet" href="/embed/consulting/media-konsalding.css">

    <style type="text/css">
        body, html, .site{
            max-width: 100%;
            overflow-x: hidden;
            background: white;
        }
        .site__body{
            background: white !important;
        }

        section.help{
            background-image: url(https://oldsite.duso.ua/assets/images/bgs/11.png);
            margin-top:-1px
        }

        @media(max-width: 560px){
            .business-top-text{
                font-size: 21px
            }
            .business-top-img{
                width: 270px
            }
        }
        @media(max-width: 992px){
            section.help{
                background-image: url(https://oldsite.duso.ua/assets/images/bgs/15.png);
                margin-top:-1px
            }
        }
        body > div.site > div:nth-child(5){
            display: none;
        }
    </style>

    <!-- Facebook Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    { if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window,document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1002455559911841'); 
        fbq('track', 'PageView');
    </script>
    <noscript>
       <img height="1" width="1" 
       src="https://www.facebook.com/tr?id=1002455559911841&ev=PageView
       &noscript=1"/>
    </noscript>
    <!-- End Facebook Pixel Code -->
@endsection

@section('content')
    @include('consulting.components.business')
    @include('consulting.components.question')
    @include('consulting.components.help')
    @include('consulting.components.hr')
    @include('consulting.components.calc')
    @include('consulting.components.portfolio')
    @include('consulting.components.packs')
    @include('consulting.components.keys')
@endsection

@section('scripts')
<script src="/embed/consulting/jquery.min.js"></script>
<script src="/embed/consulting/jquery.mCustomScrollbar.min.js"></script>
<script src="/embed/consulting/main.js"></script>
<script src="/embed/consulting/menu.js"></script>
<script src="/embed/consulting/lightbox.js"></script>
<script src="/embed/consulting/maskedinput.js"></script>
<script src="/embed/consulting/device.min.js"></script>
@endsection