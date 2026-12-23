@extends('layouts.catalog')

@section('content')
@component('components.breadcrumbs', ['by' => 'acc', 'lnk' => 'addresses']) @endcomponent
<div class="block">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 d-flex">
                <div class="card flex-grow-1 mb-lg-0">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ (Request::path() == App::getLocale() . '/sign-in' ? 'active' : '') }}" data-toggle="tab" href="#login"><h3 class="card-title">@lang('a.signin')</h3></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (Request::path() == App::getLocale() . '/sign-up' ? 'active' : '') }}" data-toggle="tab" href="#register"><h3 class="card-title">@lang('a.register')</h3></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div id="login" class="container tab-pane {{ (Request::path() == App::getLocale() . '/sign-in' ? 'active' : '') }}">
                                <div id="login-form">
                                    @csrf
                                    <div class="errors col-xl-8 col-md-8 col-lg-12 offset-xl-4 offset-md-4 offset-lg-0"></div>

                                    <div class="form-group row">
                                        <label for="email" class="col-xl-4 col-lg-12 col-md-4 col-form-label text-md-right text-lg-left text-xl-right">
                                            @lang('a.email')
                                        </label>

                                        <div class="col-xl-8 col-md-8 col-lg-12">
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="@lang('a.email')">

                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="password" class="col-xl-4 col-lg-12 col-md-4 col-form-label text-md-right text-lg-left text-xl-right">
                                            @lang('a.password')
                                        </label>

                                        <div class="col-xl-8 col-md-8 col-lg-12">
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="@lang('a.password')">

                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-xl-6 col-md-6 col-lg-12 offset-xl-4 offset-md-4 offset-lg-0">
                                            <div class="form-check">
                                                <span class="form-check-input input-check">
                                                    <span class="input-check__body">
                                                        <input class="input-check__input" type="checkbox" name="remember" id="remember" 
                                                            {{ old('remember') ? 'checked' : '' }}>
                                                        <span class="input-check__box"></span>
                                                        <svg class="input-check__icon" width="9px" height="7px">
                                                            <use xlink:href="/images/sprite.svg#check-9x7"></use>
                                                        </svg>
                                                    </span>
                                                </span>
                                                <label class="form-check-label" for="remember">@lang('a.remember')</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <div class="col-xl-4 col-lg-12 col-md-4 text-right">
                                            <a href="/{{App::getLocale()}}/password-reset" style="font-size: 13px;white-space: pre;line-height: 40px;">@lang('a.remind')?</a>
                                        </div>
                                        <div class="col-xl-8 col-lg-12 col-md-8">
                                            <button type="submit" class="form-control btn-primary cursor-pointer">
                                                @lang('a.login')
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4 mb-2">
                                    <div class="col-12">
                                        <ul class="footer-newsletter__social-links p-4 justify-content-center" style="background: #f1f1f1">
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
                            <div id="register" class="container tab-pane {{ (Request::path() == App::getLocale() . '/sign-up' ? 'active' : '') }}">
                                <div id="register-form">
                                    <div class="errors col-xl-8 col-md-8 col-lg-12 offset-xl-4 offset-md-4 offset-lg-0"></div>
                                    @csrf
                                    <div class="form-group row">
                                        <label for="name" class="col-xl-4 col-lg-12 col-md-4 col-form-label text-md-right text-lg-left text-xl-right">@lang('a.name')</label>

                                        <div class="col-xl-8 col-md-8 col-lg-12">
                                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="@lang('a.name')">

                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="remail" class="col-xl-4 col-lg-12 col-md-4 col-form-label text-md-right text-lg-left text-xl-right">@lang('a.email')</label>

                                        <div class="col-xl-8 col-md-8 col-lg-12">
                                            <input id="remail" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="@lang('a.email')">

                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="rpassword" class="col-xl-4 col-lg-12 col-md-4 col-form-label text-md-right text-lg-left text-xl-right">@lang('a.password')</label>

                                        <div class="col-xl-8 col-md-8 col-lg-12">
                                            <input id="rpassword" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="@lang('a.password')">

                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="password-confirm" class="col-xl-4 col-lg-12 col-md-4 col-form-label text-md-right text-lg-left text-xl-right">@lang('a.confirm')</label>

                                        <div class="col-xl-8 col-md-8 col-lg-12">
                                            <input id="password-confirm" placeholder="@lang('a.confirm')" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <div class="col-12">
                                            <button type="submit" class="form-control btn-primary cursor-pointer">
                                                @lang('a.register')
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <div class="col-12 mt-2">
                                            @lang('a.have_an_account')? <a href="/{{ App::getLocale() }}/sign-in">@lang('a.login')</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 d-flex mt-4 mt-lg-0">
                <div class="card flex-grow-1 mb-0">
                    <div class="card-body" style="background: url(/images/contact-iconpin.png);background-size: 40%;background-position: 90% 55%;background-repeat: no-repeat;background: transparent\9;">
                        <h5 class="footer-contacts__title d-none d-md-block">@lang('a.our_contacts')</h5>
                        <div class="footer-contacts__text">
                            @lang('a.our_offices')<br>
                            {{ env('APP_NAME') }} - @lang('a.tagline')
                        </div>
                        <ul class="footer-contacts__contacts d-none d-md-block">
                            @foreach($footer_contacts as $contact)
                            @if($contact->lang == App::getLocale())
                            <li>
                                <i class="footer-contacts__icon fas fa-globe-americas"></i> 
                                {!! $contact->name !!}
                            </li>
                            <li>
                                <i class="footer-contacts__icon far fa-envelope"></i> 
                                {!! $contact->email !!}
                            </li>
                            <li>
                                <i class="footer-contacts__icon fas fa-mobile-alt"></i> 
                                {!! $contact->phone !!}
                            </li>
                            <div class="footer-hr d-none d-md-block"></div>
                            @endif
                            @endforeach
                            <li><i class="footer-contacts__icon far fa-clock"></i> Пн - Пт 9:00 - 18:00</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection