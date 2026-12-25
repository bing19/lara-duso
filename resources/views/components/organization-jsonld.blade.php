@php
    $organizationSiteUrl = rtrim(env('APP_URL', 'https://duso.ua'), '/');
    $organizationJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => $organizationSiteUrl . '/#organization',
        'name' => 'DUSO',
        'alternateName' => ['ДЮСО', 'DUSO Ukraine'],
        'url' => $organizationSiteUrl . '/ua',
        'logo' => $organizationSiteUrl . '/images/logo-black.png',
        'foundingDate' => '2006-08-16',
        'description' => 'DUSO — офіційний дистриб’ютор в Україні професійного косметологічного, SPA, лазерного, салонного та трихологічного обладнання: Quanta System, ENDYMED, icoone, Lighthera PRO, Gharieni, Takara Belmont, Gamma&Bross, Tricopat.',
        'email' => '1@duso.ua',
        'telephone' => '+380445067777',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'вул. Садово-Ботанічна, 64',
            'addressLocality' => 'Київ',
            'postalCode' => '01014',
            'addressCountry' => 'UA'
        ],
        'areaServed' => 'UA',
        'sameAs' => [
            'https://www.facebook.com/duso.ua',
            'https://www.instagram.com/duso.ua/',
            'https://www.youtube.com/channel/UCkPfW-M9goPMARHQcCg9Zaw',
            'https://www.tiktok.com/@duso.ua',
            'https://t.me/duso_company'
        ]
    ];
@endphp
<script type="application/ld+json">
    {!! json_encode($organizationJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
