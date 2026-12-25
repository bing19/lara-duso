<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ua' ? 'uk' : app()->getLocale() }}" dir="ltr">
<head>
    <title>@yield('reset') Каталог DUSO</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no">
    <meta id="token" content="{{ csrf_token() }}" locale="{{ App::getLocale() }}" login-err="@lang('a.data_incorrect')">
    <link rel="icon" href="/images/favicon.png" type="image/png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,400i,500,500i,700,700i">
    <link rel="stylesheet" href="/vendor/bootstrap-4.2.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="/vendor/owl-carousel-2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/vendor/fontawesome-5.6.1/css/all.min.css">
    <link rel="stylesheet" href="/vendor/desoslide/animate.min.css">
    <link rel="stylesheet" href="/fonts/stroyka/stroyka.css">
    <script src="/vendor/jquery-3.3.1/jquery.min.js"></script>
    <script src="/vendor/bootstrap-4.2.1/js/bootstrap.bundle.min.js"></script>
    <script src="/vendor/owl-carousel-2.3.4/owl.carousel.min.js"></script>
    <script src="/vendor/nouislider-12.1.0/nouislider.min.js"></script>
    <script src="/js/number.js"></script>
    <script src="/js/main.js"></script>
    <script src="/vendor/svg4everybody-2.1.9/svg4everybody.min.js"></script>
    <script>svg4everybody();</script>
</head>

<body>

<div class="block">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 d-flex">
                <div class="card flex-grow-1 mb-lg-0">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#reset"><h3 class="card-title">@lang('a.reset')</h3></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div id="reset" class="container tab-pane active">

                                <div class="mt-4">
                                    @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                    @endif

                                    <form method="POST" action="{{ route('password.update') }}">
                                        @csrf

                                        <input type="hidden" name="token" value="{{ $token }}">
                                        <div class="form-group row">
                                            <label for="email" class="col-md-4 col-form-label text-md-right">@lang('a.email')</label>

                                            <div class="col-md-8">
                                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" placeholder="@lang('a.email')" required autocomplete="email" autofocus>

                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="password" class="col-md-4 col-form-label text-md-right">@lang('a.password')</label>

                                            <div class="col-md-8">
                                                <input id="password" type="password" placeholder="@lang('a.password')" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">@lang('a.confirm')</label>

                                            <div class="col-md-8">
                                                <input id="password-confirm" placeholder="@lang('a.confirm')" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <div class="col-md-12">
                                                <button type="submit" class="form-control btn-primary cursor-pointer">
                                                    @lang('a.reset')
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
