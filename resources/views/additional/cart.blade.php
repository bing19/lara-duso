<div class="quickview">
    <button class="quickview__close" type="button">
        <svg width="20px" height="20px">
            <use xlink:href="/images/sprite.svg#cross-20"></use>
        </svg>
    </button>
    <div class="cart block mb-0">
        <div class="container" style="position: relative;">
            <div class="mb-4">
                <h3 style="font-size: 24px;"><i class="fas fa-shopping-basket" style="color: #cc3333"></i> @lang('a.cart')</h3>
            </div>
            <div id="cart-modal-upd">
                @include('additional.cart.inner')
            </div>
            <div class="cart-modal-overlayed"></div>
            <div class="cart__actions">
                <div class="cart__buttons">
                    <a href="javascript:;" class="quickview__close-continue btn btn-light">@lang('a.continue')</a>
                    <a href="/{{App::getLocale()}}/cart" class="btn btn-primary cart__update-button">@lang('a.order_c')</a>
                </div>
            </div>
        </div>
    </div>
</div>