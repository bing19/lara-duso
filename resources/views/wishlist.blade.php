@extends('layouts.catalog')

@section('title') Товары для вашего бизнеса - @endsection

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
    @component('components.breadcrumbs', ['lnk' => __('a.cart'), 'by' => 'wish']) @endcomponent
    <div class="cart block mb-5 mt-2">
        @if($catalog->isEmpty() !== true)
        <div class="container mainpage-banners">
            <div class="shop-layout shop-layout--sidebar--start">
                <div class="shop-layout__sidebar side-banner">
                    @foreach($ads as $ad)
                        <a href="{{$ad[array_search('260x710px', array_column($ad, 'size'))]['link']}}" target="_blank">
                            <img src="{{$ad[array_search('260x710px', array_column($ad, 'size'))]['pic']}}" style="width: 100%" title="{{$ad[array_search('260x710px', array_column($ad, 'size'))]['title']}}">
                        </a>
                    @endforeach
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-7 col-lg-5 text-center">
                        <img src="/images/nowishes.png" style="width: 100%;">
                        <h2 class="ml-3 mb-3">@lang('a.nowishes')</h2>
                        <a class="btn btn-primary ml-3" href="/{{ App::getLocale() }}">За покупками!</a>
                    </div>
                </div>
            </div>
        @endif
    </div>   
    @include('components.carousel')
@endsection
@section('scripts')

@endsection