@extends('layouts.catalog')

@section('title') {{ $post->title }} | @lang('a.blog') - @endsection

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="{{ $post->pic }}"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">
@endsection

@section('content')
    @php Carbon\Carbon::setLocale((App::getLocale() == 'ua' ? 'uk' : App::getLocale())); @endphp
    @component('components.breadcrumbs', ['lnk' => $post->title, 'by' => 'post']) @endcomponent
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="block post post--layout--classic">
                    <div class="post__header post-header post-header--layout--classic">
                        <h1 class="post-header__title">{{ $post->title }}</h1>
                        <div class="post-header__meta">
                            <div class="post-header__meta-item"><a href="/{{App::getLocale()}}/about-us">{{env('APP_NAME')}}</a></div>
                            <div class="post-header__meta-item"><a>{{ \Carbon\Carbon::createFromTimeStamp(strtotime($post->updated_at))->diffForHumans() }}</a></div>
                            <div class="post-header__meta-item"><a href="#reviews">@lang('a.comments')</a></div>
                        </div>
                        <div class="post-header__categories" style="max-width: 100%; overflow: hidden;">
                            @foreach(json_decode($post->categories) as $cat)
                                <a href="/{{App::getLocale()}}/posts/tagged/{{$cat}}" class="mr-1">{{ App\News::newsCat($cat) }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="post__featured">
                        <a><img src="{{ $post->pic }}" alt="{{ $post->title }} - {{ env('APP_NAME') }} @lang('a.tagline')" style="width: 100%"></a>
                    </div>
                    <div class="post__content typography">
                        {!! $post->full_descr !!}
                    </div>
                    <div class="post__footer">
                        <div class="post__tags-share-links">
                            <div class="post__tags tags">
                                <div class="tags__list">
                                    @foreach(json_decode($post->categories) as $cat)
                                        <a href="/{{App::getLocale()}}/posts/tagged/{{$cat}}" class="mr-1">{{ App\News::newsCat($cat) }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <section class="post__section">
                        <h4 class="post__section-title">@lang('a.related_posts')</h4>
                        <div class="related-posts">
                            <div class="related-posts__list">
                                @foreach($related as $poster)
                                <div class="related-posts__item post-card post-card--layout--related">
                                    <div class="post-card__image">
                                        <a href="/{{App::getLocale()}}/blog/{{ $poster->link }}">
                                            <img src="{{ $poster->pic }}" alt="{{ $poster->title }} - {{ env('APP_NAME') }} @lang('a.tagline')" style="width: 100%">
                                        </a>
                                    </div>
                                    <div class="post-card__info">
                                        <div class="post-card__name">
                                            <a href="/{{App::getLocale()}}/blog/{{ $poster->link }}">{{ $poster->title }}</a>
                                        </div>
                                        <div class="post-card__date">
                                            {{ \Carbon\Carbon::createFromTimeStamp(strtotime($poster->updated_at))->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <!-- <section class="post__section">
                        <h4 class="post__section-title">Comments (4)</h4>
                        <ol class="comments-list comments-list--level--0">
                            <li class="comments-list__item">
                                <div class="comment">
                                    <div class="comment__avatar">
                                        <a href=""><img src="/images/avatars/avatar-1.jpg" alt=""></a>
                                    </div>
                                    <div class="comment__content">
                                        <div class="comment__header">
                                            <div class="comment__author">
                                                <a href="">Jessica Moore</a>
                                            </div>
                                            <div class="comment__reply">
                                                <button type="button" class="btn btn-xs btn-light">Reply</button>
                                            </div>
                                        </div>
                                        <div class="comment__text">Aliquam ullamcorper elementum sagittis. Etiam lacus lacus, mollis in mattis in, vehicula eu nulla. Nulla nec tellus pellentesque.</div>
                                        <div class="comment__date">November 30, 2018</div>
                                    </div>
                                </div>
                                <div class="comment-list__children">
                                    <ol class="comments-list comments-list--level--1">
                                        <li class="comments-list__item">
                                            <div class="comment">
                                                <div class="comment__avatar">
                                                    <a href=""><img src="/images/avatars/avatar-2.jpg" alt=""></a>
                                                </div>
                                                <div class="comment__content">
                                                    <div class="comment__header">
                                                        <div class="comment__author">
                                                            <a href="">Adam Taylor</a>
                                                        </div>
                                                        <div class="comment__reply">
                                                            <button type="button" class="btn btn-xs btn-light">Reply</button>
                                                        </div>
                                                    </div>
                                                    <div class="comment__text">Ut vitae finibus nisl, suscipit porttitor urna. Integer efficitur efficitur velit non pulvinar. Aliquam blandit volutpat arcu vel tristique. Integer commodo ligula id augue tincidunt faucibus.</div>
                                                    <div class="comment__date">December 4, 2018</div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="comments-list__item">
                                            <div class="comment">
                                                <div class="comment__avatar">
                                                    <a href=""><img src="/images/avatars/avatar-3.jpg" alt=""></a>
                                                </div>
                                                <div class="comment__content">
                                                    <div class="comment__header">
                                                        <div class="comment__author">
                                                            <a href="">Helena Garcia</a>
                                                        </div>
                                                        <div class="comment__reply">
                                                            <button type="button" class="btn btn-xs btn-light">Reply</button>
                                                        </div>
                                                    </div>
                                                    <div class="comment__text">Suspendisse dignissim luctus metus vitae aliquam. Vestibulum sem odio, ullamcorper a imperdiet a, tincidunt sed lacus. Sed magna felis, consequat a erat ut, rutrum finibus odio.</div>
                                                    <div class="comment__date">December 12, 2018</div>
                                                </div>
                                            </div>
                                        </li>
                                    </ol>
                                </div>
                            </li>
                            <li class="comments-list__item">
                                <div class="comment">
                                    <div class="comment__avatar">
                                        <a href=""><img src="/images/avatars/avatar-4.jpg" alt=""></a>
                                    </div>
                                    <div class="comment__content">
                                        <div class="comment__header">
                                            <div class="comment__author">
                                                <a href="">Ryan Ford</a>
                                            </div>
                                            <div class="comment__reply">
                                                <button type="button" class="btn btn-xs btn-light">Reply</button>
                                            </div>
                                        </div>
                                        <div class="comment__text">Nullam at varius sapien. Sed sit amet condimentum elit.</div>
                                        <div class="comment__date">December 5, 2018</div>
                                    </div>
                                </div>
                            </li>
                        </ol>
                    </section> -->
                    
                    <!-- <section class="post__section">
                        <h4 class="post__section-title">Write A Comment</h4>
                        <form>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="comment-first-name">First Name</label>
                                    <input type="text" class="form-control" id="comment-first-name" placeholder="First Name">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="comment-last-name">Last Name</label>
                                    <input type="text" class="form-control" id="comment-last-name" placeholder="Last Name">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="comment-email">Email Address</label>
                                    <input type="email" class="form-control" id="comment-email" placeholder="Email Address">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="comment-content">Comment</label>
                                <textarea class="form-control" id="comment-content" rows="6"></textarea>
                            </div>
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Post Comment</button>
                            </div>
                        </form>
                    </section> -->
                
                </div>
            </div>
            <div class="col-12 col-lg-4">
                @include('layouts.inc.blog-sidebar')
            </div>
        </div>
    </div>
@endsection
@section('scripts')

@endsection