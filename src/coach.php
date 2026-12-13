<?php

declare(strict_types=1);

function coach_json(int $status, array $payload): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function coach_api(): never
{
    $providedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(csrf_token(), $providedToken)) {
        coach_json(419, ['error' => 'Your session expired. Refresh the page and try again.']);
    }

    $apiKey = trim((string) getenv('OPENAI_API_KEY'));
    if ($apiKey === '') {
        coach_json(503, ['error' => 'The AI coach is not configured yet. Add an OPENAI_API_KEY in the Render service environment settings.']);
    }

    $body = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($body) || !isset($body['messages']) || !is_array($body['messages'])) {
        coach_json(400, ['error' => 'Send a valid chat message.']);
    }

    $messages = [];
    foreach (array_slice($body['messages'], -10) as $message) {
        if (!is_array($message) || !in_array($message['role'] ?? '', ['user', 'assistant'], true) || !is_string($message['content'] ?? null)) {
            coach_json(400, ['error' => 'The chat history contains an invalid message.']);
        }
        $content = trim($message['content']);
        if ($content === '' || strlen($content) > 2000) {
            coach_json(400, ['error' => 'Each message must be between 1 and 2,000 characters.']);
        }
        $messages[] = ['role' => $message['role'], 'content' => $content];
    }

    if (!$messages || end($messages)['role'] !== 'user') {
        coach_json(400, ['error' => 'Enter a question to get started.']);
    }

    $requestBody = [
        'model' => getenv('OPENAI_MODEL') ?: 'gpt-4o-mini',
        'messages' => array_merge([[
            'role' => 'system',
            'content' => 'You are GymFit Coach, a helpful assistant for general fitness training, exercise technique, recovery, and nutrition. Give practical, balanced answers and use metric units by default. For meal nutrition, give approximate values and note that amounts vary by brand and serving size. Do not diagnose, prescribe treatment, recommend dangerous restriction or drug use, or promise results. Encourage a qualified clinician for medical conditions, injury, pregnancy, eating disorders, or individualized medical nutrition advice. Keep answers clear and concise. The only user-specific information you may use is the chat text supplied in this request.',
        ]], $messages),
        'temperature' => 0.6,
        'max_tokens' => 500,
    ];

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\nAuthorization: Bearer " . $apiKey . "\r\n",
            'content' => json_encode($requestBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'timeout' => 30,
            'ignore_errors' => true,
        ],
    ]);

    $response = @file_get_contents('https://api.openai.com/v1/chat/completions', false, $context);
    $status = 0;
    foreach ($http_response_header ?? [] as $header) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $match)) {
            $status = (int) $match[1];
        }
    }

    if ($response === false) {
        error_log('AI coach request failed: ' . (error_get_last()['message'] ?? 'network error'));
        coach_json(502, ['error' => 'The AI service could not be reached. Please try again shortly.']);
    }
    if ($status < 200 || $status >= 300) {
        error_log('AI coach provider returned HTTP ' . $status);
        coach_json(502, ['error' => 'The AI service could not answer right now. Please try again shortly.']);
    }

    $result = json_decode($response, true);
    $reply = $result['choices'][0]['message']['content'] ?? null;
    if (!is_string($reply) || trim($reply) === '') {
        error_log('AI coach provider returned an invalid response.');
        coach_json(502, ['error' => 'The AI service returned an empty answer. Please try again.']);
    }

    coach_json(200, ['reply' => trim($reply)]);
}
