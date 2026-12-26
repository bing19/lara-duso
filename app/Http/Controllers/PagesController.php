<?php

namespace App\Http\Controllers;

use DB;
use App;
use Auth;
use Cookie;
use App\News;
use App\Language;
use App\Currency;
use App\Category;
use App\Product;
use App\Brand;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function blog()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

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
        $posts = News::getPagNews('duso');
        $latest = News::getLastNews('duso');
        $news_tags = News::getAllNewsCategories();

        return view('blog', [
            'posts' => $posts,
            'latest' => $latest,
            'news_tags' => $news_tags,
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function blogPost($post)
    {
        $post = News::getPost($post, 'duso');

        if ($post === null) {
            return abort(404);
        }

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
        $latest = News::getLastNews('duso');
        $related = News::getRelated('duso', 'obschee');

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
        $news_tags = News::getAllNewsCategories();

        return view('post', [
            'post' => $post,
            'related' => $related,
            'latest' => $latest,
            'news_tags' => $news_tags,
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function tagged(Request $request, $tag)
    {
        $posts = News::getSearched('duso', $tag);

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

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
        $latest = News::getLastNews('duso');
        $news_tags = News::getAllNewsCategories();

        return view('blog', [
            'posts' => $posts,
            'latest' => $latest,
            'news_tags' => $news_tags,
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    public function search(Request $request)
    {
        $posts = News::getSearchedForm('duso', $request->input('q'));

        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');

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
        $latest = News::getLastNews('duso');
        $news_tags = News::getAllNewsCategories();

        return view('blog', [
            'posts' => $posts,
            'latest' => $latest,
            'news_tags' => $news_tags,
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function page()
    {
        if (\Request::path() == App::getLocale() . '/about-us') {
            $page = News::getPage(10);
        }elseif (\Request::path() == App::getLocale() . '/consulting') {
            $page = News::getPage(11);
        }elseif (\Request::path() == App::getLocale() . '/learning') {
            $page = News::getPage(12);
        }elseif (\Request::path() == App::getLocale() . '/service') {
            $page = News::getPage(13);
        }elseif (\Request::path() == App::getLocale() . '/work') {
            $page = News::getPage(14);
        }else{
            return response()->view('notFound', [], 404);
        }
        
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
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

        return view('page', [
            'page' => $page,
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }
    
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function consulting()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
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

        return view('consulting', [
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function key()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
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

        return view('consulting.key', [
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function spa()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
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

        return view('consulting.spa', [
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function center()
    {
        $currencies = Currency::getCurrencies();
        $languages = Language::getLanguages();
        $categories = Category::getCategories('duso');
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

        return view('consulting.center', [
            'languages' => $languages,
            'featured' => $featured,
            'currencies' => $currencies,
            'categories' => $categories, 
            'footer_social' => json_decode($footer_social), 
            'footer_contacts' => json_decode($footer_contacts), 
            'currency_current' => $currency_current
        ]);
    }
}
