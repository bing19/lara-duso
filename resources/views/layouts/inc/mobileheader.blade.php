<div class="mobilemenu">
    <div class="mobilemenu__backdrop"></div>
    <div class="mobilemenu__body">
        <div class="mobilemenu__header">
            <a class="mobile-header__logo" href="/{{App::getLocale()}}">
                <img src="/images/logo-black.png" height="40" class="mt-2">
            </a>
            <div style="position: absolute;right: 0;border: 0;">
                <a href="/ru" style="font-size: 12px; opacity: {{ App::getLocale() == 'ru' ? '0.4' : '1'}}">РУС</a>
                <span style="color: rgba(0,0,0,0.3);padding: 0px 4px 0px 4px;">|</span>
                <a href="/ua" style="font-size: 12px; opacity: {{ App::getLocale() == 'ua' ? '0.4' : '1'}}">УКР</a>
                <span style="padding: 15px;"></span>
            </div>
        </div>
        <div style="width: 100%;background: #cc3333;padding: 0px 15px;">
            <div style="padding: 7px 0px;">
                <i class="fas fa-user text-white fs-13" style="padding-right: 10px;"></i> 
                <a href="/{{App::getLocale()}}/login" class="text-white fs-13">@lang('a.login')</a>
                <span style="color: rgba(255,255,255,0.3);padding: 0px 4px 0px 4px;">|</span>
                <a href="/{{App::getLocale()}}/register" class="text-white fs-13">@lang('a.register')</a>
            </div>
        </div>
        <div class="mobilemenu__content">
            <div style="padding: 15px;padding-bottom: 0;font-size: 13px;">{{env('APP_NAME')}} - @lang('a.tagline')</div>
            <div class="mobile-side-menu">
                <ul class="mobile-side-menu-ul">
                    <li>
                        <a href="/{{App::getLocale()}}">
                            <i class="fas fa-home"></i>
                            <span style="letter-spacing: -0.5px;">@lang('a.mainpage')</span>
                        </a>
                    </li>
                    <li class="p-0">
                        <ul class="mobile-links mobile-links--level--0" data-collapse data-collapse-opened-class="mobile-links__item--open">
                            <li class="mobile-links__item" data-collapse-item>
                                <div class="mobile-links__item-title">
                                    <a href="javascript:;" class="mobile-links__item-link pl-0">
                                        <i class="fas fa-copyright" style="color: #cc3333;"></i>
                                        <span style="color: #62686b;padding-left: 15px;font-weight: 500;letter-spacing: -0.5px;">@lang('a.brands')</span>
                                    </a>
                                    <button class="mobile-links__item-toggle" type="button" style="border: none; width: unset;" data-collapse-trigger>
                                        <svg class="mobile-links__item-arrow" width="12px" height="7px">
                                            <use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="mobile-links__item-sub-links" data-collapse-content>
                                    <ul class="mobile-links mobile-links--level--1">
                                        @foreach($menuBrands as $menuBrand)
                                        <li class="mobile-links__item">
                                            <div class="mobile-links__item-title">
                                                <a href="/{{App::getLocale()}}/brands/{{$menuBrand->brand_link}}" class="mobile-links__item-link">{{$menuBrand->name}}</a>
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li class="p-0">
                        <ul class="mobile-links mobile-links--level--0" data-collapse data-collapse-opened-class="mobile-links__item--open">
                            <li class="mobile-links__item" data-collapse-item>
                                <div class="mobile-links__item-title">
                                    <a href="javascript:;" class="mobile-links__item-link pl-0">
                                        <i class="fas fa-list" style="color: #cc3333;"></i>
                                        <span style="color: #62686b;padding-left: 15px;font-weight: 500;letter-spacing: -0.5px;">@lang('a.catalog')</span>
                                    </a>
                                    <button class="mobile-links__item-toggle" type="button" style="border: none; width: unset;" data-collapse-trigger>
                                        <svg class="mobile-links__item-arrow" width="12px" height="7px">
                                            <use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="mobile-links__item-sub-links" data-collapse-content>
                                    <ul class="mobile-links mobile-links--level--1">
                                        @foreach($categories as $category)
                                        <li class="mobile-links__item" data-collapse-item="" data-category-id="{{ $category->id }}" data-category-link="/{{App::getLocale()}}/products/{{$category->link}}">
                                            <div class="mobile-links__item-title">
                                                <a href="/{{App::getLocale()}}/products/{{$category->link}}" class="mobile-links__item-link">{{$category->name}}</a>
                                                <button class="mobile-links__item-toggle" type="button" style="border:none;width:unset;" data-collapse-trigger="" onclick="loadSubCatsMobile(`{{$category->link}}`, '1', this)">
                                                    <svg class="mobile-links__item-arrow" width="12px" height="7px">
                                                        <use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
                                                    </svg>
                                                </button>
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li class="p-0">
                        <ul class="mobile-links mobile-links--level--0" data-collapse data-collapse-opened-class="mobile-links__item--open">
                            <li class="mobile-links__item" data-collapse-item>
                                <div class="mobile-links__item-title">
                                    <a href="javascript:;" class="mobile-links__item-link pl-0">
                                        <i class="fas fa-clone" style="color: #cc3333;"></i>
                                        <span style="color: #62686b;padding-left: 15px;font-weight: 500;letter-spacing: -0.5px;">@lang('a.services')</span>
                                    </a>
                                    <button class="mobile-links__item-toggle" type="button" style="border: none; width: unset;" data-collapse-trigger>
                                        <svg class="mobile-links__item-arrow" width="12px" height="7px">
                                            <use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="mobile-links__item-sub-links" data-collapse-content>
                                    <ul class="mobile-links mobile-links--level--1">
                                        <li class="mobile-links__item">
                                            <div class="mobile-links__item-title">
                                                <a href="/{{App::getLocale()}}/consulting" class="mobile-links__item-link">@lang('a.consulting')</a>
                                            </div>
                                        </li>
                                        <li class="mobile-links__item">
                                            <div class="mobile-links__item-title">
                                                <a href="/{{App::getLocale()}}/learning" class="mobile-links__item-link">@lang('a.study')</a>
                                            </div>
                                        </li>
                                        <li class="mobile-links__item">
                                            <div class="mobile-links__item-title">
                                                <a href="/{{App::getLocale()}}/service" class="mobile-links__item-link">@lang('a.service_repairs')</a>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="http://outlet.duso.ua" target='_blank'>
                            <i class="fas fa-percent"></i>
                            <span style="letter-spacing: -0.5px;">Outlet</span>
                        </a>
                    </li>
                    <li>
                        <a href="/{{App::getLocale()}}/promo">
                            <i class="fas fa-tag"></i>
                            <span style="letter-spacing: -0.5px;">@lang('a.sales') @lang('a.and_proposals')</span>
                        </a>
                    </li>
                    <li class="pb-0">
                        <a href="/{{App::getLocale()}}/sign-in">
                            <i class="fas fa-user"></i>
                            <span style="letter-spacing: -0.5px;">@lang('a.my_account') {{env('APP_NAME')}}</span>
                        </a>
                    </li>
                    <li class="p-0">
                        <hr>
                    </li>
                    <li class="pt-0">
                        <a href="/{{App::getLocale()}}/about-us">
                            <i class="far fa-copyright"></i>
                            <span style="letter-spacing: -0.5px;">@lang('a.about_us')</span>
                        </a>
                    </li>
                    <li>
                        <a href="/{{App::getLocale()}}/about-us">
                            <i class="fas fa-envelope-open-text"></i>
                            <span style="letter-spacing: -0.5px;">@lang('a.contacts')</span>
                        </a>
                    </li>
                    <li>
                        <a href="/{{App::getLocale()}}/blog">
                            <i class="fas fa-blog"></i>
                            <span style="letter-spacing: -0.5px;">@lang('a.blog')</span>
                        </a>
                    </li>
                    <li class="pb-0">
                        <a href="/{{App::getLocale()}}/work">
                            <i class="fas fa-handshake"></i>
                            <span class="pl-2" style="letter-spacing: -0.5px;">@lang('a.work')</span>
                        </a>
                    </li>
                    <li class="p-0">
                        <hr>
                    </li>
                    <li class="pt-0">
                        <a href="/{{App::getLocale()}}/cart">
                            <i class="fas fa-shopping-basket"></i>
                            <span style="letter-spacing: -0.5px;">@lang('a.cart')</span>
                        </a>
                    </li>
                    <li>
                        <div>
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
                            <ul class="footer-contacts__contacts mt-5">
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
                                        <i class="footer-contacts__icon fas fa-phone-alt"></i>
                                        <a href="tel:{!! $contact->phone !!}">{!! $contact->phone !!}</a>
                                    </li>
                                    <div class="footer-hr d-none d-md-block"></div>
                                    @endif
                                @endforeach
                                <li><i class="footer-contacts__icon far fa-clock"></i> Пн - Пт 10:00 - 19:00</li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
