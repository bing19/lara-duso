<div class="widget-filters widget" data-collapse data-collapse-opened-class="filter--opened">
	<h4 class="widget__title" style="font-size: 16px;">
		<small>@lang('a.category')</small><br>
		{{ $categoryname }}
	</h4>
	<div class="widget-filters__list">
		@if(!$children->isEmpty())
			<div class="widget-filters__item">
				<div class="filter filter--opened" data-collapse-item>
					<button type="button" class="filter__title" data-collapse-trigger>
						@lang('a.category')
						<svg class="filter__arrow" width="12px" height="7px">
							<use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
						</svg>
					</button>
					<div class="filter__body" data-collapse-content>
						<div class="filter__container">
							<div class="filter-list">
								<div class="filter-list__list toggle-fliter-cats" data-count="{{$children->count()}}">
									@foreach($children as $key => $child)
									<a class="filter-list__item" href="{{Request::url()}}/{{$child->link}}" style="color: #6b6b6b">
										<svg class="input-check__icon" width="9px" height="7px">
											<use xlink:href="/images/sprite.svg#arrow-rounded-left-6x9"></use>
										</svg>
										<span class="filter-list__title">
											{{$child->name}}
										</span>
									</a>
									@endforeach
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		@endif
		@if(!$children->isEmpty())
			<!-- <div class="widget-filters__item">
				<div class="filter filter--opened" data-collapse-item>
					<button type="button" class="filter__title" data-collapse-trigger>
						@lang('a.category')
						<svg class="filter__arrow" width="12px" height="7px">
							<use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
						</svg>
					</button>
					<div class="filter__body" data-collapse-content>
						<div class="filter__container">
							<div class="filter-list">
								<div class="filter-list__list toggle-fliter-cats" data-count="{{$children->count()}}">
									@foreach($children as $key => $child)
									<a class="filter-list__item" href="{{Request::url()}}/{{$child->link}}" style="color: #6b6b6b">
										<svg class="input-check__icon" width="9px" height="7px">
											<use xlink:href="/images/sprite.svg#arrow-rounded-left-6x9"></use>
										</svg>
										<span class="filter-list__title">
											{{$child->name}}
										</span>
									</a>
									@endforeach
								</div>
							</div>
						</div>
					</div>
				</div>
			</div> -->
		@endif
		@if($category_brands !== [])
			<div class="widget-filters__item">
				<div class="filter filter--opened" data-collapse-item>
					<button type="button" class="filter__title" data-collapse-trigger>
						@lang('a.by_brand')
						<svg class="filter__arrow" width="12px" height="7px">
							<use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
						</svg>
					</button>
					<div class="filter__body" data-collapse-content>
						<div class="filter__container">
							<div class="filter-list">
								<!-- <div class="mb-3">
									<small>
										<a href="javascript:;" class="brands-checkbox-togler brands-checkbox-check">@lang('a.check_all')</a>
										<a href="javascript:;" class="brands-checkbox-togler brands-checkbox-hide" style="display: none;">@lang('a.uncheck_all')</a>
									</small>
								</div> -->
								<div class="filter-list__list toggle-fliter-brands" data-count="{{$category_brands->count()}}">
									@foreach($category_brands as $key => $brand)
									<label class="filter-list__item" style="{{($key > 2 ? 'display: none;' : '')}}">
										<span class="filter-list__input input-check">
											<span class="input-check__body">
												<input class="input-check__input" type="checkbox">
												<span class="input-check__box"></span>
												<svg class="input-check__icon" width="9px" height="7px">
													<use xlink:href="/images/sprite.svg#check-9x7"></use>
												</svg>
											</span>
										</span>
										<span class="filter-list__title">
											{{$brand->name}}
										</span>
										<!-- <span class="filter-list__counter">0</span> -->
									</label>
									@endforeach
								</div>
								@if($category_brands->count() >= 5)
									<div class="mt-3">
										<small>
											<a class="cursor-pointer toggler-fliter-brands" data-show-text="@lang('a.display_all')" data-hide-text="@lang('a.hide_all')">@lang('a.display_all')</a>
										</small>
									</div>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		@endif
		<!-- ================================ -->
		<div class="widget-filters__item">
			<div class="filter filter--opened" data-collapse-item>
				<button type="button" class="filter__title" data-collapse-trigger>
					@lang('a.by_price')
					<svg class="filter__arrow" width="12px" height="7px">
						<use xlink:href="/images/sprite.svg#arrow-rounded-down-12x7"></use>
					</svg>
				</button>
				<div class="filter__body" data-collapse-content>
					<div class="filter__container">
						<div class="filter-price" data-min="500" data-max="1500" data-from="590" data-to="1130">
							<div class="filter-price__slider"></div>
							<div class="filter-price__title">@lang('a.price'): 
								<span class="filter-price__min-value"></span> @lang('a.'.strtolower($currency_current)) – <span class="filter-price__max-value"></span> @lang('a.'.strtolower($currency_current))
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="widget-filters__actions d-flex">
		<button class="btn btn-primary btn-sm">@lang('a.filter')</button>
		<!-- <button class="btn btn-secondary btn-sm">@lang('a.reset')</button> -->
	</div>
</div>