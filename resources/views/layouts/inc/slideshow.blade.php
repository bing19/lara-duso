<div class="block-slideshow block-slideshow--layout--with-departments block">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-12 d-lg-block"></div>
            <div class="col-12 col-lg-10 col-xl-7">
                <div class="block-slideshow__body bg-f1">
                    <div class="owl-carousel">
                        @foreach($slides as $slide)
                        <a class="block-slideshow__slide bg-f1" href="{{ $slide->link ?? '/'.App::getLocale() }}">
                            <div class="block-slideshow__slide-image block-slideshow__slide-image--desktop" style="background-image: url({{ asset($slide->image) }}); background-size: cover; background-position: left center"></div>
                            <div class="block-slideshow__slide-image block-slideshow__slide-image--mobile" style="background-image: url({{ asset($slide->image) }}); background-size: cover; background-position: left center"></div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3 col-12 d-xl-block d-block d-lg-none d-md-block show-on-mob-second-slide">
                <div style="height: 395px; padding-left: 0; margin-left: -20px; margin-top: 14.5px; background-size: cover; background-position: left center;">
                    <div class="banner-slideshow__body">
                        <div class="owl-carousel owl-banners bg-f1">
                            @foreach($banners as $slide)
                            <a class="block-slideshow__slide" href="{{ $slide->link ?? '/'.App::getLocale() }}">
                                <div class="block-slideshow__slide-image block-slideshow__slide-image--desktop" style="background-image: url({{ asset($slide->image) }}); background-size: cover; background-position: left center"></div>
                                <div class="block-slideshow__slide-image block-slideshow__slide-image--mobile" style="background-image: url({{ asset($slide->image) }}); background-size: cover; background-position: left center"></div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>