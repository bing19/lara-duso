@extends('layouts.catalog')

@section('title') @lang('a.contacts') - @endsection

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="@lang('a.contacts') | {{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    <div class="block-map block">
        <div class="block-map__body">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5086.025992521637!2d30.559615672728217!3d50.403595390583625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40d4cf12c597d43d%3A0x3603ff028a2fc16e!2z0JTQrtCh0J4g0KLQntCS!5e0!3m2!1sru!2sua!4v1572516266030!5m2!1sru!2sua" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
        </div>
    </div>

    <div class="block mt-4">
        <div class="container">
            <div class="card mb-0">
                <div class="card-body contact-us">
                    <div class="contact-us__container">
                        <div class="row">
                            <div class="col-12 col-lg-6 pb-4 pb-lg-0">
                                <h5 class="footer-contacts__title">@lang('a.our_contacts')</h5>
                                <div class="footer-contacts__text">
                                    @lang('a.our_offices')<br>
                                    {{ env('APP_NAME') }} - @lang('a.tagline')
                                </div>
                                <ul class="footer-contacts__contacts">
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
                                    <li><i class="footer-contacts__icon far fa-clock"></i> Пн - Пт 10:00 - 19:00</li>
                                </ul>
                                <ul class="footer-newsletter__social-links justify-content-start">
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

                                <div style="margin-bottom:20px;"></div>
                                <div style="padding:20px; background: #f1f1f1;">
                                    {{-- @if(session()->get('error'))
                                        <div class="alert alert-lg alert-info">
                                            {!! session()->get('error') !!}
                                        </div>
                                    @endif
                                    <h4 class="contact-us__header card-title mb-1">@lang('a.review')</h4>
                                    <!-- <div class="mb-4"><small>@lang('a.write_review')</small></div> -->
                                    <div style="margin-bottom:20px;"></div>
                                    <form method="post" action="/{{App::getLocale()}}/contact-us-review">
                                        @csrf
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="form-name">@lang('a.name')</label>
                                                <input type="text" id="form-name" name="name" value="{{ Auth::user()->name ?? '' }}" class="form-control" placeholder="@lang('a.name')" required>
                                            </div>
                                            <div class="form-group col-md-6 lastname">
                                                <label for="form-lastname">@lang('a.your_lastname')</label>
                                                <input type="text" id="form-lastname" name="lastname" value="" class="form-control" placeholder="@lang('a.your_lastname')">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="form-email">@lang('a.your_email')</label>
                                                <input type="email" id="form-email" name="email" value="{{ Auth::user()->email ?? '' }}" class="form-control" placeholder="@lang('a.your_email')" required>
                                            </div>
                                         </div>
                                        <div class="form-group">
                                            <label for="form-message">@lang('a.message')</label>
                                            <textarea id="form-message" name="message" class="form-control" rows="3" placeholder="@lang('a.message')" required></textarea>
                                        </div>
                                        <div class="checkout__agree form-group">
                                        <div class="form-check">
                                            <span class="form-check-input input-check">
                                                <span class="input-check__body">
                                                    <input class="input-check__input" name="agreement" type="checkbox" id="checkout-terms" checked disabled>
                                                    <span class="input-check__box"></span>
                                                    <svg class="input-check__icon" width="9px" height="7px">
                                                        <use xlink:href="/images/sprite.svg#check-9x7"></use>
                                                    </svg>
                                                </span>
                                            </span>
                                            <label class="form-check-label" for="checkout-terms">
                                                <small>@lang('a.agreement')*</small>
                                            </label>
                                        </div>
                                    </div>
                                        <button type="submit" class="btn btn-primary">@lang('a.send')</button>
                                    </form> --}}
                                    <script data-b24-form="inline/142/cfhqmn" data-skip-moving="true">(function(w,d,u){var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);})(window,document,'https://cdn.bitrix24.eu/b2874427/crm/form/loader_142.js');</script>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 pt-3 pb-5" style="background: #f1f1f1;">
                                {{-- @if($errors->any())
                                    <div class="alert alert-lg alert-info">
                                        {{$errors->first()}}
                                    </div>
                                @endif
                                <h4 class="contact-us__header card-title mb-1">@lang('a.havesome_q')</h4>
                                <div class="mb-4"><small>@lang('a.write_to_us')</small></div>
                                <form method="post" action="/{{App::getLocale()}}/contact-us">
                                    @csrf
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="form-name">@lang('a.name')</label>
                                            <input type="text" id="form-name" name="name" value="{{ Auth::user()->name ?? '' }}" class="form-control" placeholder="@lang('a.name')" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="form-email">@lang('a.your_email')</label>
                                            <input type="email" id="form-email" name="email" value="{{ Auth::user()->email ?? '' }}" class="form-control" placeholder="@lang('a.your_email')" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="form-message">@lang('a.message')</label>
                                        <textarea id="form-message" name="message" class="form-control" rows="8" placeholder="@lang('a.message')" required></textarea>
                                    </div>
                                    <div class="checkout__agree form-group">
                                        <div class="form-check">
                                            <span class="form-check-input input-check">
                                                <span class="input-check__body">
                                                    <input class="input-check__input" name="agreement" type="checkbox" id="checkout-terms" checked disabled>
                                                    <span class="input-check__box"></span>
                                                    <svg class="input-check__icon" width="9px" height="7px">
                                                        <use xlink:href="/images/sprite.svg#check-9x7"></use>
                                                    </svg>
                                                </span>
                                            </span>
                                            <label class="form-check-label" for="checkout-terms">
                                                <small>@lang('a.agreement')*</small>
                                            </label>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">@lang('a.send')</button>
                                </form> --}}
                                <script data-b24-form="inline/140/mc4w3i" data-skip-moving="true">(function(w,d,u){var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);})(window,document,'https://cdn.bitrix24.eu/b2874427/crm/form/loader_140.js');</script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')

@endsection