# 🌿 MindfulSpace

**MindfulSpace** is a premium, privacy-focused mental health and tracking application designed to help you navigate your journey with clarity and calm. Built with a luxurious, glassmorphic aesthetic and clinical-grade tracking tools.

## ✨ Core Features

### 📊 Wellness Analytics & Insights
- **Mood Fluctuation Tracking**: Visualize your 14-day mood journey with dynamic trend indicators.
- **AI-Driven Wellness Insights**: Uncover hidden correlations between your activities (tags like #exercise, #sleep) and your mood scores.
- **Clinical Reporting**: Generate and print comprehensive, high-contrast clinical reports for your healthcare providers.

### 📝 Sanctuary Journal
- **Privacy-First Encryption**: Your thoughts are protected with Laravel's native military-grade encryption.
- **Minimalist Writing**: A clean, focused interface for reflection.
- **Chronological History**: Effortlessly browse your past entries through a paginated archive.

### 🩺 Clinical Self-Assessments
- **Industry Standard Tools**: Built-in support for PHQ-9 (Depression), GAD-7 (Anxiety), and PSS-10 (Stress).
- **Interactive Questionnaires**: A smooth, multi-step interface powered by Alpine.js.
- **Automatic Scoring**: Instant clinical scoring and severity interpretation based on established medical guidelines.

### 🎭 Daily Mood Tracker
- **Quick Logging**: A simple, intuitive way to record your daily emotions.
- **Tagging System**: Contextualize your mood with activity tags for better correlation insights.

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.4+
- Composer
- Node.js & NPM
- SQLite (default) or MySQL

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd vibe
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Initialize Database**
   ```bash
   php artisan migrate --seed
   ```

5. **Compile Assets & Start Server**
   ```bash
   # In separate terminals or using concurrently
   npm run dev
   php artisan serve
   ```

---

## 🛡️ Security & Privacy

- **Encrypted Content**: Journal entries are encrypted in the database using your application's `APP_KEY`, ensuring they can only be read by you.
- **Authenticated Sessions**: Strict route protection for all user data.
- **Data Export**: Complete control over your data with CSV and PDF export options.

## 🛠️ Technology Stack

- **Backend**: [Laravel 13](https://laravel.com)
- **Frontend Logic**: [Alpine.js](https://alpinejs.dev)
- **Styling**: [Tailwind CSS v4](https://tailwindcss.com)
- **Testing**: [Pest v4](https://pestphp.com)
- **Developer Experience**: Proudly built with **Laravel Boost** and agentic AI best practices.

## 📄 License

The MindfulSpace application is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
