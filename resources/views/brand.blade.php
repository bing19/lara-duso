@extends('layouts.catalog')

@php
    $brandDescriptionSource = (string) ($brand->full_descr ?: $brand->short_descr);
    $brandDescriptionHtml = $brandDescriptionSource;
    // Some editors save HTML entities instead of the markup itself.
    if (preg_match('/&lt;\s*\/?\s*(p|br|ul|ol|li|strong|em|b|i|h[1-6]|div|a)\b/i', $brandDescriptionHtml)) {
        $brandDescriptionHtml = html_entity_decode($brandDescriptionHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    // If the admin field contains plain text, keep its line breaks in the HTML output.
    if (strip_tags($brandDescriptionHtml) === $brandDescriptionHtml) {
        $brandDescriptionHtml = nl2br(e($brandDescriptionHtml));
    }

    $brandDescriptionText = trim(strip_tags($brandDescriptionHtml));
    $brandDescriptionWords = preg_split('/\s+/u', $brandDescriptionText, -1, PREG_SPLIT_NO_EMPTY);
    $brandDescriptionWordLimit = 50;
    $brandDescriptionPreviewHtml = $brandDescriptionHtml;
    $brandDescriptionRest = implode(' ', array_slice($brandDescriptionWords, $brandDescriptionWordLimit));
    $brandDescriptionHasMore = $brandDescriptionRest !== '';

    if ($brandDescriptionHasMore) {
        $remainingWords = $brandDescriptionWordLimit;
        $openTags = [];
        $previewParts = [];
        $htmlTokens = preg_split('/(<[^>]+>|[^<]+)/u', $brandDescriptionHtml, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        $voidTags = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];

        foreach ($htmlTokens as $htmlToken) {
            if ($remainingWords <= 0) {
                break;
            }

            if (substr($htmlToken, 0, 1) === '<') {
                if (preg_match('/^<\s*\/\s*([a-z0-9]+)/i', $htmlToken, $closingTag)) {
                    $previewParts[] = $htmlToken;
                    $closingTagName = strtolower($closingTag[1]);

                    for ($tagIndex = count($openTags) - 1; $tagIndex >= 0; $tagIndex--) {
                        if ($openTags[$tagIndex] === $closingTagName) {
                            array_splice($openTags, $tagIndex, 1);
                            break;
                        }
                    }
                } elseif (preg_match('/^<\s*([a-z0-9]+)/i', $htmlToken, $openingTag)) {
                    $previewParts[] = $htmlToken;
                    $openingTagName = strtolower($openingTag[1]);

                    if (!in_array($openingTagName, $voidTags, true) && !preg_match('/\/\s*>$/', $htmlToken)) {
                        $openTags[] = $openingTagName;
                    }
                } else {
                    $previewParts[] = $htmlToken;
                }

                continue;
            }

            $textParts = preg_split('/(\s+)/u', $htmlToken, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
            foreach ($textParts as $textPart) {
                if (preg_match('/^\s+$/u', $textPart)) {
                    $previewParts[] = $textPart;
                    continue;
                }

                if ($remainingWords <= 0) {
                    break;
                }

                $previewParts[] = $textPart;
                $remainingWords--;
            }
        }

        for ($tagIndex = count($openTags) - 1; $tagIndex >= 0; $tagIndex--) {
            $previewParts[] = '</' . $openTags[$tagIndex] . '>';
        }

        $brandDescriptionPreviewHtml = implode('', $previewParts) . '…';
    }

    $brandMetaTitle = trim((string) ($brand->meta_title ?: $brand->name));
    $brandMetaDescription = trim((string) ($brand->meta_description ?: mb_substr($brandDescriptionText, 0, 160, 'UTF-8')));
@endphp

@section('title'){{$brandMetaTitle}} | @endsection

@section('meta')
    <meta name="title" content="{{ $brandMetaTitle }}">
    <meta name="description" content="{{ $brandMetaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')">
    <meta property="og:title" content="{{ $brandMetaTitle }}">
    <meta property="og:description" content="{{ $brandMetaDescription }}">
    <meta property="og:url" content="{{ Request::url() }}">
    <meta property="og:locale" content="{{ app()->getLocale() == 'ru' ? 'ru_RU' : 'uk_UA' }}">
    @if(!empty($brand->brand_avatar))
        <meta property="og:image" content="{{ $brand->brand_avatar }}">
    @else
        <meta property="og:image" content="/images/og-logo.jpg">
    @endif
    <script type="application/ld+json">
        {!! json_encode($brandJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
    @if($faqJsonLd !== null)
        <script type="application/ld+json">
            {!! json_encode($faqJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endif
@endsection

@section('content')
    @component('components.breadcrumbs', ['lnk' => $brand->name, 'by' => 'brand']) @endcomponent
    <div class="container">
        <div class="shop-layout">
            {{--
            <div class="shop-layout__sidebar">
                <div class="block block-sidebar">
                    <div class="block-sidebar__item">
                        @component('components.filters',
                            [
                                'categoryname' => $brand->name,
                                'currency_current' => $currency_current,
                                'category_brands' => [],
                                'children' => $children
                            ]
                        )
                        @endcomponent
                    </div>
                </div>
            </div>
            --}}
            <div class="shop-layout__content" style="width: 100%; margin-top: 20px;">
                <div class="block">
                    <h1 class="mb-4">{{ $brand->name }}</h1>

                    <div class="products-view">
                        <div class="products-view__options">
                            <div class="view-options">
                                @if(!$catalog->isEmpty())
                                    <div class="view-options__layout">
                                        <div class="layout-switcher">
                                            <div class="layout-switcher__list">
                                                <button data-layout="grid-3-sidebar" data-with-features="false" title="@lang('a.grid')" type="button" class="layout-switcher__button layout-switcher__button--active">
                                                    <svg width="16px" height="16px"><use xlink:href="/images/sprite.svg#layout-grid-16x16"></use></svg>
                                                </button>
                                                <button data-layout="grid-3-sidebar" data-with-features="true" title="@lang('a.gridfeatures')" type="button" class="layout-switcher__button">
                                                    <svg width="16px" height="16px"><use xlink:href="/images/sprite.svg#layout-grid-with-details-16x16"></use></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="view-options__legend">@lang('a.showing_results', ['count' => $catalog->count()])</div>
                                @endif
                                <div class="view-options__divider"></div>
                                <div class="view-options__control">
                                    <label for="sortprods_by">@lang('a.sort_by')</label>
                                    <div>
                                        <select class="form-control form-control-sm" id="sortprods_by" onchange="setUrlParams('sort', this)" {{ $catalog->isEmpty() ? 'disabled' : '' }}>
                                            <option value="date" {{ Request::input('sort') == 'date' ? 'selected' : '' }}>@lang('a.sort_date')</option>
                                            <option value="alphabet" {{ Request::input('sort') == 'alphabet' ? 'selected' : '' }}>@lang('a.sort_alphabet')</option>
                                            <option value="expensive" {{ Request::input('sort') == 'expensive' ? 'selected' : '' }}>@lang('a.sort_expensive')</option>
                                            <option value="cheap" {{ Request::input('sort') == 'cheap' ? 'selected' : '' }}>@lang('a.sort_cheap')</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="view-options__control">
                                    <label for="showprods_res">@lang('a.show_results')</label>
                                    <div>
                                        <select class="form-control form-control-sm" id="showprods_res" onchange="setUrlParams('results', this)" {{ $catalog->isEmpty() ? 'disabled' : '' }}>
                                            @foreach([12, 24, 32] as $resultCount)
                                                <option value="{{ $resultCount }}" {{ (int) Request::input('results', 12) === $resultCount ? 'selected' : '' }}>{{ $resultCount }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="products-view__list products-list" data-layout="grid-3-sidebar" data-with-features="false">
                            <div class="products-list__body">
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
                                        <h3 style="opacity: 0.3">@lang('a.nothing_in_cat', ['name' => $brand->name])</h3>
                                        <div style="opacity: 0.4; font-weight: bold; font-size: 13px;">@lang('a.try_search')</div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        <div class="products-view__pagination">
                            {{ $catalog->appends(request()->input())->links() }}
                        </div>

                        @if(!empty($brand->brand_avatar) || $brandDescriptionText !== '')
                            <div class="brand-page-description mt-5 pt-4" style="border-top: 1px solid #eee;">
                                <div class="row align-items-start">
                                    @if(!empty($brand->brand_avatar))
                                        <div class="col-12 col-md-3 text-center mb-4 mb-md-0">
                                            <img src="{{ $brand->brand_avatar }}" alt="{{ $brand->name }}" style="max-width: 100%; max-height: 180px;">
                                        </div>
                                    @endif
                                    <div class="{{ !empty($brand->brand_avatar) ? 'col' : 'col-12' }} typography">
                                        @if(!$brandDescriptionHasMore && $brandDescriptionSource !== '')
                                            <div>{!! $brandDescriptionHtml !!}</div>
                                        @elseif($brandDescriptionPreviewHtml !== '')
                                            <div id="brand-description-preview">{!! $brandDescriptionPreviewHtml !!}</div>
                                            <button type="button" id="brand-description-toggle" class="btn btn-link p-0">@lang('a.more')</button>
                                            <div id="brand-description-full" class="mt-3" style="display: none;">{!! $brandDescriptionHtml !!}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($faqItems->isNotEmpty())
                            @include('components.faq', [
                                'faqItems' => $faqItems,
                                'faqId' => 'brand-faq',
                                'faqTitle' => __('a.faq_title')
                            ])
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.carousel')
@endsection

@section('scripts')
    @if($brandDescriptionHasMore)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var toggle = document.getElementById('brand-description-toggle');
                var preview = document.getElementById('brand-description-preview');
                var full = document.getElementById('brand-description-full');

                if (toggle && preview && full) {
                    toggle.addEventListener('click', function () {
                        preview.style.display = 'none';
                        full.style.display = 'block';
                        toggle.style.display = 'none';
                    });
                }
            });
        </script>
    @endif
@endsection
