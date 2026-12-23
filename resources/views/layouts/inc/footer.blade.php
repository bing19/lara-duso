<footer class="site__footer">
    <div class="site-footer">
        <div class="container">
            <div class="site-footer__widgets">
                <div class="row">

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="site-footer__widget footer-contacts">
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
                                <li><i class="footer-contacts__icon far fa-clock"></i> Пн - Пт 10:00 - 19:00</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-6 col-md-3 col-lg-2 d-none d-xl-block">
                        <div class="site-footer__widget footer-links">
                            <h5 class="footer-links__title">@lang('a.info')</h5>
                            <ul class="footer-links__list">
                                <li class="footer-links__item">
                                    <a href="/{{App::getLocale()}}/products" class="footer-links__link">@lang('a.catalog')</a>
                                </li>
                                <li class="footer-links__item">
                                    <a href="/{{App::getLocale()}}/sale" class="footer-links__link">@lang('a.sales') {{env('APP_NAME')}}</a>
                                </li>
                                <li class="footer-links__item">
                                    <a href="/{{App::getLocale()}}/consulting" class="footer-links__link">@lang('a.consulting')</a>
                                </li>
                                <li class="footer-links__item">
                                    <a href="/{{App::getLocale()}}/service" class="footer-links__link">@lang('a.service_repairs')</a>
                                </li>
                                <li class="footer-links__item">
                                    <a href="/{{App::getLocale()}}/events" class="footer-links__link">@lang('a.events')</a>
                                </li>
                                <li class="footer-links__item">
                                    <a href="/{{App::getLocale()}}/learning" class="footer-links__link">@lang('a.study')</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-4 col-xl-2 d-none d-md-block">
                        <div class="site-footer__widget footer-links">
                            <h5 class="footer-links__title">{{ strtolower(__('a.catalog')) }}</h5>
                            <ul class="footer-links__list">
                                @foreach($categories as $category)
                                    <li class="footer-links__item">
                                        <a href="/{{App::getLocale()}}/products/{{$category->link}}" class="footer-links__link">
                                            {{$category->name}}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="col-12 col-md-12 col-lg-4">
                        <div class="site-footer__widget footer-newsletter">
                            <h5 class="footer-newsletter__title">@lang('a.social_media')</h5>
                            <div class="footer-newsletter__text">
                                @lang('a.subscribe_text')
                            </div>
                            <form action="/{{App::getLocale()}}/subscribe" class="footer-newsletter__form">
                                <label class="sr-only" for="footer-newsletter-address">Email</label>
                                <input type="email" class="footer-newsletter__form-input form-control" id="footer-newsletter-address" placeholder="Ваш Email">
                                <button class="footer-newsletter__form-button btn btn-primary">@lang('a.subscribe')</button>
                            </form>

                            <div class="footer-newsletter__text footer-newsletter__text--social">
                                @lang('a.follow_us')
                            </div>

                            <ul class="footer-newsletter__social-links">
                                {{-- @php
                                    dd($footer_social);
                                @endphp --}}
                                @foreach($footer_social as $kk => $contact)
                                @if($kk < 5)
                                <li class="footer-newsletter__social-link footer-newsletter__social-link--{{$contact->icon}}">
                                    <a href="{{$contact->link}}" target="_blank">
                                        @if($contact->icon =="facebook")
                                        <i class="fab fa-facebook-f"></i>
                                        @else
                                        <i class="fab fa-{{$contact->icon}}"></i>
                                        @endif
                                    </a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            <div class="footer-newsletter__text footer-newsletter__text--social">
                                Почати чат 
                            </div>
                            <ul class="footer-newsletter__social-links">
                                @foreach($footer_social as $kk => $contact)
                                @if($kk >= 5)
                                <li class="footer-newsletter__social-link footer-newsletter__social-link--{{$contact->icon}}">
                                    <a href="{{$contact->link}}" target="_blank">
                                        @if($contact->icon =="facebook")
                                        <i class="fab fa-facebook-f"></i>
                                        @else
                                        <i class="fab fa-{{$contact->icon}}"></i>
                                        @endif
                                    </a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
            <div class="site-footer__bottom">
                <div class="site-footer__copyright">
                    DUSO.UA | @lang('a.developers')
                </div>
                <div class="site-footer__payments">
                    <img src="/images/payments.png"
                        title="{{env('APP_NAME')}} - @lang('a.tagline'). @lang('a.payments')"
                        alt="{{env('APP_NAME')}} - @lang('a.tagline'). @lang('a.payments')"
                        height="25">
                </div>
            </div>
        </div>
    </div>
</footer>
