<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IndexController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function Form(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|min:1',
            'phone' => 'required|string|size:16',
            'consent' => 'required|accepted',
        ], [
            'name.required' => 'Имя обязательно для заполнения',
            'phone.required' => 'Телефон обязательно для заполнения',
            'phone.size' => 'Телефон должен быть в формате +7(999)999-99-99',
            'consent.required' => 'Нужно дать согласие на обработку персональных данных',
            'consent.accepted' => 'Нужно дать согласие на обработку персональных данных',
        ]);

        $key = config('services.crm.key');

        Http::post('https://api.u-on.ru/'.$key.'/lead/create.json', [
            'source' => 'Сайт - Заявка с сайта uae.guru-tour.ru',
            'u_name' => $data['name'],
            'u_phone' => preg_replace('/[^0-9]/', '', $data['phone']),
            'utm_source' => $request->utm_source,
            'utm_medium' => $request->utm_medium,
            'utm_campaign' => $request->utm_campaign,
            'utm_content' => $request->utm_content,
            'utm_term' => $request->utm_term,
            // 'u_email' => $email,
            // 'note' => $note,
        ]);

        $bot_token = config('services.telegram.bot_token');
        $chat_id = config('services.telegram.chat_id');

        Http::throw()
            ->post('https://api.telegram.org/bot'.$bot_token.'/sendMessage', [
                'chat_id' => $chat_id,
                'text' => "Заявка с сайта uae.guru-tour.ru: \n".$data['name'].' '.$data['phone'],
            ]);

        return response()->json(['data' => [
            $bot_token,
            $chat_id,
        ]]);
    }
}
