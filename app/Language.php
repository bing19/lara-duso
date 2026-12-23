<?php

namespace App;

use DB;
use App;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
	protected $table = 'languages';
	protected $fillable = ['*'];

	public static function getLanguages()
	{
		return Language::where('is_active', true)->get();
	}

	public static function getMainLang()
	{
		return Language::where('is_main', true)->value('short');
	}

	public static function transliterate($string) 
	{
		$string = mb_strtolower($string, 'UTF-8');
		$from = array('і', 'а','б','в','г','д','э','е','ё','ж','з','ы','и','й','к','л','м','н','о','п','р','с','т','у','х','ф','ч','ш','щ','ц','ь','ъ','ю','я',' ');
		$to = array('i', 'a','b','v','g','d','e','e','e','zh','z','y','i','i','k','l','m','n','o','p','r','s','t','u','h','f','ch','sh','sch','c','','','u','ia','-');

		$string = str_replace($from, $to, $string);
		$string = preg_replace("/[^a-z0-9|\-|\s]/", "", $string);

		return $string;
	}

	public static function translate($string) 
	{
		$lang = self::getMainLang();

		$ch = curl_init(); 
		curl_setopt($ch, CURLOPT_URL, "https://api.mymemory.translated.net/get?q=".urlencode($string)."&langpair=".$lang."|uk"); 
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
		$response = curl_exec($ch); 
		curl_close($ch);

		$matches = json_decode($response)->matches;
		$elems = count($matches)-1;
		
		return mb_convert_case($matches[$elems]->translation, MB_CASE_TITLE, 'UTF-8');
	}

	public static function city() 
	{
		if (isset($_COOKIE["city"])) {
			$checklang = substr(__('a.' . $_COOKIE["city"] ),0,2);
			if ($checklang !== 'a.') {
				$city = __('a.' . $_COOKIE["city"]);
			}else{
				$city = __('a.Ukraine');
			}
		}else{
			$city = __('a.Ukraine');
		}

		return $city;
	}

	public static function getSeoText()
	{
		$lang = App::getLocale();
		$txt = DB::table('site_options')->where('option_key', 'seo_text')
			->where('option_helper', $lang)
			->where('source', 'like', '%duso%')
			->value('option_value');

		return $txt;
	}
		
}
