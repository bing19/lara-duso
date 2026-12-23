@extends('layouts.catalog')

@section('title'){{ $page->title }} | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content="{{ $page->title }}"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
    <style type="text/css">
        body > div.site > div:nth-child(5){
            display: none;
        }
    </style>
@endsection

@section('content')
    <div class="block about-us">
        <div class="about-us__image" style="background-image: url({{$page->pic}});"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="about-us__body">
                        <h1 class="about-us__title">{{ $page->title }}</h1>
                        @if($errors->any())
                            <div class="alert alert-lg alert-info">
                                {{$errors->first()}}
                            </div>
                        @endif
                        @if(Request::is(App::getLocale().'/service'))
                        <div class="row">
                            <div class="col-12 col-xl-9 d-lg-12" style="overflow: hidden;">
                            <script data-b24-form="inline/5/rx2g9x" data-skip-moving="true">(function(w,d,u){var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);})(window,document,'https://cdn.bitrix24.eu/b2874427/crm/form/loader_5.js');</script>
                                <!-- <form class="mt-4 row" method="post" action="/{{App::getLocale()}}/service/new-request" enctype="multipart/form-data">
                                    <div class="col-12">
                                        <h5 class="mb-4">@lang('a.leavereply_service')</h5>
                                    </div>
                                    @csrf
                                    <div class="col-12 col-md-4 mb-4">
                                        <label style="white-space: nowrap;">@lang('a.fio')</label>
                                        <input required type="text" name="fullname" class="form-control" placeholder="@lang('a.fio')">
                                    </div>
                                    <div class="col-12 col-md-4 mb-4">
                                        <label style="white-space: nowrap;">@lang('a.phone')</label>
                                        <input required type="text" name="phone" class="form-control" id="phone" placeholder="@lang('a.phone')">
                                    </div>
                                    <div class="col-12 col-md-4 mb-4">
                                        <label style="white-space: nowrap;">@lang('a.salonname')</label>
                                        <input required type="text" name="salonname" class="form-control" placeholder="@lang('a.salonname')">
                                    </div>
                                    <div class="col-12 col-md-5 mb-4">
                                        <label style="white-space: nowrap;">@lang('a.salonaddress')</label>
                                        <input required type="text" name="salonaddr" class="form-control mb-4" placeholder="@lang('a.salonaddress')">
                                        <label style="white-space: nowrap;">@lang('a.photos')</label>
                                        <input required type="file" name="files[]" class="form-control mb-4" multiple placeholder="@lang('a.photos')">

                                        <div class="form-check">
                                            <span class="form-check-input input-check">
                                                <span class="input-check__body">
                                                    <input class="input-check__input" type="checkbox" name="warranty_ihave" onchange="handleWarrantyInput(this)">
                                                    <span class="input-check__box"></span>
                                                    <svg class="input-check__icon" width="9px" height="7px">
                                                        <use xlink:href="/images/sprite.svg#check-9x7"></use>
                                                    </svg>
                                                </span>
                                            </span>
                                            <label class="form-check-label" for="remember">@lang('a.warranty_ihave') (фото)</label>
                                        </div>
                                        <input type="file" name="warranty" id="warranty_pic" class="form-control" disabled placeholder="@lang('a.warranty')">
                                    </div>
                                    
                                    <div class="col-12 col-md-7 mb-4">
                                        <label style="white-space: nowrap;">@lang('a.message')</label>
                                        <textarea name="message" class="form-control" placeholder="@lang('a.message')" rows="11"></textarea>
                                    </div>
                                    <div class="col-12 text-right">
                                        <input type="submit" value="@lang('a.send')" class="btn btn-primary">
                                    </div>
                                </form> -->
                            </div>
                            <div class="d-none col-xl-3 d-xl-block">
                                <img src="/images/repair-tools.svg" style="width: 100%; margin-top: 100px;">
                            </div>
                        </div>
                        <hr class="mb-5 mt-4">
                        @endif

                        @if(Request::is(App::getLocale().'/work'))
                        <div class="contact-us__container">
                        <div class="row">
                            <div class="col-12 col-lg-6 pb-4 pb-lg-0">
                                <div class="about-us__text typography text-left">{!! $page->full_descr !!}</div>
                            </div>
                            <div class="col-12 col-lg-6 pt-3 pb-5" style="background: #f1f1f1;">
                                <script data-b24-form="inline/224/n71bun" data-skip-moving="true">(function(w,d,u){var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);})(window,document,'https://cdn.bitrix24.eu/b2874427/crm/form/loader_224.js');</script> 
                            </div>
                        </div>
                    </div>    
                        @endif
                        @if(!Request::is(App::getLocale().'/work'))        
                            <div class="about-us__text typography text-left">{!! $page->full_descr !!}</div>
                        @endif       
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $('#phone').mask('+38 (000) 000 00 00');
</script>
<script type="text/javascript">
    function handleWarrantyInput(el){
        if ($(el).is(':checked')) {
            $('#warranty_pic').removeAttr('disabled')
        }else{
            $('#warranty_pic').attr('disabled', 'disabled')
        }
    }
</script>
@endsection