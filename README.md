# TaskFlow - Task Management System

A professional Task Management System built with Laravel. Organize, track, and complete your daily tasks with categories, due dates, and real-time filtering.

---

## 📋 Table of Contents

1. [Features](#features)
2. [Technology Stack](#technology-stack)
3. [Database Structure](#database-structure)
4. [Setup Instructions](#setup-instructions)
5. [How to Use](#how-to-use)
6. [Validation Rules](#validation-rules)
7. [Visual Indicators](#visual-indicators)
8. [Troubleshooting](#troubleshooting)
9. [Project Structure](#project-structure)
10. [Screenshots](#screenshots)

---

## Features

- ✅ Create, complete, undo, and delete tasks
- ✅ Tasks split into **Pending** and **Completed** sections
- ✅ Organize tasks by categories (Work, Personal, Study, Health, Shopping)
- ✅ Add new categories on the fly while creating tasks
- ✅ Due date tracking with **overdue highlighting** (red text and badge)
- ✅ Real-time filtering by category (no page reload needed)
- ✅ Sort tasks by due date (Earliest First / Latest First)
- ✅ Form validation (title required, no past dates allowed)
- ✅ Success flash messages after every action
- ✅ Confirmation modals for Complete, Undo, and Delete actions
- ✅ Professional, clean, and responsive UI with Bootstrap 5
- ✅ MySQL database with proper foreign key relationships

---

## Technology Stack

| Technology | Purpose |
|------------|---------|
| Laravel 12.x | Backend PHP Framework |
| MySQL | Database |
| Bootstrap 5 | Frontend styling |
| Font Awesome 6 | Icons |
| JavaScript | Real-time filtering & AJAX |
| AJAX | Add category without page reload |

---

## Database Structure

### Tables

**Categories Table**

| Column | Type | Description |
|--------|------|-------------|
| id | bigint (PK) | Auto-increment primary key |
| name | varchar(255) | Category name (Work, Personal, etc.) |
| created_at | timestamp | Auto-generated timestamp |
| updated_at | timestamp | Auto-generated timestamp |

**Tasks Table**

| Column | Type | Description |
|--------|------|-------------|
| id | bigint (PK) | Auto-increment primary key |
| title | varchar(255) | Task title (required) |
| description | text | Task description (optional) |
| category_id | bigint (FK) | Foreign key linking to categories.id |
| due_date | date | Task deadline |
| status | tinyint(1) | 0 = Pending, 1 = Completed |
| created_at | timestamp | Auto-generated timestamp |
| updated_at | timestamp | Auto-generated timestamp |

### Database Relationship
