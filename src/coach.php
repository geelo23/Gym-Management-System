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

    coach_json(200, ['reply' => coach_local_reply(end($messages)['content'])]);
}

function coach_local_reply(string $question): string
{
    $question = strtolower($question);

    if (preg_match('/protein|high.protein|protein.rich|most protein/', $question)) {
        return "Some protein-rich choices (approximate values): chicken breast 31 g per 100 g; canned tuna 25 g per 100 g; Greek yogurt about 10 g per 100 g; cooked lentils about 9 g per 100 g; and an egg about 6 g each. Values vary by brand and preparation. For a simple snack, try Greek yogurt, eggs, edamame, or cottage cheese.";
    }

    if (preg_match('/best workout|workout plan|workout split|start working out|beginner workout|build muscle|strength training/', $question)) {
        return "The best plan is one you can recover from and follow consistently. For most beginners, GymFit's 3-day Full Body split is a good starting point: train on non-consecutive days, use controlled form, and gradually add reps or a little weight as exercises become comfortable. If you already train regularly, Upper/Lower or Push/Pull/Legs may fit better. Choose based on your experience, schedule, and recovery.";
    }

    if (preg_match('/lose weight|fat loss|weight loss|calorie deficit/', $question)) {
        return "A sustainable approach usually combines regular strength training, daily movement, filling meals with protein and vegetables, and a modest calorie deficit. Avoid crash diets or trying to lose weight as quickly as possible. If you have a medical condition or a difficult relationship with food, talk with a qualified health professional.";
    }

    if (preg_match('/recover|recovery|sore|rest day|how much rest/', $question)) {
        return "Recovery supports progress. Leave time between hard sessions for the same muscles, sleep consistently, eat enough, and consider easy walking or gentle mobility on rest days. Mild muscle soreness can happen; sharp, worsening, or persistent pain is a reason to stop the movement and seek professional advice.";
    }

    if (preg_match('/meal|snack|nutrition|eat after|post.workout|healthy food/', $question)) {
        return "A balanced meal can include a protein source (such as eggs, fish, tofu, beans, or chicken), vegetables or fruit, and a satisfying carbohydrate such as rice, oats, potatoes, or whole-grain bread. After training, a normal balanced meal is usually fine; total daily nutrition matters more than a narrow timing window.";
    }

    if (preg_match('/exercise|form|technique|how to do|sets and reps/', $question)) {
        return "Start with a comfortable range of motion and a load you can control. Move steadily, avoid sharp pain, and stop if your form breaks down. Tell me the specific exercise and what you want to improve (setup, movement, or sets and reps) for more focused general guidance.";
    }

    return "I’m the free, built-in GymFit FAQ coach, so I can answer common questions about workout splits, beginner training, protein-rich foods, balanced meals, and recovery. I don’t use an external AI service, and I may not understand questions outside those topics. Try asking, “What workout is good for a beginner?” or “Which foods have the most protein?”";
}
