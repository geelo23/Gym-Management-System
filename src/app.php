<?php

declare(strict_types=1);

function route(string $method, string $path): void
{
    $path = rtrim($path, '/') ?: '/';

    if ($method === 'GET' && $path === '/') {
        render('home', ['title' => 'Home'], 'auth');
        return;
    }
    if ($method === 'GET' && $path === '/login') {
        if (user()) redirect('/dashboard');
        render('login', ['title' => 'Sign in'], 'auth');
        return;
    }
    if ($method === 'POST' && $path === '/login') {
        verify_csrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT * FROM users WHERE email=? AND active=1');
        $stmt->execute([$email]);
        $account = $stmt->fetch();
        if (!$account || !password_verify($password, $account['password'])) {
            flash('error', 'The email or password is incorrect.');
            redirect('/login');
        }
        unset($account['password']);
        session_regenerate_id(true);
        $_SESSION['user'] = $account;
        redirect('/dashboard');
    }
    if ($method === 'GET' && $path === '/register') {
        if (user()) redirect('/dashboard');
        render('register', ['title' => 'Create account'], 'auth');
        return;
    }
    if ($method === 'POST' && $path === '/register') {
        verify_csrf();
        $error = validate_required(['name' => 'Name', 'email' => 'Email', 'password' => 'Password']);
        if ($error) {
            flash('error', $error);
            redirect('/register');
        }
        $email = strtolower(trim((string) $_POST['email']));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Enter a valid email address.');
            redirect('/register');
        }
        if (strlen((string) $_POST['password']) < 8) {
            flash('error', 'Password must contain at least 8 characters.');
            redirect('/register');
        }
        try {
            $stmt = db()->prepare('INSERT INTO users(name,email,password,experience,goal) VALUES(?,?,?,?,?)');
            $stmt->execute([
                trim((string) $_POST['name']),
                $email,
                password_hash((string) $_POST['password'], PASSWORD_DEFAULT),
                strtolower((string) ($_POST['experience'] ?? 'beginner')),
                (string) ($_POST['goal'] ?? 'General fitness'),
            ]);
        } catch (PDOException $exception) {
            if ((int) $exception->getCode() === 23000) {
                flash('error', 'An account already exists with that email.');
                redirect('/register');
            }
            throw $exception;
        }
        flash('success', 'Your account has been created. Sign in to begin.');
        redirect('/login');
    }
    if ($method === 'POST' && $path === '/logout') {
        verify_csrf();
        $_SESSION = [];
        session_destroy();
        redirect('/login');
    }
    if ($method === 'GET' && $path === '/coach') {
        require_user();
        render('coach', [
            'title' => 'AI Fitness Coach',
            'configured' => trim((string) getenv('OPENAI_API_KEY')) !== '',
        ]);
        return;
    }
    if ($method === 'POST' && $path === '/api/coach') {
        require_user();
        coach_api();
        return;
    }

    if ($path === '/dashboard') {
        $account = require_user();
        dashboard();
        return;
    }
    if ($path === '/splits') {
        require_user();
        splits_index();
        return;
    }
    if ($method === 'POST' && $path === '/splits/select') {
        $account = require_user();
        verify_csrf();
        $splitId = (int) ($_POST['split_id'] ?? 0);
        $stmt = db()->prepare('SELECT id FROM workout_splits WHERE id=? AND active=1');
        $stmt->execute([$splitId]);
        if (!$stmt->fetch()) {
            flash('error', 'That workout split is unavailable.');
            redirect('/splits');
        }
        db()->prepare('INSERT INTO user_workout_splits(user_id,split_id) VALUES(?,?) ON CONFLICT(user_id,split_id) DO UPDATE SET selected_at=CURRENT_TIMESTAMP')
            ->execute([$account['id'], $splitId]);
        flash('success', 'Your workout split has been updated.');
        redirect('/splits/' . $splitId);
    }
    if (preg_match('#^/splits/(\\d+)$#', $path, $matches)) {
        require_user();
        split_detail((int) $matches[1]);
        return;
    }
    if (preg_match('#^/exercise/(\\d+)$#', $path, $matches)) {
        require_user();
        exercise_detail((int) $matches[1]);
        return;
    }
    if ($method === 'GET' && $path === '/tracker') {
        require_user();
        tracker();
        return;
    }
    if ($method === 'POST' && $path === '/tracker') {
        $account = require_user();
        verify_csrf();
        save_tracking($account);
        return;
    }
    if ($path === '/history') {
        require_user();
        history();
        return;
    }
    if ($path === '/profile') {
        $account = require_user();
        if ($method === 'GET') {
            $stmt = db()->prepare('SELECT * FROM users WHERE id=?');
            $stmt->execute([$account['id']]);
            render('profile', ['title' => 'Profile', 'account' => $stmt->fetch()]);
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            update_profile($account);
            return;
        }
    }
    if ($path === '/feedback') {
        $account = require_user();
        if ($method === 'GET') {
            $stmt = db()->prepare('SELECT * FROM feedback WHERE user_id=? ORDER BY created_at DESC');
            $stmt->execute([$account['id']]);
            render('feedback', ['title' => 'Feedback', 'messages' => $stmt->fetchAll()]);
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            $message = trim((string) ($_POST['message'] ?? ''));
            if ($message === '') {
                flash('error', 'Enter a feedback message.');
                redirect('/feedback');
            }
            db()->prepare('INSERT INTO feedback(user_id,message) VALUES(?,?)')->execute([$account['id'], $message]);
            flash('success', 'Thank you. Your feedback has been submitted.');
            redirect('/feedback');
        }
    }

    if (str_starts_with($path, '/admin')) {
        require_admin();
        admin_route($method, $path);
        return;
    }

    http_response_code(404);
    render('not_found', ['title' => 'Page not found']);
}

function selected_split(int $userId): ?array
{
    $stmt = db()->prepare('SELECT s.* FROM user_workout_splits u JOIN workout_splits s ON s.id=u.split_id WHERE u.user_id=? ORDER BY u.selected_at DESC LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: null;
}

function dashboard(): void
{
    $account = user();
    $selected = selected_split((int) $account['id']);
    $week = [];
    $today = [];
    $todayExercises = [];
    if ($selected) {
        $stmt = db()->prepare('SELECT * FROM workout_days WHERE split_id=? ORDER BY sort_order');
        $stmt->execute([$selected['id']]);
        $week = $stmt->fetchAll();
        $todayName = today_day();
        foreach ($week as $day) {
            if ($day['day_name'] === $todayName) {
                $today = $day;
                break;
            }
        }
        if (!$today && $week) {
            $today = $week[0];
        }
        if ($today) {
            $stmt = db()->prepare('SELECT de.*,e.name FROM day_exercises de JOIN exercises e ON e.id=de.exercise_id WHERE de.day_id=? ORDER BY de.sort_order');
            $stmt->execute([$today['id']]);
            $todayExercises = $stmt->fetchAll();
        }
    }

    $monday = date('Y-m-d', strtotime('monday this week'));
    $sunday = date('Y-m-d', strtotime('sunday this week'));
    $stmt = db()->prepare('SELECT COUNT(*) FROM workout_progress WHERE user_id=? AND completion_status=1 AND workout_date BETWEEN ? AND ?');
    $stmt->execute([$account['id'], $monday, $sunday]);
    $weekCompleted = (int) $stmt->fetchColumn();
    $stmt = db()->prepare('SELECT COUNT(*) FROM workout_progress WHERE user_id=? AND completion_status=1');
    $stmt->execute([$account['id']]);
    $totalCompleted = (int) $stmt->fetchColumn();

    render('dashboard', [
        'title' => 'Dashboard',
        'selected' => $selected,
        'week' => $week,
        'today' => $today,
        'todayExercises' => $todayExercises,
        'weekCompleted' => $weekCompleted,
        'totalCompleted' => $totalCompleted,
    ]);
}

function splits_index(): void
{
    $account = user();
    $selected = selected_split((int) $account['id']);
    $splits = db()->query('SELECT s.*, (SELECT COUNT(*) FROM workout_days d WHERE d.split_id=s.id AND d.day_type="Workout") AS workout_days FROM workout_splits s WHERE s.active=1 ORDER BY s.popular DESC,s.name')->fetchAll();
    render('splits', ['title' => 'Workout splits', 'splits' => $splits, 'selectedId' => (int) ($selected['id'] ?? 0)]);
}

function split_detail(int $splitId): void
{
    $stmt = db()->prepare('SELECT * FROM workout_splits WHERE id=? AND active=1');
    $stmt->execute([$splitId]);
    $split = $stmt->fetch();
    if (!$split) {
        http_response_code(404);
        render('not_found', ['title' => 'Split not found']);
        return;
    }
    $stmt = db()->prepare('SELECT * FROM workout_days WHERE split_id=? ORDER BY sort_order');
    $stmt->execute([$splitId]);
    $days = $stmt->fetchAll();
    $dayId = (int) ($_GET['day'] ?? 0);
    $activeDay = null;
    foreach ($days as $day) {
        if ((int) $day['id'] === $dayId) {
            $activeDay = $day;
            break;
        }
    }
    $activeDay ??= $days[0] ?? null;
    $exercises = [];
    if ($activeDay) {
        $stmt = db()->prepare('SELECT de.*,e.name,e.description,m.name AS muscle_group,eq.name AS equipment FROM day_exercises de JOIN exercises e ON e.id=de.exercise_id JOIN muscle_groups m ON m.id=e.muscle_group_id LEFT JOIN equipment eq ON eq.id=e.equipment_id WHERE de.day_id=? ORDER BY de.sort_order');
        $stmt->execute([$activeDay['id']]);
        $exercises = $stmt->fetchAll();
    }
    $selected = selected_split((int) user()['id']);
    render('split_detail', [
        'title' => $split['name'],
        'split' => $split,
        'days' => $days,
        'activeDay' => $activeDay,
        'exercises' => $exercises,
        'selectedId' => (int) ($selected['id'] ?? 0),
    ]);
}

function exercise_detail(int $exerciseId): void
{
    $stmt = db()->prepare('SELECT e.*,m.name AS muscle_group,eq.name AS equipment FROM exercises e JOIN muscle_groups m ON m.id=e.muscle_group_id LEFT JOIN equipment eq ON eq.id=e.equipment_id WHERE e.id=? AND e.active=1');
    $stmt->execute([$exerciseId]);
    $exercise = $stmt->fetch();
    if (!$exercise) {
        http_response_code(404);
        render('not_found', ['title' => 'Exercise not found']);
        return;
    }
    render('exercise', ['title' => $exercise['name'], 'exercise' => $exercise]);
}

function tracker(): void
{
    $account = user();
    $selected = selected_split((int) $account['id']);
    if (!$selected) {
        flash('error', 'Select a workout split before opening your tracker.');
        redirect('/splits');
    }
    $stmt = db()->prepare('SELECT * FROM workout_days WHERE split_id=? ORDER BY sort_order');
    $stmt->execute([$selected['id']]);
    $allDays = $stmt->fetchAll();
    $dayId = (int) ($_GET['day'] ?? 0);
    $day = null;
    foreach ($allDays as $item) {
        if ((int) $item['id'] === $dayId) {
            $day = $item;
            break;
        }
    }
    if (!$day) {
        $dayName = today_day();
        foreach ($allDays as $item) {
            if ($item['day_name'] === $dayName) {
                $day = $item;
                break;
            }
        }
        $day ??= $allDays[0];
    }
    $date = (string) ($_GET['date'] ?? date('Y-m-d'));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4))) {
        $date = date('Y-m-d');
    }
    $stmt = db()->prepare('SELECT de.id AS day_exercise_id,de.sets,de.reps,e.name,m.name AS muscle_group,ep.sets_completed,ep.reps_completed,ep.weight_used,ep.completed FROM day_exercises de JOIN exercises e ON e.id=de.exercise_id JOIN muscle_groups m ON m.id=e.muscle_group_id LEFT JOIN exercise_progress ep ON ep.day_exercise_id=de.id AND ep.user_id=? AND ep.workout_date=? WHERE de.day_id=? ORDER BY de.sort_order');
    $stmt->execute([$account['id'], $date, $day['id']]);
    render('tracker', [
        'title' => 'Workout tracker',
        'day' => $day,
        'allDays' => $allDays,
        'date' => $date,
        'exercises' => $stmt->fetchAll(),
    ]);
}

function save_tracking(array $account): void
{
    $dayId = (int) ($_POST['day_id'] ?? 0);
    $date = (string) ($_POST['date'] ?? '');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        flash('error', 'Choose a valid workout date.');
        redirect('/tracker');
    }
    $selected = selected_split((int) $account['id']);
    $stmt = db()->prepare('SELECT id FROM workout_days WHERE id=? AND split_id=?');
    $stmt->execute([$dayId, $selected['id'] ?? 0]);
    if (!$stmt->fetch()) {
        flash('error', 'That workout is not part of your selected split.');
        redirect('/tracker');
    }
    $stmt = db()->prepare('SELECT id FROM day_exercises WHERE day_id=?');
    $stmt->execute([$dayId]);
    $exerciseIds = array_column($stmt->fetchAll(), 'id');
    $completed = $_POST['completed'] ?? [];
    $sets = $_POST['sets'] ?? [];
    $reps = $_POST['reps'] ?? [];
    $weight = $_POST['weight'] ?? [];

    db()->beginTransaction();
    try {
        $upsert = db()->prepare('INSERT INTO exercise_progress(user_id,day_exercise_id,sets_completed,reps_completed,weight_used,completed,workout_date) VALUES(?,?,?,?,?,?,?) ON CONFLICT(user_id,day_exercise_id,workout_date) DO UPDATE SET sets_completed=excluded.sets_completed,reps_completed=excluded.reps_completed,weight_used=excluded.weight_used,completed=excluded.completed');
        foreach ($exerciseIds as $exerciseId) {
            $upsert->execute([
                $account['id'],
                $exerciseId,
                max(0, (int) ($sets[$exerciseId] ?? 0)),
                trim((string) ($reps[$exerciseId] ?? '')),
                trim((string) ($weight[$exerciseId] ?? '')),
                isset($completed[$exerciseId]) ? 1 : 0,
                $date,
            ]);
        }
        $done = count($exerciseIds) > 0 && count(array_filter($exerciseIds, fn (int $id): bool => isset($completed[$id]))) === count($exerciseIds);
        db()->prepare('INSERT INTO workout_progress(user_id,day_id,completion_status,completed_at,workout_date) VALUES(?,?,?,?,?) ON CONFLICT(user_id,day_id,workout_date) DO UPDATE SET completion_status=excluded.completion_status,completed_at=excluded.completed_at')
            ->execute([$account['id'], $dayId, $done ? 1 : 0, $done ? date('Y-m-d H:i:s') : null, $date]);
        db()->commit();
    } catch (Throwable $exception) {
        db()->rollBack();
        throw $exception;
    }
    flash('success', 'Workout progress saved.');
    redirect('/tracker?day=' . $dayId . '&date=' . urlencode($date));
}

function history(): void
{
    $account = user();
    $stmt = db()->prepare('SELECT wp.workout_date,d.title,d.muscle_group,s.name AS split_name FROM workout_progress wp JOIN workout_days d ON d.id=wp.day_id JOIN workout_splits s ON s.id=d.split_id WHERE wp.user_id=? AND wp.completion_status=1 ORDER BY wp.workout_date DESC');
    $stmt->execute([$account['id']]);
    $history = $stmt->fetchAll();
    $total = count($history);
    $monthTotal = count(array_filter($history, fn (array $row): bool => substr($row['workout_date'], 0, 7) === date('Y-m')));
    $dates = array_values(array_unique(array_column($history, 'workout_date')));
    $streak = 0;
    $cursor = strtotime(date('Y-m-d'));
    foreach ($dates as $date) {
        if (date('Y-m-d', $cursor) !== $date) {
            break;
        }
        $streak++;
        $cursor = strtotime('-1 day', $cursor);
    }
    render('history', ['title' => 'Workout history', 'history' => $history, 'total' => $total, 'monthTotal' => $monthTotal, 'streak' => $streak]);
}

function update_profile(array $account): void
{
    $error = validate_required(['name' => 'Name', 'email' => 'Email']);
    if ($error) {
        flash('error', $error);
        redirect('/profile');
    }
    $email = strtolower(trim((string) $_POST['email']));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Enter a valid email address.');
        redirect('/profile');
    }
    $password = trim((string) ($_POST['password'] ?? ''));
    if ($password !== '' && strlen($password) < 8) {
        flash('error', 'Password must contain at least 8 characters.');
        redirect('/profile');
    }
    try {
        if ($password !== '') {
            db()->prepare('UPDATE users SET name=?,email=?,experience=?,goal=?,password=? WHERE id=?')->execute([
                trim((string) $_POST['name']), $email, strtolower((string) $_POST['experience']), (string) $_POST['goal'], password_hash($password, PASSWORD_DEFAULT), $account['id'],
            ]);
        } else {
            db()->prepare('UPDATE users SET name=?,email=?,experience=?,goal=? WHERE id=?')->execute([
                trim((string) $_POST['name']), $email, strtolower((string) $_POST['experience']), (string) $_POST['goal'], $account['id'],
            ]);
        }
    } catch (PDOException $exception) {
        if ((int) $exception->getCode() === 23000) {
            flash('error', 'That email address is already in use.');
            redirect('/profile');
        }
        throw $exception;
    }
    $stmt = db()->prepare('SELECT * FROM users WHERE id=?');
    $stmt->execute([$account['id']]);
    $_SESSION['user'] = $stmt->fetch();
    unset($_SESSION['user']['password']);
    flash('success', 'Profile updated.');
    redirect('/profile');
}
