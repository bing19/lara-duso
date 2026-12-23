<?php

namespace App\Http\Middleware;

use Closure;
use App;
use Request;
use App\Language;

class LocaleMiddleware
{
    public static $mainLanguage = 'ua';
    public static $languages = ['ua', "ru"];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $locale = self::getLocale();
        if($locale) App::setLocale($locale); 
        return $next($request);
    }

    public static function getLocale()
    {
        $uri = Request::path();
        $segmentsURI = explode('/',$uri);
        if (!empty($segmentsURI[0]) && in_array($segmentsURI[0], self::$languages)) {
            return $segmentsURI[0]; 
        } else {
            return  self::$mainLanguage; 
        }
    }
}
