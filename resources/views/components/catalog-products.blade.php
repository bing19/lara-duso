@forelse($catalog as $product)
    <div class="products-list__item">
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
@empty
    <div class="container-fluid pb-5">
        <h3 style="opacity: 0.3">@lang('a.nothing_in_cat', ['name' => $categoryname])</h3>
        <div style="opacity: 0.4; font-weight: bold; font-size: 13px;">@lang('a.try_search')</div>
    </div>
@endforelse
