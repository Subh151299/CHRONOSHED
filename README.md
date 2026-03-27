# Smart Automated Time Table Generator System (CHRONOSHED)

A comprehensive PHP and MySQL-based web application to automate the scheduling and generation of timetables for educational institutions. The system includes features to manage teachers, subjects, lab classes, and teacher leaves, ensuring a conflict-free and optimized schedule.

## Features

- **Admin Dashboard**: Manage courses, subjects, classrooms, and teacher records.
- **Smart Generation**: Automated, conflict-free timetable generation algorithm.
- **Advanced Scheduling**: Support for lab class allocation with consecutive time slots.
- **Teacher Panel**: Dedicated portal for teachers to view schedules and manage leave requests.
- **Modern UI**: Clean, responsive, and glassmorphic user interface.

## Prerequisites

- Local Server Environment: XAMPP, WAMP, or LAMP stack.
- PHP 7.4 or higher
- MySQL Database

## Installation Guide

Follow these steps to set up the project locally:

1. **Clone or Download** the repository to your local machine.
2. **Move the Project**: Copy the `ttg` folder and paste it into your local server's root directory:
   - For XAMPP: `xampp/htdocs`
   - For WAMP: `wamp/www`
   - For LAMP: `/var/www/html`
3. **Set up the Database**:
   - Open PHPMyAdmin (`http://localhost/phpmyadmin`).
   - Create a new database named `timetable_db`.
   - Import the `timetable_db.sql` file (found inside the `SQL File` folder or the `ttg` folder).
4. **Run the Application**:
   - Open your browser and navigate to: `http://localhost/ttg`

## Default Credentials

### Admin Login
- **Username**: `admin`
- **Password**: `Test@123`

*(Note: Ensure you change these default credentials after the first login for better security.)*

## Contributing

Contributions are welcome! If you have suggestions or bug reports, feel free to open an issue or submit a pull request.
