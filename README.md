# 🌱 FertilizerIQ — Sustainable Fertilizer Usage Optimizer for Higher Yield

> An AI-powered agricultural web platform that recommends the right fertilizers in the right quantities based on your soil health, crop type, and live weather data — helping farmers grow more while spending less.

---

## 📋 Table of Contents

- [What Is This?](#what-is-this)
- [Who Is It For?](#who-is-it-for)
- [How It Works](#how-it-works)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation Guide](#installation-guide)
- [How to Use the Website](#how-to-use-the-website)
  - [For Farmers](#for-farmers)
  - [For Admins](#for-admins)
- [Demo Login Credentials](#demo-login-credentials)
- [Project Structure](#project-structure)
- [API Endpoints](#api-endpoints)
- [Screenshots Overview](#screenshots-overview)
- [Troubleshooting](#troubleshooting)

---

## What Is This?

**FertilizerIQ** is a full-stack web application built with **Laravel 11** and **MongoDB**. It solves a real problem faced by millions of Indian farmers:

> *"How much fertilizer should I apply, of which type, and when?"*

Instead of guessing or over-applying chemicals (which wastes money and harms the soil), farmers enter their soil test data, select their crop, and the system calculates:

- Exactly **which fertilizers** to use (bio, organic, or chemical)
- Exactly **how many kilograms** to apply per acre
- The **total cost** of the fertilizer plan
- A **week-by-week application schedule** (pre-sowing, top-dressing)
- The **estimated yield improvement** (up to 40%)
- A **sustainability score** (0–100) showing how eco-friendly the plan is
- **Weather-based adjustments** (e.g., reduce nitrogen before heavy rain)

---

## Who Is It For?

| User Type | What They Can Do |
|-----------|-----------------|
| **Farmer** | Add soil tests, manage crops, get fertilizer recommendations, view weather, download PDF reports |
| **Admin** | Manage all users, manage the fertilizer database, view platform-wide analytics |

---

## How It Works

The recommendation engine follows this logic:

```
Soil Test Data (pH, N, P, K)
        +
Crop Nutrient Requirements (e.g., Wheat needs N:120, P:60, K:40 kg/ha)
        +
Live Weather (OpenWeatherMap API — rainfall, temperature)
        ↓
Calculate Nutrient Gap = Required − Available
        ↓
Select Best Fertilizer (Bio > Organic > Chemical priority)
        ↓
Calculate Quantity = (Deficit ÷ Fertilizer Nutrient%) × Field Area (acres)
        ↓
Apply Weather Adjustments:
  • Rainfall > 50mm forecast → Reduce Nitrogen by 15% (prevents leaching)
  • Temperature > 35°C → Increase Potassium by 10% (heat stress tolerance)
        ↓
Generate Application Schedule:
  • Pre-Sowing (2 weeks before): 50% P + 50% K + 30% N
  • Top-Dressing 1 (4 weeks after sowing): 50% N
  • Top-Dressing 2 (8 weeks after sowing): 20% N + remaining K
        ↓
Output: Recommendation with cost, yield estimate, sustainability score
```

### Soil Health Grading

| Grade | Score | Meaning |
|-------|-------|---------|
| **A** | 80–100 | Excellent — optimal conditions |
| **B** | 60–79 | Good — minor improvements needed |
| **C** | 40–59 | Fair — significant nutrient management needed |
| **D** | 0–39 | Poor — immediate action required |

Scoring is based on:
- **pH** (0–25 pts): Optimal 6.0–7.0 = 25 pts
- **Nitrogen** (0–25 pts): >280 kg/ha = 25 pts
- **Phosphorus** (0–25 pts): >56 kg/ha = 25 pts
- **Potassium** (0–25 pts): >336 kg/ha = 25 pts

---

## Features

### Farmer Features
- ✅ **Soil Test Management** — Add, edit, view, delete soil tests with live health score preview
- ✅ **Crop Management** — Track crops with growth stage, planting/harvest dates, field area
- ✅ **Smart Recommendations** — Auto-generated fertilizer plans with quantities and costs
- ✅ **PDF Download** — Download any recommendation as a printable PDF report
- ✅ **Weather Dashboard** — Live weather + 7-day forecast with farming advice
- ✅ **Interactive Map** — Click any location on the map to get weather for that point
- ✅ **Reports** — Soil health, fertilizer usage, and yield improvement reports
- ✅ **Notifications** — Automatic alerts for poor soil health, rain warnings, new recommendations
- ✅ **Profile Management** — Update name, phone, location, password, profile photo

### Admin Features
- ✅ **Admin Dashboard** — Platform-wide stats, user growth charts, top fertilizers used
- ✅ **User Management** — View, edit, activate/deactivate, delete farmer accounts
- ✅ **Fertilizer Database** — Add, edit, delete fertilizers with NPK composition and pricing

### System Features
- ✅ Role-based access control (farmer vs admin)
- ✅ REST API with Laravel Sanctum authentication
- ✅ MongoDB database (no SQL migrations needed)
- ✅ Weather API caching (1 hour) to reduce API calls
- ✅ Mobile responsive with collapsible sidebar

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.2, Laravel 11 |
| Database | MongoDB 6+ (via `mongodb/laravel-mongodb`) |
| Frontend | Bootstrap 5, Alpine.js, Chart.js, Leaflet.js |
| Auth | Laravel built-in + Role Middleware + Sanctum API |
| PDF | barryvdh/laravel-dompdf |
| Weather | OpenWeatherMap API |
| Fonts | DM Serif Display + DM Sans (Google Fonts) |
| Icons | Bootstrap Icons |

---

## Installation Guide

### Requirements

- PHP 8.2+ with MongoDB extension (`ext-mongodb`)
- Composer 2+
- MongoDB 6+ (running locally or via MongoDB Atlas)
- Node.js 18+ and npm (optional, for asset compilation)

### Step 1 — Clone or Download the Project

```bash
cd your-projects-folder
# Place the project files in a folder called fertilizer-optimizer
```

### Step 2 — Install PHP Dependencies

```bash
cd fertilizer-optimizer
composer install
```

### Step 3 — Set Up Environment File

```bash
copy .env.example .env
```

Open `.env` and fill in your details:

```env
APP_NAME="Fertilizer Optimizer"
APP_URL=http://localhost:8000

# MongoDB connection
DB_CONNECTION=mongodb
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=fertilizer_optimizer
DB_USERNAME=          # leave blank if no auth
DB_PASSWORD=          # leave blank if no auth

# OpenWeatherMap (get free key at openweathermap.org)
OPENWEATHER_API_KEY=your_api_key_here
```

> **Note:** If you don't have an OpenWeatherMap API key, the app will use realistic mock weather data automatically. You can still use all features.

### Step 4 — Generate Application Key

```bash
php artisan key:generate
```

### Step 5 — Install MongoDB PHP Extension (Windows/XAMPP)

If you get an error about `ext-mongodb` missing:

1. Download the DLL from: https://windows.php.net/downloads/pecl/releases/mongodb/
   - Choose the version matching your PHP (e.g., `php_mongodb-1.21.0-8.2-ts-vs16-x64.zip`)
2. Extract `php_mongodb.dll` to `C:\xampp\php\ext\`
3. Add this line to `C:\xampp\php\php.ini`:
   ```
   extension=C:/xampp/php/ext/php_mongodb.dll
   ```
4. Restart your terminal and verify: `php -m | findstr mongodb`

### Step 6 — Seed the Database

This creates all demo users, 20 fertilizers, 10 soil tests, and 8 crops:

```bash
php artisan db:seed
```

### Step 7 — Create Storage Link

```bash
php artisan storage:link
```

### Step 8 — Start the Server

```bash
php artisan serve
```

Open your browser at: **http://localhost:8000**

---

## How to Use the Website

### For Farmers

#### 1. Register / Login
- Go to `http://localhost:8000`
- Click **"Get Started Free"** to register, or **"Sign In"** to log in
- Use demo account: `farmer1@example.com` / `password`

#### 2. Dashboard
After login you land on the **Farmer Dashboard** which shows:
- Total soil tests, active crops, recommendations, average yield boost
- Recent soil tests table with health grades
- Soil health distribution chart (A/B/C/D breakdown)
- NPK trends over the last 6 months
- Quick action buttons

#### 3. Add a Soil Test
1. Click **"Soil Tests"** in the sidebar → **"Add New Test"**
2. Fill in:
   - **Field Name** (e.g., "North Field")
   - **Location** — type address or click the GPS button to auto-fill coordinates
   - **pH Level** — use the slider (0–14). The color indicator shows: 🔴 acidic / 🟢 optimal / 🟡 alkaline
   - **Nitrogen, Phosphorus, Potassium** — enter values in kg/ha from your soil lab report
   - **Organic Matter %** and **Moisture Content %** (optional)
   - **Test Date**
3. Watch the **Live Health Preview** panel on the right update in real-time as you type
4. Click **"Save Soil Test"**
5. You'll be redirected to the soil test detail page showing radar chart, bar chart, and deficiency analysis

#### 4. Add a Crop
1. Click **"Crops"** in the sidebar → **"Add Crop"**
2. Select the crop name (Wheat, Rice, Cotton, Tomato, etc.)
   - The **Crop Type** fills automatically
   - The **Nutrient Requirements** panel on the right shows what that crop needs
3. Enter field area (acres), growth stage, planting date, expected harvest
4. Select which **Soil Test** this crop is linked to
5. Click **"Save Crop"**

#### 5. Generate a Fertilizer Recommendation
This is the core feature of the app.

1. Click **"Recommendations"** in the sidebar → **"Generate New"**
2. **Step 1:** Select a Soil Test (click the card for your field)
3. **Step 2:** Select a Crop (click the card for your crop)
4. **Step 3:** Click the big amber **"Generate Smart Recommendation"** button
5. The system will:
   - Fetch live weather for your field location
   - Calculate nutrient gaps
   - Select the best fertilizers
   - Apply weather adjustments
   - Generate a full application schedule
6. You'll be redirected to the **Recommendation Detail Page** showing:
   - Yield improvement estimate (e.g., "+28%")
   - Sustainability score ring
   - Fertilizer table with quantities and costs
   - Application timeline (Pre-Sowing → Top-Dressing 1 → Top-Dressing 2)
   - Nutrient gap bar chart
   - Weather adjustment notes

#### 6. Download PDF Report
On any recommendation detail page, click **"Download PDF"** to get a printable A4 report with all details.

#### 7. Check Weather
1. Click **"Weather"** in the sidebar
2. See current temperature, humidity, rainfall, wind speed
3. Read the **Farming Advice** banner (e.g., "Rain expected: avoid N fertilizer")
4. View the **7-day forecast** strip
5. Click anywhere on the **Leaflet map** to check weather for that location
6. See how current weather affects your active recommendations

#### 8. View Reports
1. Click **"Reports"** in the sidebar
2. Choose a report type and set a date range:
   - **Soil Health Report** — grade distribution, NPK averages
   - **Fertilizer Usage Report** — which fertilizers used, total cost, sustainability
   - **Yield Improvement Report** — estimated improvements by crop
3. Click the generate button
4. Previously generated reports are listed at the bottom with export links

#### 9. Notifications
- The bell icon in the sidebar shows unread notification count
- Notifications are auto-created when:
  - A new recommendation is ready
  - A soil test gets Grade D (poor health alert)
  - Heavy rain is forecast (fertilizer warning)
- Click **"Notifications"** to view all and mark as read

#### 10. Edit Profile
1. Click your name in the top-right dropdown → **"Profile"**
2. Update name, phone, location
3. Upload a profile photo
4. Change your password (leave blank to keep current)

---

### For Admins

#### Login as Admin
Use: `admin@example.com` / `password`

Admins are redirected to `/admin/dashboard` automatically.

#### Admin Dashboard
Shows platform-wide statistics:
- Total farmers, soil tests, recommendations, fertilizers
- User registration growth chart (last 30 days)
- Most-used fertilizers bar chart
- Recent user registrations table
- Top farmers by recommendation count leaderboard

#### Manage Users
1. Click **"Users"** in the sidebar
2. Search by name/email, filter by role
3. Click the eye icon to view a user's soil tests and recommendations
4. Click the pencil icon to edit name, email, role, location, active status
5. Click the trash icon to delete a user

#### Manage Fertilizers
1. Click **"Fertilizers"** in the sidebar
2. View all 20 seeded fertilizers with NPK composition and pricing
3. Click **"Add Fertilizer"** to add a new one:
   - Enter name, type (chemical/organic/bio)
   - Set N%, P%, K% — the live total updates as you type
   - Set price per kg, application method, suitable crops
   - Toggle availability on/off
4. Edit or delete existing fertilizers

---

## Demo Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Farmer 1 | farmer1@example.com | password |
| Farmer 2 | farmer2@example.com | password |
| Farmer 3 | farmer3@example.com | password |
| Farmer 4 | farmer4@example.com | password |
| Farmer 5 | farmer5@example.com | password |

---

## Project Structure

```
fertilizer-optimizer/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          ← AdminController, AdminUserController, AdminFertilizerController
│   │   │   ├── Api/            ← ApiController (REST endpoints)
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── SoilTestController.php
│   │   │   ├── CropController.php
│   │   │   ├── RecommendationController.php
│   │   │   ├── WeatherController.php
│   │   │   ├── ReportController.php
│   │   │   ├── NotificationController.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php    ← Checks user role (farmer/admin)
│   │   │   └── AdminMiddleware.php
│   │   └── Requests/
│   │       ├── SoilTestRequest.php   ← Validation rules
│   │       ├── CropRequest.php
│   │       └── ProfileRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── SoilTest.php
│   │   ├── Crop.php
│   │   ├── Fertilizer.php
│   │   ├── Recommendation.php
│   │   ├── Notification.php
│   │   ├── Report.php
│   │   └── WeatherData.php
│   └── Services/
│       ├── SoilTestService.php       ← Health scoring algorithm
│       ├── CropService.php           ← Nutrient requirements & gap calculation
│       ├── RecommendationService.php ← Core recommendation engine
│       ├── WeatherService.php        ← OpenWeatherMap API integration
│       ├── ReportService.php         ← Report generation
│       └── NotificationService.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php     ← Authenticated layout (sidebar + header)
│   │   └── guest.blade.php   ← Split-screen login/register layout
│   ├── auth/                 ← login.blade.php, register.blade.php
│   ├── dashboard/            ← farmer.blade.php
│   ├── soil/                 ← index, create, show, edit
│   ├── crops/                ← index, create, show, edit
│   ├── recommendations/      ← index, create, show
│   ├── weather/              ← index.blade.php
│   ├── reports/              ← index, soil_health, fertilizer_usage, yield_improvement
│   ├── notifications/        ← index.blade.php
│   ├── profile/              ← show.blade.php
│   ├── admin/                ← dashboard, users/, fertilizers/
│   ├── pdf/                  ← recommendation.blade.php (PDF template)
│   ├── errors/               ← 404.blade.php, 403.blade.php
│   └── welcome.blade.php     ← Public landing page
├── routes/
│   ├── web.php               ← All web routes
│   └── api.php               ← API routes (Sanctum protected)
├── database/seeders/
│   ├── UserSeeder.php        ← 1 admin + 5 farmers
│   ├── FertilizerSeeder.php  ← 20 fertilizers
│   ├── SoilTestSeeder.php    ← 10 soil tests
│   └── CropSeeder.php        ← 8 crops
├── public/
│   ├── css/app.css           ← All custom styles
│   └── js/app.js             ← Alpine.js helpers, chart init, geolocation
└── config/
    ├── database.php          ← MongoDB connection
    └── services.php          ← OpenWeatherMap API key
```

---

## API Endpoints

All API routes require a Sanctum Bearer token. Get a token by logging in via the web and using the session, or issue a token via `php artisan tinker`.

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/soil-tests` | List authenticated user's soil tests |
| GET | `/api/crops` | List authenticated user's crops |
| GET | `/api/fertilizers` | List all available fertilizers |
| GET | `/api/recommendations/{id}` | Get a specific recommendation |
| POST | `/api/weather` | Get weather for `{lat, lng}` |
| GET | `/api/dashboard/stats` | Get dashboard counts |
| GET | `/api/notifications/unread-count` | Get unread notification count |

---

## Screenshots Overview

| Page | What You See |
|------|-------------|
| **Landing Page** | Hero section with animated background, stats bar, features, how-it-works, testimonials |
| **Login / Register** | Split-screen layout — green panel left, form right |
| **Farmer Dashboard** | 4 stat cards, soil health doughnut chart, NPK line chart, quick actions |
| **Soil Test Create** | Multi-section form with live pH color indicator and real-time health score preview |
| **Soil Test Detail** | Radar chart, bar chart, deficiency analysis, related recommendations |
| **Recommendation Detail** | Yield banner, fertilizer table, application timeline, nutrient gap chart |
| **Weather** | Current conditions card, 7-day forecast strip, Leaflet map |
| **Admin Dashboard** | Platform stats, user growth chart, top fertilizers chart, leaderboard |

---

## Troubleshooting

### "Class App\Http\Controllers\Controller not found"
The base Controller file is missing. Create `app/Http/Controllers/Controller.php`:
```php
<?php
namespace App\Http\Controllers;
abstract class Controller {}
```

### "ext-mongodb is missing"
Follow the MongoDB extension installation steps in [Step 5](#step-5--install-mongodb-php-extension-windowsxampp) above.

### "Connection refused" (MongoDB)
Make sure MongoDB is running:
- **Windows:** Start MongoDB service from Services panel or run `mongod`
- **XAMPP:** MongoDB is not included — install it separately from [mongodb.com](https://www.mongodb.com/try/download/community)

### Weather shows mock data
This is normal if `OPENWEATHER_API_KEY` is not set or is set to the placeholder value. The app automatically falls back to realistic mock weather data so all features still work.

### Recommendation generates no fertilizers
This happens if the fertilizer database is empty. Run:
```bash
php artisan db:seed --class=FertilizerSeeder
```

### Views not updating
Clear the compiled view cache:
```bash
php artisan view:clear
php artisan cache:clear
```

### Storage images not showing
Re-run the storage link command:
```bash
php artisan storage:link
```

---

## Quick Start Summary

```bash
# 1. Install dependencies
composer install

# 2. Set up environment
copy .env.example .env
php artisan key:generate

# 3. Seed database
php artisan db:seed

# 4. Link storage
php artisan storage:link

# 5. Start server
php artisan serve

# 6. Open browser
# http://localhost:8000
# Login: farmer1@example.com / password
```

---

## License

This project is built for educational and demonstration purposes.

---

*Built with ❤️ for sustainable farming — FertilizerIQ © 2024*
