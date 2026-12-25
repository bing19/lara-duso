<?php

namespace App;

use DB;
use App;
use App\Language;
use App\Category;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
	protected $table = 'brands';
	protected $fillable = ['*'];

	public static function categoryBrands($cat)
	{
		$source = 'duso';
		$get_children = Category::getChildrenById($cat);
		$brands = Product::where('categories', 'like', '%'.'"'.$cat.'"'.'%');

		if ($get_children !== null) {
			foreach ($get_children as $child) {
				$brands = $brands->orWhere('categories', 'like', '%'.'"'.$child['id'].'"'.'%');
			}
		}

		$brands = $brands->select('brand_id')->groupBy('brand_id')
			->where('source', 'like', '%"duso"%')
			->get();
			
		if (!$brands->isEmpty()) {
			foreach ($brands as $arr){
				$b_arr[] = $arr->brand_id;
			}

			$select = ["name", "brands.id", "brand_link", "source"];
			$lang = App::getLocale();

			$s_brands = Brand::join('brands_translations', 
				function ($join) use ($source, $select, $lang, $b_arr){
					$join->on('brands.id', '=', 'brands_translations.brand_id')
						->where('brands.source', 'like', '%'.'"'.$source.'"'.'%')
						->where('brands_translations.lang', '=', $lang)
						->whereIn('brands.id', $b_arr)
						->where('brands.is_active', 1);
				}
			)->select($select)->get();

			return $s_brands;
		}

		return $s_brands = [];
	}

	public static function brandByLink($link)
	{
		return Brand::where('brand_link', $link)->value('id');
	}

	public static function getAll($source = 'duso')
	{
		$lang = App::getLocale();

		return Brand::join('brands_translations', function ($join) use ($source, $lang) {
			$join->on('brands.id', '=', 'brands_translations.brand_id')
				->where('brands.source', 'like', '%"' . $source . '"%')
				->where('brands_translations.lang', '=', $lang)
				->where('brands.is_active', '=', true);
		})
			->where('brands.brand_link', '!=', 'prochee')
			->select([
				'brands.id',
				'brands.brand_link',
				'brands.brand_avatar',
				'brands_translations.name'
			])
			->orderBy('brands_translations.name')
			->get();
	}

	public static function getByLink($link, $source = 'duso')
	{
		$lang = App::getLocale();

		return Brand::join('brands_translations', function ($join) use ($source, $lang) {
			$join->on('brands.id', '=', 'brands_translations.brand_id')
				->where('brands.source', 'like', '%"' . $source . '"%')
				->where('brands_translations.lang', '=', $lang)
				->where('brands.is_active', '=', true);
		})
			->where('brands.brand_link', $link)
			->where('brands.brand_link', '!=', 'prochee')
			->select([
				'brands.id',
				'brands.brand_link',
				'brands.brand_avatar',
				'brands_translations.name',
				'brands_translations.short_descr',
				'brands_translations.full_descr',
				'brands_translations.meta_title',
				'brands_translations.meta_description'
			])
			->first();
	}
}
