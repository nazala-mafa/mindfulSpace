# Backend Implementation Plan: Mental Health App

This document outlines the blueprint for implementing the backend business logic and database architecture for the application, fulfilling the goals laid out in `plan/mental_health_app_blueprint.md`.

## Proposed Changes

### Models and Migrations

We will initialize the core models, using `encrypted` casting for sensitive fields and JSON casting for flexible string arrays.

#### `app/Models/MoodEntry.php` & Migration
- **Fields:** `user_id` (foreign), `mood_score` (integer, e.g. 1-5), `tags` (json), `notes` (text).
- **Casts:** `tags` => `array`, `notes` => `encrypted`.
- **Relationships:** `belongsTo(User::class)`.

#### `app/Models/JournalEntry.php` & Migration
- **Fields:** `user_id` (foreign), `title` (text), `body` (text).
- **Casts:** `title` => `encrypted`, `body` => `encrypted`.
- **Relationships:** `belongsTo(User::class)`.

#### `app/Models/Assessment.php` & Migration
- **Fields:** `slug` (string, e.g. 'phq-9'), `name` (string), `description` (text).

#### `app/Models/AssessmentResult.php` & Migration
- **Fields:** `user_id` (foreign), `assessment_id` (foreign), `total_score` (integer), `answers` (json), `severity_label` (string).
- **Casts:** `answers` => `array`.
- **Relationships:** `belongsTo(User::class)`, `belongsTo(Assessment::class)`.

---

### Data Seeding

We will build the `AssessmentSeeder` to automatically populate the `assessments` table with actual PHQ-9 and GAD-7 questions and metadata.

#### `database/seeders/AssessmentSeeder.php`
- Populates `assessments` table with 'phq-9', 'gad-7', 'pss' rows.

---

### Controllers & Routing

We will update `routes/web.php` to map to real controllers instead of closure-based views, wrapping them in `auth` middleware. 

#### `app/Http/Controllers/DashboardController.php`
- `index()`: Aggregates recent `MoodEntry` records, streak data, and `AssessmentResult` summaries to pass to the dashboard view.

#### `app/Http/Controllers/MoodEntryController.php`
- `store(StoreMoodEntryRequest $request)`: Validates and saves a new mood entry.

#### `app/Http/Controllers/JournalEntryController.php`
- Standard CRUD methods (`index`, `store`, `update`, `destroy`) backed by `StoreJournalEntryRequest`.

#### `app/Http/Controllers/AssessmentController.php`
- `index()`: Lists available assessments.
- `take(Assessment $assessment)`: Renders the assessment form.
- `store(StoreAssessmentResultRequest $request, Assessment $assessment)`: Delegates answers to the `AssessmentScoringService` to calculate score and severity, then persists the `AssessmentResult`.

#### `app/Http/Controllers/AnalyticsController.php`
- `index()` & `history()`: Delegates data fetching to `AnalyticsService` to prepare chart datasets (averages grouped by date, trends).

---

### Service Classes (Business Logic Extracted)

To keep controllers thin and testable, we'll introduce service classes.

#### `app/Services/AssessmentScoringService.php`
- Responsible for calculating the correct `total_score` and determining the `severity_label` (e.g., "Mild Depression" for PHQ-9 if score is between 5-9).

#### `app/Services/AnalyticsService.php`
- Encapsulates queries for compiling mood trends, formatting datasets for charts, and calculating consistency streaks.

---

### Form Requests (Validation)

- **`StoreMoodEntryRequest`**: Validates `mood_score` (1-5), ensures `tags` is an array.
- **`StoreJournalEntryRequest`**: Validates `title` and `body` are required strings.
- **`StoreAssessmentResultRequest`**: Validates `answers` as a required array structure.
