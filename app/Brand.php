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
		if ($cat === null || $cat === '') {
			return collect();
		}

		$get_children = Category::getChildrenById($cat);
		$categoryIds = [$cat];
		$lang = App::getLocale();

		foreach ((array) $get_children as $child) {
			if (isset($child['id'])) {
				$categoryIds[] = $child['id'];
			}
		}

		$brands = Product::join('products_translations', function ($join) use ($lang) {
			$join->on('products.id', '=', 'products_translations.product_id')
				->where('products_translations.lang', '=', $lang);
		})
			->where('products.source', 'like', '%"' . $source . '"%')
			->where('products.is_active', true)
			->whereNotNull('products.brand_id')
			->where(function ($query) use ($categoryIds) {
				foreach ($categoryIds as $key => $categoryId) {
					$method = $key === 0 ? 'where' : 'orWhere';
					$query->{$method}('products.categories', 'like', '%"' . $categoryId . '"%');
				}
			})
			->select('products.brand_id', DB::raw('COUNT(DISTINCT products.id) as products_count'))
			->groupBy('products.brand_id')
			->get();

		if (!$brands->isEmpty()) {
			$b_arr = $brands->pluck('brand_id')->all();
			$brandCounts = $brands->pluck('products_count', 'brand_id');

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

			return $s_brands->map(function ($brand) use ($brandCounts) {
				$brand->products_count = (int) ($brandCounts[$brand->id] ?? 0);
				return $brand;
			})->filter(function ($brand) {
				return $brand->products_count > 0;
			})->values();
		}

		return collect();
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
