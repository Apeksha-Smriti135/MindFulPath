# 🌿 MindfulPath: Student Burnout Predictor

A Full-Stack Wellness Portal built for hackathons to help students identify academic burnout before it happens.

## 🚀 Features
- **Smart Burnout Algorithm**: Calculates risk based on Sleep, Study Hours, and Stress levels.
- **Dynamic Visualization**: Interactive trend lines using **Chart.js**.
- **Secure Authentication**: User registration and login with **BCRYPT** password hashing.
- **Zen UI**: A calming, animated interface with floating "Windows-style" bubble effects.
- **Resource Hub**: Personalized suggestions based on wellness data.

## 🛠️ Tech Stack
- **Frontend**: HTML5, CSS3 (Custom Animations), JavaScript (ES6)
- **Backend**: PHP 8.x
- **Database**: MySQL (WampServer)
- **Library**: [Chart.js](https://www.chartjs.org)

## 📋 Installation (WampServer)
1. Clone the repository into your `C:/wamp64/www/` folder.
2. Open **phpMyAdmin** and create a database named `burnout_db`.
3. Import the following tables (SQL provided in `database.sql` or use the schema below):
   ```sql
   CREATE TABLE users (...);
   CREATE TABLE assessments (...);
