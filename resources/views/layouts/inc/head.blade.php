<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="format-detection" content="telephone=no">
<meta id="token" content="{{ csrf_token() }}" locale="{{ App::getLocale() }}" login-err="@lang('a.data_incorrect')" currency="{{ strtoupper($currency_current) }}" tthanks="@lang('a.tthanks')" terror="@lang('a.terror')" review-invalid="@lang('a.review_invalid')">
<link rel="icon" href="/images/favicon.png" type="image/png">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,400i,500,500i,700,700i">
<link rel="stylesheet" href="/vendor/bootstrap-4.2.1/css/bootstrap.min.css">
<link rel="stylesheet" href="/vendor/owl-carousel-2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="/css/style.css">
<link rel="stylesheet" href="/vendor/fontawesome-5.6.1/css/all.min.css">
<link rel="stylesheet" href="/vendor/desoslide/animate.min.css">
<link rel="stylesheet" href="/fonts/stroyka/stroyka.css">
<script src="/vendor/jquery-3.3.1/jquery.min.js"></script>
<script src="/vendor/bootstrap-4.2.1/js/bootstrap.bundle.min.js"></script>
<script src="/vendor/owl-carousel-2.3.4/owl.carousel.min.js"></script>
<script src="/vendor/nouislider-12.1.0/nouislider.min.js"></script>
<script src="/js/number.js"></script>
<script src="/js/main.js"></script>
<script src="/vendor/svg4everybody-2.1.9/svg4everybody.min.js"></script>
<script>svg4everybody();</script>
<!-- Hreflang -->
@if(isset($hreflang) && count($hreflang) > 0)
    @foreach($hreflang as $item)
        <link rel="alternate" hreflang="{{ $item['lang'] }}" href="{{ $item['url'] }}">
    @endforeach

    <!-- x-default (основная версия ua) -->
    <link rel="alternate" hreflang="x-default" href="{{ $hreflang[1]['url'] }}">
@endif

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PSV2NR3');</script>
<!-- End Google Tag Manager -->


