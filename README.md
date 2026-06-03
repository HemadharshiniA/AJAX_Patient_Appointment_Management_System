# Patient Appointment Management System

## Project Overview

The Patient Appointment Management System is a web-based healthcare application developed using HTML, CSS, JavaScript (AJAX), PHP, and MySQL.

The system allows users to create, view, update, and delete patient appointments without reloading the page using AJAX requests.

---

## Features

### Create Appointment
- Add new patient appointments
- Validate required fields
- Validate email format
- Validate mobile number
- Prevent past date selection

### View Appointments
- Display all appointments in a table
- Fetch data dynamically using AJAX

### Update Appointment
- Edit existing appointment details
- Update appointment status
- Save changes without page refresh

### Delete Appointment
- Delete appointments using AJAX
- Confirmation popup before deletion

### Appointment Status Management
- Pending
- Confirmed
- Cancelled

### Security
- Session-based CSRF Token Protection
- Prepared Statements to prevent SQL Injection
- Server-side Validation

### Business Rules
- Prevent double booking for the same doctor, date, and time
- Limit appointments per doctor per day
- Validate appointment dates

---

## Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript
- AJAX
- Fetch API

### Backend
- PHP

### Database
- MySQL

---

## Project Structure

```
ajax_healthcare/
│
├── index.html
├── app.js
├── api.php
├── config.php
├── database.sql
└── README.md
```

---

## AJAX Workflow

1. User submits form
2. JavaScript captures data
3. AJAX sends JSON data to PHP
4. PHP validates request
5. Data is stored in MySQL
6. Updated appointment list is fetched
7. UI refreshes without page reload

---

## Future Enhancements

- User Authentication
- Doctor Management Module
- Search and Filter Appointments
- Pagination
- Dashboard Analytics
- Email Notifications
- JWT Authentication

---

## Author

Hemadharshini A
