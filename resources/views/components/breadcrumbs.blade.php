<div class="page-header">
    <div class="page-header__container container">
        <div class="page-header__breadcrumb">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" itemscope itemtype="http://schema.org/BreadcrumbList">
                    @if($by == 'blog')
                        <li class="breadcrumb-item"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a itemprop="item" href="/{{App::getLocale()}}/blog">
                              <span itemprop="name">@lang('a.blog') {{ env('APP_NAME') }} - @lang('a.tagline')</span>
                            </a>
                            <meta itemprop="position" content="1" />
                        </li>
                    @elseif($by == 'account')
                        <li class="breadcrumb-item"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a itemprop="item" href="/{{App::getLocale()}}/account/my-profile">
                              <span itemprop="name">@lang('a.catalog') {{ env('APP_NAME') }}</span>
                            </a>
                            <meta itemprop="position" content="1" />
                            <svg class="breadcrumb-arrow" width="6px" height="9px">
                                <use xlink:href="/images/sprite.svg#arrow-rounded-right-6x9"></use>
                            </svg>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                          <a itemprop="item">
                            <span itemprop="name">@lang('a.' . $lnk)</span>
                          </a>
                          <meta itemprop="position" content="2" />
                        </li>
                    @elseif($by == 'brand')
                        <li class="breadcrumb-item"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a itemprop="item" href="/{{App::getLocale()}}">
                              <span itemprop="name">@lang('a.catalog') {{ env('APP_NAME') }}</span>
                            </a>
                            <meta itemprop="position" content="1" />
                            <svg class="breadcrumb-arrow" width="6px" height="9px">
                                <use xlink:href="/images/sprite.svg#arrow-rounded-right-6x9"></use>
                            </svg>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a itemprop="item">
                              <span itemprop="name">{{ $lnk }}</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        </li>
                    @elseif($by == 'post')
                        <li class="breadcrumb-item"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a itemprop="item" href="/{{App::getLocale()}}/blog">
                              <span itemprop="name">@lang('a.blog') {{ env('APP_NAME') }}</span>
                            </a>
                            <meta itemprop="position" content="1" />
                            <svg class="breadcrumb-arrow" width="6px" height="9px">
                                <use xlink:href="/images/sprite.svg#arrow-rounded-right-6x9"></use>
                            </svg>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                          <a itemprop="item">
                            <span itemprop="name">{{ $lnk }}</span>
                          </a>
                          <meta itemprop="position" content="2" />
                        </li>
                    @else
                        <li class="breadcrumb-item"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <a itemprop="item" href="/{{App::getLocale()}}">
                              <span itemprop="name">@lang('a.catalog') {{ env('APP_NAME') }}</span>
                            </a>
                            <meta itemprop="position" content="1" />
                            <svg class="breadcrumb-arrow" width="6px" height="9px">
                                <use xlink:href="/images/sprite.svg#arrow-rounded-right-6x9"></use>
                            </svg>
                        </li>
                    @endif

                    @if($by == 'cat' or $by == 'prod')
                        @if($lnk !== App::getLocale() . '/products')
                            @php $crumbs = App\Crumbs::crumbs($by, $lnk); @endphp
                            @php $i = 1; @endphp
                            @foreach($crumbs as $key => $crumb)
                                @if($key+1 == count($crumbs))
                                    <li class="breadcrumb-item active" aria-current="page"
                                    itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                                      <a itemprop="item">
                                        <span itemprop="name">{{ $crumb['name'] }}</span>
                                      </a>
                                      <meta itemprop="position" content="{{ $i+$key+1 }}" />
                                    </li>
                                @else
                                    <li class="breadcrumb-item"
                                    itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                                        <a itemprop="item" href="{{ $crumb['link'] }}">
                                          <span itemprop="name">{{ $crumb['name'] }}</span>
                                        </a>
                                        <meta itemprop="position" content="{{ $i+$key+1 }}" />
                                        <svg class="breadcrumb-arrow" width="6px" height="9px">
                                            <use xlink:href="/images/sprite.svg#arrow-rounded-right-6x9"></use>
                                        </svg>
                                    </li>
                                @endif
                            @endforeach
                        @else
                            <li class="breadcrumb-item active" aria-current="page"
                            itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">@lang('a.by_brand') {{ strtoupper(Request::input('brand')) ?? '' }}</li>
                        @endif
                    @elseif($by == 'cart')
                        <li class="breadcrumb-item active" aria-current="page"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                          <a itemprop="item">
                            <span itemprop="name">@lang('a.cart')</span>
                          </a>
                          <meta itemprop="position" content="2" />
                        </li>
                    @elseif($by == 'compare')
                        <li class="breadcrumb-item active" aria-current="page"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                          <a itemprop="item">
                            <span itemprop="name">@lang('a.product_addcompare')</span>
                          </a>
                          <meta itemprop="position" content="2" />
                        </li>
                    @elseif($by == 'wish')
                        <li class="breadcrumb-item active" aria-current="page"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                          <a itemprop="item">
                            <span itemprop="name">@lang('a.wishlist')</span>
                          </a>
                          <meta itemprop="position" content="2" />
                        </li>
                    @elseif($by == 'search')
                        <li class="breadcrumb-item active" aria-current="page"
                        itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                          <a itemprop="item">
                            <span itemprop="name">@lang('a.search_results')</span>
                          </a>
                          <meta itemprop="position" content="2" />
                        </li>
                    @endif
                </ol>
            </nav>
        </div>
    </div>
</div>
