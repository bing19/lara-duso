@extends('layouts.catalog')

@section('page_title') @lang('a.main_meta_title') @endsection

@section('meta')
    <meta name="description" content="{{ __('a.main_meta_description') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content="{{ __('a.main_meta_title') }}">
    <meta property="og:description" content="{{ __('a.main_meta_description') }}">
    <meta property="og:url" content="{{ env('APP_URL') }}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
    @php
        $organizationSiteUrl = rtrim(env('APP_URL', 'https://duso.ua'), '/');
        $organizationJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => $organizationSiteUrl . '/#organization',
            'name' => 'DUSO',
            'alternateName' => ['ДЮСО', 'DUSO Ukraine'],
            'url' => $organizationSiteUrl . '/ua',
            'logo' => $organizationSiteUrl . '/images/logo-black.png',
            'foundingDate' => '2006-08-16',
            'description' => 'DUSO — офіційний дистриб’ютор в Україні професійного косметологічного, SPA, лазерного, салонного та трихологічного обладнання: Quanta System, ENDYMED, icoone, Lighthera PRO, Gharieni, Takara Belmont, Gamma&Bross, Tricopat.',
            'email' => '1@duso.ua',
            'telephone' => '+380445067777',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'вул. Садово-Ботанічна, 64',
                'addressLocality' => 'Київ',
                'postalCode' => '01014',
                'addressCountry' => 'UA'
            ],
            'areaServed' => 'UA',
            'sameAs' => [
                'https://www.facebook.com/duso.ua',
                'https://www.instagram.com/duso.ua/',
                'https://www.youtube.com/channel/UCkPfW-M9goPMARHQcCg9Zaw',
                'https://www.tiktok.com/@duso.ua',
                'https://t.me/duso_company'
            ]
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($organizationJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
@endsection

@section('content')
    @include('layouts.inc.slideshow')

    <div class="container">
        <h1 class="text-center mb-4" style="font-size: 24px;">@lang('a.main_home_heading')</h1>
    </div>

    @include('layouts.inc.brands')
    
    <div class="container mainpage-banners">
        <div class="shop-layout shop-layout--sidebar--start">
            <div class="shop-layout__sidebar side-banner">
                @foreach($ads as $ad)
                	<a href="{{$ad[array_search('260x710px', array_column($ad, 'size'))]['link']}}" target="_blank">
                    	<img src="{{$ad[array_search('260x710px', array_column($ad, 'size'))]['pic']}}" style="width: 100%" title="{{$ad[array_search('260x710px', array_column($ad, 'size'))]['title']}}">
                    </a>
                @endforeach
                <ul class="mobile-links mobile-links--level--1 mt-3 mb-2 ad-categories">
                @foreach($categories as $key => $category)
                    <li class="mobile-links__item" data-collapse-item data-category-id="{{ $category->id }}" data-category-link="/{{App::getLocale()}}/products/{{$category->link}}">
                        <div class="mobile-links__item-title">
                            <a href="/{{App::getLocale()}}/products/{{$category->link}}" class="mobile-links__item-link">{{$category->name}}</a>
                        </div>
                    </li>
                    @if($key > 1)
                        @php
                            break;
                        @endphp
                    @endif
                @endforeach
                </ul>
            </div>
            <div class="shop-layout__content">
                <div class="block">
                    <div class="products-view">
                        <div class="products-view__list products-list" data-layout="grid-3-sidebar" data-with-features="false">
                            <div class="products-list__body">
                                @foreach($catalog as $product)
                                    <div class="products-list__item">
                                        @component('components.product', 
                                            [
                                                'title' => $product->title,
                                                'link' => $product->link,
                                                'pic' => $product->avatar_cube,
                                                'additional' => $product,
                                                'currency_current' => $currency_current
                                            ]
                                        )
                                        @endcomponent
                                    </div>
                                @endforeach
                                <div class="products-list__item">
                                    @foreach($ads as $ad)
                                        <a href="{{$ad[array_search('380x710px', array_column($ad, 'size'))]['link']}}" style="width: 100%" target="_blank">
                                    	   <div title="{{$ad[array_search('380x710px', array_column($ad, 'size'))]['title']}}" style="width:100%;height:100%;background: url({{$ad[array_search('380x710px', array_column($ad, 'size'))]['pic']}});background-size: contain;background-repeat: no-repeat;background-position: center;"></div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.carousel')
@endsection
