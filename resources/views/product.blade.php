@extends('layouts.catalog')

@section('title'){{$product->title}} | @endsection
@php $brand = DB::table('brands_translations')->where('brand_id', $product->brand_id)->where('lang', App::getLocale())->value('name'); @endphp

@section('meta')
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
	<meta property="og:title" content="{{$product->title}}"/>
	<meta property="description" content="{{$product->short_descr}}"/>
	<meta property="og:url" content="{{\Request::url()}}"/>
	<meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
	<meta property="og:image" content="{{ $product->avatar_cube }}"/>
	<meta property="og:image:width" content="1024">
	<meta property="og:image:height" content="768">
	<script type="application/ld+json">
	{
		"@context": "http://schema.org",
		"@type": "Product",
		"aggregateRating": {
			"@type": "AggregateRating",
			"ratingValue": "{{$product->rating}}",
			"reviewCount": "{{$product->reviewCount}}"
		},
		"name": "{{$product->title}}",
		"description": "{{mb_substr(strip_tags($product->full_descr),0,200,'UTF-8')}}",
		"image": "{{env('APP_URL')}}/{{ $product->avatar_cube }}",
		"category": "{{ DB::table('categories_translations')->where('lang', App::getLocale())->where('category_id', array_reverse(json_decode($product->categories))[0])->value('name') }}",
		"brand": "{{ $brand }}",
		"sku": "{{$product->title}}",
		"gtin12": "{{$product->title}}",
		"gtin8": "{{$product->title}}",
		"productID": "{{$product->link}}",
		"offers": {
			"@type": "Offer",
			"url": "{{\Request::url()}}",
			"availability": "http://schema.org/InStock",
			"price": "{{$product->price}}",
			"priceValidUntil": "{{ date('Y-m-d', strtotime($product->created_at . " + 365 day")) }}",
			"priceCurrency": "@lang('a.check_the_price')"
		},

		@if(!$comments->isEmpty())
			@php $numItems = count($comments); @endphp
			"review": [
			@foreach($comments as $k => $comment)
				{
					"@type": "Review",
					"author": "{{ $comment->user_name }}",
					"datePublished": "{{ Carbon\Carbon::parse($comment->created_at)->format('Y-m-d') }}",
					"description": "{{ $comment->message }}",
					"name": "@lang('a.comment_from') {{ $comment->user_name }}",
					"reviewRating": {
						"@type": "Rating",
						"bestRating": "5",
						"ratingValue": "{{$comment->stars}}",
						"worstRating": "1"
					}
				} @if($k+1 !== $numItems) {{','}} @endif
			@endforeach
	  	]
		@endif
	}
	</script>
@endsection
@section('content')
	@component('components.breadcrumbs', ['lnk' => $product->link ?? '', 'by' => 'prod']) @endcomponent
	<div class="block block-white pt-3">
		<div class="container">
			<div class="product product--layout--standard" data-layout="standard">
				<div class="product__content">

					<div class="product__gallery mb-4 data-sticky-container" style="position: relative">
						<div id="gallery" style="display:none">
							<img alt="{{$product->title}}" data-image="{{ $product->avatar_cube }}">
							@foreach(json_decode($product->slides) as $key => $slide)
								<img alt="{{$product->title}} - @lang('a.photo') {{$key+1}} | {{ env('APP_NAME') }}" data-image="{{$slide->image}}">
							@endforeach

							@if($product->prod_video)
								<div alt="{{$product->title}} - @lang('a.video_ap')" data-type="youtube" data-videoid="{{ str_replace('https://youtu.be/', '', str_replace('https://www.youtube.com/watch?v=', '', $product->prod_video)) }}"></div>
							@endif
						</div>
					</div>

					<div class="product__info">
						<h1 class="product__name">
							{{$product->title}}
							<!-- <a href="#" class="product-benefits-img">
								<img src="/images/logos/p-01.png" alt="Celebrity Prime E. Скидка для постоянных клиентов. DUSO - Создаем beauty-бизнес для вас" title="Celebrity Prime E. Скидка для постоянных клиентов. DUSO - Создаем beauty-бизнес для вас">
							</a>
							<a href="#" class="product-benefits-img">
								<img src="/images/logos/p-02.png" alt="Celebrity Prime E. Получите 12 месяцев сервисного обслуживания в подарок. DUSO - Создаем beauty-бизнес для вас" title="Celebrity Prime E. Получите 12 месяцев сервисного обслуживания в подарок. DUSO - Создаем beauty-бизнес для вас">
							</a>
							<a href="#" class="product-benefits-img">
								<img src="/images/logos/p-03.png" alt="Celebrity Prime E. Доставим бесплатно по вашему адресу. DUSO - Создаем beauty-бизнес для вас" title="Celebrity Prime E. Доставим бесплатно по вашему адресу. DUSO - Создаем beauty-бизнес для вас">
							</a> -->
						</h1>
						<div class="mb-2">
							<!-- <a href="#" class="product-benefits-img">
								<img src="/images/logos/p-01.png" alt="Celebrity Prime E. Скидка для постоянных клиентов. DUSO - Создаем beauty-бизнес для вас" title="Celebrity Prime E. Скидка для постоянных клиентов. DUSO - Создаем beauty-бизнес для вас">
							</a>
							<a href="#" class="product-benefits-img">
								<img src="/images/logos/p-02.png" alt="Celebrity Prime E. Получите 12 месяцев сервисного обслуживания в подарок. DUSO - Создаем beauty-бизнес для вас" title="Celebrity Prime E. Получите 12 месяцев сервисного обслуживания в подарок. DUSO - Создаем beauty-бизнес для вас">
							</a>
							<a href="#" class="product-benefits-img">
								<img src="/images/logos/p-03.png" alt="Celebrity Prime E. Доставим бесплатно по вашему адресу. DUSO - Создаем beauty-бизнес для вас" title="Celebrity Prime E. Доставим бесплатно по вашему адресу. DUSO - Создаем beauty-бизнес для вас">
							</a> -->
						</div>
						<div class="product__rating">
							<div class="product__rating-stars">
								<div class="rating">
									<div class="rating__body">
										@for($i = 1; $i <= round($product->rating, 0); $i++)
										<svg class="rating__star rating__star--active" width="13px" height="12px">
											<g class="rating__fill">
												<use xlink:href="/images/sprite.svg#star-normal"></use>
											</g>
											<g class="rating__stroke">
												<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
											</g>
										</svg>
										@endfor

										@for($a = 1; $a <= 5-round($product->rating, 0); $a++)
										<svg class="rating__star rating__star--active" width="13px" height="12px">
											<g class="rating__fill" style="color: #ccc;fill: #ccc;">
												<use xlink:href="/images/sprite.svg#star-normal"></use>
											</g>
											<g class="rating__stroke">
												<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
											</g>
										</svg>
										@endfor
									</div>
								</div>
							</div>
							<div class="product__rating-legend">
								<a href="#tab-reviews" onclick="checkTabsActive('tab-reviews')">
									@if(substr($product->reviewCount, -1) == 1)
										{{ $product->reviewCount }} @lang('a.reviews1')
									@elseif(substr($product->reviewCount, -1) > 1 && substr($product->reviewCount, -1) < 5)
										{{ $product->reviewCount }} @lang('a.reviews4')
									@else
										{{ $product->reviewCount }} @lang('a.reviews')
									@endif
								</a>
							</div>
						</div>
						@if($product->variations !== [])
						<div class="product__variations row mt-3 mb-3">
							<div class="col-12">
								@foreach($product->variations as $var)
								<div style="height: 60px; width: 60px; border-radius: 4px; float: left;box-shadow: 0 0 4px #0000002b;" 
									class="p-2 mr-2 mb-2" 
									data-toggle="popover" 
									data-placement="right" 
									title="{{$var['title']}}" 
									data-trigger="hover" 
									data-html="true" 
									data-content="
										<div>
											<b>{{$var['title']}}</b> {{$var['short_descr']}}
										</div>
										<div>
											@for($i = 1; $i <= $var['rating']; $i++)
												<i class='fa fa-star text-warning'></i>
											@endfor
										</div>
										<br>
										<div>
											<strong>{{$var['price']}} {{$currency_current}}</strong>
										</div>
									"
									data-content="{{$var['price']}}" 
									data-original-title="{{$var['title']}}">
									<a href="/{{App::getLocale()}}/product/{{$var['link']}}">
										<img class="lazy" src="/images/preloader.gif" data-src="{{$var['avatar_cube']}}" width="100%" alt="{{$var['title']}} {{env('APP_NAME')}} - @lang('a.tagline')">
									</a>
								</div>
								@endforeach
							</div>
						</div>
						@endif
						<div class="product__wishlist-compare">
							<button type="button" class="btn btn-sm btn-light btn-svg-icon" data-toggle="tooltip" data-placement="right" title="Wishlist">
								<svg width="16px" height="16px">
									<use xlink:href="/images/sprite.svg#wishlist-16"></use>
								</svg>
							</button>
							<button type="button" class="btn btn-sm btn-light btn-svg-icon" data-toggle="tooltip" data-placement="right" title="Compare">
								<svg width="16px" height="16px">
									<use xlink:href="/images/sprite.svg#compare-16"></use>
								</svg>
							</button>
						</div>

						<div class="product__description">
							{!!$product->full_descr!!}
							<div class="product__description-read-more">
								<a href="#tab-description" onclick="checkTabsActive('tab-description')" style="position: absolute;bottom: 0;">@lang('a.more')</a>
							</div>
						</div>

						<ul class="product__meta">
							<li class="product__meta-availability">
								@lang('a.product_availability'): 
								<span class="text-success">@lang('a.product_onstock')</span>
							</li>
							<li>
								@lang('a.product_brand'): 
								<a href="/{{App::getLocale()}}/products?brand={{ strtolower($brand) }}">{{$brand}}</a>
							</li>
							<li>
								@lang('a.product_sku'): 
								{{ $product->title }}
							</li>
						</ul>
					</div>
							
					<div class="product__sidebar">
						<div class="product__availability">
							@lang('a.product_availability'): <span class="text-success">@lang('a.product_onstock')</span>
						</div>
						<div class="product__prices">
							@php $prica_array = []; @endphp  <!-- 99,81 -->
							@if(in_array($product->id, $prica_array))
								@if($product->special_price > 0)
									<div style="position: absolute;font-size: 14px;margin-top: -7px;">
										{{$product->price}} @lang('a.check_the_price')
										<div style="width: 90%;height: 2px;background: #b46e00cc;position: absolute;transform: rotate(11deg);margin-top: -11px;"></div>
									</div>
								@endif
								@if($product->special_price > 0)
									{{ $product->special_price ?? '<small style="color: slategrey;">' . __('a.check_the_price') . '</small>'}}
								@else
									{{ $product->price ?? '<small style="color: slategrey;">' . __('a.check_the_price') . '</small>'}}
								@endif
							@else

								<small style="color: slategrey;">@lang('a.check_the_price')</small>
							@endif
							<div class="product-button-container">

				            <!-- <a href="javascript:;" class="product-button compare-btn-m" data-compare="{{$product->link}}" data-notinalist="fa-balance-scale" data-inalist="fa-balance-scale-left">
				                <i class="fas fa-balance-scale"></i>
				            </a>
				            <a href="javascript:;" class="product-button animated tada" data-wish="{{$product->link}}" onclick="rWishzVLXkWJjr12D5AEda5D('{{$product->link}}', this)" style="position: relative;">
				                <i class="far fa-heart"></i>
				                <i class="fas fa-heart"></i>
				            </a> -->
						</div>

						<div class="product__options">
							<div class="form-group product__option">
								<label class="product__option-label" for="product-quantity">@lang('a.add_p_tocart')</label>
								<div class="product__actions">
									<a href="javascript:;" class="product-button product-card__addtocart product__actions-item product__actions-item--addtocart" data-lnk="{{ $product->link }}" style="max-height: 52px;width: 150px;padding: 10px 25px;background:#cc3333;color: white;border-radius: 4px;margin-right: 15px;">
										<div style="font-weight: 500;float: left" class="buy-text" data-bought="@lang('a.add_to_cart')" data-buy="@lang('a.add_to_cart')">@lang('a.add_to_cart')</div>
										<i class="fas fa-shopping-basket cart-update" style="float: left;margin-top: 5px;margin-left: 7px;"></i>
									</a>
									<div style="margin-top: -7px;position: relative;">
										<input type="hidden" name="p" value="{{ $product->link }}">
										<textarea class="d-none" id="rate-text" name="text"></textarea>
										<input type="hidden" id="rate-email" name="email">
										<input type="hidden" id="rate-author" name="author">
										<input type="hidden" name="type" value="product">
										<input type="hidden" name="stars" id="starts-rate" value="5">
										<div class="form-group">
											<a class="stars" href="#tab-reviews" onclick="checkTabsActive('tab-reviews')">
												<input class="star star-5" type="radio" name="star"/>
												<label class="star star-5"></label>
												<input class="star star-4" type="radio" name="star"/>
												<label class="star star-4"></label>
												<input class="star star-3" type="radio" name="star"/>
												<label class="star star-3"></label>
												<input class="star star-2" type="radio" name="star"/>
												<label class="star star-2"></label>
												<input class="star star-1" type="radio" name="star"/>
												<label class="star star-1"></label>
											</a>
										</div>
										<a href="javascript:;" id="rate-send" data-sent="d" style="position: absolute;top: 0;right: 0; display: none;"><i class="fa fa-check"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>


			<div class="product-tabs">
				<div class="product-tabs__list">
					<a href="#tab-description" class="product-tabs__item product-tabs__item--active" style="white-space: nowrap;">@lang('a.product_tabdescr')</a>
					@if(json_decode($product->chars_json) !== null && json_decode($product->chars_json) !== [])
					<a href="#tab-specification" class="product-tabs__item" style="white-space: nowrap;">@lang('a.product_tabspecs')</a>
					@endif
					<a href="#tab-reviews" class="product-tabs__item" style="white-space: nowrap;">@lang('a.product_tabreviews')</a>
				</div>
				<div class="product-tabs__content">
					<div class="product-tabs__pane product-tabs__pane--active" id="tab-description">
						<div class="row">
							@if(json_decode($product->landing_json) !== null && json_decode($product->landing_json) !== '' && json_decode($product->landing_json) !== [])
							<div class="col-12 mb-2">
								<div class="row landing-container">
								@foreach(json_decode($product->landing_json) as $section)
									@if($section->block_id == '1')
									<div class="col-12">
										<div class="row">
											<div class="col-12 align-self-center p-0" style="margin-bottom:30px;">
												<div style="text-align: center;color: {{ $section->text_color ?? '#fff' }}">
													<img src="{{ $section->input }}" style="max-width: 100%">
													<h2 class="text-center">{{ (App::getLocale() == 'ru' ? $section->head_ru : $section->head_ua) }}</h2>
													<p class="text-center">{!! (App::getLocale() == 'ru' ? $section->subhead_ru : $section->subhead_ua) !!}</p>
												</div>
											</div>
										</div>
									</div>
									@elseif($section->block_id == '2')
									<div class="col-12" style="background: url({{ $section->input }}); background-size: cover;">
										<div class="row">
											<div class="col-12 col-md-6 align-self-center p-5">
												<div style="color: {{ $section->text_color ?? '#fff' }}">
													<h2 class="text-center">{{ (App::getLocale() == 'ru' ? $section->head_ru : $section->head_ua) }}</h2>
													<p class="text-center">{{ (App::getLocale() == 'ru' ? $section->subhead_ru : $section->subhead_ua) }}</p>
												</div>
											</div>
										</div>
									</div>
									@elseif($section->block_id == '3')
									<div class="col-12" style="background: url({{ $section->input }}); background-size: cover;">
										<div class="row">
											<div class="col-12 col-md-6 align-self-center p-5">
												<div style="color: {{ $section->text_color ?? '#fff' }}">
													<h2 class="text-center text-md-left">{{ (App::getLocale() == 'ru' ? $section->head_ru : $section->head_ua) }}</h2>
													<p class="text-center text-md-left">{{ (App::getLocale() == 'ru' ? $section->subhead_ru : $section->subhead_ua) }}</p>
												</div>
											</div>
											<div class="col-12 col-md-6 d-none d-md-block" style="min-height: 350px;height:{{ $section->fixed_height . 'px' ?? '' }}"></div>
										</div>
									</div>
									@elseif($section->block_id == '4')
									<div class="col-12" style="background: url({{ $section->input }}); background-size: cover;">
										<div class="row">
											<div class="col-12 col-md-6 d-none d-md-block" style="min-height: 350px;height:{{ $section->fixed_height . 'px' ?? '' }}"></div>
											<div class="col-12 col-md-6 align-self-center p-5">
												<div style="color: {{ $section->text_color ?? '#fff' }}">
													<h2 class="text-center text-md-left">{{ (App::getLocale() == 'ru' ? $section->head_ru : $section->head_ua) }}</h2>
													<p class="text-center text-md-left">{{ (App::getLocale() == 'ru' ? $section->subhead_ru : $section->subhead_ua) }}</p>
												</div>
											</div>
										</div>
									</div>
									@elseif($section->block_id == '5')
									<div class="col-12" style="margin-bottom:30px;">
										<div class="row">
											<div class="col-12 col-md-6 align-self-center p-2 flex-order-second" style="color: {{ $section->text_color ?? '#000' }}">
												<h2 class="text-center text-md-left">{{ (App::getLocale() == 'ru' ? $section->head_ru : $section->head_ua) }}</h2>
												<p class="text-md-left">{!! (App::getLocale() == 'ru' ? $section->subhead_ru : $section->subhead_ua) !!}</p>
											</div>
											<div class="col-12 col-md-6 flex-order d-md-block" style="height:{{ $section->fixed_height . 'px' ?? '' }}">
												<img src="{{ $section->input }}" style="width: 100%; {{($section->fixed_height !== '' ? '-webkit-transform: translateY(50%);transform: translateY(50%);' : '')}}">
											</div>
										</div>
									</div>
									@elseif($section->block_id == '6')
									<div class="col-12">
										{!! (App::getLocale() == 'ru' ? $section->subhead_ru : $section->subhead_ua) !!}
									</div>
									@elseif($section->block_id == '7')
									<div class="col-12" style="margin-bottom:30px;">
										<div class="row">
											<div class="col-12 col-md-6 d-md-block" style="height:{{ $section->fixed_height . 'px' ?? '' }}">
												<img src="{{ $section->input }}" style="width: 100%; {{($section->fixed_height !== '' ? '-webkit-transform: translateY(50%);transform: translateY(50%);' : '')}}">
											</div>
											<div class="col-12 col-md-6 align-self-center p-2" style="color: {{ $section->text_color ?? '#000' }}">
												<h2 class="text-center text-md-left">{{ (App::getLocale() == 'ru' ? $section->head_ru : $section->head_ua) }}</h2>
												<p class="text-center text-md-left">{!! (App::getLocale() == 'ru' ? $section->subhead_ru : $section->subhead_ua) !!}</p>
											</div>
										</div>
									</div>
									@elseif($section->block_id == '8')
									<div class="col-12">
										<img src="{{ $section->input }}" style="width: 100%">
									</div>
									@endif
								@endforeach
								<div style="height: 2px; background: #f0f0f0; width: 100%"></div>
								</div>
							</div>
							@endif
							<div class="col-md-7 mt-4">
								<h2>@lang('a.product_tabdescr') {{ $product->title }}</h2>
								{!!$product->full_descr!!}
							</div>
							<div class="col-xl-2 d-none d-xl-block mt-4"></div>
							<div class="col-md-5 col-xl-3 d-none d-md-block mt-4" style="border-left: 1px solid #e3e3e3;">
								<div class="pl-4">
									<h2>{{$product->title}}</h2>
									<div class="product__rating-stars">
										<div class="rating">
											<div class="rating__body">
												@for($i = 1; $i <= round($product->rating, 0); $i++)
												<svg class="rating__star rating__star--active" width="13px" height="12px">
													<g class="rating__fill">
														<use xlink:href="/images/sprite.svg#star-normal"></use>
													</g>
													<g class="rating__stroke">
														<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
													</g>
												</svg>
												@endfor

												@for($a = 1; $a <= 5-round($product->rating, 0); $a++)
												<svg class="rating__star rating__star--active" width="13px" height="12px">
													<g class="rating__fill" style="color: #ccc;fill: #ccc;">
														<use xlink:href="/images/sprite.svg#star-normal"></use>
													</g>
													<g class="rating__stroke">
														<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
													</g>
												</svg>
												@endfor
											</div>
										</div>
									</div>
									<img alt="{{$product->title}}" src="{{ $product->avatar_cube }}" style="width: 100%">
									<div class="product__options">
										<div class="form-group product__option">
											<label class="product__option-label" for="product-quantity">@lang('a.add_p_tocart')</label>
											<div class="product__actions">
												<div style="width: 100%">
													<a href="javascript:;" class="product-button product-card__addtocart product__actions-item product__actions-item--addtocart" data-lnk="{{ $product->link }}" style="max-height: 52px;width: 139px;padding: 5px 19px;background:#cc3333;color: white;border-radius: 4px;">
														<div style="font-weight: 500;float: left" class="buy-text" data-bought="@lang('a.add_to_cart')" data-buy="@lang('a.add_to_cart')">@lang('a.add_to_cart')</div>
														<i class="fas fa-shopping-basket cart-update" style="float: left;margin-top: 5px;margin-left: 7px;"></i>
													</a>
												</div>
												<div class="product__prices pl-1">
													{{--
													@if($product->special_price > 0)
													<div style="position: absolute;font-size: 14px;margin-top: -7px;">
														{{$product->price}} @lang('a.check_the_price')
														<div style="width: 90%;height: 2px;background: #b46e00cc;position: absolute;transform: rotate(11deg);margin-top: -11px;"></div>
													</div>
													@endif
													@if($product->special_price > 0)
													{{ $product->special_price ?? '<small style="color: slategrey; text-transform: uppercase;">' . __('a.check_the_price') . '</small>'}}
													@else
													{{ $product->price ?? '<small style="color: slategrey; text-transform: uppercase;">' . __('a.check_the_price') . '</small>'}}
													@endif
													--}}
													<small style="color: slategrey; text-transform: uppercase;">@lang('a.check_the_price')</small>
													<ul style="font-size: 13px;padding: 0;list-style: none;font-weight: 300;">
														<li class="product__meta-availability">
															<strong>@lang('a.product_availability'):</strong>
															<span class="text-success">@lang('a.product_onstock')</span>
														</li>
														<li><strong>@lang('a.product_brand'):</strong> <a href="/{{App::getLocale()}}/products?brand={{ strtolower($brand) }}">{{$brand}}</a></li>
														<li><strong>@lang('a.product_sku'):</strong> {{ $product->title }}</li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					@if(json_decode($product->chars_json) !== null && json_decode($product->chars_json) !== [])
					<div class="product-tabs__pane" id="tab-specification">
						<div class="spec__section">
							@foreach(json_decode($product->chars_json) as $char)
								@if(App::getLocale() == 'ru')
									<div class="spec__row">
										<div class="spec__name">{{ $char->charsname_ru }}</div>
										<div class="spec__value">{{ $char->charsval_ru }}</div>
									</div>
								@elseif(App::getLocale() == 'ua')
									<div class="spec__row">
										<div class="spec__name">{{ $char->charsname_ua }}</div>
										<div class="spec__value">{{ $char->charsval_ua }}</div>
									</div>
								@endif
							@endforeach
						</div>
					</div>
					@endif
					<div class="product-tabs__pane" id="tab-reviews">
						<div class="row">
							<div class="col-md-7 mt-4">
								<div class="reviews-view">
									<div class="reviews-view__list">
										<div class="reviews-list">
											<ol class="reviews-list__content">
												@if(!$comments->isEmpty())
												@foreach($comments as $comment)
												<li class="reviews-list__item">
													<div class="review">
														<div class="review__avatar"><img src="/images/avatar.jpg" alt=""></div>
														<div class="review__content">
															<div class="review__author">{{ $comment->user_name }}</div>
															<div class="review__rating">
																<div class="rating">
																	<div class="rating__body">
																		@for($i = 1; $i <= round($comment->stars, 0); $i++)
																		<svg class="rating__star rating__star--active" width="13px" height="12px">
																			<g class="rating__fill">
																				<use xlink:href="/images/sprite.svg#star-normal"></use>
																			</g>
																			<g class="rating__stroke">
																				<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
																			</g>
																		</svg>
																		@endfor

																		@for($a = 1; $a <= 5-round($comment->stars, 0); $a++)
																		<svg class="rating__star rating__star--active" width="13px" height="12px">
																			<g class="rating__fill" style="color: #ccc;fill: #ccc;">
																				<use xlink:href="/images/sprite.svg#star-normal"></use>
																			</g>
																			<g class="rating__stroke">
																				<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
																			</g>
																		</svg>
																		@endfor
																		<span style="font-size: 13px;font-weight: 500;padding-left: 4px;margin-top: -3px;">{{$product->title}}</span>
																	</div>
																</div>
															</div>
															<div class="review__text">{{ $comment->message }}</div>
															<div class="review__date">{{ Carbon\Carbon::parse($comment->created_at)->format('m/d/Y h:i') }}</div>
														</div>
													</div>
												</li>
												@endforeach
												@else
												<p>@lang('a.no_comments')</p>
												@endif
											</ol>
										</div>
										<div class="mt-3" id="new-comment">
											<div class="alert alert-lg alert-info" style="display: none;"></div>
											<h3 class="reviews-view__header m-0">@lang('a.comment_create')</h3>
											<div class="mb-4">@lang('a.comment_create_d')</div>
											@csrf
											<input type="hidden" name="p" value="{{ $product->link }}">
											<input type="hidden" name="type" value="product">
											<input type="hidden" name="stars" id="starts-review" value="5">
											<div class="form-group">
												<div class="stars">
													<input class="star star-5" id="star-05" type="radio" checked name="star2" onclick="$('#starts-review').val('5')" />
													<label class="star star-5" for="star-05"></label>
													<input class="star star-4" id="star-04" type="radio" name="star2" onclick="$('#starts-review').val('4')" />
													<label class="star star-4" for="star-04"></label>
													<input class="star star-3" id="star-03" type="radio" name="star2" onclick="$('#starts-review').val('3')" />
													<label class="star star-3" for="star-03"></label>
													<input class="star star-2" id="star-02" type="radio" name="star2" onclick="$('#starts-review').val('2')" />
													<label class="star star-2" for="star-02"></label>
													<input class="star star-1" id="star-01" type="radio" name="star2" onclick="$('#starts-review').val('1')" />
													<label class="star star-1" for="star-01"></label>
												</div>
											</div>
											<div class="form-row">
												<div class="form-group col-md-6">
													<label for="review-author">@lang('a.name')</label>
													<input type="text" class="form-control" id="review-author" name="author" placeholder="@lang('a.name')" value="{{ Auth::user()->name ?? '' }}">
												</div>
												<div class="form-group col-md-6">
													<label for="review-email">@lang('a.email')</label>
													<input type="text" class="form-control" id="review-email" name="email" placeholder="@lang('a.email')" value="{{ Auth::user()->email ?? '' }}">
												</div>
											</div>
											<div class="form-group">
												<label for="review-text">@lang('a.comment')</label>
												<textarea class="form-control" id="review-text" name="text" rows="6" placeholder="@lang('a.comment')"></textarea>
											</div>
											<div class="form-group mb-0">
												<button type="submit" class="btn btn-primary btn-lg">@lang('a.comment_create_b')</button>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 mt-4 d-none d-xl-block"></div>
							<div class="col-md-5 mt-4 col-xl-3 d-none d-md-block" style="border-left: 1px solid #e3e3e3;">
								<div class="pl-4">
									<h2>{{$product->title}}</h2>
									<div class="product__rating-stars">
										<div class="rating">
											<div class="rating__body">
												@for($i = 1; $i <= round($product->rating, 0); $i++)
												<svg class="rating__star rating__star--active" width="13px" height="12px">
													<g class="rating__fill">
														<use xlink:href="/images/sprite.svg#star-normal"></use>
													</g>
													<g class="rating__stroke">
														<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
													</g>
												</svg>
												@endfor

												@for($a = 1; $a <= 5-round($product->rating, 0); $a++)
												<svg class="rating__star rating__star--active" width="13px" height="12px">
													<g class="rating__fill" style="color: #ccc;fill: #ccc;">
														<use xlink:href="/images/sprite.svg#star-normal"></use>
													</g>
													<g class="rating__stroke">
														<use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
													</g>
												</svg>
												@endfor
											</div>
										</div>
									</div>
									<img alt="{{$product->title}}" src="{{ $product->avatar_cube }}" style="width: 100%">
									<div class="product__options">
										<div class="form-group product__option">
											<label class="product__option-label" for="product-quantity">@lang('a.add_p_tocart')</label>
											<div class="product__actions">
												<div style="width: 100%">
													<a href="javascript:;" class="product-button product-card__addtocart product__actions-item product__actions-item--addtocart" data-lnk="{{ $product->link }}" style="max-height: 52px;width: 139px;padding: 5px 19px;background:#cc3333;color: white;border-radius: 4px;">
														<div style="font-weight: 500;float: left" class="buy-text" data-bought="@lang('a.add_to_cart')" data-buy="@lang('a.add_to_cart')">@lang('a.add_to_cart')</div>
														<i class="fas fa-shopping-basket cart-update" style="float: left;margin-top: 5px;margin-left: 7px;"></i>
													</a>
												</div>
												<div class="product__prices pl-1">
													{{--
													@if($product->special_price > 0)
													<div style="position: absolute;font-size: 14px;margin-top: -7px;">
														{{$product->price}} @lang('a.check_the_price')
														<div style="width: 90%;height: 2px;background: #b46e00cc;position: absolute;transform: rotate(11deg);margin-top: -11px;"></div>
													</div>
													@endif
													@if($product->special_price > 0)
													{{ $product->special_price ?? '<small style="color: slategrey; text-transform: uppercase;">' . __('a.check_the_price') . '</small>'}}
													@else
													{{ $product->price ?? '<small style="color: slategrey; text-transform: uppercase;">' . __('a.check_the_price') . '</small>'}}
													@endif
													--}}
													<small style="color: slategrey; text-transform: uppercase;">@lang('a.check_the_price')</small>
													<ul style="font-size: 13px;padding: 0;list-style: none;font-weight: 300;">
														<li class="product__meta-availability">
															<strong>@lang('a.product_availability'):</strong>
															<span class="text-success">@lang('a.product_onstock')</span>
														</li>
														<li><strong>@lang('a.product_brand'):</strong> <a href="/{{App::getLocale()}}/products?brand={{ strtolower($brand) }}">{{$brand}}</a></li>
														<li><strong>@lang('a.product_sku'):</strong> {{ $product->title }}</li>
													</ul>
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

			@if($product->similar !== [])
			<div class="block block-products-carousel block-similared mt-4" data-layout="grid-5">
				<div class="block-products-carousel__slider">
					<div class="block-header">
						<h3 class="block-header__title">@lang('a.usually_buying')</h3>
						<div class="block-header__divider"></div>
						<div class="block-header__arrows-list">
							<button class="block-header__arrow block-header__arrow--left" type="button">
								<svg width="7px" height="11px">
									<use xlink:href="/images/sprite.svg#arrow-rounded-left-7x11"></use>
								</svg>
							</button>
							<button class="block-header__arrow block-header__arrow--right" type="button">
								<svg width="7px" height="11px">
									<use xlink:href="/images/sprite.svg#arrow-rounded-right-7x11"></use>
								</svg>
							</button>
						</div>
					</div>
					<div class="block-products-carousel__preloader"></div>
					<div class="owl-carousel">
						@foreach($product->similar as $prod)
						<div class="block-products-carousel__column">
							<div class="block-products-carousel__cell">
								@component('components.product', 
									[
										'title' => $prod['title'],
										'link' => $prod['link'],
										'pic' => $prod['avatar_cube'],
										'additional' => $product,
										'currency_current' => $currency_current
									]
								)
								@endcomponent
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
			@endif
		</div>
		<div class="pt-4 p-0" style="height: 150px;">
			@include('layouts.inc.brands')
		</div>
	</div>
	@include('components.carousel')
@endsection
@section('scripts')
	<script src='/js/unitegallery.min.js'></script>
	<script src='/js/ug-theme-compact.js'></script>
	<script>
		jQuery(document).ready(function(){
			jQuery("#gallery").unitegallery({
				slider_zoom_max_ratio: 2,
				slider_scale_mode: "fit",
				gallery_theme: "compact"
			});
			$('span.click-after').click(function(){
				$('.ug-arrow-right').trigger("click");
			});
			$('span.click-before').click(function(){
				$('.ug-arrow-left').trigger("click");
			});
		});
	</script>
@endsection
