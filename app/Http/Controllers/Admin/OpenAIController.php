<?php

namespace App\Http\Controllers\Admin;


use App\Exceptions\Admin\ReportException;
use App\Http\Controllers\AdminController;
use App\Services\AI\OpenAIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class SbBotController
 * @package App\Http\Controllers\Admin
 */
class OpenAIController extends AdminController
{
    protected OpenAIService $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ReportException
     */
    public function openai(Request $request): JsonResponse
    {
        $messages = [['role' => 'user', 'content' => $request->prompt]];
        $result = $this->openAIService->send('gpt-4o-mini', $messages);
        return response()->json($result);
    }
}
