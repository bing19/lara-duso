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
@component('components.breadcrumbs', ['by' => 'account', 'lnk' => 'order_edit']) @endcomponent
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
                        <h5>
                          @lang('a.order') #{{$id}} 
                          <span class="order_date">@lang('a.order_from') {{ Carbon\Carbon::parse($order->created_at)->format('m/d/Y h:i') }}</span>
                        </h5>
                    </div>
                    <div class="card-divider"></div>
                    <div class="card-table">
                        <div class="table-responsive-sm">
                          <table class="cart__table cart-table">
                              <thead class="cart-table__head">
                                  <tr class="cart-table__row">
                                      <th class="cart-table__column cart-table__column--image">@lang('a.order_image')</th>
                                      <th class="cart-table__column cart-table__column--product">@lang('a.order_title')</th>
                                      <th class="cart-table__column cart-table__column--price">@lang('a.order_price')</th>
                                      <th class="cart-table__column cart-table__column--quantity" style="white-space: nowrap;">@lang('a.order_quantity')</th>
                                      <th class="cart-table__column cart-table__column--total">@lang('a.order_total')</th>
                                  </tr>
                              </thead>
                              <tbody class="cart-table__body">
                                  @foreach(json_decode($order->prods_json) as $prod)
                                  <tr class="cart-table__row">
                                      <td class="cart-table__column cart-table__column--image">
                                          <a href="/{{App::getLocale()}}/product/{{ $prod->link }}"><img src="{{ $prod->pic }}" alt="{{ $prod->title }} - {{env('APP_NAME')}} @lang('a.tagline')"></a>
                                      </td>
                                      <td class="cart-table__column cart-table__column--product">
                                          <a href="/{{App::getLocale()}}/product/{{ $prod->link }}" class="cart-table__product-name">{{ $prod->title }}</a>
                                          <ul class="cart-table__options">
                                              <li>@lang('a.product_rating'): <i class="fa fa-star" style="font-size: 12px;color: #ffbf00;"></i> {{ $prod->rating }}</li>
                                              <li>@lang('a.product_brand'): {{ $prod->brand }}</li>
                                          </ul>
                                      </td>
                                      <td class="cart-table__column cart-table__column--price">
                                        {{ $prod->price }} 
                                        <small style="text-transform: uppercase;">{{ $currency_current }}</small>
                                      </td>
                                      <td class="cart-table__column cart-table__column--quantity" style="white-space: nowrap;">{{ $prod->quantity }} шт</td>
                                      <td class="cart-table__column cart-table__column--total">
                                        {{ $prod->quantity*$prod->price }} 
                                        <small style="text-transform: uppercase;">{{ $currency_current }}</small>
                                      </td>
                                  </tr>
                                  @endforeach
                              </tbody>
                          </table>
                        </div>
                          <div class="row p-3">
                            <div class="col-6 text-left"><strong>{{$order->payment}}</strong></div>
                            <div class="col-6 text-right">
                              @lang('a.total'): 
                              <strong>{{$order->full_price}}</strong>
                              <small style="text-transform: uppercase;">{{ $currency_current }}</small>
                            </div>
                          </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
