@extends('layouts.catalog')

@section('title')@lang('a.catalog') | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content="@lang('a.catalog')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    @component('components.breadcrumbs', ['lnk' => \Request::path(), 'by' => 'cat']) @endcomponent
    <div class="container">
        <div class="shop-layout shop-layout--sidebar--start">
            <div class="shop-layout__sidebar">
                <div class="block block-sidebar">
                    <div class="block-sidebar__item">
                        @component('components.filters', 
                            [
                                'categoryname' => $categoryname,
                                'currency_current' => $currency_current,
                                'category_brands' => $category_brands,
                                'children' => $children
                            ]
                        )
                        @endcomponent
                    </div>
                </div>
            </div>
            <div class="shop-layout__content">
                <div class="block">
                    <div class="products-view">
                        @if(isset($banner) && $banner !== null && $banner !== '')
                            @if(isset($_GET['page']))
                                @if($_GET['page'] == 1)
                                    <div class="category-banner mb-4">
                                        <img src="{{ $banner }}">
                                    </div>
                                @endif
                            @else
                                <div class="category-banner mb-4">
                                    <img src="{{ $banner }}">
                                </div>
                            @endif
                        @endif

                        <div class="brands-in-catalog">
                            @include('layouts.inc.brands')
                        </div>
                        <div class="products-view__options">
                            <div class="view-options">
                                @if(!$catalog->isEmpty())
                                    <div class="view-options__layout">
                                        <div class="layout-switcher">
                                            <div class="layout-switcher__list">
                                                <button data-layout="grid-3-sidebar" data-with-features="false" title="@lang('a.grid')" type="button" class="layout-switcher__button  layout-switcher__button--active">
                                                    <svg width="16px" height="16px">
                                                        <use xlink:href="/images/sprite.svg#layout-grid-16x16"></use>
                                                    </svg>
                                                </button>
                                                <button data-layout="grid-3-sidebar" data-with-features="true" title="@lang('a.gridfeatures')" type="button" class="layout-switcher__button">
                                                    <svg width="16px" height="16px">
                                                        <use xlink:href="/images/sprite.svg#layout-grid-with-details-16x16"></use>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="view-options__legend">@lang('a.showing_results', ['count' => $catalog->count()])</div>
                                @else
                                    <div class="view-options__layout">
                                        <div class="layout-switcher">
                                            <div class="layout-switcher__list">
                                                <button data-layout="grid-3-sidebar" data-with-features="false" title="@lang('a.grid')" type="button" class="layout-switcher__button" disabled>
                                                    <svg width="16px" height="16px">
                                                        <use xlink:href="/images/sprite.svg#layout-grid-16x16"></use>
                                                    </svg>
                                                </button>
                                                <button data-layout="grid-3-sidebar" data-with-features="true" title="@lang('a.gridfeatures')" type="button" class="layout-switcher__button" disabled>
                                                    <svg width="16px" height="16px">
                                                        <use xlink:href="/images/sprite.svg#layout-grid-with-details-16x16"></use>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="view-options__divider"></div>
                                <div class="view-options__control">
                                    <label for="sortprods_by">@lang('a.sort_by')</label>
                                    <div>
                                        <select class="form-control form-control-sm" id="sortprods_by" onchange="setUrlParams('sort', this)" {{ (!$catalog->isEmpty() ? '' : 'disabled') }}>
                                            <option value="date" data-sorted-by="date" {{ (Request::input('sort') == 'date' ? 'selected' : '') }}>
                                                @lang('a.sort_date')
                                            </option>
                                            <option value="alphabet" data-sorted-by="alphabet" {{ (Request::input('sort') == 'alphabet' ? 'selected' : '') }}>
                                                @lang('a.sort_alphabet')
                                            </option>
                                            <option value="expensive" data-sorted-by="expensive" {{ (Request::input('sort') == 'expensive' ? 'selected' : '') }}>
                                                @lang('a.sort_expensive')
                                            </option>
                                            <option value="cheap" data-sorted-by="cheap" {{ (Request::input('sort') == 'cheap' ? 'selected' : '') }}>
                                                @lang('a.sort_cheap')
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="view-options__control">
                                    <label for="showprods_res">@lang('a.show_results')</label>
                                    <div>
                                        <select class="form-control form-control-sm" id="showprods_res" onchange="setUrlParams('results', this)"  {{ (!$catalog->isEmpty() ? '' : 'disabled') }}>
                                            @if(Request::input('results'))
                                                <option value="12" {{(Request::input('results') == '12' ? 'selected' : '')}}>12</option>
                                                <option value="24" {{(Request::input('results') == '24' ? 'selected' : '')}}>24</option>
                                                <option value="32" {{(Request::input('results') == '32' ? 'selected' : '')}}>32</option>
                                            @else
                                                <option value="12">12</option>
                                                <option value="24">24</option>
                                                <option value="32">32</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="products-view__list products-list" data-layout="grid-3-sidebar" data-with-features="false">
                            <div class="products-list__body">
                                @if(!$catalog->isEmpty())
                                    @foreach($catalog as $product)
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
                                    @endforeach
                                @else
                                    <div class="container-fluid pb-5">
                                        <div class="row">
                                            <div class="col-2"></div>
                                            <div class="col-12 col-md-5">
                                                <div class="mt-md-5">
                                                    <div class="mt-md-5">
                                                        <small>@lang('a.oh_error')</small>
                                                        <h3 style="opacity: 0.3">@lang('a.nothing_in_cat', ['name' => $categoryname])</h3>
                                                        <div style="opacity: 0.4; font-weight:bold; font-size: 13px;">
                                                            @lang('a.try_search')
                                                        </div>
                                                        <div class="">
                                                            <ul class="footer-contacts__contacts d-none d-md-block">
                                                                @foreach($footer_contacts as $contact)
                                                                    @if($contact->lang == App::getLocale())
                                                                    <li>
                                                                        <i class="footer-contacts__icon fas fa-globe-americas"></i> 
                                                                        {!! $contact->name !!}
                                                                    </li>
                                                                    <li>
                                                                        <i class="footer-contacts__icon fas fa-mobile-alt"></i> 
                                                                        {!! $contact->phone !!}
                                                                    </li>
                                                                    <div class="footer-hr d-none d-md-block"></div>
                                                                    @endif
                                                                @endforeach
                                                            </ul>
                                                            <ul class="footer-newsletter__social-links">
                                                                @foreach($footer_social as $contact)
                                                                <li class="footer-newsletter__social-link footer-newsletter__social-link--{{$contact->icon}}">
                                                                    <a href="{{$contact->link}}" target="_blank">
                                                                        @if($contact->icon =="facebook")
                                                                        <i class="fab fa-facebook-f"></i>
                                                                        @else
                                                                        <i class="fab fa-{{$contact->icon}}"></i>
                                                                        @endif
                                                                    </a>
                                                                </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <img class="mt-5" src="/images/nothing-found.png" style="width: 100%">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="products-view__pagination">
                            {{$catalog->appends(request()->input())->links()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.carousel')
@endsection