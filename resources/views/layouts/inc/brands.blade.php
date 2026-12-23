<div class="block">
    <div class="container">
        <div class="justify-content-center">
            <h2 class="text-center" style="font-weight: 300;text-transform: uppercase;font-size: 24px;">@lang('a.our_brands')</h2>
        </div>
        <div class="justify-content-center" style="box-shadow: 0px 3px 7px 1px #eae7e7;border-radius: 2px;background: white;">
            <div class="block-brands-carousel__slider" data-layout="grid-4" style="width: 100%;">
                <div class="block-brands-carousel__preloader"></div>
                <div class="owl-carousel">
                    @foreach($brands as $key => $brand)
                        <div class="block-brands-carousel__cell" style="margin-bottom: -20px;">
                            <a class="block-features__icon text-center" href="/{{App::getLocale()}}/products?brand={{$brand->brand_link}}">
                                <img src="{{$brand->brand_avatar}}" 
                                    title=" @lang('a.brandpic') {{ ucfirst($brand->brand_link) }} @lang('a.onthewebsile') {{ \Request::url() }} | {{ env('APP_NAME') }} - @lang('a.tagline')"
                                    alt="@lang('a.brandpic') {{ ucfirst($brand->brand_link) }} @lang('a.onthewebsile') {{ \Request::url() }} | {{ env('APP_NAME') }} - @lang('a.tagline')"
                                    class="overlayed-brand">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

