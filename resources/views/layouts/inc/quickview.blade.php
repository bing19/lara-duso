<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PSV2NR3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<div id="quickview-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-xl">
		<div class="modal-content"></div>
	</div>
</div>
@if(isset($_COOKIE["modal"]) && $_COOKIE["modal"] !== '' && $_COOKIE["modal"] !==null && $_COOKIE["modal"] == "seen")
@else
<div id="exitpopup_bg"></div>

<div id="exitpopup">
	<div class="inner-poper row" style="padding: 0; overflow: hidden;">
		<div class="col-12 col-md-3" style="background: #cc3333;">
			<div class="d-none d-md-block"></div>
		</div>
		<div class="col-12 col-md-9 p-3">
			<a href="javascript:;" style="color: red;position: absolute;right: 0;font-size: 30px;margin-top: -35px;padding: 10px;" onclick="$('#exitpopup').slideUp();$('#exitpopup_bg').fadeOut()">&times;</a>
			<form method="post" class="pt-4" action="/{{App::getLocale()}}/callback" onsubmit="$(this).hide();$('#callback-form-block').show()">
				@csrf
				<div class="form-group">
					<h2 style="color: #252525;text-align: left;">@lang('a.callback_head')</h2>
					<p style="color: #252525" class="pb-1">@lang('a.callback_subhead')</p>
				</div>
				<div class="block-brands-carousel__slider" data-layout="grid-4" style="width: 100%;">
					<div class="block-brands-carousel__preloader"></div>
					<div class="owl-carousel">
						@foreach(DB::table('brands')->where('source', 'LIKE', '%"duso"%')->where('brand_link', '!=', 'prochee')->select('brand_avatar', 'brand_link')->limit(18)->get() as $key => $brand)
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
				<div class="form-group">
					<input type="text" id="phone-a" class="form-control" name="phone" style="background: rgba(255,255,255,0.5);" required placeholder="@lang('a.callback_phone')">
				</div>
				<div class="form-group">
					<input type="email" class="form-control" name="email" style="background: rgba(255,255,255,0.5);" required placeholder="@lang('a.callback_email')">
				</div>
				<div class="g-recaptcha" data-sitekey="6LeKaREUAAAAALB6Sgjp5XqHq0Kb_aLEn_KORz6u"></div>
				<div class="form-group" style="text-align: left;">
					<input type="submit" class="a" value="@lang('a.callback_button')">
				</div>
			</form>
			<div id="callback-form-block" style="display: none;"><h2 style='color: #252525' class='pt-4'>@lang('a.callback_message')</h2></div>
		</div>
	</div>
</div>
<script>
	document.cookie = "modal=seen";
</script>
@endif