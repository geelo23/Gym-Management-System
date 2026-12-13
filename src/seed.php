<?php

declare(strict_types=1);

$pdo = db();
$pdo->beginTransaction();

$userStmt = $pdo->prepare('INSERT OR IGNORE INTO users(name,email,password,role,experience,goal) VALUES(?,?,?,?,?,?)');
$userStmt->execute(['GymFit Admin', 'admin@gymfit.test', password_hash('admin123', PASSWORD_DEFAULT), 'admin', 'advanced', 'Manage GymFit']);
$userStmt->execute(['Alex Member', 'member@gymfit.test', password_hash('member123', PASSWORD_DEFAULT), 'member', 'intermediate', 'Build strength']);

$groups = ['Chest', 'Back', 'Shoulders', 'Biceps', 'Triceps', 'Quads', 'Hamstrings', 'Glutes', 'Calves', 'Core', 'Full Body'];
$groupStmt = $pdo->prepare('INSERT OR IGNORE INTO muscle_groups(name) VALUES(?)');
foreach ($groups as $group) {
    $groupStmt->execute([$group]);
}

$equipment = ['Barbell', 'Dumbbells', 'Cable Machine', 'Bodyweight', 'Bench', 'Leg Press', 'Pull-up Bar', 'Machine', 'EZ-Bar', 'Resistance Band'];
$equipmentStmt = $pdo->prepare('INSERT OR IGNORE INTO equipment(name) VALUES(?)');
foreach ($equipment as $item) {
    $equipmentStmt->execute([$item]);
}

$pdo->exec('DELETE FROM workout_progress');
$pdo->exec('DELETE FROM exercise_progress');
$pdo->exec('DELETE FROM user_workout_splits');
$pdo->exec('DELETE FROM day_exercises');
$pdo->exec('DELETE FROM workout_days');
$pdo->exec('DELETE FROM workout_splits');
$pdo->exec('DELETE FROM exercises');

$exerciseRows = [
    ['Goblet Squat', 'Quads', 'Dumbbells', 'A squat variation performed while holding a dumbbell close to the chest.', 'Keep the torso upright and drive through the whole foot.'],
    ['Chest Press Machine', 'Chest', 'Machine', 'A supported pressing exercise for the chest.', 'Keep shoulders down and press the handles smoothly.'],
    ['Lat Pulldown', 'Back', 'Cable Machine', 'A vertical pulling exercise for the upper back.', 'Pull the bar toward the upper chest and control the return.'],
    ['Dumbbell Shoulder Press', 'Shoulders', 'Dumbbells', 'An overhead press for the shoulders.', 'Brace the core and press the dumbbells overhead.'],
    ['Dumbbell Bicep Curl', 'Biceps', 'Dumbbells', 'A basic biceps curl.', 'Keep the upper arms still and curl with control.'],
    ['Triceps Pushdown', 'Triceps', 'Cable Machine', 'A cable isolation exercise for the triceps.', 'Keep elbows pinned and fully extend the arms.'],
    ['Plank', 'Core', 'Bodyweight', 'A core stability exercise.', 'Keep a straight line from shoulders to heels.'],
    ['Leg Press', 'Quads', 'Leg Press', 'A supported compound leg exercise.', 'Lower under control and press through the whole foot.'],
    ['Incline Dumbbell Press', 'Chest', 'Dumbbells', 'An incline pressing exercise for the upper chest.', 'Press the dumbbells above the upper chest with control.'],
    ['Seated Cable Row', 'Back', 'Cable Machine', 'A horizontal pulling exercise for the mid-back.', 'Pull toward the torso and squeeze the shoulder blades.'],
    ['Dumbbell Lateral Raise', 'Shoulders', 'Dumbbells', 'An isolation exercise for the side deltoids.', 'Raise the dumbbells to shoulder height with control.'],
    ['Dumbbell Hammer Curl', 'Biceps', 'Dumbbells', 'A neutral-grip biceps curl.', 'Keep the elbows close and curl without swinging.'],
    ['Triceps Extension', 'Triceps', 'Dumbbells', 'An overhead triceps isolation exercise.', 'Keep the elbows steady and extend the arms.'],
    ['Dead Bug', 'Core', 'Bodyweight', 'A core stability drill.', 'Extend opposite limbs while keeping the lower back stable.'],
    ['Bodyweight Squat', 'Quads', 'Bodyweight', 'A bodyweight squat for lower-body strength.', 'Sit back, keep the chest tall, and stand fully.'],
    ['Machine Chest Press', 'Chest', 'Machine', 'A supported chest press.', 'Press smoothly while keeping the shoulders down.'],
    ['Assisted Pull-up', 'Back', 'Machine', 'A supported vertical pulling exercise.', 'Pull the chest toward the bar and control the return.'],
    ['Dumbbell Romanian Deadlift', 'Hamstrings', 'Dumbbells', 'A hip-hinge exercise for the posterior chain.', 'Push the hips back and keep the weights close.'],
    ['Face Pull', 'Shoulders', 'Cable Machine', 'A rear-delt and upper-back exercise.', 'Pull toward the face with elbows high and squeeze.'],
    ['Dumbbell Curl', 'Biceps', 'Dumbbells', 'A standard dumbbell biceps curl.', 'Curl with control without leaning back.'],
    ['Bench Press', 'Chest', 'Barbell', 'A foundational horizontal pressing movement.', 'Lower with control and press the bar upward.'],
    ['Shoulder Press', 'Shoulders', 'Dumbbells', 'A compound overhead pressing exercise.', 'Brace the core and press directly overhead.'],
    ['Overhead Triceps Extension', 'Triceps', 'Dumbbells', 'An overhead triceps extension.', 'Keep elbows in and extend the arms fully.'],
    ['Chest-Supported Row', 'Back', 'Dumbbells', 'A supported horizontal pulling movement.', 'Pull the weights toward the torso and squeeze.'],
    ['Hammer Curl', 'Biceps', 'Dumbbells', 'A neutral-grip curl for the biceps and forearms.', 'Curl without swinging and lower slowly.'],
    ['Squat', 'Quads', 'Barbell', 'A foundational compound lower-body lift.', 'Brace, descend with control, and drive upward.'],
    ['Leg Extension', 'Quads', 'Machine', 'A quadriceps isolation exercise.', 'Extend the knees smoothly and control the return.'],
    ['Leg Curl', 'Hamstrings', 'Machine', 'A hamstring isolation exercise.', 'Curl the legs and squeeze at the top.'],
    ['Standing Calf Raise', 'Calves', 'Machine', 'A standing calf-strength exercise.', 'Rise onto the toes and lower under control.'],
    ['Glute Bridge', 'Glutes', 'Bodyweight', 'A glute-focused hip extension exercise.', 'Drive through the heels and squeeze the glutes.'],
    ['Chest Press', 'Chest', 'Machine', 'A horizontal chest press.', 'Press the handles forward with controlled tempo.'],
    ['Bicep Curl', 'Biceps', 'Dumbbells', 'A standard biceps curl.', 'Keep the elbows steady and curl fully.'],
    ['Romanian Deadlift', 'Hamstrings', 'Barbell', 'A hip-hinge exercise for hamstrings and glutes.', 'Push the hips back and keep the bar close.'],
    ['Bulgarian Split Squat', 'Quads', 'Dumbbells', 'A unilateral squat variation.', 'Lower the rear knee with control and drive upward.'],
    ['Calf Raise', 'Calves', 'Machine', 'A calf-strength exercise.', 'Rise through the toes and lower slowly.'],
    ['Incline Chest Press', 'Chest', 'Machine', 'An incline pressing exercise for the upper chest.', 'Press the handles upward and keep shoulders down.'],
    ['Machine Chest Fly', 'Chest', 'Machine', 'A chest isolation exercise.', 'Bring the handles together with a controlled arc.'],
    ['Cable Row', 'Back', 'Cable Machine', 'A seated horizontal pull.', 'Pull the handle toward the torso and squeeze.'],
    ['Straight-Arm Pulldown', 'Back', 'Cable Machine', 'A lat isolation exercise.', 'Keep the arms long and pull the bar to the thighs.'],
    ['Rear Delt Fly', 'Shoulders', 'Dumbbells', 'A rear-shoulder isolation exercise.', 'Raise the weights outward with a slight bend in the elbows.'],
    ['EZ-Bar Curl', 'Biceps', 'EZ-Bar', 'A barbell curl using a neutral wrist angle.', 'Curl without swinging and lower slowly.'],
    ['Rope Triceps Pushdown', 'Triceps', 'Cable Machine', 'A rope-based triceps pushdown.', 'Extend the arms and separate the rope at the bottom.'],
    ['Triceps Extension', 'Triceps', 'Dumbbells', 'A triceps isolation movement.', 'Keep the elbows steady and extend fully.'],
    ['Lateral Raise', 'Shoulders', 'Dumbbells', 'A side-delt isolation exercise.', 'Raise to shoulder height with controlled tempo.'],
    ['Cable Chest Fly', 'Chest', 'Cable Machine', 'A chest isolation exercise using cables.', 'Bring the handles together with a controlled arc.'],
    ['Push-ups', 'Chest', 'Bodyweight', 'A bodyweight pushing exercise.', 'Keep the body straight and lower with control.'],
    ['Front Raise', 'Shoulders', 'Dumbbells', 'A front-delt isolation exercise.', 'Raise the weights to shoulder height without swinging.'],
    ['Close-Grip Push-up', 'Triceps', 'Bodyweight', 'A narrow-hand push-up for triceps.', 'Keep elbows close and lower with control.'],
    ['Seated Leg Curl', 'Hamstrings', 'Machine', 'A seated hamstring isolation exercise.', 'Curl the pad down and control the return.'],
];

$exerciseStmt = $pdo->prepare(
    'INSERT INTO exercises(name,description,instructions,muscle_group_id,equipment_id,difficulty) '
    . 'SELECT ?,?,?,m.id,e.id,? FROM muscle_groups m JOIN equipment e ON e.name=? WHERE m.name=?'
);
foreach ($exerciseRows as $row) {
    $exerciseStmt->execute([$row[0], $row[3], $row[4], 'Beginner', $row[2], $row[1]]);
}

$splits = [
    ['Full Body', 'A beginner-friendly program that trains the major muscle groups three times per week with recovery days between sessions.', 'Beginner', 1],
    ['Push/Pull/Legs', 'Divides workouts into pushing muscles, pulling muscles, and leg muscles, with additional upper and lower body sessions.', 'Intermediate', 1],
    ['Upper/Lower', 'Separates upper-body exercises from lower-body exercises, allowing users to train each section twice weekly.', 'Beginner', 1],
    ['Arnold Split', 'A bodybuilding-inspired program that combines chest and back, shoulders and arms, and leg training. This version is adjusted to five training days.', 'Advanced', 0],
    ['Bro Split', 'Focuses on a specific muscle group each training day.', 'Intermediate', 0],
];
$splitStmt = $pdo->prepare('INSERT INTO workout_splits(name,description,difficulty,popular) VALUES(?,?,?,?)');
foreach ($splits as $split) {
    $splitStmt->execute($split);
}

$catalog = [
    1 => [
        ['Mon', 'Full Body A', 'Full Body', 'Workout', 'Complete each exercise with controlled repetitions.', [['Goblet Squat', 2, '10-12', '60 sec'], ['Chest Press Machine', 2, '10-12', '60 sec'], ['Lat Pulldown', 2, '10-12', '60 sec'], ['Dumbbell Shoulder Press', 2, '10', '60 sec'], ['Dumbbell Bicep Curl', 2, '12', '60 sec'], ['Triceps Pushdown', 2, '12', '60 sec'], ['Plank', 2, '20-30 sec', '45 sec']]],
        ['Tue', 'Rest Day', 'Recovery', 'Rest', 'Recovery. Optional comfortable walking and light mobility exercises.', []],
        ['Wed', 'Full Body B', 'Full Body', 'Workout', 'Use controlled repetitions and leave a repetition or two in reserve.', [['Leg Press', 2, '12', '60 sec'], ['Incline Dumbbell Press', 2, '10', '60 sec'], ['Seated Cable Row', 2, '12', '60 sec'], ['Dumbbell Lateral Raise', 2, '12', '60 sec'], ['Dumbbell Hammer Curl', 2, '12', '60 sec'], ['Triceps Extension', 2, '12', '60 sec'], ['Dead Bug', 2, '10 each side', '45 sec']]],
        ['Thu', 'Rest Day', 'Recovery', 'Rest', 'Recovery and light stretching.', []],
        ['Fri', 'Full Body C', 'Full Body', 'Workout', 'Focus on clean technique and steady breathing.', [['Bodyweight Squat', 2, '12', '60 sec'], ['Machine Chest Press', 2, '12', '60 sec'], ['Assisted Pull-up', 2, '8-10', '60 sec'], ['Dumbbell Romanian Deadlift', 2, '10', '60 sec'], ['Face Pull', 2, '12', '60 sec'], ['Dumbbell Curl', 2, '12', '60 sec'], ['Plank', 2, '20-30 sec', '45 sec']]],
        ['Sat', 'Active Recovery', 'Mobility', 'Recovery', 'Comfortable walking and light mobility exercises.', []],
        ['Sun', 'Rest Day', 'Full recovery', 'Rest', 'Full recovery.', []],
    ],
    2 => [
        ['Mon', 'Push Day', 'Chest, Shoulders, Triceps', 'Workout', 'Train pressing movements with controlled repetitions.', [['Bench Press', 2, '8-12', '90 sec'], ['Incline Dumbbell Press', 2, '10-12', '75 sec'], ['Shoulder Press', 2, '10', '75 sec'], ['Dumbbell Lateral Raise', 2, '12', '60 sec'], ['Triceps Pushdown', 2, '12', '60 sec'], ['Overhead Triceps Extension', 2, '12', '60 sec']]],
        ['Tue', 'Pull Day', 'Back, Rear Delts, Biceps', 'Workout', 'Lead with the elbows and squeeze each pull.', [['Lat Pulldown', 2, '10-12', '75 sec'], ['Seated Cable Row', 2, '10-12', '75 sec'], ['Chest-Supported Row', 2, '10', '75 sec'], ['Face Pull', 2, '12', '60 sec'], ['Dumbbell Bicep Curl', 2, '12', '60 sec'], ['Hammer Curl', 2, '12', '60 sec']]],
        ['Wed', 'Leg Day', 'Quadriceps, Hamstrings, Glutes, Calves', 'Workout', 'Warm up thoroughly before compound exercises.', [['Squat', 2, '10', '120 sec'], ['Leg Press', 2, '12', '90 sec'], ['Leg Extension', 2, '12', '60 sec'], ['Leg Curl', 2, '12', '60 sec'], ['Standing Calf Raise', 2, '15', '60 sec'], ['Glute Bridge', 2, '12', '60 sec']]],
        ['Thu', 'Rest Day', 'Recovery', 'Rest', 'Recovery, light walking, and mobility exercises.', []],
        ['Fri', 'Upper Body', 'Upper Body', 'Workout', 'Use moderate loads and keep each repetition clean.', [['Chest Press', 2, '10', '75 sec'], ['Lat Pulldown', 2, '10', '75 sec'], ['Seated Cable Row', 2, '12', '75 sec'], ['Dumbbell Shoulder Press', 2, '10', '75 sec'], ['Bicep Curl', 2, '12', '60 sec'], ['Triceps Pushdown', 2, '12', '60 sec']]],
        ['Sat', 'Lower Body', 'Lower Body', 'Workout', 'Maintain control through every repetition.', [['Goblet Squat', 2, '12', '75 sec'], ['Romanian Deadlift', 2, '10', '90 sec'], ['Bulgarian Split Squat', 2, '10 each leg', '75 sec'], ['Leg Curl', 2, '12', '60 sec'], ['Calf Raise', 2, '15', '60 sec']]],
        ['Sun', 'Rest Day', 'Full recovery', 'Rest', 'Full recovery.', []],
    ],
    3 => [
        ['Mon', 'Upper Body A', 'Upper Body', 'Workout', 'Train upper-body muscles with controlled tempo.', [['Chest Press Machine', 2, '10-12', '75 sec'], ['Lat Pulldown', 2, '10-12', '75 sec'], ['Seated Cable Row', 2, '12', '75 sec'], ['Dumbbell Shoulder Press', 2, '10', '75 sec'], ['Dumbbell Bicep Curl', 2, '12', '60 sec'], ['Triceps Pushdown', 2, '12', '60 sec']]],
        ['Tue', 'Lower Body A', 'Lower Body', 'Workout', 'Prioritize stable positions and full control.', [['Goblet Squat', 2, '12', '75 sec'], ['Leg Press', 2, '12', '90 sec'], ['Leg Curl', 2, '12', '60 sec'], ['Glute Bridge', 2, '12', '60 sec'], ['Standing Calf Raise', 2, '15', '60 sec']]],
        ['Wed', 'Rest Day', 'Recovery', 'Rest', 'Recovery, light walking, and mobility exercises.', []],
        ['Thu', 'Upper Body B', 'Upper Body', 'Workout', 'Use steady repetitions and avoid excessive momentum.', [['Incline Dumbbell Press', 2, '10', '75 sec'], ['Assisted Pull-up', 2, '8-10', '75 sec'], ['Chest-Supported Row', 2, '12', '75 sec'], ['Dumbbell Lateral Raise', 2, '12', '60 sec'], ['Hammer Curl', 2, '12', '60 sec'], ['Overhead Triceps Extension', 2, '12', '60 sec']]],
        ['Fri', 'Lower Body B', 'Lower Body', 'Workout', 'Keep each repetition consistent and controlled.', [['Bodyweight Squat', 2, '12', '60 sec'], ['Romanian Deadlift', 2, '10', '90 sec'], ['Leg Extension', 2, '12', '60 sec'], ['Seated Leg Curl', 2, '12', '60 sec'], ['Calf Raise', 2, '15', '60 sec']]],
        ['Sat', 'Active Recovery', 'Mobility', 'Recovery', 'Comfortable walking, light stretching, and recovery activities.', []],
        ['Sun', 'Rest Day', 'Full recovery', 'Rest', 'Full recovery.', []],
    ],
    4 => [
        ['Mon', 'Chest and Back', 'Chest, Back', 'Workout', 'Alternate pressing and pulling movements.', [['Bench Press', 2, '8-12', '90 sec'], ['Incline Dumbbell Press', 2, '10', '75 sec'], ['Lat Pulldown', 2, '10-12', '75 sec'], ['Seated Cable Row', 2, '12', '75 sec'], ['Cable Chest Fly', 2, '12', '60 sec'], ['Straight-Arm Pulldown', 2, '12', '60 sec']]],
        ['Tue', 'Shoulders and Arms', 'Shoulders, Biceps, Triceps', 'Workout', 'Keep volume controlled and use strict form.', [['Shoulder Press', 2, '10', '75 sec'], ['Dumbbell Lateral Raise', 2, '12', '60 sec'], ['Rear Delt Fly', 2, '12', '60 sec'], ['EZ-Bar Curl', 2, '10-12', '60 sec'], ['Hammer Curl', 2, '12', '60 sec'], ['Triceps Pushdown', 2, '12', '60 sec'], ['Overhead Triceps Extension', 2, '12', '60 sec']]],
        ['Wed', 'Legs', 'Quads, Hamstrings, Glutes, Calves', 'Workout', 'Complete a thorough warm-up before the first compound set.', [['Squat', 2, '10', '120 sec'], ['Leg Press', 2, '12', '90 sec'], ['Romanian Deadlift', 2, '10', '90 sec'], ['Leg Extension', 2, '12', '60 sec'], ['Leg Curl', 2, '12', '60 sec'], ['Calf Raise', 2, '15', '60 sec']]],
        ['Thu', 'Rest Day', 'Recovery', 'Rest', 'Recovery and light mobility exercises.', []],
        ['Fri', 'Chest and Back', 'Chest, Back', 'Workout', 'Use moderate loads and maintain good technique.', [['Incline Chest Press', 2, '10', '75 sec'], ['Machine Chest Fly', 2, '12', '60 sec'], ['Assisted Pull-up', 2, '8-10', '75 sec'], ['Chest-Supported Row', 2, '12', '75 sec'], ['Cable Row', 2, '12', '75 sec'], ['Straight-Arm Pulldown', 2, '12', '60 sec']]],
        ['Sat', 'Shoulders and Arms', 'Shoulders, Biceps, Triceps', 'Workout', 'Finish each set with controlled repetitions.', [['Dumbbell Shoulder Press', 2, '10', '75 sec'], ['Lateral Raise', 2, '12', '60 sec'], ['Rear Delt Fly', 2, '12', '60 sec'], ['Dumbbell Curl', 2, '12', '60 sec'], ['Hammer Curl', 2, '12', '60 sec'], ['Rope Triceps Pushdown', 2, '12', '60 sec'], ['Triceps Extension', 2, '12', '60 sec']]],
        ['Sun', 'Rest Day', 'Full recovery', 'Rest', 'Full recovery.', []],
    ],
    5 => [
        ['Mon', 'Chest', 'Chest', 'Workout', 'Train the chest from multiple angles.', [['Bench Press', 2, '10', '90 sec'], ['Incline Dumbbell Press', 2, '10-12', '75 sec'], ['Chest Press Machine', 2, '12', '75 sec'], ['Cable Chest Fly', 2, '12', '60 sec'], ['Push-ups', 2, '8-12', '60 sec']]],
        ['Tue', 'Back', 'Back', 'Workout', 'Focus on full ranges and strong contractions.', [['Lat Pulldown', 2, '10-12', '75 sec'], ['Seated Cable Row', 2, '12', '75 sec'], ['Chest-Supported Row', 2, '10', '75 sec'], ['Straight-Arm Pulldown', 2, '12', '60 sec'], ['Face Pull', 2, '12', '60 sec']]],
        ['Wed', 'Shoulders', 'Shoulders', 'Workout', 'Keep repetitions strict and shoulders stable.', [['Shoulder Press', 2, '10', '75 sec'], ['Dumbbell Lateral Raise', 2, '12', '60 sec'], ['Front Raise', 2, '12', '60 sec'], ['Rear Delt Fly', 2, '12', '60 sec'], ['Face Pull', 2, '12', '60 sec']]],
        ['Thu', 'Arms', 'Biceps, Triceps', 'Workout', 'Use controlled repetitions without momentum.', [['Dumbbell Bicep Curl', 2, '12', '60 sec'], ['Hammer Curl', 2, '12', '60 sec'], ['EZ-Bar Curl', 2, '10', '60 sec'], ['Triceps Pushdown', 2, '12', '60 sec'], ['Overhead Triceps Extension', 2, '12', '60 sec'], ['Close-Grip Push-up', 2, '8-10', '60 sec']]],
        ['Fri', 'Legs', 'Quads, Hamstrings, Glutes, Calves', 'Workout', 'Complete a full warm-up and keep form consistent.', [['Goblet Squat', 2, '12', '75 sec'], ['Leg Press', 2, '12', '90 sec'], ['Romanian Deadlift', 2, '10', '90 sec'], ['Leg Extension', 2, '12', '60 sec'], ['Leg Curl', 2, '12', '60 sec'], ['Standing Calf Raise', 2, '15', '60 sec']]],
        ['Sat', 'Active Recovery', 'Mobility', 'Recovery', 'Comfortable walking and light mobility exercises.', []],
        ['Sun', 'Rest Day', 'Full recovery', 'Rest', 'Full recovery.', []],
    ],
];

$dayStmt = $pdo->prepare('INSERT INTO workout_days(split_id,day_name,title,muscle_group,day_type,instructions,sort_order) VALUES(?,?,?,?,?,?,?)');
$dayExerciseStmt = $pdo->prepare('INSERT INTO day_exercises(day_id,exercise_id,sets,reps,rest_time,sort_order) SELECT ?,id,?,?,?,? FROM exercises WHERE name=?');
$dayOrder = ['Mon' => 1, 'Tue' => 2, 'Wed' => 3, 'Thu' => 4, 'Fri' => 5, 'Sat' => 6, 'Sun' => 7];
foreach ($catalog as $splitId => $days) {
    foreach ($days as $day) {
        $dayStmt->execute([$splitId, $day[0], $day[1], $day[2], $day[3], $day[4], $dayOrder[$day[0]]]);
        $dayId = (int) $pdo->lastInsertId();
        foreach ($day[5] as $index => $exercise) {
            $dayExerciseStmt->execute([$dayId, $exercise[1], $exercise[2], $exercise[3], $index + 1, $exercise[0]]);
        }
    }
}

$settingStmt = $pdo->prepare('INSERT INTO settings(key,value) VALUES(?,?) ON CONFLICT(key) DO UPDATE SET value=excluded.value');
$settingStmt->execute(['workout_catalog_version', '2']);
$settingStmt->execute(['site_name', 'GymFit']);
$pdo->commit();
