<?php

namespace App\Http\Controllers;

use DB;
use App;
use Auth;
use Cookie;
use App\Language;
use App\Currency;
use App\Category;
use App\Product;
use App\Brand;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Mail\UserRedisteredEmail;
use App\Mail\OrderSubmitedEmail;
use App\Mail\OrderSubmitedAdminEmail;
use App\Mail\NewQuestionEmail;
use App\Mail\NewReviewEmail;
use App\Mail\NewRequestEmail;
use Illuminate\Support\Facades\Mail;

class MainController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function main()
    {
        $ads = [];
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $banners = DB::table('galleries')->where('id', 10)->value('slides');
        $slides = DB::table('galleries')->where('id', 9)->value('slides');
        $brands = DB::table('brands')->where('source', 'LIKE', '%"duso"%')->where('brand_link', '!=', 'prochee')->select('brand_avatar', 'brand_link')->limit(18)->get();
        $featured = Product::getTopProds('duso');
        $catalog = Product::getTopHome('duso', 16);
        $adsets = DB::table('ad_sets')->where('is_active', 1)
                    ->inRandomOrder()->limit(1)->get()->toArray();
        if ($adsets !== null) {
            foreach ($adsets as $key => $adset) {
                $variable = DB::table('ads')->where('is_active', true)
                    ->where('ad_set', 'like', '%"' . $adset->id . '"%')->get();
                foreach ($variable as $r => $value) {
                    $ads[$key][$r]['pic'] = $value->pic;
                    $ads[$key][$r]['link'] = $value->link;
                    $ads[$key][$r]['title'] = $value->title;
                    $ads[$key][$r]['size'] = $value->size;
                }
            }
        }

        // DB::table('site_options')
        //     ->where('option_key', 'social')
        //     ->where('source', 'duso')
        //     ->update(['option_value' => '[ {"icon":"facebook","link":"https://www.facebook.com/duso.ua"}, {"icon":"instagram","link":"https://www.instagram.com/duso_company/"}, {"icon":"youtube","link":"https://www.youtube.com/channel/UCkPfW-M9goPMARHQcCg9Zaw"}, {"icon":"pinterest","link":"https://www.pinterest.com/sergiimotuz/"}, {"icon":"whatsapp","link":"https://api.whatsapp.com/send?phone=380445315722"}, {"icon":"viber","link":"viber://pa?chatURI=dusoukraine"}, {"icon":"facebook-messenger","link":"https://m.me/duso.ua"} ]']);

        // DB::table('site_options')
        //     ->where('option_key', 'footermenu1')
        //     ->where('source', 'duso')
        //     ->update(['option_value' => '[ {"name":"г. Киев, ул. Тимирязевская, 64", "lang":"ru", "email": "1@duso.ua", "phone":"+38 (044) 506-77-77"}, {"name":"м. Київ, ул. Тимирязівська, 64", "lang":"ua", "email": "1@duso.ua", "phone":"+38 (067) 239-20-09"} ]']);

        // DB::table('site_options')->where('option_key', 'seo_text')
        //     ->where('option_helper', 'ru')
        //     ->where('source', 'like', '%duso%')
        //     ->update(['option_value' => '<div><p><strong>Компанія ДЮСО</strong> відкриває успішні бізнес-проекти в beauty-індустрії і впевнено лідирує на ринку косметологічного обладнання та косметологічної меблів для салонів краси, SPA центрів, WELLNESS, МАНИКЮРА і ПЕДИКЮРУ, ПЕРУКАРЕНЬ.</p><p>Консалтинг <strong>ДЮСО </strong>- ми пропонуємо професійну допомогу у відкритті з нуля і «під ключ» салонів краси, перукарень, барбершопов, підприємств індустрії краси, клінік естетичної медицини і СПА-центрів.</p><p>У нашій компанії вам запропонують повний комплекс послуг - від розробки дизайн-проекту і створення бізнес-плану салону краси до комплексного оснащення вашого б`юті-центру професійним висококласним косметологічним обладнанням!</p><p>У <strong>ДЮСО </strong>запропонований широкий асортимент косметологічного обладнання: апарати для косметології, косметологічні апарати для особи, професійні апарати по догляду за обличчям і тілом, апарати для масажу, сучасні апаратні методики проти старіння шкіри, апарати для рф-ліфтингу і комплексної RF-терапії, косметологічні апарати для мікронідлінга -мікроігольчатой ​​терапії, обладнання для неінвазивної косметології, косметологічні лазери для епіляції, апарати для лазерного ліполізу, обладнання для лазерної косметолог ії, апарати для фракційного омолодження шкіри, апарати для SMAS-ліфтингу омолодження з технологією HIFU, косметологічні системи ультразвукового ліполізу, універсальні лазери IPL-терапії для фотоомолодження, апарати для кріоліполіза, апаратні технології для вакуумного масажу, системи для корекції контурів тіла, апарати кавітації, апарати кисневої мезотерапії, косметологічні комбайни для догляду за шкірою обличчя, мультифункціональні косметологічні платформи для гідропілінг, мікродермабразії, електропорації, апарати для л ица і тіла з LED (світлодіодами), апарати для іонофорезу, фонофорез і кріотерапії.</p><p>У нас ви можете купити найкраще обладнання для косметологічних кабінетів, обладнання для нігтьового салону, обладнання для подологіческого кабінету, дзеркала для салону краси, лампи лупи, інвентар для салону краси, косметологічні кушетки, інструменти для салонів краси, косметологічні столи, крісла для салонів краси, косметологічні стільчики, косметологічні візки, інструменти для стерилізації та дезінфекції, лампи для манікюру, подологіческіе крісла, крісла з ваннами для педикюру, подологіческіе крісла-ку еткі, апарати для процедур апаратного манікюру і апаратного педикюру, косметологічні кушетки з підігрівом, кушетки для масажу, засоби по догляду за нігтями і косметику для рук і ніг, косметику і доглядають кошти, що забезпечують здоров`я, захист і зміцнення нігтьової пластини</p><p>ВСЕ, що потрібно для перукарень: аксесуари для перукарень, дзеркала для перукарні, інвентар для перукарні, Барбер-крісла, мийки крісла для перукарні, обладнання для перукаря, перукарні столики, перукарський стіл з дзеркалом, професійне перукарське обладнання, стільці для перукарні, візки для перукарів, перукарні тумбочки, крісла для барбершопов</p><p>Ми є ексклюзивним представником відомих світових брендів, таких як:&nbsp;</p><p></p><ul><li><span style="font-size: 1rem;">Takara Belmont (Японія),&nbsp;</span></li><li><span style="font-size: 1rem;">Gamma &amp; Bross (Італія) виробляють обладнання для перукарень, барбершопов і салонів краси преміум і люкс-класу,</span></li><li>GHARIENI (Німеччина) - на думку Forbes Travel Guide - Gharieni Group є зразком якості і визнаний, як кращий виробник обладнання для SPA і wellness для готелів і курортів класу люкс на 2019 рік!</li><li>Icoone (Італія),&nbsp;</li><li>EndyMed (Ізраїль),&nbsp;</li><li>концерн EunSung Global - з 1995 року займається створенням, розробкою, виробництвом обладнання для естетичної медицини і косметології.</li><li>DIDIER Lab - розкішний бренд NAIL-індустрії з ФРАНЦІЇ,</li><li>BAEHR - усвідомлений вибір Подогов, це бренд професійної косметики та обладнання по догляду за ногами і руками з Німеччини.</li></ul><p></p><p>Кожне перукарське крісло, мийка для голови або стильне дзеркало для барбершопа створені руками майстрів, захоплених своєю справою.</p></div>']);


        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('main', [
            'ads' => $ads,
            'languages' => $languages,
            'catalog' => $catalog,
            'featured' => $featured,
            'currencies' => $currencies,
            'slides' => json_decode($slides),
            'banners' => json_decode($banners),
            'categories' => $categories, 
            'brands' => $brands, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function product($slug)
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');
        $product = Product::getProdByLink($slug, 'duso');
        $comments = DB::table('comments')
            ->where('created_for', 'product')
            ->where('link', $slug)
            ->whereNotNull('user_name')
            ->where('user_name', '<>', '')
            ->whereNotNull('message')
            ->where('message', '<>', '')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        if ($product == null) {
            return abort(404);
        }

        session([$this->reviewSessionKey($slug) => time()]);
        
        $newcount = $product->views_count + 1;
        DB::table('products')
            ->where('id', $product->product_id)->update(['views_count' => "$newcount"]);
        
        $brands = DB::table('brands')
            ->where('source', 'LIKE', '%duso%')
            ->select('brand_avatar', 'brand_link')
            ->limit(8)
            ->get();

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();
        $reviewSummary = self::reviewSummary($comments);

        $brandName = DB::table('brands_translations')
            ->where('brand_id', $product->brand_id)
            ->where('lang', App::getLocale())
            ->value('name');

        $categoryName = null;
        $categoryIds = json_decode($product->categories, true);
        if (is_array($categoryIds) && !empty($categoryIds)) {
            $categoryId = end($categoryIds);
            $categoryName = DB::table('categories_translations')
                ->where('lang', App::getLocale())
                ->where('category_id', $categoryId)
                ->value('name');
        }

        $availability = self::productAvailability($product);
        $productJsonLd = self::productJsonLd(
            $product,
            $comments,
            $brandName,
            $categoryName,
            \Request::url(),
            $currency_current,
            $availability['schema']
        );

        if (explode('/', \Request::path())[1] == 'embed') {
            return view('embed', [
                'languages' => $languages,
                'featured' => $featured,
                'currencies' => $currencies,
                'product' => $product,
                'categories' => $categories, 
                'brands' => $brands, 
                'footer_social' => json_decode($footer_social), 
                'footer_contacts' => json_decode($footer_contacts), 
                'currency_current' => $currency_current,
                'productAvailability' => $availability['schema'],
                'productAvailabilityLabel' => $availability['label'],
                'productAvailabilityClass' => $availability['class'],
                'reviewSummary' => $reviewSummary
            ]);
        }

        $faqItems = self::faqItems('product', $product->product_id);
        $faqJsonLd = self::faqJsonLd($faqItems);

        return view('product', [
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'product' => $product,
            'comments' => $comments,
            'categories' => $categories, 
            'brands' => $brands, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current,
            'productJsonLd' => $productJsonLd,
            'productAvailability' => $availability['schema'],
            'productAvailabilityLabel' => $availability['label'],
            'productAvailabilityClass' => $availability['class'],
            'reviewSummary' => $reviewSummary,
            'faqItems' => $faqItems,
            'faqJsonLd' => $faqJsonLd
        ]);
    }

    private static function reviewSummary($comments)
    {
        $ratingTotal = 0;
        $reviewCount = 0;

        foreach ($comments as $comment) {
            $stars = filter_var($comment->stars, FILTER_VALIDATE_FLOAT);

            if ($stars === false || $stars < 1 || $stars > 5) {
                continue;
            }

            $ratingTotal += (float) $stars;
            $reviewCount++;
        }

        if ($reviewCount === 0) {
            $reviewLabel = __('a.reviews');
        } elseif ($reviewCount % 10 === 1 && $reviewCount % 100 !== 11) {
            $reviewLabel = __('a.reviews1');
        } elseif ($reviewCount % 10 >= 2 && $reviewCount % 10 <= 4 && ($reviewCount % 100 < 10 || $reviewCount % 100 >= 20)) {
            $reviewLabel = __('a.reviews4');
        } else {
            $reviewLabel = __('a.reviews');
        }

        return [
            'rating' => $reviewCount > 0 ? round($ratingTotal / $reviewCount, 1) : 0,
            'count' => $reviewCount,
            'label' => $reviewLabel
        ];
    }

    private static function faqItems($entityType, $entityId)
    {
        return DB::table('faq_items')
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->where('locale', App::getLocale())
            ->where('is_active', 1)
            ->whereNotNull('question')
            ->where('question', '<>', '')
            ->whereNotNull('answer')
            ->where('answer', '<>', '')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function ($faq) {
                $faq->question_text = self::faqPlainText($faq->question);
                $faq->answer_html = self::faqSafeHtml($faq->answer);
                $faq->answer_text = self::faqPlainText($faq->answer_html);

                return $faq;
            })
            ->filter(function ($faq) {
                return $faq->question_text !== '' && $faq->answer_text !== '';
            })
            ->values();
    }

    private static function faqPlainText($value)
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    private static function faqSafeHtml($value)
    {
        $html = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $allowedTags = '<p><br><ul><ol><li><strong><em><b><i><a>';
        $html = strip_tags($html, $allowedTags);

        return preg_replace_callback('/<\s*(\/?)\s*([a-z0-9]+)(?:\s+[^>]*)?\s*\/?>/i', function ($match) {
            $closing = $match[1] === '/';
            $tag = strtolower($match[2]);

            if ($closing) {
                return '</' . $tag . '>';
            }

            if ($tag === 'br') {
                return '<br>';
            }

            if ($tag === 'a') {
                $attributes = $match[0];
                $href = '';

                if (preg_match('/\bhref\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $attributes, $hrefMatch)) {
                    $href = $hrefMatch[1] !== '' ? $hrefMatch[1] : ($hrefMatch[2] !== '' ? $hrefMatch[2] : $hrefMatch[3]);
                }

                if ($href !== '' && !preg_match('/^\s*(?:javascript|data|vbscript):/i', $href)) {
                    return '<a href="' . e($href) . '">';
                }
            }

            return '<' . $tag . '>';
        }, $html);
    }

    private static function faqJsonLd($faqItems)
    {
        $mainEntity = [];

        foreach ($faqItems as $faq) {
            if ($faq->question_text === '' || $faq->answer_text === '') {
                continue;
            }

            $mainEntity[] = [
                '@type' => 'Question',
                'name' => $faq->question_text,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq->answer_text
                ]
            ];
        }

        if (empty($mainEntity)) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $mainEntity
        ];
    }

    private static function brandJsonLd($brand, $catalog, $url)
    {
        $siteUrl = rtrim(env('APP_URL', \Request::getSchemeAndHttpHost()), '/');
        $brandUrl = rtrim($url, '/');
        $brandId = $brandUrl . '#brand';
        $pageId = $brandUrl . '#webpage';
        $breadcrumbId = $brandUrl . '#breadcrumb';
        $language = App::getLocale() === 'ru' ? 'ru-RU' : 'uk-UA';
        $description = trim(strip_tags((string) ($brand->full_descr ?: $brand->short_descr)));
        $description = trim(preg_replace('/\s+/u', ' ', html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        $brandData = [
            '@type' => 'Brand',
            '@id' => $brandId,
            'name' => (string) $brand->name,
            'url' => $brandUrl,
            'mainEntityOfPage' => [
                '@id' => $pageId
            ]
        ];

        if ($description !== '') {
            $brandData['description'] = $description;
        }

        $brandImage = trim((string) $brand->brand_avatar);
        if ($brandImage !== '') {
            if (!preg_match('/^https?:\/\//i', $brandImage)) {
                $brandImage = $siteUrl . '/' . ltrim($brandImage, '/');
            }

            $brandData['logo'] = $brandImage;
        }

        $pageData = [
            '@type' => 'CollectionPage',
            '@id' => $pageId,
            'url' => $brandUrl,
            'name' => (string) $brand->name,
            'inLanguage' => $language,
            'about' => [
                '@id' => $brandId
            ],
            'mainEntity' => [
                '@id' => $brandId
            ],
            'breadcrumb' => [
                '@id' => $breadcrumbId
            ]
        ];

        if ($description !== '') {
            $pageData['description'] = $description;
        }

        $itemList = [];
        $position = 1;

        foreach ($catalog as $product) {
            if (empty($product->link) || empty($product->title)) {
                continue;
            }

            $itemList[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'url' => $siteUrl . '/' . App::getLocale() . '/product/' . rawurlencode($product->link),
                'name' => (string) $product->title
            ];
        }

        $graph = [$pageData, $brandData];

        if (!empty($itemList)) {
            $itemListId = $brandUrl . '#products';
            $graph[] = [
                '@type' => 'ItemList',
                '@id' => $itemListId,
                'url' => $brandUrl . '#products',
                'name' => (string) $brand->name,
                'itemListElement' => $itemList
            ];
        }

        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $breadcrumbId,
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => __('a.catalog') . ' ' . env('APP_NAME'),
                    'item' => $siteUrl . '/' . App::getLocale()
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => (string) $brand->name,
                    'item' => $brandUrl
                ]
            ]
        ];

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph
        ];
    }

    private static function productJsonLd($product, $comments, $brandName, $categoryName, $url, $currency, $availability)
    {
        $siteUrl = rtrim(env('APP_URL', \Request::getSchemeAndHttpHost()), '/');
        $productImage = trim((string) $product->avatar_cube);

        if ($productImage !== '' && !preg_match('/^https?:\/\//i', $productImage)) {
            $productImage = $siteUrl . '/' . ltrim($productImage, '/');
        }

        $description = trim(strip_tags((string) ($product->full_descr ?: $product->short_descr)));
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => (string) $product->title,
            'url' => $url
        ];

        if ($description !== '') {
            $schema['description'] = mb_substr($description, 0, 200, 'UTF-8');
        }

        if ($productImage !== '') {
            $schema['image'] = $productImage;
        }

        if (!empty($categoryName)) {
            $schema['category'] = $categoryName;
        }

        if (!empty($brandName)) {
            $schema['brand'] = [
                '@type' => 'Brand',
                'name' => $brandName
            ];
        }

        $sku = null;
        foreach (['sku', 'article', 'vendor_code'] as $field) {
            if (isset($product->{$field}) && trim((string) $product->{$field}) !== '') {
                $sku = trim((string) $product->{$field});
                break;
            }
        }

        // The current storefront uses the product title as its visible article.
        if ($sku === null && trim((string) $product->title) !== '') {
            $sku = trim((string) $product->title);
        }

        if ($sku !== null) {
            $schema['sku'] = $sku;
        }

        if (!empty($product->link)) {
            $schema['productID'] = (string) $product->link;
        }

        $price = null;
        foreach (['special_price', 'price'] as $field) {
            if (isset($product->{$field}) && is_numeric($product->{$field}) && (float) $product->{$field} > 0) {
                $price = (float) $product->{$field};
                break;
            }
        }

        if ($price !== null) {
            $currencyCode = Currency::curCurrency();
            $convertedPrice = Currency::convertFromEur($price);

            $schema['offers'] = [
                '@type' => 'Offer',
                'url' => $url,
                'availability' => $availability,
                'price' => $convertedPrice,
                'priceCurrency' => $currencyCode,
                'seller' => [
                    '@type' => 'Organization',
                    '@id' => $siteUrl . '#organization',
                    'name' => env('APP_NAME', 'DUSO'),
                    'url' => $siteUrl . '/'
                ]
            ];
        }

        $reviews = [];
        $ratingTotal = 0;

        foreach ($comments as $comment) {
            $stars = filter_var($comment->stars, FILTER_VALIDATE_FLOAT);
            $author = trim(strip_tags((string) $comment->user_name));
            $body = trim(strip_tags((string) $comment->message));

            if ($stars === false || $stars < 1 || $stars > 5 || $author === '' || $body === '') {
                continue;
            }

            $review = [
                '@type' => 'Review',
                'author' => [
                    '@type' => 'Person',
                    'name' => $author
                ],
                'reviewBody' => $body,
                'reviewRating' => [
                    '@type' => 'Rating',
                    'ratingValue' => (float) $stars,
                    'bestRating' => 5,
                    'worstRating' => 1
                ]
            ];

            if (!empty($comment->created_at)) {
                try {
                    $review['datePublished'] = \Carbon\Carbon::parse($comment->created_at)->format('Y-m-d');
                } catch (\Exception $exception) {
                    // Keep the review valid without datePublished if stored data is malformed.
                }
            }

            $reviews[] = $review;
            $ratingTotal += (float) $stars;
        }

        if (!empty($reviews)) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => round($ratingTotal / count($reviews), 1),
                'reviewCount' => count($reviews),
                'bestRating' => 5,
                'worstRating' => 1
            ];
            $schema['review'] = $reviews;
        }

        return $schema;
    }

    private static function productAvailability($product)
    {
        $rawAvailability = null;
        $rawAvailabilityField = null;

        foreach (['stock_status', 'availability_status', 'availability', 'is_in_stock', 'in_stock', 'stock_quantity', 'quantity'] as $field) {
            if (isset($product->{$field}) && $product->{$field} !== '') {
                $rawAvailability = $product->{$field};
                $rawAvailabilityField = $field;
                break;
            }
        }

        if (is_bool($rawAvailability)) {
            $rawAvailability = $rawAvailability ? 'InStock' : 'OutOfStock';
        } elseif (is_numeric($rawAvailability) && in_array($rawAvailabilityField, ['stock_quantity', 'quantity', 'is_in_stock', 'in_stock'], true)) {
            $rawAvailability = ((float) $rawAvailability > 0) ? 'InStock' : 'OutOfStock';
        }

        $normalized = strtolower(trim((string) $rawAvailability));
        $normalized = preg_replace('/^https?:\/\/schema\.org\//', '', $normalized);
        $normalized = preg_replace('/[^a-z0-9]+/', '', $normalized);

        $map = [
            'instock' => 'InStock',
            'available' => 'InStock',
            'outofstock' => 'OutOfStock',
            'soldout' => 'OutOfStock',
            'preorder' => 'PreOrder',
            'presale' => 'PreOrder',
            'backorder' => 'BackOrder',
            'limitedavailability' => 'LimitedAvailability',
            'discontinued' => 'Discontinued'
        ];

        // Until a stock status is populated in the catalog, preserve the current
        // storefront state, which displays the product as available.
        $status = isset($map[$normalized]) ? $map[$normalized] : 'InStock';
        $labelKey = 'a.product_onstock';
        $class = 'text-success';

        if ($status === 'OutOfStock' || $status === 'SoldOut' || $status === 'Discontinued') {
            $labelKey = 'a.product_outofstock';
            $class = 'text-danger';
        } elseif ($status === 'PreOrder' || $status === 'BackOrder') {
            $labelKey = 'a.product_orderstock';
            $class = 'text-warning';
        }

        return [
            'schema' => 'https://schema.org/' . $status,
            'label' => __($labelKey),
            'class' => $class
        ];
    }

    private function rejectReview()
    {
        return response()->json(['message' => __('a.review_invalid')], 422);
    }

    private function normalizeReviewText($text)
    {
        $original = trim((string) $text);
        $normalized = preg_replace('/\s+/u', ' ', $original);

        return $normalized === null ? $original : $normalized;
    }

    private function reviewSessionKey($slug)
    {
        return 'product_review_started_' . hash('sha256', (string) $slug);
    }

    private function reviewIsTooFast($slug)
    {
        $startedAt = session()->get($this->reviewSessionKey($slug));

        // If the page was served from a full-page cache, there may be no session
        // marker. In that case the other server-side checks still apply.
        if ($startedAt === null) {
            return false;
        }

        $elapsed = time() - (int) $startedAt;

        return $elapsed >= 0 && $elapsed < 2;
    }

    private function productCanReceiveReview($slug)
    {
        return DB::table('products')
            ->where('link', $slug)
            ->where('source', 'like', '%"duso"%')
            ->where('is_active', true)
            ->exists();
    }

    private function reviewIsDuplicate($slug, $email, $text)
    {
        return DB::table('comments')
            ->where('created_for', 'product')
            ->where('link', $slug)
            ->where('user_email', $email)
            ->where('message', $text)
            ->where('created_at', '>=', now()->subDay())
            ->exists();
    }

    private function isSpamReview(array $data)
    {
        $text = $this->normalizeReviewText($data['text'] ?? '');
        $haystack = strtolower(trim(implode(' ', [
            (string) ($data['author'] ?? ''),
            (string) ($data['email'] ?? ''),
            $text
        ])));

        $patterns = [
            '/\b(?:pg_sleep|sleep|waitfor\s+delay|dbms_pipe|receive_message|benchmark|load_file)\b/i',
            '/\b(?:union\s+select|select\s+.{0,100}\s+from|insert\s+into|update\s+\w+\s+set|delete\s+from|drop\s+table)\b/is',
            '/(?:--|\/\*|\*\/|#)/',
            '/\b(?:xor|and|or)\s*(?:\(|\d+\s*[=+\-])/i'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $haystack)) {
                return true;
            }
        }

        if (preg_match_all('/(?:https?:\/\/|www\.)/i', $haystack) > 1) {
            return true;
        }

        $compactText = preg_replace('/[^\p{L}\p{N}]+/u', '', $text);

        return $compactText !== '' && preg_match('/^(.)\1{7,}$/u', $compactText);
    }

    public function brands()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');
        $brands = Brand::getAll('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        return view('brands', [
            'brands' => $brands,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories,
            'footer_social' => json_decode($footer_social),
            'footer_contacts' => json_decode($footer_contacts),
            'currency_current' => Currency::curCurrency()
        ]);
    }

    public function brand(Request $request, $brand)
    {
        $brandPage = Brand::getByLink($brand, 'duso');

        if ($brandPage === null) {
            return abort(404);
        }

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');
        $brands = Brand::getAll('duso')->take(18);
        $catalog = Product::getProdsFromCatalog(
            $brand,
            '',
            'duso',
            ($request->input('sort') !== null ? $request->input('sort') : 0) ?? 0,
            ($request->input('results') !== null ? $request->input('results') : 12)
        );
        $faqItems = self::faqItems('brand', $brandPage->id);
        $faqJsonLd = self::faqJsonLd($faqItems);
        $brandJsonLd = self::brandJsonLd($brandPage, $catalog, \Request::url());

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        return view('brand', [
            'brand' => $brandPage,
            'catalog' => $catalog,
            'brands' => $brands,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories,
            'categoryname' => $brandPage->name,
            'category_brands' => [],
            'children' => collect(),
            'footer_social' => json_decode($footer_social),
            'footer_contacts' => json_decode($footer_contacts),
            'currency_current' => Currency::curCurrency(),
            'brandJsonLd' => $brandJsonLd,
            'faqItems' => $faqItems,
            'faqJsonLd' => $faqJsonLd
        ]);
    }

    public function catalog(Request $request, $category = '', $child = '', $lvl3 = '')
    {
        if ($request->filled('brand')) {
            $legacyBrand = trim((string) $request->input('brand'));
            $brandRecord = Brand::where('brand_link', $legacyBrand)
                ->where('source', 'like', '%"duso"%')
                ->where('is_active', true)
                ->where('brand_link', '!=', 'prochee')
                ->select('brand_link')
                ->first();

            // Older product pages sometimes used the translated brand name
            // instead of the canonical brand_link in the query string.
            if ($brandRecord === null) {
                $brandRecord = Brand::join('brands_translations', 'brands.id', '=', 'brands_translations.brand_id')
                    ->where('brands.source', 'like', '%"duso"%')
                    ->where('brands.is_active', true)
                    ->where('brands.brand_link', '!=', 'prochee')
                    ->where('brands_translations.lang', App::getLocale())
                    ->whereRaw('LOWER(brands_translations.name) = ?', [mb_strtolower($legacyBrand, 'UTF-8')])
                    ->select('brands.brand_link')
                    ->first();
            }

            if ($brandRecord !== null) {
                $query = $request->query();
                unset($query['brand']);

                $brandUrl = url('/' . App::getLocale() . '/brands/' . rawurlencode($brandRecord->brand_link));
                if (!empty($query)) {
                    $brandUrl .= '?' . http_build_query($query);
                }

                return redirect()->to($brandUrl, 301);
            }
        }

        if ($lvl3 !== '') {
            $linkcategory = $lvl3;
        }else{
            if ($child !== '') {
                $linkcategory = $child;
            }else{
                $linkcategory = $category;
            }
        }

        $children = Category::getChildrenCategories('duso', $linkcategory);
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');
        $brands = DB::table('brands')->where('source', 'LIKE', '%"duso"%')->where('brand_link', '!=', 'prochee')->select('brand_avatar', 'brand_link')->limit(18)->get();

        $selectedBrands = [];
        foreach ((array) $request->input('brands', []) as $brandLink) {
            $brandLink = trim((string) $brandLink);
            if ($brandLink !== '' && strlen($brandLink) <= 125) {
                $selectedBrands[] = $brandLink;
            }
        }
        $selectedBrands = array_values(array_unique($selectedBrands));

        if (($request->brand !== null)) {
            $categoryname = __('a.product_brand') . ' ' . ucwords($request->brand);
            $category_brands = [];
            $banner = '';
        }else{
            $categoryname = Category::getTitle($linkcategory);
            $category_brands = Brand::categoryBrands(Category::getByLink($linkcategory));
            $banner = Category::where('id', Category::getByLink($linkcategory))->value('avatar_big');
        }
        
        $catalog = Product::getProdsFromCatalog(
            $request->brand, 
            $linkcategory,
            'duso',
            ($request->input('sort') !== null ? $request->input('sort') : 0) ?? 0,
            ($request->input('results') !== null ? $request->input('results') : 12),
            $selectedBrands
        );

        if ($request->ajax() && $request->input('filter_ajax') === '1') {
            return response()->json([
                'products' => view('components.catalog-products', [
                    'catalog' => $catalog,
                    'currency_current' => Currency::curCurrency(),
                    'categoryname' => $categoryname
                ])->render(),
                'pagination' => view('components.catalog-pagination', [
                    'catalog' => $catalog
                ])->render()
            ]);
        }

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('catalog', [
            'banner' => $banner, 
            'brands' => $brands, 
            'catalog' => $catalog, 
            'children' => $children, 
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'categoryname' => $categoryname, 
            'category_brands' => $category_brands,
            'selected_brands' => $selectedBrands,
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function newComment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:product',
            'p' => 'required|string|max:125',
            'author' => 'required|string|max:55',
            'email' => 'required|string|max:125',
            'text' => 'required|string|min:10|max:1255',
            'stars' => 'required|integer|min:1|max:5',
            'website' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return $this->rejectReview();
        }

        $data = $validator->validated();
        $data['author'] = trim($data['author']);
        $data['email'] = strtolower(trim($data['email']));
        $data['text'] = $this->normalizeReviewText($data['text']);

        if (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            return $this->rejectReview();
        }

        if (!empty($data['website'])
            || $this->reviewIsTooFast($data['p'])
            || $this->isSpamReview($data)
            || !$this->productCanReceiveReview($data['p'])
            || $this->reviewIsDuplicate($data['p'], $data['email'], $data['text'])) {
            return $this->rejectReview();
        }

        DB::table('comments')->insert([
            'created_at' => date('Y-m-d H:i:s'),
            'created_for' => 'product',
            'parent_id' => 0,
            'stars' => $data['stars'],
            'by_user_id' => Auth::user()->id ?? 0,
            'user_name' => $data['author'],
            'user_email' => $data['email'],
            'message' => $data['text'],
            'link' => $data['p'],
            'is_active' => (\Auth::check() ? (Auth::user()->role == 'admin' ? 1 : 0) : 0),
        ]);
        
        // $prod = DB::table('products')->where('link', $request->input('p'))->first();
        // $all_rate = ($prod->rating*$prod->reviewCount) + $request->input('stars') ?? 5;
        // $rate = $all_rate / ($prod->reviewCount+1);

        // DB::table('products')->where('link', $request->input('p'))->update(
        //     [
        //         'reviewCount' => DB::raw('reviewCount+1'),
        //         'rating' => round($rate, 1)
        //     ]
        // );

        return response()->json(__('a.comment_added'));
    }

    public function newRate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:product',
            'p' => 'required|string|max:125',
            'stars' => 'required|integer|min:1|max:5',
            'website' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return $this->rejectReview();
        }

        $data = $validator->validated();

        if (!empty($data['website'])
            || $this->reviewIsTooFast($data['p'])
            || $this->isSpamReview($request->all())
            || !$this->productCanReceiveReview($data['p'])) {
            return $this->rejectReview();
        }

        DB::table('comments')->insert([
            'created_at' => date('Y-m-d H:i:s'),
            'created_for' => 'product',
            'parent_id' => 0,
            'stars' => $data['stars'],
            'by_user_id' => Auth::user()->id ?? 0,
            'link' => $data['p'],
            'is_active' => (\Auth::check() ? (Auth::user()->role == 'admin' ? 1 : 0) : 0),
        ]);
        
        // $prod = DB::table('products')->where('link', $request->input('p'))->first();
        // $all_rate = ($prod->rating*$prod->reviewCount) + $request->input('stars') ?? 5;
        // $rate = $all_rate / ($prod->reviewCount+1);

        // DB::table('products')->where('link', $request->input('p'))->update(
        //     ['rating' => round($rate, 1)]
        // );

        return response()->json('rated');
    }

    public function search($request = '')
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');
        $currency_current = Currency::curCurrency();
        $search = Product::searchProd($request, 'duso');
        $ads = [];
        
        if ($search->all() == []) {
            return abort(404);
        }

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $adsets = DB::table('ad_sets')->where('is_active', 1)->inRandomOrder()->limit(1)->get()->toArray();
        if ($adsets !== null) {
            foreach ($adsets as $key => $adset) {
                $variable = DB::table('ads')->where('is_active', true)->where('ad_set', 'like', '%"' . $adset->id . '"%')->get();
                foreach ($variable as $r => $value) {
                    $ads[$key][$r]['pic'] = $value->pic;
                    $ads[$key][$r]['link'] = $value->link;
                    $ads[$key][$r]['title'] = $value->title;
                    $ads[$key][$r]['size'] = $value->size;
                }
            }
        }

        return view('search', [
            'ads' => $ads,
            'search' => $search,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories,
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function liveSearch($request = '')
    {
        if ($request !== '') {
            $return = [];

            $currency_current = Currency::curCurrency();
            $search = Product::searchProd($request, 'duso');
            foreach ($search as $key => $value) {
                $return[$key]['link'] = $value->link;
                $return[$key]['avatar_cube'] = $value->avatar_cube;
                $return[$key]['title'] = $value->title;
                $return[$key]['rating'] = $value->rating;
                $price = $value->special_price > 0 ? $value->special_price : $value->price;
                $return[$key]['price'] = Currency::convertFromEur($price);
                $return[$key]['price_formatted'] = Currency::formatFromEur($price);
                $return[$key]['currency'] = $currency_current;

                if ($key == 5) {
                    break;
                }
            }
            return $return;
        }

        return __('a.nothing_found');
    }

    public function setCookieCur($currency) 
    {
        return redirect()->back();
    }

    public function getSubCategories(Request $request) 
    {
        $categories = Category::getSubCategories($request);
        return $categories;
    }

    public function getSubCatsById(Request $request) 
    {
        $categories = Category::getChildrenCategories('duso', $request->input('p'));
        return $categories;
    }

    public function quick($slug)
    {
        $product = Product::getProdByLink($slug, 'duso');
        return view('additional.quick', ['product' => $product]);
    }

    public function cart($quantity, $link, $tkn)
    {
        $ads = [];
        $select = '*';
        $product = Product::getProdByLink($link, 'duso');
        $get_quantity = DB::table('orders')
            ->where('product_id', $product->product_id)
            ->where('token', $tkn)
            ->where('status', 'cart')
            ->value('quantity');

        if ($get_quantity !== null) {
            DB::table('orders')
                ->where('product_id', $product->product_id)
                ->where('token', $tkn)
                ->where('status', 'cart')
                ->update(['quantity' => DB::raw('quantity+1')]);
        }else{
            DB::table('orders')->insert([
                'quantity' => $quantity,
                'token' => $tkn,
                'product_id' => $product->product_id,
                'created_at' => date('Y-m-d h:i:s'),
                'updated_at' => date('Y-m-d h:i:s'),
                'status' => 'cart',
                'user_id' => (Auth::user() !== null ? Auth::user()->id : NULL)
            ]);
        }

        $products = self::cartPrepare($tkn);
        $adsets = DB::table('ad_sets')->where('is_active', 1)->inRandomOrder()->limit(1)->get()->toArray();
        if ($adsets !== null) {
            foreach ($adsets as $key => $adset) {
                $variable = DB::table('ads')->where('is_active', true)->where('ad_set', 'like', '%"' . $adset->id . '"%')->get();
                foreach ($variable as $r => $value) {
                    $ads[$key][$r]['pic'] = $value->pic;
                    $ads[$key][$r]['link'] = $value->link;
                    $ads[$key][$r]['title'] = $value->title;
                    $ads[$key][$r]['size'] = $value->size;
                }
            }
        }
        
        return view('additional.cart', ['products' => $products, 'ads' => $ads]);
    }

    public function cartPage()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');

        $brands = DB::table('brands')
            ->where('source', 'LIKE', '%duso%')
            ->select('brand_avatar', 'brand_link')
            ->limit(8)
            ->get();

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();
        return view('cart', [
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'brands' => $brands, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function orderThanx($id)
    {
        $categories = Category::getCategories('duso');
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $featured = Product::getTopProds('duso');
        $order = DB::table('deals')->where('id', $id)->first();

        if ($order->thanx_seen == 1) {
            return abort(404);
        }

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('thanksfororder', [
            'id' => $id,
            'categories' => $categories,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function contactUs()
    {
        $categories = Category::getCategories('duso');
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $featured = Product::getTopProds('duso');
        
        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('contact-us', [
            'categories' => $categories,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function requestForm(Request $request)
    {
        $files = $request->file('files');

        if($request->hasFile('files')){
            foreach ($files as $file) {

                $name = md5(date('Y-m-d h:i:s')) . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('service') . '/dvvd8w1WQBrMYAGfumC3guMbwtECtxzJjz85BlF1/';
                $file->move($destinationPath, $name);
                $names[] = public_path('service') . '/dvvd8w1WQBrMYAGfumC3guMbwtECtxzJjz85BlF1/' . md5(date('Y-m-d h:i:s')) . '.' . $file->getClientOriginalExtension();
            }
        }

        if ($request->hasFile('warranty')) {
            $image = $request->file('warranty');
            $name2 = md5(date('Y-m-d h:i:s')) . '.' . $image->getClientOriginalExtension();;
            $destinationPath2 = public_path('service') . '/dvvd8w1WQBrMYAGfumC3guMbwtECtxzJjz85BlF1/';

            $image->move($destinationPath2, $name2);
            $warranty = public_path('service') . '/dvvd8w1WQBrMYAGfumC3guMbwtECtxzJjz85BlF1/' . md5(date('Y-m-d h:i:s')) . '.' . $image->getClientOriginalExtension();
        }

        $data = new \stdClass();
        $data->fullname = $request->input('fullname');
        $data->phone = $request->input('phone');
        $data->salonname = $request->input('salonname');
        $data->salonaddr = $request->input('salonaddr');
        $data->warranty_ihave = ($request->input('warranty_ihave') == 'on' ? 'Да' : 'Нет');
        $data->message = $request->input('message');
        $data->files = $names ?? '';
        $data->warranty = $warranty ?? '';
        
        Mail::to(env('MAIL_SERVICE_USERNAME'))->cc(env('MAIL_CCO_USERNAME'))->send(new NewRequestEmail($data));
        return redirect()->back()->withErrors(__('a.thanx_for_writing'));
    }

    public function contactUsForm(Request $request)
    {
        $data = new \stdClass();
        $data->name = $request->input('name');
        $data->message = $request->input('message');
        $data->email = $request->input('email');
        $data->lang = App::getLocale();
        $data->user_id = Auth::user()->id ?? 0;
        
        Mail::to(env('MAIL_NOTIFICATION_USERNAME'))->send(new NewQuestionEmail($data));
        return redirect()->back()->withErrors(__('a.thanx_for_writing'));
    }

    public function contactUsFormReview(Request $request)
    {
        $data = new \stdClass();
        $data->name = $request->input('name');
        $data->message = $request->input('message');
        $data->email = $request->input('email');
        $data->lang = App::getLocale();
        $data->user_id = Auth::user()->id ?? 0;

        if(!$request->input('lastname')) {
            Mail::to(env('MAIL_NOTIFICATION_CEO'))->send(new NewReviewEmail($data));
        }
        
        return redirect()->back()->with('error', __('a.thanx_for_review'));
    }

    public function callbackForm(Request $request)
    {
        $data = new \stdClass();
        $data->name = $request->input('phone');
        $data->message = 'Запрос обратной связи с клиентом';
        $data->email = $request->input('email');
        $data->lang = App::getLocale();
        $data->user_id = Auth::user()->id ?? 0;
        
        Mail::to(env('MAIL_NOTIFICATION_USERNAME'))->send(new NewQuestionEmail($data));
        return redirect()->back()->withErrors(__('a.thanx_for_writing'));
    }

    public function newDeal(Request $request)
    {
        if ($request->agreement !== 'on') {
            return redirect()->back()->withErrors(__('a.please_agree'));
        }

        if ($request->c == 'disabled') {
            return redirect()->back()->withErrors(__('a.error_tryagain'));
        }

        if ($request->checkout_payment_method_0 == '0') {
            $payment = __('a.paycash');
        }elseif($request->checkout_payment_method_0 == '1'){
            $payment = __('a.paycard');
        }

        $newaccount = $request->create_new_acc ?? 'off';
        
        if ($newaccount == 'on') {
            $pass = rand(1000000000000000,9999999999999999);
            $password_hashed = Hash::make($pass);

            $issetuser = DB::table('users')->where('email', $request->checkout_email)->value('id');
            if ($issetuser == null) {
                DB::table('users')->insert([
                    'name' => $request->checkout_firstn ?? '',
                    'surname' => $request->checkout_lastn ?? '',
                    'phone' => $request->checkout_phone ?? '',
                    'email' => $request->checkout_email ?? '',
                    'password' => $password_hashed,
                    'created_at' => date('Y-m-d h:i:s'),
                    'role' => 'client',
                    'work_at' => $request->checkout_company ?? ''
                ]);

                $data = new \stdClass();
                $data->email = $request->checkout_email;
                $data->pass = $pass;
                $data->name = $request->checkout_firstn;
                
                Mail::to($request->checkout_email)->send(new UserRedisteredEmail($data));
            }
        }

        $user_id = DB::table('users')->where('email', $request->checkout_email)->value('id');
        $products = self::cartPrepare($request->c ?? rand(100,999));
        if (!$products->isEmpty()) {
            $total = 0;
            $json = [];
            $storeCurrency = Currency::getDefaultCurrency();
            $currencyCode = strtoupper((string) $storeCurrency->short_name);
            $currencyRate = (float) $storeCurrency->exchange_rate_to_eur;
            $currencyRate = $currencyRate > 0 ? $currencyRate : 1;

            foreach ($products as $key => $p) {
                $current_price_eur = $p->special_price > 0 ? $p->special_price : $p->price;
                $current_price = Currency::convertFromEur($current_price_eur);

                $json[$key]['title'] = $p->title;
                $json[$key]['price'] = $current_price;
                $json[$key]['price_eur'] = (float) $current_price_eur;
                $json[$key]['currency'] = $currencyCode;
                $json[$key]['exchange_rate_to_eur'] = $currencyRate;
                $json[$key]['pic'] = $p->avatar_cube;
                $json[$key]['link'] = $p->link;
                $json[$key]['quantity'] = $p->quantity;
                $json[$key]['brand'] = $p->name;
                $json[$key]['rating'] = $p->rating;
                $json[$key]['lang'] = $p->lang;

                $total = $total + $current_price*$p->quantity;

                DB::table('orders')
                    ->where('token', $request->c)
                    ->where('status', 'cart')
                    ->update(['status' => 'deal']);
            }

            DB::table('deals')->insert([
                'full_price' => $total,
                'payment_currency' => $currencyCode,
                'payment_currency_rate' => $currencyRate,
                'status' => 1,
                'discount' => 0.00,
                'user_id' => Auth::user()->id ?? ($newaccount == 'on' ? $user_id : 0),
                'created_at' => date('Y-m-d h:i:s'),
                'client_lang' => $products[0]->lang,
                'prods_json' => json_encode($json) ?? '[]',
                'checkout_firstn' => $request->checkout_firstn ?? __('a.not_specified'),
                'checkout_lastn' => $request->checkout_lastn ?? __('a.not_specified'),
                'checkout_company' => $request->checkout_company ?? __('a.not_specified'),
                'checkout_email' => $request->checkout_email ?? __('a.not_specified'),
                'checkout_phone' => $request->checkout_phone ?? __('a.not_specified'),
                'checkout_city' => $request->checkout_city ?? __('a.not_specified'),
                'checkout_street_address' => $request->checkout_street_address ?? __('a.not_specified'),
                'checkout_comment' => $request->checkout_comment ?? __('a.not_specified'),
                'payment' => $payment ?? __('a.not_specified'),
            ]);

        }else{
            return redirect()->back()->withErrors(__('a.error_tryagain'));
        }
        
        $order_id = DB::table('deals')->orderBy('id', 'desc')->value('id');

        $data = new \stdClass();
        $notif = new \stdClass();
        $data->products = $json;
        $data->total = $total;
        $data->email = $request->checkout_email;
        $data->name = $request->checkout_firstn;
        $data->order_id = $order_id;
        $data->currency = $currencyCode;
        $notif->products = $json;
        $notif->total = $total;
        $notif->order_id = $order_id;
        $notif->email = $request->checkout_email;
        $notif->name = $request->checkout_firstn;
        $notif->surname = $request->checkout_lastn;
        $notif->currency = $currencyCode;
        $notif->user_id = $user_id;
        
        Mail::to($request->checkout_email)->send(new OrderSubmitedEmail($data));
        Mail::to(env('MAIL_NOTIFICATION_USERNAME'))->send(new OrderSubmitedAdminEmail($notif));

        return redirect('/' . App::getLocale() . '/order/thank-you/' . $order_id);
    }

    public function checkout()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');
        $products = self::cartPrepare($tkn = $_COOKIE["cart"] ?? rand(100,999));

        if ($products->isEmpty()) {
            return redirect('/' . App::getLocale() . '/cart');
        }

        $brands = DB::table('brands')
            ->where('source', 'LIKE', '%duso%')
            ->select('brand_avatar', 'brand_link')
            ->limit(8)
            ->get();

        $currency_current = Currency::curCurrency();
        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        
        return view('checkout', [
            'products' => $products,
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'brands' => $brands, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function cartPageUpdates($tkn)
    {
        $products = self::cartPrepare($tkn);
        return view('additional.cart.page', [
            'products' => $products,
            'currency_current' => Currency::curCurrency(),
        ]);
    }

    public function cartModalUpdates($tkn)
    {
        $ads = [];
        $adsets = DB::table('ad_sets')->where('is_active', 1)->inRandomOrder()->limit(1)->get()->toArray();
        if ($adsets !== null) {
            foreach ($adsets as $key => $adset) {
                $variable = DB::table('ads')->where('is_active', true)->where('ad_set', 'like', '%"' . $adset->id . '"%')->get();
                foreach ($variable as $r => $value) {
                    $ads[$key][$r]['pic'] = $value->pic;
                    $ads[$key][$r]['link'] = $value->link;
                    $ads[$key][$r]['title'] = $value->title;
                    $ads[$key][$r]['size'] = $value->size;
                }
            }
        }
        $products = self::cartPrepare($tkn);
        return view('additional.cart.inner', ['products' => $products, 'ads' => $ads]);
    }

    public function cartQuantity(Request $request, $tkn)
    {
        $id = Product::where('link', $request->input('p'))->value('id');

        $ads = [];
        $adsets = DB::table('ad_sets')->where('is_active', 1)->inRandomOrder()->limit(1)->get()->toArray();
        if ($adsets !== null) {
            foreach ($adsets as $key => $adset) {
                $variable = DB::table('ads')->where('is_active', true)->where('ad_set', 'like', '%"' . $adset->id . '"%')->get();
                foreach ($variable as $r => $value) {
                    $ads[$key][$r]['pic'] = $value->pic;
                    $ads[$key][$r]['link'] = $value->link;
                    $ads[$key][$r]['title'] = $value->title;
                    $ads[$key][$r]['size'] = $value->size;
                }
            }
        }

        if ($request->input('q') < 1) {
            DB::table('orders')->where('product_id', $id)
                ->where('status', 'cart')->where('token', $tkn)
                ->delete();
        }else{
            DB::table('orders')->where('product_id', $id)
                ->where('status', 'cart')->where('token', $tkn)
                ->update([
                    'quantity' => $request->input('q')
                ]
            );
        }

        $products = self::cartPrepare($tkn);
        return view('additional.cart.inner', ['products' => $products, 'ads' => $ads]);
    }

    public function cartUpdate(Request $request, $tkn)
    {
        $products = self::cartPrepare($tkn);

        foreach ($products as $product) {
            $product->price = $product->current_price;
            $product->price_formatted = $product->current_price_formatted;
        }

        return $products;
    }

    public function checkWishes(Request $request, $tkn)
    {
    	return DB::table('orders')->join('products', 'products.id', 'orders.product_id')
            ->where('orders.token', $tkn)->where('orders.status', 'wish')
            ->select('products.link')
            ->get()->toArray();
    }

    public function checkCompares(Request $request, $tkn)
    {
        return DB::table('orders')->join('products', 'products.id', 'orders.product_id')
            ->where('orders.token', $tkn)->where('orders.status', 'compare')
            ->select('products.link')
            ->get()->toArray();
    }

    public function cartRemove(Request $request, $tkn)
    {
        $p = Product::getProdByLink($request->input('p'), 'duso');
        DB::table('orders')->where('token', $tkn)
            ->where('product_id', $p->product_id)
            ->where('status', 'cart')
            ->delete();

        return response()->json('removed');
    }

    public function wishlist(Request $request)
    {
        $ads = [];
        $tkn = $_COOKIE["cart"] ?? '';
        $categories = Category::getCategories('duso');
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $featured = Product::getTopProds('duso');
        
        $catalog = DB::table('orders')->where('token', $tkn)
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->join('products_translations', 'products_translations.product_id', '=', 'products.id')
            ->where('products_translations.lang', App::getLocale())
            ->where('orders.status', 'wish')
            ->select('products.link', 'products.avatar_cube', 'products.categories', 'products.rating', 'products.brand_id', 'products_translations.title', 'products.price', 'products.special_price')
            ->get();

        $adsets = DB::table('ad_sets')->where('is_active', 1)
                    ->inRandomOrder()->limit(1)->get()->toArray();
        if ($adsets !== null) {
            foreach ($adsets as $key => $adset) {
                $variable = DB::table('ads')->where('is_active', true)
                    ->where('ad_set', 'like', '%"' . $adset->id . '"%')->get();
                foreach ($variable as $r => $value) {
                    $ads[$key][$r]['pic'] = $value->pic;
                    $ads[$key][$r]['link'] = $value->link;
                    $ads[$key][$r]['title'] = $value->title;
                    $ads[$key][$r]['size'] = $value->size;
                }
            }
        }

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('wishlist', [
            'ads' => $ads,
            'categories' => $categories,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current,
            'catalog' => $catalog
        ]);
    }
    
    public function compare(Request $request)
    {
        $tkn = $_COOKIE["cart"] ?? '';
        $categories = Category::getCategories('duso');
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $featured = Product::getTopProds('duso');

        $catalog = DB::table('orders')->where('token', $tkn)
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->join('products_translations', 'products_translations.product_id', '=', 'products.id')
            ->where('products_translations.lang', App::getLocale())
            ->where('orders.status', 'compare')
            ->select('products.link', 'products.avatar_cube', 'products.categories', 'products.rating', 'products.brand_id', 'products_translations.title', 'products.price', 'products.special_price', 'products.rating', 'products.reviewCount')
            ->get();

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('compare', [
            'catalog' => $catalog,
            'categories' => $categories,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function wishCount(Request $request, $tkn)
    {
        $p = Product::getProdByLink($request->input('p'), 'duso');
        $get_quantity = DB::table('orders')
            ->where('product_id', $p->product_id)
            ->where('token', $tkn)
            ->where('status', 'wish')
            ->value('id');

        if ($get_quantity == null) {
            DB::table('orders')->insert([
                'quantity' => '1',
                'token' => $tkn,
                'product_id' => $p->product_id,
                'created_at' => date('Y-m-d h:i:s'),
                'updated_at' => date('Y-m-d h:i:s'),
                'status' => 'wish'
            ]);
        }

        return DB::table('orders')->where('token', $tkn)
            ->where('status', 'wish')
            ->count();
    }

    public function wishes(Request $request, $tkn)
    {
        return DB::table('orders')->where('token', $tkn)
            ->where('status', 'wish')
            ->count();
    }

    public function prodCompare(Request $request, $tkn)
    {
        $prod = Product::getProdByLink($request->input('prod'), 'duso');
        $check = DB::table('orders')
            ->where('status', 'compare')
            ->where('token', $tkn)
            ->where('product_id', $prod->product_id)
            ->first();
        
        if (null !== $check) {
            DB::table('orders')
                ->where('status', 'compare')
                ->where('token', $tkn)
                ->where('product_id', $prod->product_id)
                ->delete();

            return response()->json('removed');
        }else{
            DB::table('orders')->insert([
                'product_id' => $prod->product_id,
                'token' => $tkn,
                'quantity' => 1,
                'created_at' => date('Y-m-d h:i:s'),
                'status' => 'compare',
                'user_id' => 0
            ]);

            return response()->json('added');
        }
    }

    public function getWishes(Request $request, $tkn)
    {
        $catalog = DB::table('orders')->where('token', $tkn)
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->join('products_translations', 'products_translations.product_id', '=', 'products.id')
            ->where('products_translations.lang', App::getLocale())
            ->where('orders.status', 'wish')
            ->select('products.link', 'products.avatar_cube', 'products.categories', 'products.rating', 'products.brand_id', 'products_translations.title', 'products.price')
            ->get();

        return view('additional.wishes', ['catalog' => $catalog]);
    }

    public function wishRemove(Request $request, $tkn)
    {
        $p = Product::getProdByLink($request->input('p'), 'duso');

        DB::table('orders')->where('token', $tkn)
            ->where('product_id', $p->product_id)
            ->where('status', 'wish')
            ->delete();

        return DB::table('orders')->where('token', $tkn)
            ->where('status', 'wish')
            ->count();
    }

    public function wishMove(Request $request, $tkn)
    {
        $p = Product::getProdByLink($request->input('p'), 'duso');

        $count = DB::table('orders')->where('token', $tkn)
            ->where('product_id', $p->product_id)
            ->where('status', 'cart')
            ->value('quantity');

        if ($count == null) {
            DB::table('orders')->where('token', $tkn)
                ->where('product_id', $p->product_id)
                ->where('status', 'wish')
                ->update([
                    'status' => 'cart'
                ]);
        }else{
            DB::table('orders')->where('token', $tkn)
                ->where('product_id', $p->product_id)
                ->where('status', 'wish')
                ->delete();
        }

        return 0;
    }

    public function wishPrepare($tkn)
    {
        $select = '*';
        $products = DB::table('products')->join('products_translations', 
            function ($join) use ($select){
                $join->on('products.id', '=', 'products_translations.product_id')
                    ->where('products_translations.lang', '=', App::getLocale())
                    ->where('products.is_active', '=', true);
            }
        )->join('orders', 'orders.product_id', '=', 'products.id')
            ->where('orders.token', $tkn)
            ->where('orders.status', 'wish')
            ->get();

        return $products;
    }

    public function cartPrepare($tkn)
    {
        $select = '*';
        $products = DB::table('products')->join('products_translations', 
            function ($join) use ($select){
                $join->on('products.id', '=', 'products_translations.product_id')
                    ->where('products_translations.lang', '=', App::getLocale())
                    ->where('products.is_active', '=', true);
            }
        )->join('orders', 'orders.product_id', '=', 'products.id')
            ->join('brands_translations', 'brands_translations.brand_id', '=', 'products.brand_id')
            ->where('brands_translations.lang', '=', App::getLocale())
            ->where('orders.token', $tkn)
            ->where('orders.status', 'cart')
            ->get();

        foreach ($products as $product) {
            $product->current_price_eur = $product->special_price > 0
                ? $product->special_price
                : $product->price;
            $product->current_price = Currency::convertFromEur($product->current_price_eur);
            $product->current_price_formatted = Currency::formatFromEur($product->current_price_eur);
            $product->currency = Currency::curCurrency();
        }

        return $products;
    }

    public function actions(Request $request)
    {
        DB::table('visitors')->insert([
            'calling_code' => $request->input('calling_code'),
            'city' => $request->input('city'),
            'continent_code' => $request->input('continent_code'),
            'continent_name' => $request->input('continent_name'),
            'country' => $request->input('country'),
            'country_code2' => $request->input('country_code2'),
            'day_actions' => $request->input('day_actions'),
            'district' => $request->input('district'),
            'hostname' => $request->input('hostname'),
            'ip' => $request->input('ip'),
            'map_lat' => $request->input('map_lat'),
            'map_lon' => $request->input('map_lon'),
            'state_prov' => $request->input('state_prov'),
            'zipcode' => $request->input('zipcode'),
            'created_at' => date('Y-m-d h:i:s'),
            'updated_at' => date('Y-m-d h:i:s'),
            'action_location' => $request->input('action_location')
        ]);

        return response()->json('success');
    }

    public function signIn()
    {
        if (Auth::check()) {
            return redirect('/' . App::getLocale() . '/account/my-profile');
        }
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $banners = DB::table('galleries')->where('id', 10)->value('slides');
        $slides = DB::table('galleries')->where('id', 9)->value('slides');
        $brands = DB::table('brands')->where('source', 'LIKE', '%"duso"%')->where('brand_link', '!=', 'prochee')->select('brand_avatar', 'brand_link')->limit(18)->get();
        $featured = Product::getTopProds('duso');
        $catalog = Product::getProdsFromCatalog('dlia-kosmetologii', 'duso', 8);

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('auth.login', [
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function resetPass()
    {
        if (Auth::check()) {
            return redirect('/' . App::getLocale() . '/account/my-profile');
        }
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('auth.passwords.email', [
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function passwordChangeForm(Request $request)
    {
        if (Hash::check($request->input('p_curr'), Auth::user()->password)) {
            if (strlen($request->input('p_new')) > 7) {
                if ($request->input('p_new') == $request->input('p_confirm')) {
                    DB::table('users')->where('id', Auth::user()->id)
                        ->update(['password' => Hash::make($request->input('p_new'))]);
                }else{
                    return redirect()->back()->withErrors(__('a.pass_doesnt_match'));
                }
            }else{
                return redirect()->back()->withErrors(__('a.check_new_pass_legth'));
            }
        }else{
            return redirect()->back()->withErrors(__('a.check_currect_pass'));
        }

        return redirect()->back()->withErrors(__('a.profile_updated'));
    }

    public function editProfileForm(Request $request)
    {
        DB::table('users')->where('id', Auth::user()->id)
            ->update([
                'name' => $request->input('name'),
                'surname' => $request->input('surname'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone')
            ]
        );

        DB::table('user_addresses')->where('user_id', Auth::user()->id)
            ->update([
                'city' => $request->input('city'),
                'street' => $request->input('address')
            ]
        );

        return redirect()->back()->withErrors(__('a.profile_updated'));
    }

    public function account()
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        $orders = DB::table('deals')->where('user_id', Auth::user()->id)->orderBy('id', 'desc')->limit(3)->get();
        $address = DB::table('user_addresses')
            ->where('is_primary', true)
            ->where('user_id', Auth::user()->id)
            ->first();

        return view('account.dashboard', [
            'orders' => $orders,
            'address' => $address,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function passwordChange()
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        $orders = DB::table('deals')->where('user_id', Auth::user()->id)->limit(3)->get();
        $address = DB::table('user_addresses')
            ->where('is_primary', true)
            ->where('user_id', Auth::user()->id)
            ->first();

        return view('account.password-change', [
            'orders' => $orders,
            'address' => $address,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function orderEdit($id)
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        $order = DB::table('deals')->where('id', $id)->first();
        $address = DB::table('user_addresses')
            ->where('is_primary', true)
            ->where('user_id', Auth::user()->id)
            ->first();

        return view('account.order-edit', [
            'id' => $id,
            'order' => $order,
            'address' => $address,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function profileEdit()
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        $orders = DB::table('deals')->where('user_id', Auth::user()->id)->limit(3)->get();
        $address = DB::table('user_addresses')
            ->where('is_primary', true)
            ->where('user_id', Auth::user()->id)
            ->first();

        return view('account.edit-profile', [
            'orders' => $orders,
            'address' => $address,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function editAddress($id)
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        $orders = DB::table('deals')->where('user_id', Auth::user()->id)->limit(3)->get();
        $address = DB::table('user_addresses')
            ->where('is_primary', true)
            ->where('user_id', Auth::user()->id)
            ->first();

        return view('account.edit-address', [
            'orders' => $orders,
            'address' => $address,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }
    
    public function orderHistory()
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        $orders = DB::table('deals')->where('user_id', Auth::user()->id)->orderby('id', 'desc')->paginate(10);
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('account.history', [
            'orders' => $orders,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function addresses()
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        $addresses = DB::table('user_addresses')->where('user_id', Auth::user()->id)->get();
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('account.addresses', [
            'addresses' => $addresses,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }
    
    public function prepareAccount($token = null)
    {
        if (!Auth::check()) {
            return redirect('/' . App::getLocale() . '/sign-in');
        }

        if ($token !== null) {

            $tokenize = DB::table('orders')->where('token', $token)
                ->where('status', 'cart')
                ->WhereNull('user_id')
                ->get();

            foreach($tokenize as $item){
                DB::table('orders')->where('id', $item->id)
                    ->update([
                        'user_id' => Auth::user()->id
                    ]
                );
            }
        }

        return redirect("/" . App::getLocale() . "/account/my-profile");
    }

    public function categories()
    {
        return redirect('/' . App::getLocale());
    }

    public function subscribe(Request $request)
    {
        if ($request->input('e') !== '' && null !== $request->input('e')) {
            DB::table('subscribers')->insert([
                'created_at' => date('Y-m-d h:i:s'),
                'email' => $request->input('e')
            ]);
            return response()->json('thankyou');
        }

        return response()->json('error');
    }

    public function promo($link = '')
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $featured = Product::getTopProds('duso');
        if ($link == '') {
            $promos = DB::table('promo')->where('source', 'LIKE', '%"duso"%')->whereDate('active_till', '>', \Carbon\Carbon::now())->get();
        }else{
            $promos = DB::table('promo')->where('source', 'LIKE', '%"duso"%')
                ->where('link', 'like', "%$link%")
                ->whereDate('active_till', '>', \Carbon\Carbon::now())->get();
        }
      
        $lang = App::getLocale();

        $sales = [];
        $prods = [];
        foreach ($promos as $key => $promo) {
            if (json_decode($promo->names) !== []) {
                foreach (json_decode($promo->names) as $name) {
                    if ($name->lang == $lang) {
                        $sales[$key]['title'] = $name->title;
                    }
                }
            }

            if (json_decode($promo->banners) !== [] && json_decode($promo->banners) !== null) {
                foreach (json_decode($promo->banners) as $banner) {
                    if ($banner->lang == $lang) {
                        $sales[$key]['pic'] = $banner->pic;
                    }
                }
            }

            if(json_decode($promo->products) !== null){
                foreach (json_decode($promo->products) as $prod) {
                    $prods[$key][] = Product::getProdByIdent($prod, 'duso');
                }
            }
            
            $sales[$key]['link'] = $promo->link;
            $sales[$key]['active_till'] = \Carbon\Carbon::parse($promo->active_till)->format('d.m.Y');
            if($prods !== []){
                $sales[$key]['prods'] = $prods[$key];
            }else{
                $sales[$key]['prods'] = [];
            }
            
        }
        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');
        

        $currency_current = Currency::curCurrency();
        
        return view('promo', [
            'sales' => $sales,
            'featured' => $featured,
            'languages' => $languages,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function outlet()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

        $banners = DB::table('galleries')->where('id', 10)->value('slides');
        $slides = DB::table('galleries')->where('id', 9)->value('slides');
        $brands = DB::table('brands')->where('source', 'LIKE', '%"duso"%')->where('brand_link', '!=', 'prochee')->select('brand_avatar', 'brand_link')->limit(18)->get();
        $featured = Product::getTopProds('duso');
        $catalog = Product::getTopProds('duso', 16);
        $sale_product = Product::getSaleProds('duso', 24);
        
        // dd( $sale_product);
        // $adsets = DB::table('ad_sets')->where('is_active', 1)
        //             ->inRandomOrder()->limit(1)->get()->toArray();
        // if ($adsets !== null) {
        //     foreach ($adsets as $key => $adset) {
        //         $variable = DB::table('ads')->where('is_active', true)
        //             ->where('ad_set', 'like', '%"' . $adset->id . '"%')->get();
        //         foreach ($variable as $r => $value) {
        //             $ads[$key][$r]['pic'] = $value->pic;
        //             $ads[$key][$r]['link'] = $value->link;
        //             $ads[$key][$r]['title'] = $value->title;
        //             $ads[$key][$r]['size'] = $value->size;
        //         }
        //     }
        // }

        // DB::table('site_options')
        //     ->where('option_key', 'social')
        //     ->where('source', 'duso')
        //     ->update(['option_value' => '[ {"icon":"facebook","link":"https://www.facebook.com/duso.ua"}, {"icon":"instagram","link":"https://www.instagram.com/duso_company/"}, {"icon":"youtube","link":"https://www.youtube.com/channel/UCkPfW-M9goPMARHQcCg9Zaw"}, {"icon":"pinterest","link":"https://www.pinterest.com/sergiimotuz/"}, {"icon":"whatsapp","link":"https://api.whatsapp.com/send?phone=380445315722"}, {"icon":"viber","link":"viber://pa?chatURI=dusoukraine"}, {"icon":"facebook-messenger","link":"https://m.me/duso.ua"} ]']);

        // DB::table('site_options')
        //     ->where('option_key', 'footermenu1')
        //     ->where('source', 'duso')
        //     ->update(['option_value' => '[ {"name":"г. Киев, ул. Тимирязевская, 64", "lang":"ru", "email": "1@duso.ua", "phone":"+38 (044) 506-77-77"}, {"name":"м. Київ, ул. Тимирязівська, 64", "lang":"ua", "email": "1@duso.ua", "phone":"+38 (067) 239-20-09"} ]']);

        // DB::table('site_options')->where('option_key', 'seo_text')
        //     ->where('option_helper', 'ru')
        //     ->where('source', 'like', '%duso%')
        //     ->update(['option_value' => '<div><p><strong>Компанія ДЮСО</strong> відкриває успішні бізнес-проекти в beauty-індустрії і впевнено лідирує на ринку косметологічного обладнання та косметологічної меблів для салонів краси, SPA центрів, WELLNESS, МАНИКЮРА і ПЕДИКЮРУ, ПЕРУКАРЕНЬ.</p><p>Консалтинг <strong>ДЮСО </strong>- ми пропонуємо професійну допомогу у відкритті з нуля і «під ключ» салонів краси, перукарень, барбершопов, підприємств індустрії краси, клінік естетичної медицини і СПА-центрів.</p><p>У нашій компанії вам запропонують повний комплекс послуг - від розробки дизайн-проекту і створення бізнес-плану салону краси до комплексного оснащення вашого б`юті-центру професійним висококласним косметологічним обладнанням!</p><p>У <strong>ДЮСО </strong>запропонований широкий асортимент косметологічного обладнання: апарати для косметології, косметологічні апарати для особи, професійні апарати по догляду за обличчям і тілом, апарати для масажу, сучасні апаратні методики проти старіння шкіри, апарати для рф-ліфтингу і комплексної RF-терапії, косметологічні апарати для мікронідлінга -мікроігольчатой ​​терапії, обладнання для неінвазивної косметології, косметологічні лазери для епіляції, апарати для лазерного ліполізу, обладнання для лазерної косметолог ії, апарати для фракційного омолодження шкіри, апарати для SMAS-ліфтингу омолодження з технологією HIFU, косметологічні системи ультразвукового ліполізу, універсальні лазери IPL-терапії для фотоомолодження, апарати для кріоліполіза, апаратні технології для вакуумного масажу, системи для корекції контурів тіла, апарати кавітації, апарати кисневої мезотерапії, косметологічні комбайни для догляду за шкірою обличчя, мультифункціональні косметологічні платформи для гідропілінг, мікродермабразії, електропорації, апарати для л ица і тіла з LED (світлодіодами), апарати для іонофорезу, фонофорез і кріотерапії.</p><p>У нас ви можете купити найкраще обладнання для косметологічних кабінетів, обладнання для нігтьового салону, обладнання для подологіческого кабінету, дзеркала для салону краси, лампи лупи, інвентар для салону краси, косметологічні кушетки, інструменти для салонів краси, косметологічні столи, крісла для салонів краси, косметологічні стільчики, косметологічні візки, інструменти для стерилізації та дезінфекції, лампи для манікюру, подологіческіе крісла, крісла з ваннами для педикюру, подологіческіе крісла-ку еткі, апарати для процедур апаратного манікюру і апаратного педикюру, косметологічні кушетки з підігрівом, кушетки для масажу, засоби по догляду за нігтями і косметику для рук і ніг, косметику і доглядають кошти, що забезпечують здоров`я, захист і зміцнення нігтьової пластини</p><p>ВСЕ, що потрібно для перукарень: аксесуари для перукарень, дзеркала для перукарні, інвентар для перукарні, Барбер-крісла, мийки крісла для перукарні, обладнання для перукаря, перукарні столики, перукарський стіл з дзеркалом, професійне перукарське обладнання, стільці для перукарні, візки для перукарів, перукарні тумбочки, крісла для барбершопов</p><p>Ми є ексклюзивним представником відомих світових брендів, таких як:&nbsp;</p><p></p><ul><li><span style="font-size: 1rem;">Takara Belmont (Японія),&nbsp;</span></li><li><span style="font-size: 1rem;">Gamma &amp; Bross (Італія) виробляють обладнання для перукарень, барбершопов і салонів краси преміум і люкс-класу,</span></li><li>GHARIENI (Німеччина) - на думку Forbes Travel Guide - Gharieni Group є зразком якості і визнаний, як кращий виробник обладнання для SPA і wellness для готелів і курортів класу люкс на 2019 рік!</li><li>Icoone (Італія),&nbsp;</li><li>EndyMed (Ізраїль),&nbsp;</li><li>концерн EunSung Global - з 1995 року займається створенням, розробкою, виробництвом обладнання для естетичної медицини і косметології.</li><li>DIDIER Lab - розкішний бренд NAIL-індустрії з ФРАНЦІЇ,</li><li>BAEHR - усвідомлений вибір Подогов, це бренд професійної косметики та обладнання по догляду за ногами і руками з Німеччини.</li></ul><p></p><p>Кожне перукарське крісло, мийка для голови або стильне дзеркало для барбершопа створені руками майстрів, захоплених своєю справою.</p></div>']);


        $footer_contacts = DB::table('site_options')
            ->where('option_key', 'footermenu1')
            ->where('source', 'duso')
            ->value('option_value');

        $footer_social = DB::table('site_options')
            ->where('option_key', 'social')
            ->where('source', 'duso')
            ->value('option_value');

        $currency_current = Currency::curCurrency();

        return view('outlet', [
            // 'ads' => $ads,
            'languages' => $languages,
            'sale' => $sale_product,
            // 'featured' => $featured,
            'currencies' => $currencies,
            // 'slides' => json_decode($slides),
            // 'banners' => json_decode($banners),
            'categories' => $categories, 
            'brands' => $brands, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

}
