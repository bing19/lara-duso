@extends('layouts.catalog')

@section('title')@lang('a.blog') | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content="@lang('a.blog')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    @component('components.breadcrumbs', ['lnk' => __('a.blog'), 'by' => 'blog']) @endcomponent
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="block">
                    <h1 style="text-transform: uppercase;font-size: 25px;margin: 0">@lang('a.blog')</h1>
                    <div class="mb-3" style="font-size: 13px;">@lang('a.tagline')</div>
                    <div class="posts-view">
                        <div class="posts-view__list posts-list posts-list--layout--grid2">
                            @php Carbon\Carbon::setLocale((App::getLocale() == 'ua' ? 'uk' : App::getLocale())); @endphp
                            @if(!$posts->isEmpty())
                                <div class="posts-list__body">
                                    @foreach($posts as $post)
                                    <div class="posts-list__item">
                                        <div class="post-card post-card--layout--grid post-card--size--nl">
                                            <div class="post-card__image">
                                                <a href="/{{App::getLocale()}}/blog/{{ $post->link }}">
                                                    <img src="{{ $post->pic }}" alt="{{ $post->title }} - {{ env('APP_NAME') }} @lang('a.tagline')"
                                                        style="width: 100%;">
                                                </a>
                                            </div>
                                            <div class="post-card__info">
                                                <div class="post-card__name">
                                                    <a href="/{{App::getLocale()}}/blog/{{ $post->link }}">{{ $post->title }}</a>
                                                </div>
                                                <div class="post-card__date">{{ \Carbon\Carbon::createFromTimeStamp(strtotime($post->date))->diffForHumans() }}</div>
                                                <div class="post-card__content">
                                                    {!! mb_substr(strip_tags($post->full_descr),0, 120, 'UTF-8') !!} ...
                                                </div>
                                                <div class="post-card__read-more">
                                                    <a href="/{{App::getLocale()}}/blog/{{ $post->link }}" class="btn btn-secondary btn-sm">@lang('a.read_more')</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                            <div class="row">
                                <div class="col-12 col-md-8">
                                    <div class="mt-md-5">
                                        <div class="mt-md-5">
                                            <small>@lang('a.oh_error')</small>
                                            <h3 style="opacity: 0.3">@lang('a.nothing_found')</h3>
                                            <div style="opacity: 0.4; font-weight:bold; font-size: 13px;">
                                                @lang('a.try_search')
                                            </div>
                                            <div class="">
                                                <ul class="footer-contacts__contacts d-none d-md-block">
                                                    @foreach($footer_contacts as $contact)
                                                    @if($contact->lang == App::getLocale())
                                                    <li>
                                                        <i class="footer-contacts__icon fas fa-globe-americas"></i>
                                                        {!! $contact->name !!}
                                                    </li>
                                                    <li>
                                                        <i class="footer-contacts__icon fas fa-mobile-alt"></i>
                                                        {!! $contact->phone !!}
                                                    </li>
                                                    <div class="footer-hr d-none d-md-block"></div>
                                                    @endif
                                                    @endforeach
                                                </ul>
                                                <ul class="footer-newsletter__social-links">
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
                                </div>
                                <div class="col-12 col-md-4">
                                    <img class="mt-5" src="/images/nothing-found.png" style="width: 100%">
                                </div>
                            </div>
                            @endif
                        </div>
                        {{$posts->links()}}
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                @include('layouts.inc.blog-sidebar')
            </div>
        </div>
    </div>
@endsection
@section('scripts')

@endsection
