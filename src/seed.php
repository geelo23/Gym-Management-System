<?php

declare(strict_types=1);

$pdo = db();
$pdo->beginTransaction();

$pdo->prepare('INSERT INTO users(name,email,password,role,experience,goal) VALUES(?,?,?,?,?,?)')->execute([
    'GymFit Admin',
    'admin@gymfit.test',
    password_hash('admin123', PASSWORD_DEFAULT),
    'admin',
    'advanced',
    'Manage GymFit',
]);
$pdo->prepare('INSERT INTO users(name,email,password,role,experience,goal) VALUES(?,?,?,?,?,?)')->execute([
    'Alex Member',
    'member@gymfit.test',
    password_hash('member123', PASSWORD_DEFAULT),
    'member',
    'intermediate',
    'Build strength',
]);

$groups = ['Chest', 'Back', 'Shoulders', 'Biceps', 'Triceps', 'Quads', 'Hamstrings', 'Glutes', 'Core', 'Full Body'];
$groupStmt = $pdo->prepare('INSERT INTO muscle_groups(name) VALUES(?)');
foreach ($groups as $group) {
    $groupStmt->execute([$group]);
}

$equipment = ['Barbell', 'Dumbbells', 'Cable Machine', 'Bodyweight', 'Bench', 'Leg Press', 'Pull-up Bar'];
$equipmentStmt = $pdo->prepare('INSERT INTO equipment(name) VALUES(?)');
foreach ($equipment as $item) {
    $equipmentStmt->execute([$item]);
}

$exerciseRows = [
    ['Bench Press', 'A foundational horizontal pressing movement.', 'Lower the bar with control, pause on the chest, and press upward.', 'Chest', 'Barbell', 'Intermediate'],
    ['Incline Dumbbell Press', 'Upper-chest press performed on an incline bench.', 'Keep shoulders down and press dumbbells above the upper chest.', 'Chest', 'Dumbbells', 'Beginner'],
    ['Shoulder Press', 'A compound overhead pressing exercise.', 'Brace your core and press directly overhead without leaning back.', 'Shoulders', 'Dumbbells', 'Beginner'],
    ['Lateral Raise', 'Isolation exercise for the side deltoids.', 'Raise dumbbells to shoulder height with a slight bend in the elbows.', 'Shoulders', 'Dumbbells', 'Beginner'],
    ['Triceps Pushdown', 'Cable isolation for the triceps.', 'Keep elbows pinned to your sides and extend the arms fully.', 'Triceps', 'Cable Machine', 'Beginner'],
    ['Lat Pulldown', 'A vertical pulling movement for the upper back.', 'Pull the bar toward the upper chest while keeping your torso still.', 'Back', 'Cable Machine', 'Beginner'],
    ['Seated Cable Row', 'Horizontal pull for the mid-back.', 'Pull the handle toward your torso and squeeze the shoulder blades.', 'Back', 'Cable Machine', 'Beginner'],
    ['Barbell Curl', 'Classic biceps curl.', 'Keep the upper arms stationary and curl the bar without swinging.', 'Biceps', 'Barbell', 'Beginner'],
    ['Back Squat', 'A fundamental lower-body compound lift.', 'Brace, descend below parallel when comfortable, and drive through the floor.', 'Quads', 'Barbell', 'Intermediate'],
    ['Romanian Deadlift', 'Hip-hinge movement for hamstrings and glutes.', 'Push the hips back and keep the bar close to the legs.', 'Hamstrings', 'Barbell', 'Intermediate'],
    ['Leg Press', 'Supported compound leg exercise.', 'Lower the platform under control and press through the whole foot.', 'Quads', 'Leg Press', 'Beginner'],
    ['Walking Lunge', 'Unilateral leg movement.', 'Step forward and lower until both knees are bent, then drive forward.', 'Glutes', 'Dumbbells', 'Beginner'],
    ['Plank', 'Core stability exercise.', 'Keep a straight line from shoulders to heels and breathe steadily.', 'Core', 'Bodyweight', 'Beginner'],
];

$exerciseStmt = $pdo->prepare('INSERT INTO exercises(name,description,instructions,equipment_id,difficulty,muscle_group_id) SELECT ?,?,?,e.id,?,m.id FROM muscle_groups m JOIN equipment e ON e.name=? WHERE m.name=?');
foreach ($exerciseRows as $row) {
    $exerciseStmt->execute([$row[0], $row[1], $row[2], $row[5], $row[4], $row[3]]);
}

$splits = [
    ['Push/Pull/Legs', 'A balanced six-day split with a seventh day for recovery.', 'Intermediate', 1],
    ['Upper/Lower', 'A flexible four-day strength and muscle-building schedule.', 'Beginner', 1],
    ['Bro Split', 'A classic one-muscle-group-per-day routine.', 'Intermediate', 0],
    ['Full Body', 'Three full-body sessions with recovery between them.', 'Beginner', 1],
    ['Arnold Split', 'A high-volume six-day bodybuilding schedule.', 'Advanced', 0],
];
$splitStmt = $pdo->prepare('INSERT INTO workout_splits(name,description,difficulty,popular) VALUES(?,?,?,?)');
foreach ($splits as $split) {
    $splitStmt->execute($split);
}

$days = [
    1 => [
        ['Mon', 'Push Day', 'Chest, Shoulders, Triceps', 'Workout', 'Focus on controlled repetitions and strong presses.', [['Bench Press', 3, '8-10', '90 sec'], ['Incline Dumbbell Press', 3, '10-12', '75 sec'], ['Shoulder Press', 3, '8-10', '75 sec'], ['Lateral Raise', 2, '12-15', '60 sec'], ['Triceps Pushdown', 2, '10-12', '60 sec']]],
        ['Tue', 'Pull Day', 'Back, Biceps', 'Workout', 'Lead with the elbows and squeeze at the top of each pull.', [['Lat Pulldown', 3, '10-12', '75 sec'], ['Seated Cable Row', 3, '10-12', '75 sec'], ['Barbell Curl', 3, '10-12', '60 sec']]],
        ['Wed', 'Leg Day', 'Quads, Hamstrings, Glutes', 'Workout', 'Warm up thoroughly before your first heavy set.', [['Back Squat', 4, '6-8', '120 sec'], ['Romanian Deadlift', 3, '8-10', '90 sec'], ['Leg Press', 3, '10-12', '90 sec'], ['Walking Lunge', 3, '10 each leg', '60 sec']]],
        ['Thu', 'Recovery', 'Mobility and light movement', 'Recovery', 'Walk, stretch, and prioritize sleep.', []],
        ['Fri', 'Upper Body', 'Chest, Back, Shoulders, Arms', 'Workout', 'Use moderate loads and keep each set technically clean.', [['Bench Press', 3, '8-10', '90 sec'], ['Lat Pulldown', 3, '10-12', '75 sec'], ['Shoulder Press', 3, '8-10', '75 sec'], ['Barbell Curl', 2, '10-12', '60 sec']]],
        ['Sat', 'Lower Body', 'Quads, Hamstrings, Glutes', 'Workout', 'Finish with an easy conditioning session if desired.', [['Back Squat', 3, '8-10', '120 sec'], ['Romanian Deadlift', 3, '8-10', '90 sec'], ['Leg Press', 3, '10-12', '75 sec']]],
        ['Sun', 'Rest', 'Full recovery', 'Rest', 'Rest and prepare for the week ahead.', []],
    ],
    2 => [
        ['Mon', 'Upper A', 'Chest, Back, Shoulders, Arms', 'Workout', 'Train with controlled tempo.', [['Bench Press', 3, '8-10', '90 sec'], ['Lat Pulldown', 3, '10-12', '75 sec'], ['Shoulder Press', 3, '8-10', '75 sec']]],
        ['Tue', 'Lower A', 'Quads, Hamstrings, Glutes', 'Workout', 'Prioritize depth and bracing.', [['Back Squat', 4, '6-8', '120 sec'], ['Romanian Deadlift', 3, '8-10', '90 sec']]],
        ['Wed', 'Recovery', 'Mobility', 'Recovery', 'Gentle movement only.', []],
        ['Thu', 'Upper B', 'Chest, Back, Shoulders, Arms', 'Workout', 'Use a moderate effort.', [['Incline Dumbbell Press', 3, '10-12', '75 sec'], ['Seated Cable Row', 3, '10-12', '75 sec'], ['Lateral Raise', 3, '12-15', '60 sec']]],
        ['Fri', 'Lower B', 'Quads, Hamstrings, Glutes', 'Workout', 'Keep repetitions consistent.', [['Leg Press', 3, '10-12', '90 sec'], ['Romanian Deadlift', 3, '8-10', '90 sec'], ['Walking Lunge', 3, '10 each leg', '60 sec']]],
        ['Sat', 'Light Activity', 'Walking or mobility', 'Recovery', 'Keep the activity easy.', []],
        ['Sun', 'Rest', 'Full recovery', 'Rest', 'Rest and recover.', []],
    ],
    3 => [
        ['Mon', 'Chest', 'Chest', 'Workout', 'Train the chest from multiple angles.', [['Bench Press', 4, '8-10', '90 sec'], ['Incline Dumbbell Press', 3, '10-12', '75 sec']]],
        ['Tue', 'Back', 'Back', 'Workout', 'Focus on the back contraction.', [['Lat Pulldown', 4, '10-12', '75 sec'], ['Seated Cable Row', 3, '10-12', '75 sec']]],
        ['Wed', 'Shoulders', 'Shoulders', 'Workout', 'Do not sacrifice shoulder health for load.', [['Shoulder Press', 4, '8-10', '75 sec'], ['Lateral Raise', 3, '12-15', '60 sec']]],
        ['Thu', 'Arms', 'Biceps, Triceps', 'Workout', 'Use controlled repetitions.', [['Barbell Curl', 3, '10-12', '60 sec'], ['Triceps Pushdown', 3, '10-12', '60 sec']]],
        ['Fri', 'Legs', 'Quads, Hamstrings, Glutes', 'Workout', 'Complete a thorough warm-up.', [['Back Squat', 4, '6-8', '120 sec'], ['Romanian Deadlift', 3, '8-10', '90 sec']]],
        ['Sat', 'Light Activity', 'Optional cardio', 'Recovery', 'Optional easy activity.', []],
        ['Sun', 'Rest', 'Full recovery', 'Rest', 'Rest and recover.', []],
    ],
    4 => [
        ['Mon', 'Full Body A', 'Full Body', 'Workout', 'Start the week with a balanced full-body session.', [['Bench Press', 3, '8-10', '90 sec'], ['Lat Pulldown', 3, '10-12', '75 sec'], ['Back Squat', 3, '8-10', '120 sec']]],
        ['Tue', 'Recovery', 'Mobility', 'Recovery', 'Move lightly and recover.', []],
        ['Wed', 'Full Body B', 'Full Body', 'Workout', 'Maintain clean form throughout.', [['Incline Dumbbell Press', 3, '10-12', '75 sec'], ['Seated Cable Row', 3, '10-12', '75 sec'], ['Leg Press', 3, '10-12', '90 sec']]],
        ['Thu', 'Rest', 'Full recovery', 'Rest', 'Rest and recover.', []],
        ['Fri', 'Full Body C', 'Full Body', 'Workout', 'Finish the week with a complete session.', [['Shoulder Press', 3, '8-10', '75 sec'], ['Romanian Deadlift', 3, '8-10', '90 sec'], ['Walking Lunge', 3, '10 each leg', '60 sec']]],
        ['Sat', 'Light Activity', 'Walking or mobility', 'Recovery', 'Keep activity easy.', []],
        ['Sun', 'Rest', 'Full recovery', 'Rest', 'Rest and recover.', []],
    ],
    5 => [
        ['Mon', 'Chest and Back', 'Chest, Back', 'Workout', 'Alternate pressing and pulling movements.', [['Bench Press', 4, '8-10', '90 sec'], ['Lat Pulldown', 4, '10-12', '75 sec']]],
        ['Tue', 'Shoulders and Arms', 'Shoulders, Biceps, Triceps', 'Workout', 'Keep the volume controlled.', [['Shoulder Press', 4, '8-10', '75 sec'], ['Barbell Curl', 3, '10-12', '60 sec'], ['Triceps Pushdown', 3, '10-12', '60 sec']]],
        ['Wed', 'Legs', 'Quads, Hamstrings, Glutes', 'Workout', 'Use a complete warm-up.', [['Back Squat', 4, '6-8', '120 sec'], ['Romanian Deadlift', 4, '8-10', '90 sec']]],
        ['Thu', 'Chest and Back', 'Chest, Back', 'Workout', 'Use moderate loads.', [['Incline Dumbbell Press', 4, '10-12', '75 sec'], ['Seated Cable Row', 4, '10-12', '75 sec']]],
        ['Fri', 'Shoulders and Arms', 'Shoulders, Biceps, Triceps', 'Workout', 'Finish each set with good form.', [['Lateral Raise', 4, '12-15', '60 sec'], ['Barbell Curl', 3, '10-12', '60 sec'], ['Triceps Pushdown', 3, '10-12', '60 sec']]],
        ['Sat', 'Legs or Recovery', 'Quads, Hamstrings, Glutes', 'Recovery', 'Choose recovery if fatigued.', [['Leg Press', 3, '10-12', '90 sec'], ['Walking Lunge', 3, '10 each leg', '60 sec']]],
        ['Sun', 'Rest', 'Full recovery', 'Rest', 'Rest and recover.', []],
    ],
];

$dayStmt = $pdo->prepare('INSERT INTO workout_days(split_id,day_name,title,muscle_group,day_type,instructions,sort_order) VALUES(?,?,?,?,?,?,?)');
$dayExerciseStmt = $pdo->prepare('INSERT INTO day_exercises(day_id,exercise_id,sets,reps,rest_time,sort_order) SELECT ?,id,?,?,?,? FROM exercises WHERE name=?');
$order = ['Mon' => 1, 'Tue' => 2, 'Wed' => 3, 'Thu' => 4, 'Fri' => 5, 'Sat' => 6, 'Sun' => 7];
foreach ($days as $splitId => $splitDays) {
    foreach ($splitDays as $day) {
        $dayStmt->execute([$splitId, $day[0], $day[1], $day[2], $day[3], $day[4], $order[$day[0]]]);
        $dayId = (int) $pdo->lastInsertId();
        foreach ($day[5] as $index => $exercise) {
            $dayExerciseStmt->execute([$dayId, $exercise[1], $exercise[2], $exercise[3], $index + 1, $exercise[0]]);
        }
    }
}

$pdo->prepare('INSERT INTO user_workout_splits(user_id,split_id) VALUES(?,?)')->execute([2, 1]);
$pdo->prepare('INSERT INTO settings(key,value) VALUES(?,?)')->execute(['site_name', 'GymFit']);
$pdo->commit();
