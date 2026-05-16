# 💚 Health Sync

A personal health and fitness tracking web app built with PHP, MySQL, and Bootstrap. Log your steps, water intake, sleep, workouts, meals, fasts, and habits — all from one mobile-friendly dashboard.

---

## 🚀 Getting Started

### Prerequisites

Make sure you have the following installed:

- [XAMPP](https://www.apachefriends.org/download.html) — includes PHP 8+, MySQL, and Apache
- A modern web browser (Chrome, Firefox, Safari)

---

### Installation

**1. Get the project**

```bash
# Option A — clone with Git
git clone https://github.com/strugglingace/health-sync.git

# Option B — download the ZIP and extract it
```

**2. Move the folder into XAMPP's web root**

```bash
# macOS
/Applications/XAMPP/xamppfiles/htdocs/HealthSync/

# Windows
C:\xampp\htdocs\HealthSync\
```

**3. Start XAMPP**

Open the XAMPP Control Panel and click **Start** next to both:
- ✅ Apache
- ✅ MySQL

---

### Database Setup

**4. Open phpMyAdmin**

Go to → `http://localhost/phpmyadmin`

**5. Create the database**

- Click **New** in the left sidebar
- Name it `health_sync`
- Click **Create**

**6. Import the schema**

- Click on `health_sync` in the left sidebar
- Click the **Import** tab at the top
- Click **Choose File** → select `database.sql` from the project folder
- Click **Go**

You should see all tables created successfully.

---

### Run the App

**9. Open your browser and go to:**

```
http://localhost/HealthSync/
```

You should see the Health Sync landing page. Click **Get Started** to create your account.

---

## 🧭 Features

| Page | Description |
|---|---|
| Landing | Feature overview and sign-up / log-in CTA |
| Dashboard | Daily snapshot — steps, water, sleep, calories, goal rings, recent training and habits |
| Daily Logs | Log steps, water, sleep, calories, weight, mood and notes per day with weekly history |
| Training | Log workout sessions with exercises, sets, reps and weight — tap any session to view the full breakdown |
| Nutrition | Log meals with macro tracking; built-in intermittent fasting timer (12h–24h protocols) |
| Habits | Create daily habits, check off completions, view 7-day grid and streak count |
| Profile | Edit personal info, set custom daily goals, change password |

---

## 🔒 Authentication

- Passwords are hashed with PHP's `password_hash()` using `PASSWORD_DEFAULT` (bcrypt)
- Sessions are regenerated on login to prevent session fixation
- All protected pages call `requireLogin()` which redirects to `/login` if no valid session exists
- All user input is escaped with `htmlspecialchars()` before output

---

## 🗄️ Database Tables

| Table | Purpose |
|---|---|
| `users` | Accounts — name, email, hashed password, profile info |
| `user_goals` | Per-user daily targets (steps, water, sleep, calories) |
| `daily_logs` | One row per user per day — steps, water, sleep, calories, mood |
| `training_sessions` | Workout sessions with date, duration and notes |
| `exercises` | Individual exercises linked to a session |
| `meals` | Logged meals with calorie and macro breakdown |
| `fasting_sessions` | Fasting windows with start/end times and protocol |
| `habits` | Habit definitions per user |
| `habit_completions` | Daily check-off records per habit |

---

## 📱 Mobile App (Planned)

Health Sync is designed as the web backend for a future companion mobile app. The web dashboard will serve as the data hub while the app handles real-time collection.

**Planned stack:** App dev 
**Data sync:** REST API endpoints added to the PHP backend  
**Features planned for mobile:**
- Automatic step tracking via device pedometer
- Sleep detection via accelerometer
- Water intake reminders with push notifications
- Quick-log home screen widgets
- Offline mode with sync on reconnect

---

## 👤 Author

Built by Chibuzor Awanye as my capstone project for the Mobile Web Development program (MWDWC).