@extends('layouts.catalog')

@section('title') @lang('a.addresses') - @endsection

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
@component('components.breadcrumbs', ['by' => 'acc', 'lnk' => 'addresses']) @endcomponent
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
                <div class="addresses-list">
                    <a href="" class="addresses-list__item addresses-list__item--new" data-toggle="modal" data-target="#addAddressModal">
                        <div class="addresses-list__plus"></div>
                        <div class="btn btn-secondary btn-sm">@lang('a.add')</div>
                    </a>
                    <div class="addresses-list__divider"></div>
                    @foreach($addresses as $address)
                    <div class="addresses-list__item card address-card">
                        @if($address->is_primary == true)
                            <div class="address-card__badge">@lang('a.primary')</div>
                        @endif
                        <div class="address-card__body">
                            <div class="address-card__name">{{ Auth::user()->name }}</div>
                            <div class="address-card__row">
                                {{$address->city}}<br>{{$address->street}}
                            </div>
                            <div class="address-card__row">
                                <div class="address-card__row-title">@lang('a.phone')</div>
                                <div class="address-card__row-content">{{ (Auth::user()->phone !== '' && Auth::user()->phone !== null ? Auth::user()->phone : __('a.not_defined')) }}</div>
                            </div>
                            <div class="address-card__row">
                                <div class="address-card__row-title">@lang('a.email')</div>
                                <div class="address-card__row-content">{{ Auth::user()->email }}</div>
                            </div>
                            <div class="address-card__footer">
                                <a href="/{{App::getLocale()}}/account/addresses/edit">@lang('a.edit_profile')</a>
                                <a href="/{{App::getLocale()}}/account/addresses/edit">@lang('a.delete')</a>
                            </div>
                        </div>
                    </div>
                    <div class="addresses-list__divider"></div>
                    @endforeach

                    <!-- Add Address Modal -->
                    <div class="modal fade" id="addAddressModal" tabindex="-1" role="dialog" aria-labelledby="addAddressModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">@lang('a.add_address')</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <form class="" action="" method="post">
                              <div class="form-group">
                                  <label for="add_city">@lang('a.add_city')</label>
                                  <input type="text" class="form-control" id="add_city" placeholder="@lang('a.add_city')">
                              </div>
                              <div class="form-group">
                                  <label for="add_address">@lang('a.add_address')</label>
                                  <input type="text" class="form-control" id="add_address" placeholder="@lang('a.add_address')">
                              </div>
                              <div class="form-group mt-5 mb-0">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('a.cancel')</button>
                                <button type="button" class="btn btn-primary">@lang('a.add')</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Add Address Modal -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
