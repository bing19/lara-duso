
<div class="block block-sidebar--position--end">
    <div class="block-sidebar__item">
        <div class="widget-search">
            <form class="widget-search__body" method="get" action="/{{App::getLocale()}}/posts/search">
                <input class="widget-search__input" name="q" placeholder="@lang('a.search')" type="text" autocomplete="off" spellcheck="false">
                <button class="widget-search__button" type="submit">
                    <svg width="20px" height="20px">
                        <use xlink:href="/images/sprite.svg#search-20"></use>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <div class="block-sidebar__item">
        <div class="widget-aboutus widget">
            <h4 class="widget__title">@lang('a.social_media') {{ env('APP_NAME') }}</h4>
            <div class="widget-aboutus__text">
                @lang('a.subscribe_text')! @lang('a.follow_us')
            </div>
            <div class="widget-aboutus__socials">
                <ul>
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

    <div class="block-sidebar__item">
        <div class="widget-posts widget">
            <h4 class="widget__title">@lang('a.latest_posts')</h4>
            <div class="widget-posts__list">
                @foreach($latest as $post)
                <div class="widget-posts__item">
                    <div class="widget-posts__image">
                        <a href="/{{App::getLocale()}}/blog/{{ $post->link }}">
                            <img src="{{ $post->pic }}" alt="{{ $post->title }} - {{ env('APP_NAME') }} @lang('a.tagline')" 
                                style="width: 100%;">
                        </a>
                    </div>
                    <div class="widget-posts__info">
                        <div class="widget-posts__name">
                            <a href="/{{App::getLocale()}}/blog/{{ $post->link }}">{{ $post->title }}</a>
                        </div>
                        <div class="widget-posts__date">{{ \Carbon\Carbon::createFromTimeStamp(strtotime($post->updated_at))->diffForHumans()  }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="tags tags--lg mt-4">
    	<div class="tags__list">
    		@foreach($news_tags as $tag)
    		<a href="/{{App::getLocale()}}/posts/tagged/{{ $tag->link }}">{{ $tag->name }}</a>
    		@endforeach
    	</div>
    </div>
</div>