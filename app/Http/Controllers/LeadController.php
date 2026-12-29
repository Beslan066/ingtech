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
    $fakeSuccess = redirect(url()->previous() . '#contact')
        ->with('lead_success', 'Заявка принята! Ответим в течение рабочего дня.');

    // 1. Проверка нового Honeypot
    if ($request->filled('middle_name_confirm')) {
        return $fakeSuccess;
    }

    // 2. Проверка наличия JS-токена
    if ($request->input('js_token') !== base64_encode($request->getHost() . '_human')) {
        return $fakeSuccess;
    }

    // 3. Проверка времени заполнения (минимум 4 секунды)
    try {
        $loadedAt = decrypt($request->input('form_loaded_at'));
        if (now()->timestamp - $loadedAt < 4) {
            return $fakeSuccess;
        }
    } catch (\Throwable $e) {
        return $fakeSuccess;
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

    // 4. Фильтр спам-паттернов со скриншота (просьбы написать в мессенджер / дублирование телефона)
    if ($this->isSpamContent($validated['name'], $validated['contact'], $validated['message'] ?? '')) {
        return $fakeSuccess;
    }

    // Сохраняем заявку в БД
    $lead = Lead::create([
        'name'    => $validated['name'],
        'contact' => $validated['contact'],
        'message' => $validated['message'] ?? null,
        'ip'      => $request->ip(),
    ]);

    // Отправляем уведомление в Telegram
    $this->sendToTelegram($lead);

    return $fakeSuccess;
}

protected function isSpamContent(string $name, string $contact, string $message): bool
{
    $text = mb_strtolower($name . ' ' . $message);

    // Характерные маркеры из ваших заявок в Telegram
    $spamPhrases = [
        'напишите мне в ватсап',
        'напишите в ватсап',
        'напишите мне в макс',
        'напишите в макс',
        'напишите в телеграм',
        'телеграм darymarket',
    ];

    foreach ($spamPhrases as $phrase) {
        if (str_contains($text, $phrase)) {
            return true;
        }
    }

    // Проверка: спамеры часто дублируют номер из поля "Связь" в текст "Задачи"
    $cleanContactDigits = preg_replace('/\D/', '', $contact);
    $cleanMessageDigits = preg_replace('/\D/', '', $message);

    if (strlen($cleanContactDigits) >= 10 && str_contains($cleanMessageDigits, substr($cleanContactDigits, -10))) {
        return true;
    }

    return false;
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
