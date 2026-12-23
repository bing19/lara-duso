@php $quantity = 0; @endphp
@if(!$products->isEmpty())
<div class="row">
    <div class="col-xl-10 col-12">
        <table class="cart__table cart-table">
            <thead class="cart-table__head">
                <tr class="cart-table__row">
                    <th class="cart-table__column cart-table__column--image">#</th>
                    <th class="cart-table__column cart-table__column--product">@lang('a.product')</th>
                    <th class="cart-table__column cart-table__column--quantity">@lang('a.count')</th>
                    <!-- <th class="cart-table__column cart-table__column--total">@lang('a.price')</th> -->
                    <th class="cart-table__column cart-table__column--remove"></th>
                </tr>
            </thead>
            <tbody class="cart-table__body">
                @foreach($products as $product)
                <tr class="cart-table__row">
                    <td class="cart-table__column cart-table__column--image">
                        <a href="/{{app()->getLocale()}}/product/{{$product->link}}">
                            <img src="{{$product->avatar_cube}}" alt="{{ $product->title }} - {{ env('APP_NAME') }} @lang('a.tagline')">
                        </a>
                    </td>
                    <td class="cart-table__column cart-table__column--product">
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
                            <div class="product__rating-legend d-md-none d-lg-inline-block">
                                <a href="/{{App::getLocale()}}/product/{{ $product->link }}#reviews">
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
                        <a href="/{{app()->getLocale()}}/product/{{$product->link}}" class="cart-table__product-name">
                            {{ $product->title }}
                            <div>
                                <small>{{ $product->name }}</small>
                            </div>
                        </a>
                    </td>
                    <td class="cart-table__column cart-table__column--quantity" data-title="@lang('a.quantity')">
                        <div class="input-number">
                            <input class="form-control input-number__input" id="quaNumber{{$product->link}}" type="number" min="1" value="{{ $product->quantity }}" disabled>
                            <div class="input-number__add" onclick="rCartzVLXkWJjr1D4AEda1('{{$product->link}}', '#quaNumber{{$product->link}}', 'p')"></div>
                            <div class="input-number__sub" onclick="rCartzVLXkWJjr1D4AEda1('{{$product->link}}', '#quaNumber{{$product->link}}', 'm')"></div>
                        </div>
                    </td>
                    <td class="cart-table__column cart-table__column--total" data-title="@lang('a.price')">
                        <strong>{{-- $product->price --}} </strong>
                        <span>{{-- $currency_current ?? 'EUR' --}}</span>
                    </td>
                    <td class="cart-table__column cart-table__column--remove">
                        <button type="button" class="btn btn-light btn-sm btn-svg-icon" onclick="rCartzVLXkWJjr1D5AEda('{{$product->link}}', this); $(this).addClass('product-card__quickview--preload')">
                            <svg width="12px" height="12px">
                                <use xlink:href="/images/sprite.svg#cross-12"></use>
                            </svg>
                        </button>
                    </td>
                </tr>
                @php
                    $total[] = $product->price*$product->quantity;
                    $quantity = $quantity + (1*$product->quantity);
                @endphp
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            <div class="mb-4">
                <small>
                    <strong>@lang('a.havesome_q')</strong>
                    <span>@lang('a.contactus_c')</span><br>
                    <span>@lang('a.checkads')</span>
                </small>
            </div>
            <div>
                @if($quantity == 1)
                    @lang('a.count_prods_c1', ['number' => $quantity])
                @elseif($quantity > 1 && $quantity < 5)
                    @lang('a.count_prods_c4', ['number' => $quantity])
                @else
                    @lang('a.count_prods_c', ['number' => $quantity])
                @endif
            </div>
            <h5>
                {{--
                @lang('a.total'): 
                <span>{{ array_sum($total) }}</span>
                <small> {{ $currency_current ?? 'EUR' }}</small>
                --}}
            </h5>
        </div>
    </div>
    <div class="col-xl-2 col-12 d-none d-xl-block">
        @foreach($ads as $ad)
            <a href="{{$ad[array_search('380x710px', array_column($ad, 'size'))]['link']}}" style="width: 100%" target="_blank">
                <div title="{{$ad[array_search('380x710px', array_column($ad, 'size'))]['title']}}" style="width:100%;background: url({{$ad[array_search('380x710px', array_column($ad, 'size'))]['pic']}});background-size: contain;background-repeat: no-repeat;background-position:center top;min-height: 300px;"></div>
            </a>
         @endforeach
    </div>
</div>
@else
<div style="text-align: center">
    <img src="/images/empty-cart-modal.png" class="mt-lg-5 mb-lg-5 modal-empty-cart-image">
</div>
<div class="text-center text-md-right">
    <h3>@lang('a.empty_cart')</h3>
</div>
@endif