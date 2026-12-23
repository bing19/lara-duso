<?php
namespace App;

class Viber
{
    public static function message_post($from, array $sender, $text)
    {
        $data['from'] = $from;
        $data['sender'] = $sender;
        $data['type'] = 'text';
        $data['text'] = $text;
        $data['broadcast_list'] = ["anUQZgNPO/pIW03qh/J9dQ=="];

        $hook = self::setWebhook();
        return self::callApi('post', $data, $hook);
    }

    private static function callApi($method, $data, $hook)
    {
        $url = "https://chatapi.viber.com/pa/broadcast_message";

        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\nX-Viber-Auth-Token: 4a2faba55667d43d-418b16696f012dba-ceffc6ae26076253 \r\n",
                'method'  => 'POST',
                'content' => json_encode($data)
            )
        );
        
        $context  = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return json_decode($response);
    }

    public static function setWebhook()
    {
        $url = "https://chatapi.viber.com/pa/set_webhook";

        $post = [
            "url"=>"https://miband4.untp.shop/response",
            "event_types"=>[
                "delivered",
                "seen",
                "failed",
                "subscribed",
                "unsubscribed",
                "conversation_started"
            ],
            "send_name"=>true,
            "send_photo"=>true
        ];

        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\nX-Viber-Auth-Token: 4a2faba55667d43d-418b16696f012dba-ceffc6ae26076253 \r\n",
                'method'  => 'POST',
                'content' => json_encode($post)
            )
        );
        $context  = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return json_decode($response);
    }
}
