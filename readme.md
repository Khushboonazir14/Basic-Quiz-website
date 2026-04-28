# PHP Quiz Website

A simple PHP + MySQL based Quiz Application with admin question management, user quiz interface, scoring system, and basic timer functionality.

---

## Features

- Admin can add quiz questions
- Questions stored in MySQL database
- Dynamic quiz generation for users
- Multiple choice questions (MCQ)
- Score calculation system
- JavaScript timer with auto-submit
- Delete questions from admin panel

---

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript (setInterval timer)
- XAMPP (Local server)

---

## Project Structure

- `db.php` → Database connection
- `add_question.php` → Admin panel to add & manage questions
- `quiz.php` → User quiz page
- `result.php` → Score calculation page
- `delete.php` → Delete question from database
- `css/style.css` → Basic styling

---

## Database Structure

### Table: questions

- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- question (TEXT)
- option1 (VARCHAR)
- option2 (VARCHAR)
- option3 (VARCHAR)
- option4 (VARCHAR)
- correct_answer (VARCHAR)

---

## How It Works

### 1. Admin Side
- Admin adds questions using a form
- Data is stored in MySQL database
- Admin can view and delete questions

### 2. User Side
- User opens quiz page
- Questions are fetched dynamically from database
- User selects answers and submits quiz

### 3. Result System
- Submitted answers are compared with correct answers
- Score is calculated and displayed

### 4. Timer System
- JavaScript countdown timer (60 seconds)
- Quiz auto-submits when time ends
