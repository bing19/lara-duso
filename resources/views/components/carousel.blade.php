<div class="block block-products-carousel" data-layout="grid-5">
    <div class="container">
        <div class="block-header">
            <h3 class="block-header__title">@lang('a.popular_products')</h3>
            <div class="block-header__divider"></div>
            <ul class="block-header__groups-list d-hide-on-tablet">
                <li><button type="button" class="block-header__group  block-header__group--active ">@lang('a.all')</button></li>
                <li><button type="button" class="block-header__group ">@lang('a.justnew')</button></li>
            </ul>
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
        <div class="block-products-carousel__slider">
            <div class="block-products-carousel__preloader"></div>
            <div class="owl-carousel">
                @foreach($featured as $product)
                <div class="block-products-carousel__column">
                    <div class="block-products-carousel__cell">
                        @component('components.product', 
                            [
                                'title' => $product->title,
                                'link' => $product->link,
                                'pic' => $product->avatar_cube,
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
</div>