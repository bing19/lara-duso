@extends('layouts.catalog')

@section('title')@lang('a.brands') | @endsection

@section('meta')
    <meta name="description" content="@lang('a.our_brands') {{ env('APP_NAME') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')">
    <meta property="og:title" content="@lang('a.brands')">
    <meta property="og:url" content="{{ Request::url() }}">
    <meta property="og:locale" content="{{ app()->getLocale() == 'ru' ? 'ru_RU' : 'uk_UA' }}">
    <meta property="og:image" content="/images/og-logo.jpg">
@endsection

@section('content')
    <div class="container">
        <div class="block">
            <h1 class="text-center mb-4">@lang('a.our_brands')</h1>
            <div class="row">
                @foreach($brands as $brand)
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <a href="/{{ App::getLocale() }}/brands/{{ $brand->brand_link }}" class="d-block text-center p-3" style="height: 100%; border: 1px solid #eee; background: #fff;">
                            @if(!empty($brand->brand_avatar))
                                <img src="{{ $brand->brand_avatar }}" alt="{{ $brand->name }}" style="max-width: 100%; height: 100px; object-fit: contain;">
                            @endif
                            <div class="mt-3">{{ $brand->name }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @include('components.carousel')
@endsection
