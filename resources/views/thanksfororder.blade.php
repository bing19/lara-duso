@extends('layouts.catalog')

@section('title') @lang('a.order') #{{ $id }} - @endsection

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="@lang('a.order') | {{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    <div class="block about-us">
        <div class="about-us__image" style="background-image: url(/images/gl.jpg);"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="about-us__body">
                        <h1 class="about-us__title">@lang('a.order') #{{ $id }}</h1>
                        <div class="about-us__text typography text-center">
                            @lang('a.order_inprogress')<br>
                            <span style="text-transform: capitalize;">@lang('a.thank_you_forder')!</span>
                            <ul class="footer-newsletter__social-links justify-content-center">
                                @foreach($footer_social as $contact)
                                <li class="footer-newsletter__social-link footer-newsletter__social-link--{{$contact->icon}}">
                                    <a href="{{$contact->link}}" target="_blank" style="text-decoration: none;">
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
            </div>
        </div>
    </div>
@endsection
@section('scripts')

@endsection