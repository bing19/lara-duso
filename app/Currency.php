<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
	protected static $defaultCurrency;

	protected $table = 'currencies';
	protected $fillable = ["id", "name", "short_name", "sign", "exchange_rate_to_eur", "is_active", "is_default"];

	public static function getCurrencies()
	{
		return Currency::where('is_active', true)->get();
	}

	public static function getDefaultCurrency()
	{
		if (static::$defaultCurrency !== null) {
			return static::$defaultCurrency;
		}

		$currency = Currency::where('is_default', true)
			->where('is_active', true)
			->first();

		if ($currency !== null) {
			return static::$defaultCurrency = $currency;
		}

		$currency = Currency::where('short_name', 'EUR')
			->where('is_active', true)
			->first();

		if ($currency !== null) {
			return static::$defaultCurrency = $currency;
		}

		return static::$defaultCurrency = new static([
			'name' => 'eur',
			'short_name' => 'EUR',
			'sign' => '€',
			'exchange_rate_to_eur' => 1,
			'is_active' => true,
			'is_default' => true,
		]);
	}

	public static function forgetDefaultCurrency()
	{
		static::$defaultCurrency = null;
	}

	public static function curCurrency()
	{
		return strtoupper((string) static::getDefaultCurrency()->short_name);
	}

	public static function convertFromEur($price)
	{
		if ($price === null || $price === '' || !is_numeric($price)) {
			return null;
		}

		$rate = (float) static::getDefaultCurrency()->exchange_rate_to_eur;
		$rate = $rate > 0 ? $rate : 1;

		return round((float) $price * $rate, 2);
	}

	public static function formatAmount($amount, $currencyCode = null)
	{
		if ($amount === null || $amount === '' || !is_numeric($amount)) {
			return null;
		}

		$currencyCode = strtoupper((string) ($currencyCode ?: static::curCurrency()));

		return number_format((float) $amount, 2, '.', ' ') . ' ' . $currencyCode;
	}

	public static function formatFromEur($price)
	{
		$convertedPrice = static::convertFromEur($price);

		return $convertedPrice === null
			? null
			: static::formatAmount($convertedPrice);
	}
}
