<?php

namespace App\Http\Controllers;

use App;
use Redirect;
use Request;
use App\News;

class LanguageController extends Controller
{
	public function locale($lang)
	{
	    if (!in_array($lang, App\Http\Middleware\LocaleMiddleware::$languages, true)) {
	        return redirect()->back();
	    }

		$referer = Redirect::back()->getTargetUrl();
	    $parseUrl = parse_url($referer, PHP_URL_PATH);
	    $segments = array_values(array_filter(explode('/', trim((string) $parseUrl, '/')), 'strlen'));

	    if (!empty($segments) && in_array($segments[0], App\Http\Middleware\LocaleMiddleware::$languages, true)) {
	        array_shift($segments);
	    }

	    if (!empty($segments)
	        && $segments[0] === 'blog'
	        && !empty($segments[1])
	        && !News::hasTranslation(rawurldecode($segments[1]), 'duso', $lang)) {
	        $segments = ['blog'];
	    }

	    $url = rtrim(Request::root(), '/') . '/' . $lang;
	    if (!empty($segments)) {
	        $url .= '/' . implode('/', $segments);
	    }
	    
	    if(parse_url($referer, PHP_URL_QUERY)){
	        $url = $url.'?'. parse_url($referer, PHP_URL_QUERY);
	    }

	    return redirect($url);
	}
}
