@extends('layouts.catalog')

@section('title') @lang('a.consulting') | @endsection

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
        .site{
            max-width: 100%;
            overflow-x: hidden;
            background: white;
        }
        .site__body{
            background: white !important;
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
@endsection

@section('content')
<section class="section1 konsalting">
    <div class="container">
        <h1 style="text-transform: uppercase;">@lang('a.consulting')</h1>
        <img src="/embed/consulting/red.png" alt="@lang('a.consulting') {{ env('APP_NAME') }}" class="business-top-img">
    </div>
</section>
<section class="section2">
    <div class="bg_link-konsalting"></div>
    <div class="container">
        <h2>Что мы предлагаем</h2>
        <div class="link-konsalting">
            <div>
                <a href="/{{App::getLocale()}}/consulting/salon-krasotyi-pod-klyuch">
                    <img src="/embed/consulting/Sal-kras.png" alt="@lang('a.consulting') {{ env('APP_NAME') }} Показать Салон красоты ключ">
                    <p>Салон красоты  "под ключ"</p>
                </a>
            </div>
            <div>
                <a href="/{{App::getLocale()}}/consulting/spa-salon-pod-klyuch">
                    <img src="/embed/consulting/spa-icon.png" alt="@lang('a.consulting') {{ env('APP_NAME') }} Показать Spa-салон под ключ">
                    <p>Spa-салон <br> "под ключ"</p>
                </a>
            </div>
            <div>
                <a href="/{{App::getLocale()}}/consulting/kosmetologicheskij-czentr-pod-klyuch">
                    <img src="/embed/consulting/Kos-salon-icon.png" alt="@lang('a.consulting') {{ env('APP_NAME') }} Показать Косметологический центр под ключ">
                    <p>Косметологический центр <br> "под ключ"</p>
                </a>
            </div>
        </div>
    </div>
</section>
<div class="footer-bottom">
    <div class="seo-text-bottom">
        <div class=" container">
        <p></p><p>Собственный косметический кабинет в Украине может открыть каждый желающий, однако далеко не каждому удается сделать его успешным. Так почему одни добиваются своей цели, а другие останавливаются из-за недостатка клиентов, больших налогов, высоких цен на материалы и оборудование?</p>

        <p>Наша компания DUSO специализируется на создании beauty – бизнеса с нуля и на дальнейшем его развитии. Индивидуальная работа по каждому направлению в салоне красоты проводится опытными специалистами,&nbsp; имеющими большой багаж знаний и навыков. Для каждого клиента мы находим креативные идеи, разрабатываем концепцию, обучаем персонал и запускаем проект. Даже если у вас уже имеется бизнес – косметологический центр, но вы не знаете, как его развивать дальше, мы поможем вам!</p>

        <p>Мы детально изучаем все направления в салонах красоты, выделяем сильные и слабые стороны, особенности применения современных технологий и многое другое. Это позволяет нам быть в курсе всех событий и нововведений в данной области, и предоставлять клиентам эффективную помощь. Ведь при развитии собственной организации каждый предприниматель сталкивается с ошибками и проблемами.</p>

        <p>Наша компания предоставляет консалтинговые услуги именно для того, чтобы помочь начинающим и опытным бизнесменам достичь своей цели и построить успешный косметологический центр.</p>

        <p>Для нас конкуренты салонов красоты не являются препятствием к развитию, это подтверждают и маркетинговые исследования в салонном бизнесе. Наша команда специалистов DUSO уже не первый год помогает развивать собственное направление в данной индустрии на территории Украины, поэтому мы точно знаем, как нужно действовать.</p>

        <p>Лучшая инвестиция в косметологический центр – это заключение договора с нашей компанией.</p>

        <p>Как открыть салон красоты?</p>

        <p>Запуск собственного предприятия, предоставляющего услуги по уходу за собой, не потребует от вас большого объема знаний, однако без них вы не сможете заниматься его развитием. В первую очередь вам потребуется разработка концепции в салоне красоты. Это поможет структурировать информацию и избежать популярных ошибок других предпринимателей. Анализ эффективности салона также неизбежен для уже существующих предприятий, и проводиться он должен профессионалами. Для этого у нас имеются все необходимые ресурсы и навыки, что значительно ускоряет этот процесс.</p>

        <p>Аудит салона позволяет нам понять текущее состояние дел и выявить ошибки. Оценка эффективности салона выполняется в обязательном порядке, когда к нам обращаются клиенты с действующей организацией. Наши специалисты изучают весь рабочий процесс, рекламную деятельность и особенности услуг. Проверка салона является комплексной и охватывает все стороны beauty индустрии. Это также и работа с конкурентами в салонном бизнесе!</p>

        <p>Проверить салон на эффективности мы сможем быстро и профессионально, исключая ошибки. К нашим услугам также относится и анализ конкурентов в салонном бизнесе. Изучаем крупные предприятия, их сильные и слабые стороны, используя данные в построении концепции и бизнес плана. Мы гарантируем вам профессиональный и эффективный анализ салона!&nbsp;</p>
        <p></p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="/embed/consulting/jquery.min.js.download"></script>
    <script src="/embed/consulting/jquery.mCustomScrollbar.min.js.download"></script>
    <script src="/embed/consulting/main_consulting.js"></script>
    <script src="/embed/consulting/lightbox.js.download"></script>
    <script src="/embed/consulting/maskedinput.js.download"></script>
    <script src="/embed/consulting/device.min.js.download"></script>
@endsection