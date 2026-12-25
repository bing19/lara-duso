@php
	$currency_current = App\Currency::curCurrency();
	$categories = App\Category::getCategories('duso');
	$currencies = App\Currency::getCurrencies();
	$languages = App\Language::getLanguages();
	$featured = App\Product::getTopProds('duso');
	$footer_contacts = json_decode(DB::table('site_options')->where('option_key', 'footermenu1')->where('source', 'duso')->value('option_value'));
	$footer_social = json_decode(DB::table('site_options')->where('option_key', 'social')->where('source', 'duso')->value('option_value'));
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ua' ? 'uk' : app()->getLocale() }}" dir="ltr">
<head>
    <title>404 - @lang('a.nothing_found') - {{ env('APP_NAME') }} - @lang('a.tagline')</title>
    @yield('meta')
    @include('layouts.inc.head')
</head>

<body>
    @include('layouts.inc.quickview')
    @include('layouts.inc.mobileheader')

    <div class="site">
        @include('layouts.inc.header')
        <div class="site__body">
            <div class="block">
				<div class="container">
					<div class="not-found">
						<div class="not-found__404">
							@lang('a.oh_error') 404
						</div>
						<div class="not-found__content">
							<h1 class="not-found__title" style="font-size: 27px;">@lang('a.nothing_found')</h1>
							<p class="not-found__text">
								@lang('a.try_search')
							</p>
						</div>
					</div>
				</div>
			</div>
        </div>
        @include('layouts.inc.footer')
    </div>
    <div class="hover-overlay"></div>
</body>

<script src="/vendor/desoslide/jquery.desoslide.min.js"></script>
<script src="/js/helpers.js"></script>
<script src="/js/geo.js" async></script>
@yield('scripts')
</html>
