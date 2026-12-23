<?php

namespace App;

use DB;
use App;
use App\Product;
use App\Category;

class Crumbs
{
	public static function crumbs($by, $link)
	{
		$html = [];
		if ($link !== App::getLocale() . '/products') {
			if ($by == 'prod') {
				$prod = Product::getProdByLink($link, 'duso');
				$cat = Category::getById(array_reverse(json_decode($prod->categories))[0]);

				if ($cat['parent_id'] !== 0) {
					$cat_parent = Category::getById($cat['parent_id']);

					if ($cat_parent['parent_id'] !== 0) {
						$cat_lvl3 = Category::getById($cat_parent['parent_id']);
						$html[0]['name'] = $cat_lvl3[App::getLocale()]['name'];
						$html[0]['link'] = '/' . App::getLocale() . '/products/' . $cat_lvl3['link'];
						$html[1]['name'] = $cat_parent[App::getLocale()]['name'];
						$html[1]['link'] = '/' . App::getLocale() . '/products/' . $cat_lvl3['link'] . '/' . $cat_parent['link'];
						$html[2]['name'] = $cat[App::getLocale()]['name'];
						$html[2]['link'] = '/' . App::getLocale() . '/products/' . $cat_lvl3['link'] . '/' . $cat_parent['link'] . '/' . $cat['link'];
						$html[3]['name'] = $prod->title;
						$html[3]['link'] = $link;
					}else{
						$html[0]['name'] = $cat_parent[App::getLocale()]['name'];
						$html[0]['link'] = '/' . App::getLocale() . '/products/' . $cat_parent['link'];
						$html[1]['name'] = $cat[App::getLocale()]['name'];
						$html[1]['link'] = '/' . App::getLocale() . '/products/' . $cat_parent['link'] . '/' . $cat['link'];
						$html[2]['name'] = $prod->title;
						$html[2]['link'] = $link;
					}
				}else{
					$html[0]['name'] = $cat[App::getLocale()]['name'];
					$html[0]['link'] = '/' . App::getLocale() . '/products/' . $cat['link'];
					$html[1]['name'] = $prod->title;
					$html[1]['link'] = '/product/' . $link;
				}
			}elseif($by == 'cat'){
				if (!null == $link) {
					$link = array_reverse(explode('/', $link));
					$cat = Category::getById(Category::getByLink($link[0]));

					if ($cat['parent_id'] !== 0) {
						$cat_parent = Category::getById($cat['parent_id']);
						if ($cat_parent['parent_id'] !== 0) {
							$cat_lvl3 = Category::getById($cat_parent['parent_id']);
							$html[0]['name'] = $cat_lvl3[App::getLocale()]['name'];
							$html[0]['link'] = '/' . App::getLocale() . '/products/' . $cat_lvl3['link'];
							$html[1]['name'] = $cat_parent[App::getLocale()]['name'];
							$html[1]['link'] = '/' . App::getLocale() . '/products/' . $cat_lvl3['link'] . '/' . $cat_parent['link'];
							$html[2]['name'] = $cat[App::getLocale()]['name'];
							$html[2]['link'] = '/' . App::getLocale() . '/products/' . $cat_lvl3['link'] . '/' . $cat_parent['link'] . '/' . $cat['link'];
						}else{
							$html[0]['name'] = $cat_parent[App::getLocale()]['name'];
							$html[0]['link'] = '/' . App::getLocale() . '/products/' . $cat_parent['link'];
							$html[1]['name'] = $cat[App::getLocale()]['name'];
							$html[1]['link'] = '/' . App::getLocale() . '/products/' . $cat_parent['link'] . '/' . $cat['link'];
						}
					}else{
						$html[0]['name'] = $cat[App::getLocale()]['name'];
						$html[0]['link'] = '/' . App::getLocale() . '/products/' . $cat['link'];
					}
				}

			}
		}
		return $html;
	}
	
}
