@php 
    $articule = $title; 
    $cardBrand = DB::table('brands_translations')->where('brand_id', $additional->brand_id)->where('lang', App::getLocale())->value('name');
    $cardBrandLink = DB::table('brands')->where('id', $additional->brand_id)->value('brand_link');
@endphp

<div class="product-card">
    <button class="product-card__quickview" data-lnk="{{$link}}" type="button">
        <i class="fas fa-search" style="font-size: 18px;"></i>
        <span class="fake-svg-icon"></span>
    </button>
    <div class="product-card__badges-list" style="width: 90%;">
        <div class="product-card__badge" style="width: calc(100% - 30px);"><strong>Арт:</strong> {{ $articule }}</div>

       <!--  <a href="#" class="product-benefits-img">
            <img src="/images/logos/p-01.png" 
            alt="{{$title}}. @lang('a.benefits01'). {{env('APP_NAME')}} - @lang('a.tagline')" 
            title="{{$title}}. @lang('a.benefits01'). {{env('APP_NAME')}} - @lang('a.tagline')">
        </a>
        <a href="#" class="product-benefits-img">
            <img src="/images/logos/p-02.png" 
            alt="{{$title}}. @lang('a.benefits02'). {{env('APP_NAME')}} - @lang('a.tagline')" 
            title="{{$title}}. @lang('a.benefits02'). {{env('APP_NAME')}} - @lang('a.tagline')">
        </a>
        <a href="#" class="product-benefits-img">
            <img src="/images/logos/p-03.png" 
            alt="{{$title}}. @lang('a.benefits03'). {{env('APP_NAME')}} - @lang('a.tagline')" 
            title="{{$title}}. @lang('a.benefits03'). {{env('APP_NAME')}} - @lang('a.tagline')">
        </a>
 -->
    </div>
    <div class="product-card__image">
        <a href="/{{App::getLocale()}}/product/{{$link}}">
            <img class="lazy" src="/images/preloader.gif" data-src="{{$pic}}" alt="{{$title}} - @lang('a.catalog') {{env('APP_NAME')}}." 
                title="{{$title}} - @lang('a.catalog') {{env('APP_NAME')}}.">
        </a>
    </div>
    <div class="product-card__info">
        <div class="product-card__name">
            <a href="/{{App::getLocale()}}/product/{{$link}}">{{$title}}</a>
        </div>
        <div class="product-card__rating">
            <div class="rating">
                <div class="rating__body">
                    @for($i = 1; $i <= round($additional->rating, 0); $i++)
                    <svg class="rating__star rating__star--active" width="13px" height="12px">
                        <g class="rating__fill">
                            <use xlink:href="/images/sprite.svg#star-normal"></use>
                        </g>
                        <g class="rating__stroke">
                            <use xlink:href="/images/sprite.svg#star-normal-stroke"></use>
                        </g>
                    </svg>
                    @endfor
                    @for($a = 1; $a <= 5-round($additional->rating, 0); $a++)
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
        <div class="additional-features">
            <ul>
                <li>
                    @lang('a.product_brand'): 
                    <a href="/{{ App::getLocale() }}/brands/{{ $cardBrandLink }}">{{ $cardBrand }}</a>
                </li>
                <li>@lang('a.product_availability'): <span class="text-success">@lang('a.product_onstock')</span></li>
            </ul>
        </div>
        <ul class="product-card__features-list">
            <li>
                @lang('a.product_brand'): 
                <a href="/{{ App::getLocale() }}/brands/{{ $cardBrandLink }}">{{ $cardBrand }}</a>
            </li>
            <li>@lang('a.product_availability'): <span class="text-success">@lang('a.product_onstock')</span></li>
            <li>@lang('a.product_sku'): {{ $title }}</li>
        </ul>
    </div>
    <div class="product-card__actions">
        <div class="product-card__prices">
        @if($additional->special_price > 0)
        	{{-- 
            @if($additional->special_price > 0)
                {{ $additional->special_price ?? '<small style="color: slategrey;">' . __('a.check_the_price') . '</small>'}}
            @else
                {{ $additional->price ?? '<small style="color: slategrey;">' . __('a.check_the_price') . '</small>'}}
            @endif
            <small style="color: slategrey;">{{ strtoupper($currency_current) ?? 'EUR' }}</small>
            @if($additional->special_price > 0)
                <div style="position: absolute;font-size: 12px;font-weight:300;color: #aeaeae"> 
                    {{$additional->price}} {{ strtoupper($currency_current) ?? 'EUR' }}
                    <div style="width: 100%;height: 2px;background: #de8c0bcc;position: absolute;transform: rotate(5deg);margin-top: -7px;"></div>
                </div>
            @endif
            --}}
            {{ \App\Currency::formatFromEur($additional->special_price) }}
            @if($additional->price > 0)
                <div style="position: absolute;font-size: 12px;font-weight:300;color: #aeaeae">
                    {{ \App\Currency::formatFromEur($additional->price) }}
                    <div style="width: 100%;height: 2px;background: #de8c00bcc;position: absolute;transform: rotate(5deg);margin-top: -7px;"></div>
                </div>
            @endif
        @elseif($additional->price > 0)
            {{ \App\Currency::formatFromEur($additional->price) }}
        @else
            <small>@lang('a.check_the_price')</small>
        @endif
        </div>
        <hr>
        <div class="product-button-container">
            <a href="javascript:;" class="product-button product-card__addtocart" data-lnk="{{$link}}">
                <i class="fas fa-shopping-basket cart-update"></i>
                <div class="buy-text" data-bought="@lang('a.add_to_cart')" data-buy="@lang('a.add_to_cart')">@lang('a.add_to_cart')</div>
            </a>
            <a href="javascript:;" class="product-button compare-btn-m" data-compare="{{$link}}" data-notinalist="fa-balance-scale" data-inalist="fa-balance-scale-left">
                <i class="fas fa-balance-scale"></i>
            </a>
            <a href="javascript:;" class="product-button animated tada" data-wish="{{$link}}" onclick="rWishzVLXkWJjr12D5AEda5D('{{$link}}', this)" style="position: relative;">
                <i class="far fa-heart"></i>
                <i class="fas fa-heart"></i>
            </a>
        </div>
    </div>
</div>
