@extends('layouts.catalog')

@section('content')

<div class="block">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-5 d-flex">
                <div class="card flex-grow-1 mb-lg-0">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#reset"><h3 class="card-title">@lang('a.reset')</h3></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div id="reset" class="container tab-pane active">

                                <div class="mt-4">
                                    @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                    @endif

                                    <form method="POST" action="{{ route('password.email') }}">
                                        @csrf

                                        <div class="form-group row">
                                            <label for="email" class="col-md-4 col-form-label text-md-right">@lang('a.email')</label>

                                            <div class="col-md-8">
                                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="@lang('a.email')">

                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <div class="col-md-12">
                                                <button type="submit" class="form-control cursor-pointer btn-primary">
                                                    @lang('a.reset')
                                                </button>
                                            </div>
                                        </div>
                                    </form>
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