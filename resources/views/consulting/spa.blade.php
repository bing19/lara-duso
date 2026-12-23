@extends('layouts.consulting')

@section('title') | @endsection

@section('meta')
<meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ env('APP_NAME') }} - @lang('a.tagline')"/>
    <meta property="og:title" content=""/>
    <meta property="og:url" content="{{\Request::url()}}"/>
    <meta property="og:locale" content="{{ (app()->getLocale() =='ru' ? 'ru_RU' : 'uk_UA') }}">
    <meta property="og:image" content="/images/og-logo.jpg"/>
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="768">

    <link rel="stylesheet" href="/embed/consulting/font-awesome.css">
    <link rel="stylesheet" href="/embed/consulting/jquery.mCustomScrollbar.min.css">
    <link rel="stylesheet" href="/embed/consulting/lightbox.css">
    <link rel="stylesheet" href="/embed/consulting/menu.css">
    <link rel="stylesheet" href="/embed/consulting/icons.css">
    <link rel="stylesheet" href="/embed/consulting/footer.css">
    <link rel="stylesheet" href="/embed/consulting/main.css">
    <link rel="stylesheet" href="/embed/consulting/fonts.css">
    <link rel="stylesheet" href="/embed/consulting/konsalding.css">
    <link rel="stylesheet" href="/embed/consulting/media-konsalding.css">
    <style type="text/css">
        body > div.site > div:nth-child(5){
            display: none;
        }
        .site__body{
            background: white !important;
        }
        .site{
            max-width: 100%;
            overflow-x: hidden;
            background: white;
        }
    </style>
    <script>
    !function(f,b,e,v,n,t,s)
    { if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window,document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1002455559911841'); 
        fbq('track', 'PageView');
    </script>
    <noscript>
       <img height="1" width="1" 
       src="https://www.facebook.com/tr?id=1002455559911841&ev=PageView
       &noscript=1"/>
    </noscript>
    <!-- End Facebook Pixel Code -->
@endsection

@section('content')

    @include('consulting.components.business3')
    @include('consulting.components.question')
    @include('consulting.components.help')
    @include('consulting.components.hr')

   <!--  <section class="wrapper steps">
        <div class="container steps-container">
            <div class="title title-black">
                <div class="title-text"><span class="red">5</span> ПРОСТЫХ ШАГОВ
                    <br>К ОТКРЫТИЮ СВОЕГО
                    <br>САЛОНА КРАСОТЫ</div>
            </div>
            <div class="slider-image">

                <div class="step-slide">
                    <img src="../assets/images/step1.jpg" alt="шаг 1" class="steps-image">
                    <div class="steps-slide">
                        <div class="steps-slide-title">1</div>
                        <div class="steps-slide-text">Мы продумаем концепцию салона и составим подробный бизнес-план проекта со всеми затратами.</div>
                    </div>
                </div>
                <div class="step-slide">
                    <img src="https://oldsite.duso.ua/kabine_pedibow_01.jpg" alt="шаг 1" class="steps-image">
                    <div class="steps-slide">
                        <div class="steps-slide-title">2</div>
                        <div class="steps-slide-text">Мы спроектируем уникальный дизайн интерьера и размещение оборудования в Вашем spa-салоне.</div>
                    </div>
                </div>
                <div class="step-slide">
                    <img src="https://oldsite.duso.ua/kabine_rlx_zwei_low.jpg" alt="шаг 1" class="steps-image">
                    <div class="steps-slide">
                        <div class="steps-slide-title">3</div>
                        <div class="steps-slide-text">Подберем эксклюзивное и качественное оборудование мировых производителей (Германия, США, ФранциЯ, Италия, Австрия).</div>
                    </div>
                </div>
                <div class="step-slide">
                    <img src="../assets/images/23432343242342.jpg" alt="шаг 1" class="steps-image">
                    <div class="steps-slide">
                        <div class="steps-slide-title">4</div>
                        <div class="steps-slide-text">Соберем и осуществим профессиональную подготовку руководителей, администраторов, косметологов и мастеров.</div>
                    </div>
                </div>
                <div class="step-slide">
                    <img src="../assets/images/step5.jpg" alt="шаг 1" class="steps-image">
                    <div class="steps-slide">
                        <div class="steps-slide-title">5</div>
                        <div class="steps-slide-text">Для нас важно, чтобы Ваш "красивый бизнес" был успешным, и именно поэтому мы - первая компания в Украине которая создала услугу "эффективного управления салоном красоты", позволяющую повысить доходность салона, наладить работу персонала и увеличить посещаемость клиентов.</div>
                    </div>
                </div>

            </div>
            <div class="slider-text steps-slider">
                <div class="step-pgination"><i>1</i>
                    <div class="step-img"><span class="left"><i
                                    class="step-icon-step-left"></i></span><span class="right"><i
                                    class="step-icon-step-right"></i></span>
                    </div>
                </div>
                <div class="step-pgination"><i>2</i>
                    <div class="step-img"><span class="left"><i
                                    class="step-icon-step-left"></i></span><span class="right"><i
                                    class="step-icon-step-right"></i></span>
                    </div>
                </div>
                <div class="step-pgination"><i>3</i>
                    <div class="step-img"><span class="left"><i
                                    class="step-icon-step-left"></i></span><span class="right"><i
                                    class="step-icon-step-right"></i></span>
                    </div>
                </div>
                <div class="step-pgination"><i>4</i>
                    <div class="step-img"><span class="left"><i
                                    class="step-icon-step-left"></i></span><span class="right"><i
                                    class="step-icon-step-right"></i></span>
                    </div>
                </div>
                <div class="step-pgination"><i>5</i>
                    <div class="step-img"><span class="left"><i
                                    class="step-icon-step-left"></i></span><span class="right"><i
                                    class="step-icon-step-right"></i></span>
                    </div>
                </div>

            </div>
        </div>
    </section> -->

    @include('consulting.components.calc')

    <section id="benefits" class="wrapper benefits">
        <div class="container benefits-container">
            <div class="title title-right title-black benefits-title">
                <div class="title-number">07</div>
                <div class="title-text">Наши
                    <br>преимущества</div>
            </div>
            <div class="benefits-box">
                <div class="benefits-block">
                    <div class="benefits-img"><img src="/embed/consulting/images/imgs/benefits-key.png" alt="преимущество"></div>
                    <div class="benefits-text">ОТКРЫТО 170 УСПЕШНЫХ САЛОНОВ КРАСОТЫ "ПОД КЛЮЧ", И МЫ НЕ ОСТАНАВЛИВАЕМСЯ
                    </div>
                </div>
                <div class="benefits-block">
                    <div class="benefits-img"><img src="/embed/consulting/images/imgs/2_benefits.png" alt="преимущество"></div>
                    <div class="benefits-text">БОЛЕЕ 4 000 СПЕЦИАЛИСТОВ BEAUTY ИНДУСТРИИ ПОСЕЩАЛИ НАШИ КУРСЫ, ЛЕКЦИИ И СЕМИНАРЫ
                    </div>
                </div>
                <div class="benefits-block">
                    <div class="benefits-img"><img src="/embed/consulting/images/imgs/3_benefits.png" alt="преимущество"></div>
                    <div class="benefits-text">390 САЛОНОВ КРАСОТЫ ПОЛУЧИЛИ ПОМОЩЬ ОРГАНИЗАЦИИ БИЗНЕСА, И ЭТА ЦИФРА ПОСТОЯННО РАСТЕТ
                    </div>
                </div>
                <div class="benefits-block">
                    <div class="benefits-img"><img src="/embed/consulting/images/imgs/4_benefits.png" alt="преимущество"></div>
                    <div class="benefits-text">УЖЕ СОЗДАНО БОЛЕЕ 160 УНИКАЛЬНЫХ ДИЗАЙН-ПРОЕКТОВ САЛОНОВ, СПА-ЦЕНТРОВ И МЕДИКО-КОСМЕТОЛОГИЧЕСКИХ КЛИНИК
                    </div>
                </div>
                <div class="benefits-block">
                    <div class="benefits-img"><img src="/embed/consulting/images/imgs/5_benefits.png" alt="преимущество"></div>
                    <div class="benefits-text">ПЕРВАЯ В УКРАИНЕ КОМПАНИЯ, КОТОРАЯ НАЧАЛА ПРЕДОСТАВЛЯТЬ УСЛУГУ "ЭФФЕКТИВНОГО УПРАВЛЕНИЯ САЛОНОМ КРАСОТЫ"
                    </div>
                </div>
                <div class="benefits-block">
                    <div class="benefits-img"><img src="/embed/consulting/images/imgs/6_benefits.png" alt="преимущество"></div>
                    <div class="benefits-text">12 ЛЕТ ОПЫТА СОЗДАНИЯ УСПЕШНЫХ ПРЕДПРИЯТИЙ ИНДУСТРИИ КРАСОТЫ
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('consulting.components.portfolio')
    @include('consulting.components.packs')
    @include('consulting.components.keys')
    @include('consulting.components.saloons')

    <section class="wrapper faq">
        <div id="scroll_form_pod-klyuch" class="container faq-container">
            <div class="title title-center faq-title">
                <div class="title-number">12</div>
                <div class="title-text">Остались вопросы?</div>
            </div>
            <form onsubmit="return false;" action="https://oldsite.duso.ua/mail.php" class="valid-form faq-form">
                <input type="hidden" name="to" value="bbc@duso.ua,info@duso.ua,motuz@duso.ua,consalting@duso.ua,bbc-13@ukr.net">
                <input class="mail-title" name="mail-title" type="hidden" value="Заявка консультация">
                <div class="faq-input-place">
                    <span class="validform-1">Введите корректное имя</span>
                    <input type="text" name="name" class="valid faq-input" onkeyup="if(/[^a-zA-Zа-яА-ЯёЁ .]/i.test(this.value)){ this.value='';}" placeholder="Введите Ваше имя">
                </div>
                <div class="faq-input-place">
                    <span class="validform-2">Введите корректный телефон </span>
                    <input type="text" name="phone" class="phone tel valid faq-input" placeholder="Введите Ваш телефон">
                </div>
                <div class="faq-submit-place">
                    <input type="submit" class="faq-submit" value="Получить консультацию">
                </div>
            </form>
        </div>
    </section>

@endsection

@section('scripts')
<script src="/embed/consulting/jquery.min.js"></script>
<script src="/embed/consulting/jquery.mCustomScrollbar.min.js"></script>
<script src="/embed/consulting/main.js"></script>
<script src="/embed/consulting/menu.js"></script>
<script src="/embed/consulting/lightbox.js"></script>
<script src="/embed/consulting/maskedinput.js"></script>
<script src="/embed/consulting/device.min.js"></script>
@endsection