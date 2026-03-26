# Mental Health Self-Assessment App Blueprint

## Overview
A secure, privacy-focused application built with Laravel that allows users to track their daily mood, journal their thoughts, and take standardized mental health self-assessments (e.g., PHQ-9, GAD-7) to monitor their mental well-being over time.

## Recommended Core Features

### 1. User Authentication & Privacy (Crucial)
- **Strict Data Privacy:** All journal entries and assessment scores should be treated as highly sensitive. Consider encrypting sensitive fields at rest.
- **Two-Factor Authentication (2FA):** Highly recommended for securing health data.
- **Data Deletion:** Clear, easy-to-find option for users to permanently delete all their data.

### 2. Daily Mood & Habit Tracker
- Simple UI (e.g., color-coded buttons or emojis) to log daily mood.
- Optional tags (e.g., "Work", "Family", "Sleep", "Exercise") to identify triggers and patterns.
- Habit reinforcement (e.g., "Did you drink water?", "Did you meditate?").

### 3. Standardized Self-Assessments
Implement verified psychological questionnaires:
- **PHQ-9 (Patient Health Questionnaire):** For assessing depression severity.
- **GAD-7 (Generalized Anxiety Disorder Assessment):** For assessing anxiety.
- **PSS (Perceived Stress Scale):** For evaluating stress levels.
- *Disclaimer:* Always clearly state that the app is not a diagnostic tool and cannot replace a medical professional.

### 4. Progress Dashboard & Analytics
- Visual charts (bar/line graphs) showing mood trends over the last 7, 30, or 90 days.
- Assessment history to visualize improvement or decline in anxiety/depression scores.
- Streaks to gamify and encourage daily check-ins.

### 5. Private Journaling & Reflections
- Rich text editor for private daily thoughts.
- **Prompt of the Day:** Pre-filled questions to help users who don't know what to write (e.g., "What is one thing you are grateful for today?").

### 6. Crisis Resources (Mandatory)
- A persistent "Get Help Now" button accessible from any page.
- A directory of national/local hotlines (e.g., Suicide and Crisis Lifeline).
- A safe space to store a therapist's or emergency contact's phone number.

### 7. Data Export for Therapists
- Allow users to generate a PDF or CSV report of their mood trends and assessment scores to share with their mental health provider.

---

## Technical Stack & Laravel Implementation

Leveraging your current workspace tools:
- **Backend:** Laravel 11.x (PHP 8.4)
- **Database:** MySQL or SQLite. Use Laravel's built-in `encrypted` model casting for variables like journal entries.
- **Frontend Stack:** Tailwind CSS v4 for clean, calming UI components.
- **Testing:** Pest PHP to ensure assessment scoring logic is 100% accurate.

## Database Schema Draft

### `users` table
Standard Laravel auth fields.

### `mood_entries` table
- `id`, `user_id`
- `mood_score` (integer, e.g., 1-5 rating)
- `tags` (json, e.g., `["work", "tired"]`)
- `notes` (text, encrypted)
- `created_at`

### `assessments` table
- `id`, `name` (e.g., 'PHQ-9'), `description`

### `assessment_results` table
- `id`, `user_id`, `assessment_id`
- `total_score` (integer)
- `answers` (json, the raw answers selected)
- `severity_label` (string, e.g., 'Mild Depression')
- `created_at`

### `journal_entries` table
- `id`, `user_id`
- `title` (encrypted)
- `body` (encrypted)
- `created_at`

## Implementation Phases
**Phase 1:** Auth, Mood Tracker, and basic Dashboard.
**Phase 2:** Implement PHQ-9 and GAD-7 assessments with scoring logic.
**Phase 3:** Journaling, advanced charts, and PDF data export.

---

## Proposed Navigational Menu Structure

Based on the features above, here is how the application menu/sidebar should be structured:

*   **Dashboard (Home)**
    *   Overview charts (Mood & Assessments)
    *   Current Streak
    *   Quick "Log Mood" button
*   **My Journal**
    *   All Entries
    *   New Entry (with Prompt of the Day)
*   **Self-Assessments**
    *   Take an Assessment (PHQ-9, GAD-7, PSS)
    *   My Results History
*   **Analytics & Reports**
    *   Mood Trends & Correlation
    *   Export Data (PDF/CSV)
*   **Settings & Privacy**
    *   Profile Settings
    *   Security (Two-Factor Setup)
    *   Data Deletion
*   *(Persistent Global Button)* **🚨 Get Help Now (Crisis Resources)**
