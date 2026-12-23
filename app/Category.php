<?php

namespace App;

use DB;
use App;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
	protected $table = 'categories';
	protected $fillable = ['*'];

	public static function getCategories($source)
	{
		$select = ["name", "link", "source", "avatab_cube", "avatar_icon", "categories.id"];
		$lang = App::getLocale();

		$categories = Category::join('categories_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('categories.id', '=', 'categories_translations.category_id')
					->where('categories.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('categories_translations.lang', '=', $lang)
					->where('parent_id', 0)
					->where('is_active', true);
			}
		)->select($select)->limit(12)->get();

		return $categories;
	}

	public static function getChildrenCategories($source, $lnk)
	{
		$parent_id = Category::where('link', $lnk)->value('id');
		$select = ["name", "link", "source", "avatab_cube", "avatar_icon", "categories.id"];
		$lang = App::getLocale();

		$categories = Category::join('categories_translations', 
			function ($join) use ($source, $select, $lang, $parent_id){
				$join->on('categories.id', '=', 'categories_translations.category_id')
					->where('categories.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('categories_translations.lang', '=', $lang)
					->where('parent_id', $parent_id)
					->where('is_active', true);
			}
		)->select($select)->limit(20)->get();

		return $categories;
	}

	public function children() 
	{
		return $this->hasMany('App\Category', 'parent_id', 'id'); 
	}

	public static function getSubCategories($request)
	{
		foreach ($request->categories as $key => $category) {
			$cat = Category::join('categories_translations', 'categories.id', '=', 'categories_translations.category_id')
				->where('categories_translations.lang', '=', App::getLocale())
				->where('parent_id', $category)
				->where('categories.source', 'like', '%"duso"%')
				->where('is_active', true)
				->select(["name", "link", "categories.id"])
				->get()->toArray();

			foreach ($cat as $i => $sub) {
				$childs[$category]['data'][$i]['name'] = $sub['name'];
				$childs[$category]['data'][$i]['link'] = $sub['link'];
				$childs[$category]['data'][$i]['children'][] = Category::join('categories_translations', 'categories.id', '=', 'categories_translations.category_id')
					->where('categories_translations.lang', '=', App::getLocale())
					->where('parent_id', $sub['id'])
					->where('is_active', true)
					->select(["name", "link"])
					->get()->toArray();

			}

			$childs[$category]['pic'] = Category::where('id', $category)->value('avatar_menu');
		}

		return $childs;
	}

	public static function getChildrenById($id)
	{
		return Category::where('parent_id', $id)
			->where('is_active', true)->select(["id"])->get()->toArray();
	}

	public static function getById($id)
	{
		$category = Category::where('id', $id)->get();
		$translations = DB::table('categories_translations')
			->where('category_id', $id)->get();

		foreach ($category as $value) {
			$cat['is_active'] = $value->is_active;
			$cat['link'] = $value->link;
			$cat['id'] = $value->id;
			$cat['avatar_big'] = $value->avatar_big;
			$cat['avatab_cube'] = $value->avatab_cube;
			$cat['avatar_icon'] = $value->avatar_icon;
			$cat['source'] = json_decode($value->source);
			$cat['parent_id'] = $value->parent_id;
		}

		foreach ($translations as $value) {
			$cat[$value->lang]['name'] = $value->name;
			$cat[$value->lang]['short_descr'] = $value->short_descr;
			$cat[$value->lang]['full_descr'] = $value->full_descr;
		}

		return $cat;
	}

	public static function getByLink($link)
	{
		return Category::where('link', $link)->value('id');
	}

	public static function getTitle($link)
	{
		return Category::where('link', $link)
			->join('categories_translations', 'categories.id', '=', 'categories_translations.category_id')
			->where('lang', App::getLocale())
			->value('name');
	}

	public static function getNameById($id)
	{
		return Category::where('categories.id', $id)
			->join('categories_translations', 'categories.id', '=', 'categories_translations.category_id')
			->where('lang', App::getLocale())
			->value('name');
	}

	public static function getLinkById($id)
	{
		return Category::where('categories.id', $id)
			->join('categories_translations', 'categories.id', '=', 'categories_translations.category_id')
			->where('lang', App::getLocale())
			->value('link');
	}

}