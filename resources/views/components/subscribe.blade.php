<div style="width: 100%;background: #f1f1f1;">
	<div class="container pt-3 pt-md-4 pb-4" style="background-position: right bottom; background-repeat: no-repeat;text-shadow: 0px 0px 1px white;">
		<h2>{{env('APP_NAME')}} — @lang('a.tagline')</h2>
		<div class="row">
			<div class="col-12 col-md-11 seo-text hidden-seo-text">
				{!! App\Language::getSeoText() !!}
			</div>
			<div class="col-12 col-md-1 mt-4 mt-md-0">
				<a href="javascript:;" onclick="$('.seo-text').toggleClass('hidden-seo-text')" style="padding: 15px 17px;border: 1px solid;border-radius: 50%;">
					<i class="fa fa-plus"></i>
				</a>
			</div>
		</div>
	</div>
</div>