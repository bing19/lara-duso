<?php

namespace App;

use App;
use DB;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news';
    protected $fillable = ['*'];

    public static function getPagNews($source)
    {
    	$select = ["title", "pic", "link", "full_descr", "source", "categories", "news.updated_at as date"];
		$lang = App::getLocale();

		$news = News::join('news_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('news.id', '=', 'news_translations.news_id')
					->where('news.source', 'like', "%$source%")
					->where('news_translations.lang', '=', $lang)
					->where('is_active', true);
			}
		)->orderBy('news.updated_at', 'desc')
		->select($select)->paginate(10);

		return $news;
    }

    public static function getLastNews($source)
    {
    	$select = ["title", "full_descr", "link", "pic", "news.updated_at"];
		$lang = App::getLocale();

		$news = News::join('news_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('news.id', '=', 'news_translations.news_id')
					->where('news.source', 'like', "%$source%")
					->where('news_translations.lang', '=', $lang)
					->where('is_active', true);
			}
		)->orderBy('news.updated_at', 'desc')
		->select($select)->limit(3)->get();

		return $news;
    }

    public static function getRelated($source, $cat)
    {
    	$select = ["title", "full_descr", "link", "pic", "news.updated_at"];
		$lang = App::getLocale();

		$news = News::join('news_translations', 
			function ($join) use ($source, $select, $lang, $cat){
				$join->on('news.id', '=', 'news_translations.news_id')
					->where('news.source', 'like', "%$source%")
					->where('news_translations.lang', '=', $lang)
					->where('news.categories', 'like', "%$cat%")
					->where('is_active', true);
			}
		)->orderBy('news.updated_at', 'desc')
		->select($select)->limit(2)->get();

		return $news;
    }

    public static function getSearchedForm($source, $cat)
    {
    	$select = ["title", "full_descr", "link", "pic", "news.updated_at"];
		$lang = App::getLocale();

		$news = News::join('news_translations', 
			function ($join) use ($source, $select, $lang, $cat){
				$join->on('news.id', '=', 'news_translations.news_id')
					->where('news.source', 'like', "%$source%")
					->where('news_translations.lang', '=', $lang)
					->where('news_translations.title', 'like', "%$cat%")
					->where('is_active', true);
			}
		)->orderBy('news.updated_at', 'desc')
		->select($select)->paginate(12);

		return $news;
    }

    public static function getSearched($source, $cat)
    {
    	$select = ["title", "full_descr", "link", "pic", "news.updated_at"];
		$lang = App::getLocale();

		$news = News::join('news_translations', 
			function ($join) use ($source, $select, $lang, $cat){
				$join->on('news.id', '=', 'news_translations.news_id')
					->where('news.source', 'like', "%$source%")
					->where('news_translations.lang', '=', $lang)
					->where('news.categories', 'like', "%$cat%")
					->where('is_active', true);
			}
		)->orderBy('news.updated_at', 'desc')
		->select($select)->paginate(12);

		return $news;
    }

    public static function getPost($link, $source)
    {
    	$select = ["title", "full_descr", "link", "pic", "categories", "news.updated_at"];
		$lang = App::getLocale();

		$news = News::join('news_translations', 
			function ($join) use ($source, $select, $lang, $link){
				$join->on('news.id', '=', 'news_translations.news_id')
					->where('news.source', 'like', "%$source%")
					->where('news.link', $link)
					->where('news_translations.lang', '=', $lang)
					->where('is_active', true);
			}
		)->orderBy('news.updated_at', 'desc')
		->select($select)->first();

		return $news;
    }

    public static function hasTranslation($link, $source, $lang)
    {
        return News::join('news_translations', 'news.id', '=', 'news_translations.news_id')
            ->where('news.source', 'like', "%$source%")
            ->where('news.link', $link)
            ->where('news_translations.lang', $lang)
            ->where('news.is_active', true)
            ->exists();
    }

    public static function newsCat($link)
    {
		$lang = App::getLocale();

		$cats = DB::table('news_categories')->join('news_categories_translations', 
			function ($join) use ($lang, $link){
				$join->on('news_categories.id', '=', 'news_categories_translations.cat_id')
					->where('news_categories.link', '=', $link)
					->where('news_categories_translations.lang', '=', $lang);
			}
		)->value('name');

		return $cats;
    }

    public static function getAllNewsCategories()
    {
		$lang = App::getLocale();

		$cats = DB::table('news_categories')->join('news_categories_translations', 
			function ($join) use ($lang){
				$join->on('news_categories.id', '=', 'news_categories_translations.cat_id')
					->where('news_categories_translations.lang', '=', $lang);
			}
		)->select(["name", "news_categories.id", "link"])->get();

		return $cats;
    }

    public static function getPage($position, $source = 'duso')
	{
		$lang = App::getLocale();

		$page = DB::table('pages')->join('pages_translations', 
			function ($join) use ($source, $lang, $position){
				$join->on('pages.id', '=', 'pages_translations.page_id')
					->where('pages.source', 'like', "%$source%")
					->where('pages_translations.lang', '=', $lang)
					->where('pages.id', $position)
					->where('pages.is_active', true);
			}
		)->first();

		return $page;
	}
}
