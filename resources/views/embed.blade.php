@extends('layouts.embed')

@section('content')
    <style type="text/css">
        body::-webkit-scrollbar {
            width: 6px;
            border-radius: 8px;
        }
         
        body::-webkit-scrollbar-track {
            background-color: rgba(0,0,0,0);
            border-radius: 8px;
        }
         
        body::-webkit-scrollbar-thumb {
          background-color: rgba(0,0,0,0.05);
          border-radius: 8px;
        }

        body::-webkit-scrollbar-thumb:hover {
          background-color: rgba(0,0,0,0.2);
        }

        body::-webkit-scrollbar-track:hover {
          background-color: rgba(0,0,0,0.04);
        }
        .page-header{
            border-right: 5px solid white;
            border-left: 5px solid white;
        }
    </style>
    @php $brand = DB::table('brands_translations')->where('brand_id', $product->brand_id)->where('lang', App::getLocale())->value('name'); @endphp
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
                        </h1>
                        <div class="mb-2"></div>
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
                                <a href="javascript:;">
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
                        </div>

                        <ul class="product__meta">
                            <li class="product__meta-availability">
                                @lang('a.product_availability'): 
                                <span class="text-success">@lang('a.product_onstock')</span>
                            </li>
                            <li>
                                @lang('a.product_brand'): 
                                <a href="javascript:;">{{$brand}}</a>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script type='text/javascript' src='/js/unitegallery.min.js'></script>  
    <script type='text/javascript' src='/js/ug-theme-compact.js'></script>
    <script type="text/javascript">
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
<!-- <img alt="Vimeo Video"
    data-type="vimeo"
    src="http://i.vimeocdn.com/video/447294219_200x150.jpg"
    data-image="http://i.vimeocdn.com/video/447294219_640.jpg"
    data-videoid="73234449"
    data-description="This gallery can also play vimeo videos!">
<img alt="Html5 Video"
    src="images/thumbs/html5_video.png"
    data-type="html5video"
    data-image="http://vjs.zencdn.net/v/oceans.png"
    data-videoogv="http://vjs.zencdn.net/v/oceans.ogv"
    data-videowebm="http://vjs.zencdn.net/v/oceans.webm"
    data-videomp4="http://vjs.zencdn.net/v/oceans.mp4"
    data-description="This is html5 video demo played by mediaelement2 player"> -->
