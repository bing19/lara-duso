@extends('layouts.catalog')

@section('title') @lang('a.your_account'), {{Auth::user()->name}} - @endsection

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:url" content="https://catalog.duso.ua/"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
@component('components.breadcrumbs', ['by' => 'account', 'lnk' => 'order_history']) @endcomponent
<div class="block">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-3 d-flex">
                <div class="account-nav flex-grow-1">
                    <h4 class="account-nav__title">@lang('a.hello') {{ Auth::user()->name }}</h4>
                    <ul>
                        <li class="account-nav__item {{(Request::path() == App::getLocale().'/account/my-profile' ? 'account-nav__item--active' : '')}}">
                            <a href="/{{ App::getLocale() }}/account/my-profile">
                                @lang('a.my_profile')
                            </a>
                        </li>
                        <li class="account-nav__item {{(Request::path() == App::getLocale().'/account/order-history' ? 'account-nav__item--active' : '')}}  {{(Request::is(App::getLocale().'/account/order/*') ? 'account-nav__item--active' : '')}}">
                            <a href="/{{ App::getLocale() }}/account/order-history">
                                @lang('a.order_history')
                            </a>
                        </li>
                        <li class="account-nav__item {{(Request::path() == App::getLocale().'/account/edit-profile' ? 'account-nav__item--active' : '')}}">
                            <a href="/{{ App::getLocale() }}/account/edit-profile">
                                @lang('a.edit_profile')
                            </a>
                        </li>
                        <!-- <li class="account-nav__item {{(Request::path() == App::getLocale().'/account/addresses' ? 'account-nav__item--active' : '')}} {{(Request::is(App::getLocale().'/account/addresses/*') ? 'account-nav__item--active' : '')}}">
                            <a href="/{{ App::getLocale() }}/account/addresses">
                                @lang('a.addresses')
                            </a>
                        </li> -->
                        <li class="account-nav__item {{(Request::path() == App::getLocale().'/account/password-change' ? 'account-nav__item--active' : '')}}">
                            <a href="/{{ App::getLocale() }}/account/password-change">
                                @lang('a.password_change')
                            </a>
                        </li>
                        <li class="account-nav__item">
                            <a href="/{{ App::getLocale() }}/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                @lang('a.logout')
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-9 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5>@lang('a.order_history')</h5>
                    </div>
                    <div class="card-divider"></div>
                    <div class="card-table">
                        <div class="table-responsive-sm">
                            <table>
                                <thead>
                                    <tr>
                                        <th>@lang('a.order')</th>
                                        <th>@lang('a.date')</th>
                                        <th>@lang('a.status')</th>
                                        <th>@lang('a.total')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($orders->isEmpty())
                                    <tr>
                                        <td colspan="4" style="text-align: center;">@lang('a.no_orders_yet')</td>
                                    </tr>
                                    @else
                                    @foreach($orders as $order)
                                    <tr>
                                        <td><a href="/{{App::getLocale()}}/account/order/{{ $order->id }}">#{{ $order->id }}</a></td>
                                        <td>{{ $order->created_at }}</td>
                                        <td>
                                            @component('components.status', ['status' => $order->status]) @endcomponent
                                        </td>
                                        <td>
                                            <strong>{{ $order->full_price-$order->discount }}</strong> 
                                            <span style="text-transform: uppercase;">{{$currency_current}}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($orders->count() > 10)
                        <div class="card-divider"></div>
                        <div class="card-footer">
                            {{$orders->links()}}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>    
@endsection
