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
- Member Gemini AI coach for fitness and general questions
- Responsive desktop, tablet, and mobile interface

The database file is stored at `storage/gymfit.sqlite`. Uploaded media is stored in `public/uploads`.

## Gemini AI fitness coach

The coach uses Google's Gemini Developer API with the stable `gemini-3.5-flash-lite` model, which is available on the free tier. Set `GEMINI_API_KEY` in the hosting provider's environment settings to enable responses; never put the key in source code or send it in chat. The service sends the current conversation to Google for replies, but opts out of storing interactions through the API. Google may use free-tier content to improve its products, so members should not enter sensitive personal information. Free usage has rate limits and availability can change; responses are general information, not medical advice.

## Deploy to Render

The repository includes `render.yaml` and a production Dockerfile. In Render, create a new Blueprint from this GitHub repository and deploy the `gymfit` web service.

The free tier uses ephemeral local storage, so database changes and uploaded media may be reset when the service restarts. For persistent data, attach a Render disk to `/var/www/html/storage` and `/var/www/html/public/uploads` on a paid service plan.
