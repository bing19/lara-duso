@php
    $menuBrandColumns = $menuBrands->chunk(12);
@endphp

<header class="site__header d-lg-none">
    <div class="mobile-header mobile-header--sticky mobile-header--stuck">
        <div class="mobile-header__panel">
            <div class="container">
                <div class="mobile-header__body">
                    <button class="mobile-header__menu-button">
                        <svg width="18px" height="14px">
                            <use xlink:href="/images/sprite.svg#menu-18x14"></use>
                        </svg>
                    </button>
                    <a class="mobile-header__logo" href="/{{App::getLocale()}}">
                        <img src="/images/logo-white.png" height="30" class="mt-2">
                    </a>

                    <div class="mobile-header__search">
                        <form class="mobile-header__search-form" action="/{{ App::getLocale() }}/search" onsubmit="$(this).attr('action', '/{{ App::getLocale() }}/search/' + $('.mhsi01-f091safe0').val())">
                            <input class="mobile-header__search-input mhsi01-f091safe0" placeholder="@lang('a.search_placeholder')" type="text" autocomplete="off" pattern="[^()/><\][\\\x22,;|]+">
                            <input type="hidden" name="live" value="false">
                            <button class="mobile-header__search-button mobile-header__search-button--submit" type="submit">
                                <svg width="20px" height="20px">
                                    <use xlink:href="/images/sprite.svg#search-20"></use>
                                </svg>
                            </button>
                            <button class="mobile-header__search-button mobile-header__search-button--close" type="submit">
                                <svg width="20px" height="20px">
                                    <use xlink:href="/images/sprite.svg#cross-20"></use>
                                </svg>
                            </button>
                            <div class="mobile-header__search-body"></div>
                        </form>
                    </div>

                    <div class="mobile-header__indicators">
                        <div class="indicator indicator--mobile-search indicator--mobile d-sm-none">
                            <button class="indicator__button">
                                <span class="indicator__area">
                                    <svg width="20px" height="20px">
                                        <use xlink:href="/images/sprite.svg#search-20"></use>
                                    </svg>
                                </span>
                            </button>
                        </div>
                        <div class="indicator indicator--mobile d-sm-flex d-none">
                            <a href="/{{App::getLocale()}}/wishlist" class="indicator__button">
                                <span class="indicator__area">
                                    <svg width="20px" height="20px">
                                        <use xlink:href="/images/sprite.svg#heart-20"></use>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        <div class="indicator indicator--mobile">
                            @foreach($footer_contacts as $contact)
                                @if($contact->lang == App::getLocale())
                                       <a href="tel:{!! $contact->phone !!}" class="indicator__button">
                                            <span class="indicator__area">
                                                <i class="fa fa-phone-alt"></i>
                                            </span>
                                        </a>
                                    @php
                                        break;
                                    @endphp
                                @endif
                            @endforeach
                        </div>
                        <div class="indicator indicator--mobile">
                            <a href="/{{App::getLocale()}}/cart" class="indicator__button">
                                <span class="indicator__area">
                                    <svg width="20px" height="20px">
                                        <use xlink:href="/images/sprite.svg#cart-20"></use>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</header>

<header class="site__header d-lg-block d-none">
    <div class="site-header">

        <div class="site-header__topbar topbar">
            <div class="topbar__container container">
                <div class="topbar__row">
                    <div class="topbar__item topbar__item--link">
                        <a class="topbar-link" href="/{{ App::getLocale() }}/about-us">@lang('a.about_us')</a>
                    </div>
                    <div class="topbar__item topbar__item--link">
                        <a class="topbar-link" href="/{{ App::getLocale() }}/contact-us">@lang('a.contacts')</a>
                    </div>
                    <div class="topbar__item topbar__item--link">
                        <a class="topbar-link" href="/{{ App::getLocale() }}/work">@lang('a.work')</a>
                    </div>
                    <div class="topbar__spring"></div>

                    <div class="topbar__item">
                        <div class="topbar-dropdown">
                            <button class="topbar-dropdown__btn" type="button">
                                @lang('a.my_account')
                                <svg width="7px" height="5px">
                                    <use xlink:href="/images/sprite.svg#arrow-rounded-down-7x5"></use>
                                </svg>
                            </button>
                            <div class="topbar-dropdown__body">
                                <!-- .menu -->
                                <ul class="menu menu--layout--topbar">
                                    @auth
                                    <li>
                                        <a href="/{{ App::getLocale() }}/account/my-profile">
                                            @lang('a.my_profile')
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/{{ App::getLocale() }}/account/order-history">
                                            @lang('a.order_history')
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/{{ App::getLocale() }}/account/edit-profile">
                                            @lang('a.edit_profile')
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/{{ App::getLocale() }}/account/password-change">
                                            @lang('a.password_change')
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/{{ App::getLocale() }}/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            @lang('a.logout')
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            {{ csrf_field() }}
                                        </form>
                                    </li>
                                    @else
                                    <li>
                                        <a href="/{{ App::getLocale() }}/sign-in">
                                            @lang('a.login')
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/{{ App::getLocale() }}/sign-up">
                                            @lang('a.register')
                                        </a>
                                    </li>
                                    @endauth
                                </ul>
                                <!-- .menu / end -->
                            </div>
                        </div>
                    </div>

                    <div class="topbar__item">
                        <div class="topbar-dropdown">
                            <button class="topbar-dropdown__btn" type="button">
                                @lang('a.currency'): <span class="topbar__item-value">{{ strtoupper($currency_current) }}</span>
                                <svg width="7px" height="5px">
                                    <use xlink:href="/images/sprite.svg#arrow-rounded-down-7x5"></use>
                                </svg>
                            </button>
                            <div class="topbar-dropdown__body">
                                <ul class="menu menu--layout--topbar">
                                    @foreach($currencies as $currency)
                                    <li>
                                        <a href="/currency/{{ strtolower($currency->short_name) }}">
                                            {{ $currency->sign }} @lang('a.' .$currency->name)
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="topbar__item">
                        <div class="topbar-dropdown">
                            <button class="topbar-dropdown__btn" type="button">
                                @lang('a.lang'): <span class="topbar__item-value" style="text-transform: uppercase;">{{ App::getLocale() }}</span>
                                <svg width="7px" height="5px">
                                    <use xlink:href="/images/sprite.svg#arrow-rounded-down-7x5"></use>
                                </svg>
                            </button>
                            <div class="topbar-dropdown__body">
                                <ul class="menu menu--layout--topbar  menu--with-icons ">
                                    @foreach($languages as $language)
                                    <li>
                                        <a href="/locale/{{ $language->short }}">
                                            <div class="menu__icon">
                                                <img srcset="{{ asset('/images/flags/'.$language->short.'.png') }} 1x, {{ asset('/images/flags/'.$language->short.'.png') }} 2x"
                                                src="{{ asset('/images/flags/'.$language->short.'.png') }}" alt="@lang('a.select_lang') - {{ $language->name }}" style="height: 25px;">
                                            </div>
                                            {{ $language->name }}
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

        <div class="site-header__middle container">
            <div class="site-header__logo">
                <a href="/{{App::getLocale()}}">
                    <img src="/images/logo-black.png">
                </a>
                <div class="country-select">
                    <a href="javascript:;">
                        <div class="row">
                            <div class="col-12 country-city-selector">
                                <div style="float: left; position: relative;width: 33px;"><img src="/images/location.svg" style="width: 25px;opacity: 0.5"></div>
                                <div style="float: left; position: relative; width: calc(100% - 33px)">
                                    <span id="city-current">{{ App\Language::city() }}</span>
                                    <svg width="7px" height="5px" style="float: left; margin: 10px;opacity: 0.5">
                                        <use xlink:href="/images/sprite.svg#arrow-rounded-down-7x5"></use>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="site-header__search">
                <div class="search">
                    <form class="search__form" action="/{{ App::getLocale() }}/search" onsubmit="$(this).attr('action', '/{{ App::getLocale() }}/search/' + $('.mhsi01-f091safe1').val())">
                        <input class="search__input mhsi01-f091safe1" placeholder="@lang('a.search_placeholder')" type="text" autocomplete="off" pattern="[^()/><\][\\\x22,;|]+" onfocus="$('.search-autocomplete-a').show()">
                        <input type="hidden" name="live" value="false">
                        <button class="search__button" type="submit">
                            <svg width="20px" height="20px">
                                <use xlink:href="/images/sprite.svg#search-20"></use>
                            </svg>
                        </button>
                        <div class="search__border"></div>
                    </form>
                    <div class="search-autocomplete-a">
                        <div>
                            <small class="p-3">@lang('a.search_results')</small>
                        </div>
                        <div class="results" data-nothing="@lang('a.nothing_found')">
                            <div class="data-nothing">@lang('a.search_put')</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-header__phone">
                <div class="site-header__phone-title">@lang('a.tagline')</div>
                <div class="popover-block-container">
                    <button tabindex="0" type="button" class="popover-icon" data-popover-content="#contacts-popover" data-toggle="popover" data-placement="bottom">
                        <div class="site-header__phone-number pr-0 mr-0">
                            <i class="fas fa-phone pr-2" style="color: #cc3333db;"></i>
                            <span class="phone-numbers" style="font-size: 16px;">
                                @foreach($footer_contacts as $key => $contact)
                                    {{$contact->phone}}
                                    @php
                                        break;
                                    @endphp
                                @endforeach
                            </span>
                        </div>
                    </button>
                    <div id="contacts-popover" style="display:none;">
                        <div class="popover-body">
                            @foreach($footer_contacts as $contact)
                                @if($contact->lang == App::getLocale())
                                    <h3 class="city-name">{!! $contact->name !!}</h3>
                                    <div class="mb-3 city-phone fs-normal" style="font-style: normal;">
                                        <a href="tel:{{$contact->phone}}" style="color: #000">{{$contact->phone}}</a>
                                        <br><small><strong class="fs-normal">9:00 - 18:00 (пн-пт)</strong></small>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="countries-container">
            <div class="container" style="max-width: 1199px;">
                <div class="row justify-content-center countries-listing">
                    <div class="col-12">
                        <h2 class="mt-3">@lang('a.choose_country')</h2>
                        <p class="mb-5"><i class="fas fa-truck"></i> @lang('a.all_ua_delivery')</p>
                        <a class="cursor-pointer close-country">&times;</a>
                    </div>
                    <ul class="cities__list col-6 col-md-3">
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.White_Church'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.White_Church'))}}`)" class="cursor-pointer cities__name js-city" data-city="White_Church">@lang('a.White_Church')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Boryspil'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Boryspil'))}}`)" class="cursor-pointer cities__name js-city" data-city="Boryspil">@lang('a.Boryspil')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Cornflowers'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Cornflowers'))}}`)" class="cursor-pointer cities__name js-city" data-city="Cornflowers">@lang('a.Cornflowers')</a>
                        </li>
                        <li class="cities__item cities__item_main">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__(''))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Vinnitsa'))}}`)" class="cursor-pointer cities__name js-city" data-city="Vinnitsa">@lang('a.Vinnitsa')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Dnepr'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Dnepr'))}}`)" class="cursor-pointer cities__name js-city" data-city="Dnepr">@lang('a.Dnepr')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Zhytomyr'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Zhytomyr'))}}`)" class="cursor-pointer cities__name js-city" data-city="Zhytomyr">@lang('a.Zhytomyr')</a>
                        </li>
                        <li class="cities__item cities__item_main">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Zaporozhye'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Zaporozhye'))}}`)" class="cities__name js-city" data-city="Zaporozhye">@lang('a.Zaporozhye')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Hmelnitski'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Hmelnitski'))}}`)" class="cursor-pointer cities__name js-city" data-city="Hmelnitski">@lang('a.Hmelnitski')</a>
                        </li>
                    </ul>
                    <ul class="cities__list col-6 col-md-3">
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Ivano_Frankivsk'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Ivano_Frankivsk'))}}`)" class="cursor-pointer cities__name js-city" data-city="Ivano_Frankivsk">@lang('a.Ivano_Frankivsk')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Ishmael'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Ishmael'))}}`)" class="cursor-pointer cities__name js-city" data-city="Ishmael">@lang('a.Ishmael')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Irpin'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Irpin'))}}`)" class="cursor-pointer cities__name js-city" data-city="Irpin">@lang('a.Irpin')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Kamyanets_Podilsky'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kamyanets_Podilsky'))}}`)" class="cities__name js-city" data-city="Kamyanets_Podilsky">@lang('a.Kamyanets_Podilsky')</a>
                        </li>
                        <li class="cities__item cities__item_main_others">
                            <a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Kiev'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kiev'))}}`)" class="cursor-pointer cities__name js-city _active main_other" data-city="Kiev">
                                <img class="js-city__logo js-city__logo_black" src="/images/logo-black.png">
                                <img class="js-city__logo js-city__logo_white" src="/images/logo-white.png">
                                <span class="js-city__logo_city">@lang('a.Kiev')</span>
                            </a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Korostyshev'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Korostyshev'))}}`)" class="cursor-pointer cities__name js-city" data-city="Korostyshev">@lang('a.Korostyshev')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Kramatorsk'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kramatorsk'))}}`)" class="cursor-pointer cities__name js-city" data-city="Kramatorsk">@lang('a.Kramatorsk')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Kremenchug'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kremenchug'))}}`)" class="cursor-pointer cities__name js-city" data-city="Kremenchug">@lang('a.Kremenchug')</a>
                        </li>
                    </ul>
                    <ul class="cities__list col-6 col-md-3">
                        <li class="cities__item cities__item_main">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Kryvyi_Rih'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kryvyi_Rih'))}}`)" class="cities__name js-city" data-city="Kryvyi_Rih">@lang('a.Kryvyi_Rih')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__(''))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kropyvnytsky'))}}`)" class="cursor-pointer cities__name js-city" data-city="Kropyvnytsky">@lang('a.Kropyvnytsky')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Lutsk'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Lutsk'))}}`)" class="cursor-pointer cities__name js-city" data-city="Lutsk">@lang('a.Lutsk')</a>
                        </li>
                        <li class="cities__item cities__item_main">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Lviv'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Lviv'))}}`)" class="cursor-pointer cities__name js-city" data-city="Lviv">@lang('a.Lviv')</a>
                        </li>
                        <li class="cities__item cities__item_main">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Nikolaev'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Nikolaev'))}}`)" class="cursor-pointer cities__name js-city" data-city="Nikolaev">@lang('a.Nikolaev')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Butts'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Butts'))}}`)" class="cursor-pointer cities__name js-city" data-city="Butts">@lang('a.Butts')</a>
                        </li>
                        <li class="cities__item cities__item_main_others">
                            <a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Odessa'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Odessa'))}}`)" class="cursor-pointer cities__name js-city main_other" data-city="Odessa">
                                <img class="js-city__logo js-city__logo_black" src="/images/logo-black.png">
                                <img class="js-city__logo js-city__logo_white" src="/images/logo-white.png">
                                <span class="js-city__logo_city">@lang('a.Odessa')</span>
                            </a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Poltava'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Poltava'))}}`)" class="cursor-pointer cities__name js-city" data-city="Poltava">@lang('a.Poltava')</a>
                        </li>
                    </ul>
                    <ul class="cities__list col-6 col-md-3">
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Uzhhorod'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Uzhhorod'))}}`)" class="cursor-pointer cities__name js-city" data-city="Uzhhorod">@lang('a.Uzhhorod')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Uman'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Uman'))}}`)" class="cursor-pointer cities__name js-city" data-city="Uman">@lang('a.Uman')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Fastov'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Fastov'))}}`)" class="cursor-pointer cities__name js-city" data-city="Fastov">@lang('a.Fastov')</a>
                        </li>
                        <li class="cities__item cities__item_main">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Kharkov'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kharkov'))}}`)" class="cursor-pointer cities__name js-city" data-city="Kharkov">@lang('a.Kharkov')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Kherson'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Kherson'))}}`)" class="cursor-pointer cities__name js-city" data-city="Kherson">@lang('a.Kherson')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Cherkasy'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Cherkasy'))}}`)" class="cursor-pointer cities__name js-city" data-city="Cherkasy">@lang('a.Cherkasy')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Chernihiv'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Chernihiv'))}}`)" class="cursor-pointer cities__name js-city" data-city="Chernihiv">@lang('a.Chernihiv')</a>
                        </li>
                        <li class="cities__item">
                        	<a href="/{{App::getLocale()}}/in/{{App\Language::transliterate(__('a.Chernivtsi'))}}" onclick="cityRedirect(this, '{{App::getLocale()}}', `{{App\Language::transliterate(__('a.Chernivtsi'))}}`)" class="cursor-pointer cities__name js-city" data-city="Chernivtsi">@lang('a.Chernivtsi')</a>
                        </li>
                    </ul>
              </div>
                <div class="row">
                    <div class="col-12 mt-3">
                        <p>
                            <small style="opacity: 0.7">
                                @lang('a.country_expl1')<br>@lang('a.country_expl2')
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="site-header__nav-panel">
            <div class="nav-panel ">
                <div class="nav-panel__container container">
                    <div class="nav-panel__row">

                        <div class="nav-panel__departments">
                            <div class="departments {{(Request::path() !== 'ru' && Request::path() !== 'ua' ? '' : 'departments--opened departments--fixed')}} {{ (Request::is('ua/in/*') ? 'departments--opened departments--fixed' : '' ) }} {{ (Request::is('ru/in/*') ? 'departments--opened departments--fixed' : '' ) }}" data-departments-fixed-by=".block-slideshow" id="departments-cat-menu" data-token="{{csrf_token()}}" data-locale="{{ App::getLocale() }}">
                                <div class="departments__body">
                                    <div class="departments__links-wrapper">
                                        <ul class="departments__links">
                                            @foreach($categories as $category)
                                            <li class="departments__item" data-category-id="{{ $category->id }}" data-category-link="/{{App::getLocale()}}/products/{{$category->link}}">
                                                <a href="/{{App::getLocale()}}/products/{{$category->link}}">
                                                    <img class="svg" src="{{$category->avatar_icon}}" height="21">
                                                    <span>{{$category->name}}</span>
                                                    <svg class="departments__link-arrow" width="6px" height="9px" style="fill:#ed1c24">
                                                        <use xlink:href="/images/sprite.svg#arrow-rounded-right-6x9"></use>
                                                    </svg>
                                                </a>
                                                <div style="height: 1px; background: #efefef; width: 65%; margin: auto;"></div>
                                                <div class="departments__megamenu departments__subitem{{ $category->id }} departments__megamenu--xl"></div>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button class="departments__button">
                                    <svg class="departments__button-icon" width="18px" height="14px">
                                        <use xlink:href="/images/sprite.svg#menu-18x14"></use>
                                    </svg>
                                    {{ __('a.catalog_big') }}
                                    <svg class="departments__button-arrow" width="9px" height="6px">
                                        <use xlink:href="/images/sprite.svg#arrow-rounded-down-9x6"></use>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="nav-panel__nav-links nav-links">
                            <ul class="nav-links__list">
                                <li class="nav-links__item sale-item">
                                    <a href="http://outlet.duso.ua" target='_blank'>
                                        <span>
                                            @lang('a.outlet')
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-links__item">
                                    <a href="/{{App::getLocale()}}/promo">
                                        <span>
                                            @lang('a.sales')
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-links__item nav-links__item--menu nav-links__item--with-submenu nav-links__item--brands">
                                    <a href="/{{App::getLocale()}}/brands">
                                        <span>
                                            @lang('a.brands')
                                            <svg width="9px" height="6px">
                                                <use xlink:href="/images/sprite.svg#arrow-rounded-down-9x6"></use>
                                            </svg>
                                        </span>
                                    </a>
                                    <div class="nav-links__megamenu brands-megamenu">
                                        <div class="brands-megamenu__columns">
                                            @foreach($menuBrandColumns as $brandColumn)
                                                <ul class="brands-megamenu__column">
                                                    @foreach($brandColumn as $menuBrand)
                                                        <li>
                                                            <a class="brands-megamenu__link" href="/{{App::getLocale()}}/brands/{{$menuBrand->brand_link}}">
                                                                {{$menuBrand->name}}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endforeach
                                        </div>
                                    </div>
                                </li>
                                <li class="nav-links__item ">
                                    <a href="https://consulting.duso.ua">
                                        <span>
                                            @lang('a.consulting')
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-links__item ">
                                    <a href="https://consulting.duso.ua/obuchenie">
                                        <span>
                                            @lang('a.study')
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-links__item ">
                                    <a href="/{{ App::getLocale() }}/blog">
                                        <span>
                                            @lang('a.blog')
                                        </span>
                                    </a>
                                </li>
                                <li class="nav-links__item ">
                                    <a href="/{{App::getLocale()}}/service">
                                        <span>
                                            @lang('a.service_repairs')
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="nav-panel__indicators">
                            <div class="indicator">
                                <a href="/{{App::getLocale()}}/compare" class="indicator__button" data-toggle="tooltip" title="@lang('a.product_addcompare')">
                                    <span class="indicator__area">
                                        <svg width="20px" height="20px">
                                            <use xlink:href="/images/sprite.svg#menu-18x14"></use>
                                        </svg>
                                        <!-- <span class="indicator__value my-wishes">0</span> -->
                                    </span>
                                </a>
                            </div>
                            <div class="indicator">
                                <a href="/{{App::getLocale()}}/wishlist" class="indicator__button" data-toggle="tooltip" title="@lang('a.wishlist')">
                                    <span class="indicator__area">
                                        <svg width="20px" height="20px">
                                            <use xlink:href="/images/sprite.svg#heart-20"></use>
                                        </svg>
                                        <span class="indicator__value my-wishes">0</span>
                                    </span>
                                </a>
                            </div>
                            <div class="indicator indicator--trigger--click cart-fast-preview" style="position: relative;">
                                <a href="/{{App::getLocale()}}/cart" class="indicator__button" onclick="$(this).find('.indicator__value').show()" data-toggle="tooltip" title="@lang('a.cart')">
                                    <span class="indicator__area">
                                        <svg width="20px" height="20px">
                                            <use xlink:href="/images/sprite.svg#cart-20"></use>
                                        </svg>
                                        <span class="indicator__value">0</span>
                                    </span>
                                </a>

                                <div class="indicator__dropdown">
                                    <div class="dropcart">
                                        <div class="dropcart__products-list" style="max-height: 350px;overflow-y: scroll;"></div>
                                        <div class="show-empty-cart" style="display: none;">
                                            <h3 style="font-size: 17px;padding-left: 37px;">@lang('a.empty_cart')</h3>
                                            <img src="/images/empty-cart.png" style="width: 100%;padding: 10px 10px 10px 50px;">
                                        </div>
                                        <div class="dropcart__totals">
                                            <table>
                                                <tr>
                                                    <th>@lang('a.total_prods')</th>
                                                    <td>@lang('a.positions_c') <span class="indicator__value2">0</span></td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('a.total')</th>
                                                    <td><span class="cart-amount">0.00</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="dropcart__buttons">
                                            <a class="btn btn-primary" href="/{{ App::getLocale() }}/cart">@lang('a.order_c')</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="header-overlay"></div>

