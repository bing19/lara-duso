@extends('layouts.catalog')

@section('title') @lang('a.promo') - @endsection

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    @php Carbon\Carbon::setLocale((App::getLocale() == 'ua' ? 'uk' : App::getLocale())); @endphp
    @component('components.breadcrumbs', ['lnk' => __('a.promo'), 'by' => 'post']) @endcomponent
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 mb-1">
                <div id="{{ (count($sales) > 1 ? 'pr-sliding' : '') }}" class="mb-3" style="width: 100%">
                    @foreach($sales as $sale)
                        <a href="/{{App::getLocale()}}/promo/{{$sale['link']}}">
                            <img title="{{$sale['title']}} | {{ env('APP_NAME') }} - @lang('a.tagline')" alt="{{$sale['title']}} | {{ env('APP_NAME') }} - @lang('a.tagline')" data-image="{{$sale['pic']}}" src="{{$sale['pic']}}" style="width: 100%">
                        </a>
                    @endforeach
                </div>
                <div class="promo-prods pr-lg-4">
                    @foreach($sales as $sale)
                        <div class="block block-products-carousel" data-layout="grid-promo">
                            <div class="container p-0">
                                <div class="block-header">
                                    <h3 class="block-header__title">{{ $sale['title'] }} @lang('a.till') {{ $sale['active_till'] }}</h3>
                                    <div class="block-header__divider"></div>
                                </div>
                                <div class="block-products-carousel__slider">
                                    <div class="block-products-carousel__preloader"></div>
                                    <div class="owl-carousel">
                                        @foreach($sale['prods'] as $key => $prod)
                                        <div class="block-products-carousel__column">
                                            <div class="block-products-carousel__cell">
                                                @component('components.product', 
                                                    [
                                                        'title' => $prod->title,
                                                        'link' => $prod->link,
                                                        'pic' => $prod->avatar_cube,
                                                        'additional' => $prod,
                                                        'currency_current' => $currency_current
                                                    ]
                                                )
                                                @endcomponent
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-12 col-lg-4 d-none d-lg-block">
                <div class="block block-sidebar--position--end">

                    <div class="block-sidebar__item">
                        <div class="widget-aboutus widget">
                            <h4 class="widget__title">@lang('a.social_media') {{ env('APP_NAME') }}</h4>
                            <div class="widget-aboutus__text">
                                @lang('a.subscribe_text')! @lang('a.follow_us')
                            </div>
                            <div class="widget-aboutus__socials">
                                <ul>
                                    @foreach($footer_social as $contact)
                                        <li class="footer-newsletter__social-link footer-newsletter__social-link--{{$contact->icon}}">
                                            <a href="{{$contact->link}}" target="_blank">
                                                @if($contact->icon =="facebook")
                                                    <i class="fab fa-facebook-f"></i>
                                                @else
                                                    <i class="fab fa-{{$contact->icon}}"></i>
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="block-sidebar__item">
                        <div class="widget pl-4">
                            <ul class="mobile-links mobile-links--level--1 mb-2 pl-2" style="background: transparent;">
                            @foreach($categories as $key => $category)
                                <li class="mobile-links__item" data-collapse-item data-category-id="{{ $category->id }}" data-category-link="/{{App::getLocale()}}/products/{{$category->link}}">

                                    <div class="mobile-links__item-title">
                                        <a href="/{{App::getLocale()}}/products/{{$category->link}}" class="mobile-links__item-link pl-0">
                                            <img class="svg" src="{{$category->avatar_icon}}" height="18">
                                            <span class="pl-2">{{$category->name}}</span>
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @include('components.carousel')
@endsection
@section('scripts')
    <script src='/js/unitegallery.min.js'></script>
    <script src='/js/ug-theme-slider.js'></script>

    <script type="text/javascript">
        jQuery("#pr-sliding").unitegallery({
            slider_control_zoom:false,
            gallery_theme: "slider",
            gallery_autoplay:false
        });
    </script>
@endsection