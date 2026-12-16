<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        // Тихо отсекаем спам-ботов, заполнивших скрытое поле
        if ($request->filled('website')) {
            return back()->with('lead_success', 'Заявка отправлена! Мы свяжемся с вами в течение рабочего дня.');
        }

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
            'privacy' => ['accepted'],
        ], [
            'name.required'    => 'Укажите ваше имя.',
            'contact.required' => 'Укажите телефон или email для связи.',
            'privacy.accepted' => 'Необходимо согласие на обработку персональных данных.',
        ]);

        // 1. Сохраняем заявку в БД
        $lead = Lead::create([
            'name'    => $validated['name'],
            'contact' => $validated['contact'],
            'message' => $validated['message'] ?? null,
            'ip'      => $request->ip(),
        ]);

        // 2. Отправляем уведомление в Telegram
        $this->sendToTelegram($lead);

        return redirect(url()->previous() . '#contact')
            ->with('lead_success', 'Заявка принята! Ответим в течение рабочего дня.');
    }

    protected function sendToTelegram(Lead $lead): void
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        if (! $token || ! $chatId) {
            return;
        }

        $name = e($lead->name);
        $contact = e($lead->contact);
        $message = $lead->message ? e($lead->message) : '<i>не указана</i>';

        $text = "<b>Новая заявка #</b>{$lead->id} (ingtech.pro)\n\n"
              . "<b>Имя:</b> {$name}\n"
              . "<b>Связь:</b> {$contact}\n"
              . "<b>Задача:</b> {$message}";

        $baseUrl = rtrim(config('services.telegram.api_url'), '/');
        $url = "{$baseUrl}/bot{$token}/sendMessage";


        try {
            $response = Http::timeout(5)->post($url, [
                'chat_id'    => $chatId,
                'text'       => $text,
                'parse_mode' => 'HTML',
            ]);

            if (! $response->successful()) {
                Log::error('Telegram API error: ' . $response->body());
            }
        } catch (\Throwable $e) {
            // Если Telegram недоступен, пользователь не увидит ошибку 500, а заявка останется в БД
            Log::error('Ошибка отправки заявки в Telegram: ' . $e->getMessage());
        }
    }
}
