# GymFit

GymFit is a dependency-free PHP workout split and progress tracking system with a responsive member interface and administrator console.

## Run locally

Requirements:

- PHP 8.1 or newer
- PHP PDO SQLite extension

Start the development server from the project root:

```powershell
php -S 127.0.0.1:8000 -t public
```

Open `http://127.0.0.1:8000`. The SQLite database and representative content are created automatically on the first request.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@gymfit.test` | `admin123` |
| Member | `member@gymfit.test` | `member123` |

## Included capabilities

- Registration, login, logout, profile editing, roles, and secure password hashing
- Five seeded workout splits with complete seven-day schedules
- Dynamic split, day, exercise, muscle-group, and equipment management
- Exercise descriptions, instructions, difficulty, media URLs, and uploaded images/videos
- Exercise and daily workout completion tracking with sets, reps, and weights
- Workout history, weekly progress, and admin reports
- User management, feedback management, and system settings
- Member FAQ coach for common workout and nutrition questions
- Responsive desktop, tablet, and mobile interface

The database file is stored at `storage/gymfit.sqlite`. Uploaded media is stored in `public/uploads`.

## Fitness coach

The built-in coach answers common questions about beginner workouts, workout splits, protein-rich foods, balanced meals, and recovery. It uses simple local FAQ matching, makes no external API calls, and does not provide general-purpose AI responses.

## Deploy to Render

The repository includes `render.yaml` and a production Dockerfile. In Render, create a new Blueprint from this GitHub repository and deploy the `gymfit` web service.

The free tier uses ephemeral local storage, so database changes and uploaded media may be reset when the service restarts. For persistent data, attach a Render disk to `/var/www/html/storage` and `/var/www/html/public/uploads` on a paid service plan.
