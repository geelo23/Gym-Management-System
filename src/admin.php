<?php

declare(strict_types=1);

function admin_route(string $method, string $path): void
{
    if ($path === '/admin') {
        admin_dashboard();
        return;
    }
    if ($path === '/admin/users') {
        if ($method === 'GET') {
            admin_users();
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            admin_user_create();
            return;
        }
    }
    if (preg_match('#^/admin/users/(\\d+)/update$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_user_update((int) $matches[1]);
        return;
    }
    if (preg_match('#^/admin/users/(\\d+)/toggle$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_user_toggle((int) $matches[1]);
        return;
    }
    if ($path === '/admin/splits') {
        if ($method === 'GET') {
            admin_splits();
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            admin_split_create();
            return;
        }
    }
    if (preg_match('#^/admin/splits/(\\d+)/update$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_split_update((int) $matches[1]);
        return;
    }
    if (preg_match('#^/admin/splits/(\\d+)/delete$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_split_delete((int) $matches[1]);
        return;
    }
    if (preg_match('#^/admin/schedules/(\\d+)$#', $path, $matches)) {
        if ($method === 'GET') {
            admin_schedule((int) $matches[1]);
            return;
        }
    }
    if (preg_match('#^/admin/schedules/(\\d+)/day$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_schedule_day((int) $matches[1]);
        return;
    }
    if (preg_match('#^/admin/schedules/(\\d+)/day-exercise$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_schedule_exercise((int) $matches[1]);
        return;
    }
    if (preg_match('#^/admin/schedules/(\\d+)/day-exercise/(\\d+)/delete$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_schedule_exercise_delete((int) $matches[1], (int) $matches[2]);
        return;
    }
    if ($path === '/admin/exercises') {
        if ($method === 'GET') {
            admin_exercises();
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            admin_exercise_create();
            return;
        }
    }
    if (preg_match('#^/admin/exercises/(\\d+)/update$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_exercise_update((int) $matches[1]);
        return;
    }
    if (preg_match('#^/admin/exercises/(\\d+)/delete$#', $path, $matches) && $method === 'POST') {
        verify_csrf();
        admin_exercise_delete((int) $matches[1]);
        return;
    }
    if ($path === '/admin/library') {
        if ($method === 'GET') {
            admin_library();
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            admin_library_create();
            return;
        }
    }
    if ($path === '/admin/feedback') {
        if ($method === 'GET') {
            admin_feedback();
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            admin_feedback_update();
            return;
        }
    }
    if ($path === '/admin/reports') {
        admin_reports();
        return;
    }
    if ($path === '/admin/settings') {
        if ($method === 'GET') {
            admin_settings();
            return;
        }
        if ($method === 'POST') {
            verify_csrf();
            admin_settings_update();
            return;
        }
    }
    http_response_code(404);
    render('not_found', ['title' => 'Admin page not found']);
}

function admin_dashboard(): void
{
    $metrics = [
        'users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        'active_users' => (int) db()->query('SELECT COUNT(*) FROM users WHERE active=1')->fetchColumn(),
        'splits' => (int) db()->query('SELECT COUNT(*) FROM workout_splits')->fetchColumn(),
        'exercises' => (int) db()->query('SELECT COUNT(*) FROM exercises')->fetchColumn(),
        'completed' => (int) db()->query('SELECT COUNT(*) FROM workout_progress WHERE completion_status=1')->fetchColumn(),
        'feedback' => (int) db()->query("SELECT COUNT(*) FROM feedback WHERE status='New'")->fetchColumn(),
    ];
    $recent = db()->query('SELECT f.*,u.name FROM feedback f JOIN users u ON u.id=f.user_id ORDER BY f.created_at DESC LIMIT 5')->fetchAll();
    $popular = db()->query('SELECT s.name,COUNT(u.id) AS members FROM workout_splits s LEFT JOIN user_workout_splits u ON u.split_id=s.id GROUP BY s.id ORDER BY members DESC,s.name LIMIT 5')->fetchAll();
    render('admin/dashboard', ['title' => 'Admin dashboard', 'metrics' => $metrics, 'recent' => $recent, 'popular' => $popular], 'admin');
}

function admin_users(): void
{
    $users = db()->query('SELECT u.*, (SELECT s.name FROM user_workout_splits us JOIN workout_splits s ON s.id=us.split_id WHERE us.user_id=u.id ORDER BY us.selected_at DESC LIMIT 1) AS split_name FROM users u ORDER BY u.created_at DESC')->fetchAll();
    render('admin/users', ['title' => 'Manage users', 'users' => $users], 'admin');
}

function admin_user_create(): void
{
    $error = validate_required(['name' => 'Name', 'email' => 'Email', 'password' => 'Password']);
    if ($error) {
        flash('error', $error);
        redirect('/admin/users');
    }
    try {
        db()->prepare('INSERT INTO users(name,email,password,role,experience,goal,active) VALUES(?,?,?,?,?,?,?)')->execute([
            trim((string) $_POST['name']),
            strtolower(trim((string) $_POST['email'])),
            password_hash((string) $_POST['password'], PASSWORD_DEFAULT),
            (string) ($_POST['role'] ?? 'member'),
            strtolower((string) ($_POST['experience'] ?? 'beginner')),
            (string) ($_POST['goal'] ?? 'General fitness'),
            isset($_POST['active']) ? 1 : 0,
        ]);
    } catch (PDOException $exception) {
        if ((int) $exception->getCode() === 23000) {
            flash('error', 'That email address is already in use.');
            redirect('/admin/users');
        }
        throw $exception;
    }
    flash('success', 'User account created.');
    redirect('/admin/users');
}

function admin_user_update(int $id): void
{
    $password = trim((string) ($_POST['password'] ?? ''));
    $params = [trim((string) $_POST['name']), strtolower(trim((string) $_POST['email'])), (string) $_POST['role'], strtolower((string) $_POST['experience']), (string) $_POST['goal'], isset($_POST['active']) ? 1 : 0];
    if ($password !== '') {
        $params[] = password_hash($password, PASSWORD_DEFAULT);
        $params[] = $id;
        db()->prepare('UPDATE users SET name=?,email=?,role=?,experience=?,goal=?,active=?,password=? WHERE id=?')->execute($params);
    } else {
        $params[] = $id;
        db()->prepare('UPDATE users SET name=?,email=?,role=?,experience=?,goal=?,active=? WHERE id=?')->execute($params);
    }
    flash('success', 'User updated.');
    redirect('/admin/users');
}

function admin_user_toggle(int $id): void
{
    if ($id === (int) user()['id']) {
        flash('error', 'You cannot deactivate your own account.');
        redirect('/admin/users');
    }
    db()->prepare('UPDATE users SET active=CASE WHEN active=1 THEN 0 ELSE 1 END WHERE id=?')->execute([$id]);
    flash('success', 'User status changed.');
    redirect('/admin/users');
}

function admin_splits(): void
{
    $splits = db()->query('SELECT s.*, (SELECT COUNT(*) FROM workout_days d WHERE d.split_id=s.id) AS day_count,(SELECT COUNT(*) FROM user_workout_splits u WHERE u.split_id=s.id) AS member_count FROM workout_splits s ORDER BY s.name')->fetchAll();
    render('admin/splits', ['title' => 'Manage workout splits', 'splits' => $splits], 'admin');
}

function admin_split_create(): void
{
    $error = validate_required(['name' => 'Name', 'description' => 'Description']);
    if ($error) {
        flash('error', $error);
        redirect('/admin/splits');
    }
    db()->prepare('INSERT INTO workout_splits(name,description,difficulty,popular,active) VALUES(?,?,?,?,?)')->execute([
        trim((string) $_POST['name']), trim((string) $_POST['description']), (string) $_POST['difficulty'], isset($_POST['popular']) ? 1 : 0, isset($_POST['active']) ? 1 : 0,
    ]);
    $id = (int) db()->lastInsertId();
    $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    $stmt = db()->prepare('INSERT INTO workout_days(split_id,day_name,title,muscle_group,day_type,instructions,sort_order) VALUES(?,?,?,?,?,?,?)');
    foreach ($days as $index => $day) {
        $stmt->execute([$id, $day, 'Rest', 'Recovery', 'Rest', 'Recovery day.', $index + 1]);
    }
    flash('success', 'Workout split created with a seven-day schedule.');
    redirect('/admin/schedules/' . $id);
}

function admin_split_update(int $id): void
{
    db()->prepare('UPDATE workout_splits SET name=?,description=?,difficulty=?,popular=?,active=? WHERE id=?')->execute([
        trim((string) $_POST['name']), trim((string) $_POST['description']), (string) $_POST['difficulty'], isset($_POST['popular']) ? 1 : 0, isset($_POST['active']) ? 1 : 0, $id,
    ]);
    flash('success', 'Workout split updated.');
    redirect('/admin/splits');
}

function admin_split_delete(int $id): void
{
    db()->prepare('DELETE FROM workout_splits WHERE id=?')->execute([$id]);
    flash('success', 'Workout split deleted.');
    redirect('/admin/splits');
}

function admin_schedule(int $splitId): void
{
    $stmt = db()->prepare('SELECT * FROM workout_splits WHERE id=?');
    $stmt->execute([$splitId]);
    $split = $stmt->fetch();
    if (!$split) {
        http_response_code(404);
        render('not_found', ['title' => 'Split not found'], 'admin');
        return;
    }
    $stmt = db()->prepare('SELECT d.*, (SELECT COUNT(*) FROM day_exercises de WHERE de.day_id=d.id) AS exercise_count FROM workout_days d WHERE d.split_id=? ORDER BY d.sort_order');
    $stmt->execute([$splitId]);
    $days = $stmt->fetchAll();
    $activeDayId = (int) ($_GET['day'] ?? ($days[0]['id'] ?? 0));
    $activeDay = null;
    foreach ($days as $day) {
        if ((int) $day['id'] === $activeDayId) {
            $activeDay = $day;
            break;
        }
    }
    $activeDay ??= $days[0] ?? null;
    $exercises = [];
    if ($activeDay) {
        $stmt = db()->prepare('SELECT de.*,e.name,m.name AS muscle_group FROM day_exercises de JOIN exercises e ON e.id=de.exercise_id JOIN muscle_groups m ON m.id=e.muscle_group_id WHERE de.day_id=? ORDER BY de.sort_order');
        $stmt->execute([$activeDay['id']]);
        $exercises = $stmt->fetchAll();
    }
    $available = db()->query('SELECT e.id,e.name,m.name AS muscle_group FROM exercises e JOIN muscle_groups m ON m.id=e.muscle_group_id WHERE e.active=1 ORDER BY e.name')->fetchAll();
    render('admin/schedule', ['title' => 'Manage schedule', 'split' => $split, 'days' => $days, 'activeDay' => $activeDay, 'exercises' => $exercises, 'available' => $available], 'admin');
}

function admin_schedule_day(int $splitId): void
{
    $dayId = (int) ($_POST['day_id'] ?? 0);
    $stmt = db()->prepare('UPDATE workout_days SET title=?,muscle_group=?,day_type=?,instructions=? WHERE id=? AND split_id=?');
    $stmt->execute([trim((string) $_POST['title']), trim((string) $_POST['muscle_group']), (string) $_POST['day_type'], trim((string) $_POST['instructions']), $dayId, $splitId]);
    flash('success', 'Schedule day updated.');
    redirect('/admin/schedules/' . $splitId . '?day=' . $dayId);
}

function admin_schedule_exercise(int $splitId): void
{
    $dayId = (int) ($_POST['day_id'] ?? 0);
    $stmt = db()->prepare('SELECT id FROM workout_days WHERE id=? AND split_id=?');
    $stmt->execute([$dayId, $splitId]);
    if (!$stmt->fetch()) {
        flash('error', 'Invalid schedule day.');
        redirect('/admin/schedules/' . $splitId);
    }
    $order = (int) db()->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM day_exercises WHERE day_id=' . $dayId)->fetchColumn();
    try {
        db()->prepare('INSERT INTO day_exercises(day_id,exercise_id,sets,reps,rest_time,sort_order) VALUES(?,?,?,?,?,?)')->execute([
            $dayId, (int) $_POST['exercise_id'], max(1, (int) $_POST['sets']), trim((string) $_POST['reps']), trim((string) $_POST['rest_time']), $order,
        ]);
    } catch (PDOException $exception) {
        if ((int) $exception->getCode() === 23000) {
            flash('error', 'That exercise is already assigned to this day.');
            redirect('/admin/schedules/' . $splitId . '?day=' . $dayId);
        }
        throw $exception;
    }
    flash('success', 'Exercise added to the schedule.');
    redirect('/admin/schedules/' . $splitId . '?day=' . $dayId);
}

function admin_schedule_exercise_delete(int $splitId, int $dayExerciseId): void
{
    db()->prepare('DELETE FROM day_exercises WHERE id=? AND day_id IN (SELECT id FROM workout_days WHERE split_id=?)')->execute([$dayExerciseId, $splitId]);
    flash('success', 'Exercise removed from the schedule.');
    redirect('/admin/schedules/' . $splitId);
}

function admin_exercises(): void
{
    $exercises = db()->query('SELECT e.*,m.name AS muscle_group,eq.name AS equipment FROM exercises e JOIN muscle_groups m ON m.id=e.muscle_group_id LEFT JOIN equipment eq ON eq.id=e.equipment_id ORDER BY e.name')->fetchAll();
    $groups = db()->query('SELECT * FROM muscle_groups ORDER BY name')->fetchAll();
    $equipment = db()->query('SELECT * FROM equipment ORDER BY name')->fetchAll();
    render('admin/exercises', ['title' => 'Manage exercises', 'exercises' => $exercises, 'groups' => $groups, 'equipment' => $equipment], 'admin');
}

function admin_exercise_create(): void
{
    $error = validate_required(['name' => 'Name', 'description' => 'Description', 'instructions' => 'Instructions']);
    if ($error) {
        flash('error', $error);
        redirect('/admin/exercises');
    }
    try {
        $imageUrl = upload_media('image_file', ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'], 5 * 1024 * 1024);
        $videoUrl = upload_media('video_file', ['video/mp4' => 'mp4', 'video/webm' => 'webm'], 50 * 1024 * 1024);
    } catch (InvalidArgumentException $exception) {
        flash('error', $exception->getMessage());
        redirect('/admin/exercises');
    }
    db()->prepare('INSERT INTO exercises(name,description,instructions,muscle_group_id,equipment_id,image_url,video_url,difficulty,active) VALUES(?,?,?,?,?,?,?,?,?)')->execute([
        trim((string) $_POST['name']), trim((string) $_POST['description']), trim((string) $_POST['instructions']), (int) $_POST['muscle_group_id'], $_POST['equipment_id'] !== '' ? (int) $_POST['equipment_id'] : null, $imageUrl ?: trim((string) ($_POST['image_url'] ?? '')), $videoUrl ?: trim((string) ($_POST['video_url'] ?? '')), (string) $_POST['difficulty'], isset($_POST['active']) ? 1 : 0,
    ]);
    flash('success', 'Exercise created.');
    redirect('/admin/exercises');
}

function admin_exercise_update(int $id): void
{
    try {
        $imageUrl = upload_media('image_file', ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'], 5 * 1024 * 1024);
        $videoUrl = upload_media('video_file', ['video/mp4' => 'mp4', 'video/webm' => 'webm'], 50 * 1024 * 1024);
    } catch (InvalidArgumentException $exception) {
        flash('error', $exception->getMessage());
        redirect('/admin/exercises');
    }
    $stmt = db()->prepare('SELECT image_url,video_url FROM exercises WHERE id=?');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    db()->prepare('UPDATE exercises SET name=?,description=?,instructions=?,muscle_group_id=?,equipment_id=?,image_url=?,video_url=?,difficulty=?,active=? WHERE id=?')->execute([
        trim((string) $_POST['name']), trim((string) $_POST['description']), trim((string) $_POST['instructions']), (int) $_POST['muscle_group_id'], $_POST['equipment_id'] !== '' ? (int) $_POST['equipment_id'] : null, $imageUrl ?: trim((string) ($_POST['image_url'] ?? $existing['image_url'])), $videoUrl ?: trim((string) ($_POST['video_url'] ?? $existing['video_url'])), (string) $_POST['difficulty'], isset($_POST['active']) ? 1 : 0, $id,
    ]);
    flash('success', 'Exercise updated.');
    redirect('/admin/exercises');
}

function upload_media(string $field, array $allowedTypes, int $maxBytes): ?string
{
    if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('The uploaded file could not be read.');
    }
    if ($file['size'] > $maxBytes) {
        throw new InvalidArgumentException('The uploaded file exceeds the allowed size.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowedTypes[$mime])) {
        throw new InvalidArgumentException('The uploaded file type is not supported.');
    }
    $directory = BASE_PATH . '/public/uploads';
    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }
    $name = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $name)) {
        throw new InvalidArgumentException('The uploaded file could not be stored.');
    }
    return '/uploads/' . $name;
}

function admin_exercise_delete(int $id): void
{
    db()->prepare('DELETE FROM exercises WHERE id=?')->execute([$id]);
    flash('success', 'Exercise deleted.');
    redirect('/admin/exercises');
}

function admin_library(): void
{
    $groups = db()->query('SELECT m.*, (SELECT COUNT(*) FROM exercises e WHERE e.muscle_group_id=m.id) AS exercise_count FROM muscle_groups m ORDER BY m.name')->fetchAll();
    $equipment = db()->query('SELECT e.*, (SELECT COUNT(*) FROM exercises x WHERE x.equipment_id=e.id) AS exercise_count FROM equipment e ORDER BY e.name')->fetchAll();
    render('admin/library', ['title' => 'Muscle groups and equipment', 'groups' => $groups, 'equipment' => $equipment], 'admin');
}

function admin_library_create(): void
{
    $type = (string) ($_POST['type'] ?? '');
    $name = trim((string) ($_POST['name'] ?? ''));
    if ($name === '' || !in_array($type, ['group', 'equipment'], true)) {
        flash('error', 'Choose a valid library type and enter a name.');
        redirect('/admin/library');
    }
    try {
        db()->prepare($type === 'group' ? 'INSERT INTO muscle_groups(name) VALUES(?)' : 'INSERT INTO equipment(name) VALUES(?)')->execute([$name]);
    } catch (PDOException $exception) {
        if ((int) $exception->getCode() === 23000) {
            flash('error', 'That item already exists.');
            redirect('/admin/library');
        }
        throw $exception;
    }
    flash('success', 'Library item added.');
    redirect('/admin/library');
}

function admin_feedback(): void
{
    $messages = db()->query('SELECT f.*,u.name,u.email FROM feedback f JOIN users u ON u.id=f.user_id ORDER BY f.created_at DESC')->fetchAll();
    render('admin/feedback', ['title' => 'Feedback', 'messages' => $messages], 'admin');
}

function admin_feedback_update(): void
{
    db()->prepare('UPDATE feedback SET status=? WHERE id=?')->execute([(string) $_POST['status'], (int) $_POST['id']]);
    flash('success', 'Feedback status updated.');
    redirect('/admin/feedback');
}

function admin_reports(): void
{
    $summary = [
        'completed' => (int) db()->query('SELECT COUNT(*) FROM workout_progress WHERE completion_status=1')->fetchColumn(),
        'in_progress' => (int) db()->query('SELECT COUNT(*) FROM workout_progress WHERE completion_status=0')->fetchColumn(),
        'members' => (int) db()->query('SELECT COUNT(*) FROM users WHERE role="member"')->fetchColumn(),
    ];
    $bySplit = db()->query('SELECT s.name,COUNT(wp.id) AS completed FROM workout_splits s LEFT JOIN workout_days d ON d.split_id=s.id LEFT JOIN workout_progress wp ON wp.day_id=d.id AND wp.completion_status=1 GROUP BY s.id ORDER BY completed DESC')->fetchAll();
    $recent = db()->query('SELECT wp.workout_date,u.name,d.title,s.name AS split_name FROM workout_progress wp JOIN users u ON u.id=wp.user_id JOIN workout_days d ON d.id=wp.day_id JOIN workout_splits s ON s.id=d.split_id WHERE wp.completion_status=1 ORDER BY wp.completed_at DESC LIMIT 20')->fetchAll();
    render('admin/reports', ['title' => 'Workout reports', 'summary' => $summary, 'bySplit' => $bySplit, 'recent' => $recent], 'admin');
}

function admin_settings(): void
{
    $settings = [];
    foreach (db()->query('SELECT * FROM settings') as $row) {
        $settings[$row['key']] = $row['value'];
    }
    render('admin/settings', ['title' => 'System settings', 'settings' => $settings], 'admin');
}

function admin_settings_update(): void
{
    $stmt = db()->prepare('INSERT INTO settings(key,value) VALUES(?,?) ON CONFLICT(key) DO UPDATE SET value=excluded.value');
    foreach (['site_name', 'support_email', 'default_difficulty'] as $key) {
        $stmt->execute([$key, trim((string) ($_POST[$key] ?? ''))]);
    }
    flash('success', 'System settings saved.');
    redirect('/admin/settings');
}
