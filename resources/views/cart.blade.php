@extends('layouts.catalog')

@section('title')@lang('a.cart') | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content="@lang('a.cart')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    @component('components.breadcrumbs', ['lnk' => __('a.cart'), 'by' => 'cart']) @endcomponent
    <div class="cart block mb-5 mt-2">
        <div class="container" style="position: relative;">
            <div id="cart-page-upd" style="min-height: 400px;">
                <div style="width: 100%; margin: auto; text-align: center;">
                    <img src="/images/preloader.gif" style="opacity: 0.5; margin: auto;">
                </div>
            </div>
            <div class="cart-modal-overlayed"></div>
        </div>
    </div>   
    @include('components.carousel')
@endsection
@section('scripts')
    <script type="text/javascript">
        jQuery(document).ready(function(){
            updateCartPage();
        });
    </script>
@endsection