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
              <div class="card">
                  <div class="card-header">
                      <h5>@lang('a.edit_profile')</h5>
                  </div>
                  <div class="card-divider"></div>
                  <div class="card-body">
                      <div class="row no-gutters">
                          <div class="col-12 col-lg-7 col-xl-6">
                            <form class="" action="" method="post">                        
                              <div class="form-group">
                                  <label for="profile-city">@lang('a.profile_city')</label>
                                  <input type="text" class="form-control" id="profile-city" value="{{($address !== null ? $address->city : __('a.not_defined'))}}" placeholder="@lang('a.profile_city')">
                              </div>
                              <div class="form-group">
                                  <label for="profile-address">@lang('a.profile_address')</label>
                                  <input type="text" class="form-control" id="profile-address" value="{{($address !== null ? $address->street : __('a.not_defined'))}}" placeholder="@lang('a.profile_address')">
                              </div>
                              <div class="form-group mt-5 mb-0">
                                  <button class="btn btn-primary">@lang('a.edit_profile')</button>
                              </div>
                            </form>
                          </div>
                      </div>
                  </div>
              </div>
            </div>
        </div>
    </div>
</div>
@endsection
