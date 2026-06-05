<?php

namespace App\Services\AI;

use App\Exceptions\Admin\ReportException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    public string $host;
    public string $api_key;

    public function __construct()
    {
        $this->host = config('openai.host');
        $this->api_key = config('openai.api_key');
    }

    /**
     * @throws ReportException
     */
    public function send(string $model = 'gpt-4o-mini', array $messages = [['role' => 'user','content'=>'hello!']])
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->api_key,
            ])->withOptions([
                'verify' => false, // بای‌پس کردن SSL
            ])->post($this->host, [
                'model' => $model,
                'messages' => $messages,
            ]);
            if ($response->successful()) {
                return $response->json();
            } else {
                $errors = $response->body();
                throw new \Exception(@$errors, $response->status());
            }
        } catch (\Throwable $exception) {
            $logArray = ['file' => $exception->getFile(), 'line' => $exception->getLine(), 'message' => $exception->getMessage(),];
            Log::channel('ai-report')->error($logArray);
            throw new ReportException(
                'crawler_send_error',
                $exception
            );
        }
    }
}
