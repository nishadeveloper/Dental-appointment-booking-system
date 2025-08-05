# DentalCare Appointment Booking System

Welcome to the DentalCare Appointment Booking System, a web-based application designed to manage dental appointments for users and administrators. This project allows users to book appointments, view their bookings, and enables admins to manage appointments with advanced features like status updates.

## Table of Contents
- [Features](#features)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Configuration](#configuration)
- [Contributing](#contributing)
- [License](#license)

## Features
- **User Features**:
  - User registration and login.
  - Book appointments with date, time, and phone number.
  - View and manage personal appointments on a dashboard.
- **Admin Features**:
  - Admin login with hardcoded credentials (`admin@gmail.com` / `admin123`).
  - Dashboard to view all appointments.
  - Add new appointments with auto-filled user ID (next available ID from users table).
  - Update appointment status (Approve/Reject) via action links.
  - Side navbar for navigation (Dashboard, Add Appointment, Logout).
- **Security**:
  - Session-based authentication.
  - Password hashing for user accounts.
  - Basic input sanitization.

## Prerequisites
- **Server**: XAMPP (Apache, MySQL, PHP 8.1.25 or higher)
- **Database**: MySQL
- **Web Browser**: Any modern browser (Chrome, Firefox, Edge)
- **Development Tools**: Text editor (e.g., VS Code), phpMyAdmin (included with XAMPP)

## Installation
1. **Clone or Download the Repository**:
   - Download the project files or clone the repository to `C:\xampp\htdocs\DENTEL`.

2. **Set Up the Database**:
   - Start XAMPP and launch phpMyAdmin (`http://localhost/phpmyadmin`).
   - Create a new database named `dental_appointment`.
   - Import the following SQL to set up the tables:

     ```sql
     CREATE TABLE users (
         id INT AUTO_INCREMENT PRIMARY KEY,
         name VARCHAR(100) NOT NULL,
         email VARCHAR(100) UNIQUE NOT NULL,
         password VARCHAR(255) NOT NULL,
         created_at DATETIME DEFAULT CURRENT_TIMESTAMP
     );

     CREATE TABLE appointments (
         id INT AUTO_INCREMENT PRIMARY KEY,
         user_id INT,
         date DATE,
         time TIME,
         phone VARCHAR(15),
         message TEXT,
         status VARCHAR(50),
         created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
         FOREIGN KEY (user_id) REFERENCES users(id)
     );

  