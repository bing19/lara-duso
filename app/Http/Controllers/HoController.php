<?php

namespace App\Http\Controllers;

use DB;
use App\Viber;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HoController extends Controller
{
	public function landing()
	{
		return view('welcome');
	}

	public function new()
	{
		$ava = 'https://dl-media.viber.com/4/share/2/long/vibes/icon/image/0x0/81ca/8903f4b26c7c7256e50d2092496137d1cac46f21162743b79ccfc5c5abea81ca.jpg';
		$name = "Трекер заказов";
		$text = "Йоу! Новый заказ :)";

		Viber::message_post('5345680009319666749', ['name' => $name, 'avatar' => $ava], $text);

		return response()->json('success');
	}

	public function order(Request $request)
	{
		$ava = 'https://dl-media.viber.com/4/share/2/long/vibes/icon/image/0x0/81ca/8903f4b26c7c7256e50d2092496137d1cac46f21162743b79ccfc5c5abea81ca.jpg';
		$name = "Трекер заказов";
		$text = "Йоу! Новый заказ :) \r\nАну кто первый увидел тот и набрал. Xiaomi Mi Band 4. Стоимость товара - 949грн. Отправляем «Новой почтой». Это на всякий случай если кто забыл. Предоплаты не берем \r\n" . $request->input('name') . " " . $request->input('email') . "\r\n UTM - " . $request->input('utm_source');

		DB::table('orders')->insert([
			'name' => $request->input('name'),
			'phone' => $request->input('phone'),
			'updated_at' => date('Y-m-d h:i:s'),
			'created_at' => date('Y-m-d h:i:s')
		]);

		Viber::message_post('5345680009319666749', ['name' => $name, 'avatar' => $ava], $text);

		// return response()->json('success');
		return view('thank');
	}

	public function resp()
	{
		$post = [
			"event"=>"webhook",
			"timestamp"=>date_timestamp_get(date_create())
			// ,"message_token"=>241256543215
		];

		return $post;
	}

	public function thank()
	{
		return view('thank');
	}
}
