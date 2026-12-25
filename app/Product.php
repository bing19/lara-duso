<?php

namespace App;

use DB;
use App;
use App\Category;
use App\Brand;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
	protected $table = 'products';
	protected $fillable = ['*'];

	public static function getTopProds($source, $limit = 10)
	{
		$select = ['title', 'categories', 'avatar_cube', 'link', 'brand_id', 'price', 'special_price'];
		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('products_translations.lang', '=', $lang)
					->where('products.is_active', '=', true);
			}
		)->select($select)->orderBy('views_count', 'desc')->limit($limit)->get();

		return $products;
	}

	public static function getTopHome($source, $limit = 10)
	{
		$select = ['title', 'categories', 'avatar_cube', 'link', 'brand_id', 'price', 'special_price'];
		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('products_translations.lang', '=', $lang)
					->where('products.is_active', '=', true)
					->where('products.is_top', '=', true);
			}
		)->select($select)->orderBy('views_count', 'desc')->limit($limit)->get();

		return $products;
	}

	public static function getSaleProds($source, $limit = 10)
	{
		$select = ['title', 'sale_descr', 'categories', 'avatar_cube', 'link', 'brand_id', 'price', 'special_price'];
		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('products_translations.lang', '=', $lang)
					->where('products.is_active', '=', true)
					// ->where('products.is_sale', '=', true)
					->where('products.is_outlet', '=', true);
			}
		)->select($select)->orderBy('views_count', 'desc')->limit($limit)->get();

		return $products;
	}

	public static function getProdByLink($link, $source)
	{
		$lang = App::getLocale();

		$product = Product::join('products_translations', 
			function ($join) use ($source, $lang, $link){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('products.link', '=', $link)
					->where('products_translations.lang', '=', $lang)
					->where('products.is_active', '=', true);
			}
		)->first();
		
		$similars = [];
		if ($product->similar !== null && $product->similar !== "null" && $product->similar !== '[]') {
			foreach (json_decode($product->similar) as $product_id) {
				$similars[] = Product::join('products_translations', 
					function ($join) use ($source, $lang, $product_id){
						$join->on('products.id', '=', 'products_translations.product_id')
							->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
							->where('products.id', '=', $product_id)
							->where('products_translations.lang', '=', $lang)
							->where('products.is_active', '=', true);
					}
				)->select('title', 'link', 'avatar_cube')->first()->toArray();
			}	
		}
		
		$variations = [];
		if ($product->variations !== null && $product->variations !== "null" && $product->variations !== '[]') {
			foreach (json_decode($product->variations) as $product_id) {
				$variations[] = Product::join('products_translations', 
					function ($join) use ($source, $lang, $product_id){
						$join->on('products.id', '=', 'products_translations.product_id')
							->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
							->where('products.id', '=', $product_id)
							->where('products_translations.lang', '=', $lang)
							->where('products.is_active', '=', true);
					}
				)->select('title', 'link', 'avatar_cube', 'short_descr', 'rating', 'price')->first()->toArray();
			}
		}

		$product->variations = $variations;
		$product->similar = $similars;

		return $product;
	}

	public static function getProdByIdent($link, $source)
	{
		$lang = App::getLocale();
		$select = ['title', 'categories', 'avatar_cube', 'link', 'brand_id', 'price', 'special_price'];

		$product = Product::join('products_translations', 
			function ($join) use ($source, $lang, $link){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('products.id', $link)
					->where('products_translations.lang', '=', $lang)
					->where('products.is_active', '=', true);
			}
		)->select($select)->first();
		return $product;
	}

	public static function searchProd($by, $source)
	{
		$lang = App::getLocale();
		$products = Product::join('products_translations', 
			function ($join) use ($source, $lang, $by){
				$join->on('products.id', '=', 'products_translations.product_id')
				->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
				->where('products_translations.lang', '=', $lang)
				->where('products_translations.title', 'like', "%$by%")
				->where('products.is_active', '=', true);
			}
		)->paginate(12);

		return $products;
	}

	public static function getSimilar($id, $source)
	{
		$cat = Product::where('link', $id)->value('categories');
		$cat = json_decode($cat);

		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $lang, $cat){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('products_translations.lang', '=', $lang)
					->where('products.categories', 'like', "%$cat[0]%")
					->where('products.is_active', '=', true);
			}
		)->limit(4)->get();

		return $products;
	}

	public static function getSameLine($id, $source)
	{
		$pline = Product::where('link', $id)->value('plines');
		$pline = json_decode($pline);

		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $lang, $pline){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
					->where('products_translations.lang', '=', $lang)
					->where('products.plines', 'like', "%$pline[0]%")
					->where('products.is_active', '=', true);
			}
		)->limit(4)->get();

		return $products;
	}

	/*
	 * $by - brand_id, plines, categories
	*/
	public static function getProdsBy($by ,$source, $id)
	{
		$select = ['title', 'categories', 'avatar_cube', 'link', 'brand_id', 'price', 'special_price'];
		$lang = App::getLocale();

		if ($id == '') {
			$products = Product::join('products_translations', 
				function ($join) use ($source, $select, $lang, $by, $id){
					$join->on('products.id', '=', 'products_translations.product_id')
						->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
						->where('products_translations.lang', '=', $lang)
						->where('products.is_active', '=', true);
				}
			)->select($select)->paginate(12);
		}else{
			$products = Product::join('products_translations', 
				function ($join) use ($source, $select, $lang, $by, $id){
					$join->on('products.id', '=', 'products_translations.product_id')
						->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
						->where('products_translations.lang', '=', $lang)
						->where('products.' . $by, 'like', "%$id%")
						->where('products.is_active', '=', true);
				}
			)->select($select)->paginate(12);
		}


		return $products;
	}

	public static function getProdsFromCatalog($branded = null, $category, $source, $sort = 0, $perpage = 3, $brandLinks = [])
	{
		$select = ['*'];
		$brand_id = 0;
		$brand_ids = [];
		$lang = App::getLocale();

		$category_id = 0;
		if ($category !== '') {
			$category_id = Category::getByLink($category);
		}

		if ($branded !== null) {
			$category_id = 0;
			$brand_id = Brand::brandByLink($branded);
		}

		if ($branded === null && !empty($brandLinks)) {
			$brand_ids = Brand::whereIn('brand_link', $brandLinks)
				->where('source', 'like', '%"' . $source . '"%')
				->where('is_active', true)
				->pluck('id')
				->all();
		}
		
		if ($perpage > 32) {
			$perpage = 32;
		}

		$products = Product::join('products_translations', 
			function ($join) use ($select, $lang, $source, $category_id, $branded, $brand_id){
				$join->on('products.id', '=', 'products_translations.product_id');
				$join->where('products.source', 'like', "%" . '"' . $source . '"' . "%");
				$join->where('products_translations.lang', '=', $lang);
				$join->where('products.is_active', '=', true);

				if ($category_id !== 0) {
					$join->where('products.categories', 'like', "%" . '"' . $category_id . '"' . "%");
				}

				if ($branded !== null) {
					$join->where('products.brand_id', $brand_id);
				}
			}
		)->select($select);

		if ($branded === null && !empty($brandLinks)) {
			if (!empty($brand_ids)) {
				$products->whereIn('products.brand_id', $brand_ids);
			} else {
				$products->whereRaw('1 = 0');
			}
		}

		if ($sort !== 0) {
			if ($sort == 'expensive') {
				$products = $products->orderBy('products.price', 'desc');
			}
			elseif ($sort == 'alphabet') {
				$products = $products->orderBy('products_translations.title', 'asc');
			}
			elseif ($sort == 'date') {
				$products = $products->orderBy('products.updated_at', 'desc');
			}
			elseif ($sort == 'cheap') {
				$products = $products->orderBy('products.price', 'asc');
			}
		}else{
			$products = $products->orderBy('products.updated_at', 'desc');
		}

		$products = $products->paginate($perpage);

		return $products;
	}

	public static function getProdLinkBrand($by ,$source, $id)
	{
		$select = ['title', 'categories', 'avatar_cube', 'link', 'price', 'special_price'];
		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $select, $lang, $by, $id){
				$join->on('products.id', '=', 'products_translations.product_id')
				->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
				->where('products_translations.lang', '=', $lang)
				->where('products.categories', 'like', "%$id%")
				->where('products.brand_id', $by)
				->where('products.is_active', '=', true);
			}
		)->select($select)->paginate(12);

		return $products;
	}
	
}
