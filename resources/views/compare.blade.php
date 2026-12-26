@extends('layouts.catalog')

@section('title')@lang('a.title_compare') | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content="@lang('a.title_compare')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    @component('components.breadcrumbs', ['lnk' => __('a.cart'), 'by' => 'compare']) @endcomponent
    <div class="cart block mb-5 mt-2">
      <div class="container">
        @if($catalog->isEmpty())
        <div class="row justify-content-center">
          <div class="col-12 col-md-7 col-lg-5 text-center">
            <img src="/images/nothingtocompare.png" style="width: 100%;">
            <h2 class="ml-3 mb-3">@lang('a.nothingtocompare')</h2>
            <a class="btn btn-primary ml-3" href="/{{ App::getLocale() }}">За покупками!</a>
          </div>
        </div>
        @else
          <div class="table-responsive" style="width: unset;">
              <table class="compare-table" style="width: unset;">
                  <tbody>
                      <tr>
                          <th>@lang('a.product')</th>
                          @foreach($catalog as $product)
                          <td data-tabletd="{{$product->link}}">
                            <div style="max-width: 150px;">
                              <a class="compare-table__product-link" href="{{ $product->link }}">
                                  <div class="compare-table__product-image">
                                      <img src="{{ $product->avatar_cube }}" alt="{{ $product->title }} {{ env('APP_NAME') }} - @lang('a.tagline')">
                                  </div>
                                  <div class="compare-table__product-name">{{ $product->title }}</div>
                              </a>
                            </div>
                          </td>
                          @endforeach
                      </tr>
                      <tr>
                        <th>@lang('a.product_rating')</th>
                        @foreach($catalog as $product)
                          <td data-tabletd="{{$product->link}}">
                            <div style="max-width: 150px;">
                              <div class="compare-table__product-rating">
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
                              <div class="compare-table__product-rating-legend">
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
                          </td>
                        @endforeach
                      </tr>

                      <tr>
                          <th>@lang('a.product_availability')</th>
                          @foreach($catalog as $product)
                          <td data-tabletd="{{$product->link}}"><div style="max-width: 150px;"><span class="compare-table__product-badge badge badge-success">@lang('a.product_onstock')</span></div></td>
                          @endforeach
                          <!-- <td><span class="compare-table__product-badge badge badge-warning">@lang('a.product_orderstock')</span></td>
                          <td><span class="compare-table__product-badge badge badge-danger">@lang('a.product_outofstock')</span></td> -->
                      </tr>
                      <tr>
                        <th>@lang('a.price')</th>
                        @foreach($catalog as $product)
                          <td data-tabletd="{{$product->link}}">
                            <div style="max-width: 150px;">
                              @if($product->special_price > 0)
                                @if($product->price > 0)
                                  <div style="position: absolute;font-size: 14px;margin-top: -7px;">
                                    {{ \App\Currency::formatFromEur($product->price) }}
                                    <div style="width: 90%;height: 2px;background: #b46e00cc;position: absolute;transform: rotate(11deg);margin-top: -11px;"></div>
                                  </div>
                                @endif
                              @endif
                              @if($product->special_price > 0)
                                {{ \App\Currency::formatFromEur($product->special_price) }}
                              @elseif($product->price > 0)
                                {{ \App\Currency::formatFromEur($product->price) }}
                              @else
                                <small style="color: slategrey;">@lang('a.check_the_price')</small>
                              @endif
                            </div>
                          </td>
                        @endforeach
                      </tr>
                      <tr>
                        <th>@lang('a.add_to_cart')</th>
                        @foreach($catalog as $product)
                          <td data-tabletd="{{$product->link}}">
                            <div style="max-width: 150px;">
                              <a href="javascript:;" class="product-button product-card__addtocart product__actions-item product__actions-item--addtocart" data-lnk="{{ $product->link }}" style="max-height: 52px;width: 129px; font-size: 16px;padding: 10px 25px;background:#cc3333;color: white;border-radius: 4px;float: unset;margin: auto;height: 37px;">
                                <div style="font-weight: 500;float: left" class="buy-text" data-bought="@lang('a.add_to_cart')" data-buy="@lang('a.add_to_cart')">@lang('a.add_to_cart')</div>
                                <i class="fas fa-shopping-basket cart-update" style="float: left;margin-top: 0px;margin-left: 7px;"></i>
                              </a>
                            </div>
                          </td>
                        @endforeach
                      </tr>
                      <tr>
                        <th>@lang('a.product_sku')</th>
                        @foreach($catalog as $product)
                          <td data-tabletd="{{$product->link}}"><div style="max-width: 150px;"><span style="text-transform: uppercase;font-size: 11px;">АРТ: {{ $product->title }}</span></div></td>
                        @endforeach
                      </tr>
                      <tr>
                          <th></th>
                          @foreach($catalog as $product)
                            <td data-tabletd="{{$product->link}}">
                              <div style="max-width: 150px;">
                                <a href="javascript:;" class="product-button compare-btn-m" data-compare="{{ $product->link }}" data-notinalist="fa-balance-scale" data-inalist="fa-balance-scale-left" style="font-size: 14px;width: unset;background: #ffd333;padding: 5px;border-radius: 4px;color: #464646;float: unset;width: 105px;margin: auto;" onclick="removeFromCompare(`{{$product->link}}`)">
                                  <i class="fas fa-balance-scale-left" style="display: inline-block;"></i> 
                                  <span style="display: inline-block;">@lang('a.delete')</span>
                                </a>
                              </div>
                            </td>
                          @endforeach
                      </tr>
                  </tbody>
              </table>
          </div> 
          @endif
      </div>
    </div>
    @include('components.carousel')
@endsection
@section('scripts')
  <script type="text/javascript">
    function removeFromCompare(e){
      $('td[data-tabletd="'+e+'"]').hide()
    }
  </script>
@endsection
