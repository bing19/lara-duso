<section id="packs" class="wrapper packs" style="background: url(/images/bgs/17.png) no-repeat center top;background-color: #6c0001;background-size: 100%;">
    <div class="container packs-container">
        <div class="title title-black packs-title">
            <div class="title-number">09</div>
            <div class="title-text">
                @if(App::getLocale() == 'ru')
                    Наши<br> пакеты
                @else
                    Наші<br> пакети
                @endif
            </div>
        </div>
        <div class="packs-blocks">
            <a href="/documents/Paket_bazovuy.pdf" target="_blank">
                <img src="/embed/center/pack1.png" alt="Базовый пакет">
                <span class="pack-block-title">
                    @if(App::getLocale() == 'ru')
                        Базовый
                    @else
                        Базовий
                    @endif
                </span>
                <span class="price-download">@if(App::getLocale() == 'ru') скачать прайс @else скачати прайс @endif</span>
                <span class="arrows">
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                </span>
            </a>
            <a href="/documents/Paket_standart.pdf" target="_blank">
                <img src="/embed/center/pack2.png" alt="Стандарт пакет">
                <span class="pack-block-title">Стандарт</span>
                <span class="price-download">@if(App::getLocale() == 'ru') скачать прайс @else скачати прайс @endif</span>
                <span class="arrows">
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                </span>
            </a>
            <a href="/documents/Paket_VIP.pdf" target="_blank">
                <img src="/embed/center/pack3.png" alt="VIP пакет">
                <span class="pack-block-title">VIP</span>
                <span class="price-download">@if(App::getLocale() == 'ru') скачать прайс @else скачати прайс @endif</span>
                <span class="arrows">
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                </span>
            </a>
        </div>
    </div>
</section>