@extends('layouts.catalog')

@section('title')@lang('a.checkout') | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content="@lang('a.checkout')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    @component('components.breadcrumbs', ['lnk' => __('a.checkout'), 'by' => 'cart']) @endcomponent
    <div class="cart block mb-5 mt-2">
        <div class="container" style="position: relative;">
            <form class="row" method="post" action="/{{App::getLocale()}}/deals/new">
                @csrf
                <input type="hidden" name="c" value="{{ $_COOKIE['cart'] ?? 'disabled' }}">
                <div class="col-12 col-lg-6 col-xl-7">
                    <div class="card mb-lg-0">
                        <div class="card-body">
                            <h1 class="mb-4">@lang('a.ordering')</h1>
                            @if($errors->any())
                                <div class="alert alert-lg alert-danger">
                                    {{$errors->first()}}
                                </div>
                            @endif
                            @guest
                                <div class="alert alert-lg alert-primary">
                                    @lang('a.registered_already') 
                                    <a href="/{{App::getLocale()}}/sign-in">@lang('a.login')</a>
                                </div>
                            @endguest
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="checkout-first-name">@lang('a.name')</label>
                                    <input type="text" class="form-control" id="checkout-first-name" name="checkout_firstn" placeholder="@lang('a.name')" value="{{ Auth::user()->name ?? '' }}" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="checkout-last-name">@lang('a.surname')</label>
                                    <input type="text" class="form-control" id="checkout-last-name" name="checkout_lastn" placeholder="@lang('a.surname')" value="{{ Auth::user()->surname ?? '' }}" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="checkout-company-name">@lang('a.salonname') <span class="text-muted">(@lang('a.notness'))</span></label>
                                <input type="text" class="form-control" id="checkout-company-name" name="checkout_company" placeholder="Название компании / салона" value="{{ Auth::user()->work_at ?? '' }}">
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="checkout-email">@lang('a.your_email')</label>
                                    <input type="email" class="form-control" id="checkout-email" name="checkout_email" placeholder="@lang('a.your_email')" value="{{ Auth::user()->email ?? '' }}" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="checkout-phone">@lang('a.contact_phone')</label>
                                    <input type="text" class="form-control" name="checkout_phone" id="checkout-phone" placeholder="@lang('a.contact_phone')" value="{{ Auth::user()->phone ?? '' }}" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="checkout-country">@lang('a.city')</label>
                                <select id="checkout-country" name="checkout_city" class="form-control" required>
                                    @auth
                                        <option>{{ DB::table('user_addresses')->where('user_id', Auth::user()->id)->where('is_primary', true)->value('city') }}</option>
                                    @endauth
                                    @include('components.city-' . App::getLocale())
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="checkout-street-address">@lang('a.street')</label>
                                <input type="text" class="form-control" name="checkout_street_address" id="checkout-street-address" placeholder="@lang('a.street')" value="{{ (Auth::user()->id ?? 'no' !== 'no' ? DB::table('user_addresses')->where('user_id', Auth::user()->id)->where('is_primary', true)->value('street') : '') }}" required>
                            </div>
                            @guest
                            <div class="form-group">
                                <div class="form-check">
                                    <span class="form-check-input input-check">
                                        <span class="input-check__body">
                                            <input class="input-check__input" type="checkbox" id="checkout-create-account" name="create_new_acc">
                                            <span class="input-check__box"></span>
                                            <svg class="input-check__icon" width="9px" height="7px">
                                                <use xlink:href="/images/sprite.svg#check-9x7"></use>
                                            </svg>
                                        </span>
                                    </span>
                                    <label class="form-check-label" for="checkout-create-account">@lang('a.create_acc')</label>
                                </div>
                            </div>
                            @endguest
                        </div>
                        <div class="card-divider"></div>
                        <div class="card-body">
                            <h3 class="card-title">@lang('a.ord_comment')</h3>
                            <div class="form-group">
                                <label for="checkout-comment">@lang('a.ord_comment_d') <span class="text-muted">(@lang('a.notness'))</span></label>
                                <textarea id="checkout-comment" class="form-control" name="checkout_comment" rows="4"></textarea>
                            </div>
                            <small>@lang('a.after_order_bill')</small>
                        </div>

                    </div>
                </div>

                <div class="col-12 col-lg-6 col-xl-5 mt-4 mt-lg-0">
                    <div class="card mb-0">
                        <div class="card-body">
                            <h3 style="font-size: 24px;">@lang('a.your_order') 
                                <a href="/{{App::getLocale()}}/cart" style="float: right;">
                                    <span style="font-size: 16px;padding-right: 4px;">@lang('a.edit_order')</span> 
                                    <i class="fa fa-edit" style="font-size: 20px;"></i>
                                </a>
                            </h3>
                            <table class="checkout__totals">
                                <thead class="checkout__totals-header">
                                    <tr>
                                        <th>@lang('a.products')</th>
                                        <th>@lang('a.sum')</th>
                                    </tr>
                                </thead>
                                <tbody class="checkout__totals-products">
                                    
                                    @php $total_price = 0; @endphp
                                    {{--
                                    @foreach($products as $product)
                                    <tr>
                                        <td>{{ $product->title }} &times; {{ $product->quantity }}</td>
                                        @php
                                            if($product->special_price > 0){
                                                $current_price = $product->special_price;
                                            }else{
                                                $current_price = $product->price;
                                            }
                                            $total_price = $total_price + $current_price*$product->quantity;
                                        @endphp
                                        <td style="text-transform: uppercase;"><strong>{{ $current_price*$product->quantity }}</strong> {{ $currency_current }}</td>
                                    </tr>
                                    @endforeach
                                    --}}
                                </tbody>
                                <tbody class="checkout__totals-subtotals">
                                    <tr>
                                        <td colspan="2" style="text-align: left;">@lang('a.delivery_costs')</td>
                                    </tr>
                                </tbody>
                                <tfoot class="checkout__totals-footer d-none">
                                    <tr>
                                        <th>@lang('a.total')</th>
                                        <td style="text-transform: uppercase;"><strong id="price-delivery-total">{{$total_price}}</strong> {{ $currency_current }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="payment-methods d-none">
                                <ul class="payment-methods__list">
                                    <li class="payment-methods__item payment-methods__item--active">
                                        <label class="payment-methods__item-header">
                                            <span class="payment-methods__item-radio input-radio">
                                                <span class="input-radio__body">
                                                    <input class="input-radio__input" name="checkout_payment_method_0" value="0" type="radio" checked="">
                                                    <span class="input-radio__circle"></span>
                                                </span>
                                            </span>
                                            <span class="payment-methods__item-title">@lang('a.paycash')</span>
                                        </label>
                                        <div class="payment-methods__item-container" style="">
                                            <div class="payment-methods__item-description text-muted">
                                                @lang('a.paycash_d') {{env('APP_NAME')}}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="payment-methods__item">
                                        <label class="payment-methods__item-header">
                                            <span class="payment-methods__item-radio input-radio">
                                                <span class="input-radio__body">
                                                    <input class="input-radio__input" name="checkout_payment_method_0" value="1" type="radio">
                                                    <span class="input-radio__circle"></span>
                                                </span>
                                            </span>
                                            <span class="payment-methods__item-title">@lang('a.paycard')</span>
                                        </label>
                                        <div class="payment-methods__item-container" style="">
                                            <div class="payment-methods__item-description text-muted">
                                                @lang('a.paycard_d')
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="checkout__agree form-group">
                                <div class="form-check">
                                    <span class="form-check-input input-check">
                                        <span class="input-check__body">
                                            <input class="input-check__input" name="agreement" type="checkbox" id="checkout-terms" required checked>
                                            <span class="input-check__box"></span>
                                            <svg class="input-check__icon" width="9px" height="7px">
                                                <use xlink:href="/images/sprite.svg#check-9x7"></use>
                                            </svg>
                                        </span>
                                    </span>
                                    <label class="form-check-label" for="checkout-terms">
                                        @lang('a.agreement')*
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-xl btn-block">@lang('a.buy_now')</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>   
    @include('components.carousel')
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $('#checkout-phone').mask('+38 (000) 000 00 00');
</script>
@endsection