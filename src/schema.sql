PRAGMA foreign_keys = ON;

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'member' CHECK(role IN ('member', 'admin')),
    experience TEXT NOT NULL DEFAULT 'beginner' CHECK(experience IN ('beginner', 'intermediate', 'advanced')),
    goal TEXT NOT NULL DEFAULT 'General fitness',
    active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE workout_splits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    difficulty TEXT NOT NULL DEFAULT 'Beginner',
    popular INTEGER NOT NULL DEFAULT 0,
    active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE user_workout_splits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    split_id INTEGER NOT NULL REFERENCES workout_splits(id) ON DELETE CASCADE,
    selected_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id, split_id)
);

CREATE TABLE muscle_groups (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE equipment (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE exercises (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    instructions TEXT NOT NULL,
    muscle_group_id INTEGER NOT NULL REFERENCES muscle_groups(id),
    equipment_id INTEGER REFERENCES equipment(id),
    image_url TEXT,
    video_url TEXT,
    difficulty TEXT NOT NULL DEFAULT 'Beginner',
    active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE workout_days (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    split_id INTEGER NOT NULL REFERENCES workout_splits(id) ON DELETE CASCADE,
    day_name TEXT NOT NULL,
    title TEXT NOT NULL,
    muscle_group TEXT NOT NULL,
    day_type TEXT NOT NULL DEFAULT 'Workout' CHECK(day_type IN ('Workout', 'Rest', 'Recovery')),
    instructions TEXT,
    sort_order INTEGER NOT NULL,
    UNIQUE(split_id, day_name)
);

CREATE TABLE day_exercises (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    day_id INTEGER NOT NULL REFERENCES workout_days(id) ON DELETE CASCADE,
    exercise_id INTEGER NOT NULL REFERENCES exercises(id) ON DELETE CASCADE,
    sets INTEGER NOT NULL DEFAULT 3,
    reps TEXT NOT NULL DEFAULT '8-12',
    rest_time TEXT NOT NULL DEFAULT '60 sec',
    sort_order INTEGER NOT NULL DEFAULT 1,
    UNIQUE(day_id, exercise_id)
);

CREATE TABLE workout_progress (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    day_id INTEGER NOT NULL REFERENCES workout_days(id) ON DELETE CASCADE,
    completion_status INTEGER NOT NULL DEFAULT 0,
    completed_at TEXT,
    workout_date TEXT NOT NULL,
    UNIQUE(user_id, day_id, workout_date)
);

CREATE TABLE exercise_progress (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    day_exercise_id INTEGER NOT NULL REFERENCES day_exercises(id) ON DELETE CASCADE,
    sets_completed INTEGER NOT NULL DEFAULT 0,
    reps_completed TEXT,
    weight_used TEXT,
    completed INTEGER NOT NULL DEFAULT 0,
    workout_date TEXT NOT NULL,
    UNIQUE(user_id, day_exercise_id, workout_date)
);

CREATE TABLE feedback (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    message TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'New',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE settings (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL
);

CREATE INDEX idx_workout_days_split ON workout_days(split_id, sort_order);
CREATE INDEX idx_day_exercises_day ON day_exercises(day_id, sort_order);
CREATE INDEX idx_workout_progress_user ON workout_progress(user_id, workout_date);
CREATE INDEX idx_exercise_progress_user ON exercise_progress(user_id, workout_date);

