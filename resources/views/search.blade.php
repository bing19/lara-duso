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
    @component('components.breadcrumbs', ['lnk' => \Request::path(), 'by' => 'search']) @endcomponent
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
                                @foreach($search as $product)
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
    @include('components.carousel')
@endsection
