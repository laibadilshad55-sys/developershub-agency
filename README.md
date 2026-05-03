# 🚀 DevelopersHub - Complete Agency Management Platform

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.1-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## 📋 Overview

**DevelopersHub** is a complete agency management platform that provides a professional website for digital agencies with both **Admin Panel** and **Client Portal**. It allows agencies to showcase services, manage portfolio, handle client inquiries, process bookings, and provide client support through tickets.

---

## ✨ Features

### 🏠 Main Website
- ✅ Responsive, modern design
- ✅ Services slider (Owl Carousel)
- ✅ Portfolio slider (Owl Carousel)
- ✅ Contact form with database storage
- ✅ Booking modal for appointments
- ✅ Project view modal (AJAX)

### 👑 Admin Panel
- ✅ Secure session-based authentication
- ✅ **Services Management** - Add, Edit, Delete services
- ✅ **Portfolio Management** - Add, Edit, Delete projects
- ✅ **Inquiries Management** - View, update status, delete
- ✅ **Bookings Management** - View, update status, delete
- ✅ **Support Tickets** - View client tickets, reply, change status
- ✅ **Users Management** - Add, Edit, Delete admin users
- ✅ **Role-Based Access Control** (Super Admin, Admin, Manager, Editor, Viewer)
- ✅ Dashboard with statistics
- ✅ Activity logs (recent inquiries & bookings)

### 👤 Client Portal
- ✅ Client registration & login
- ✅ Dashboard with stats
- ✅ **My Bookings** - View appointments, cancel if pending
- ✅ **My Projects** - View booked services as projects
- ✅ **Support Tickets** - Create, view, reply to tickets
- ✅ **Invoices** - View, download PDF, demo payment
- ✅ **Profile Management** - Update info, change password

### 🔒 Security Features
- ✅ Password hashing (`password_hash()`)
- ✅ Prepared statements (SQL injection prevention)
- ✅ XSS protection (`htmlspecialchars()`)
- ✅ Session-based authentication
- ✅ Role-based access control (RBAC)
- ✅ CSRF protection (on login)
- ✅ Rate limiting (on contact form)
- ✅ Secure file structure

---

## 🛠️ Technology Stack

| Layer | Technology |
|-------|------------|
| **Backend** | PHP 8.x (PDO) |
| **Database** | MySQL |
| **Frontend** | HTML5, CSS3, JavaScript, Bootstrap 5 |
| **Libraries** | jQuery, Owl Carousel, html2pdf |
| **Authentication** | Session-based + Password Hashing |
| **Icons** | Font Awesome 6 |

---

## 📊 Database Schema

| Table | Description |
|-------|-------------|
| `users` | Admin users (Super Admin, Admin, Manager, Editor, Viewer) |
| `clients` | Client portal users |
| `services` | Services offered by agency |
| `portfolio` | Project showcase |
| `inquiries` | Contact form messages |
| `bookings` | Client appointments |
| `support_tickets` | Client support requests |
| `ticket_replies` | Ticket conversation history |
| `client_invoices` | Payment invoices |

---

## 👥 Role-Based Access Control

| Role | Services | Portfolio | Inquiries | Bookings | Users |
|------|----------|-----------|-----------|----------|-------|
| **Super Admin** | Full CRUD | Full CRUD | Full CRUD | Full CRUD | Full CRUD |
| **Admin** | Full CRUD | Full CRUD | View + Status | View + Status | ❌ |
| **Manager** | Full CRUD | Full CRUD | View Only | View + Status | ❌ |
| **Editor** | Full CRUD | Full CRUD | ❌ | ❌ | ❌ |
| **Viewer** | View Only | View Only | ❌ | ❌ | ❌ |

---

## 🚀 Installation Guide

### Prerequisites
- XAMPP / WAMP with PHP 8.0+
- MySQL 5.7+
- Git (optional)

### Step 1: Clone Repository

Step 2: Database Setup
Open phpMyAdmin

Create database: developershub

Import developershub.sql file

Step 3: Configure Database
bash
# Rename config file
cp config/db.php.example config/db.php

# Edit config/db.php with your credentials
php
$host = 'localhost';
$dbname = 'developershub';
$username = 'root';
$password = '';
Step 4: Start Server
Start Apache and MySQL in XAMPP

Access website: http://localhost/developershub-agency

Step 5: Login Credentials
Role	Username	Password
Super Admin	laiba_admin	admin123
Admin	ali_admin	admin123
Manager	sara_manager	admin123
Editor	hamza_editor	admin123
Viewer	fatima_viewer	admin123
Client	test@client.com	123456
📁 Project Structure
text
developershub-agency/
├── admin/               # Admin Panel (15+ files)
│   ├── login.php
│   ├── dashboard.php
│   ├── view_services.php
│   ├── view_portfolio.php
│   ├── view_inquiries.php
│   ├── view_bookings.php
│   ├── view_tickets.php
│   ├── view_users.php
│   └── sidebar.php
├── client/              # Client Portal (8+ files)
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── bookings.php
│   ├── projects.php
│   ├── tickets.php
│   ├── invoices.php
│   └── profile.php
├── app/                 # Backend Handlers
│   ├── contact_handler.php
│   └── booking_handler.php
├── assets/              # CSS, JS, Images
│   ├── css/
│   └── js/
├── config/              # Configuration
│   ├── db.php           (Not pushed - has passwords)
│   └── db.php.example   (Template)
├── backend/api/         # RESTful API endpoints
└── index.php            # Main Website
🔗 Access Points
Page	URL
Main Website	http://localhost/developershub-agency/
Admin Login	http://localhost/developershub-agency/admin/login.php
Client Login	http://localhost/developershub-agency/client/login.php
Client Register	http://localhost/developershub-agency/client/register.php

🎯 Features in Detail
1. Services Management
Add new services with title, description, icon, price, image

Edit existing services

Delete services

Dynamic display on homepage slider

2. Portfolio Management
Add projects with title, description, image

Edit and delete projects

Dynamic slider display on homepage

3. Booking System
Clients can book appointments

Select service, date, time

Admin can confirm/cancel bookings

Status tracking (pending, confirmed, cancelled, completed)

4. Support Ticket System
Clients create tickets with priority (low, medium, high, urgent)

Admin replies to tickets

Conversation history preserved

Status management (open, in_progress, resolved, closed)

5. Invoice System
View all invoices

Download PDF using html2pdf

Demo payment simulation

Payment status tracking

🔐 Security Implementation
Threat	Mitigation
SQL Injection	PDO Prepared Statements
XSS Attacks	htmlspecialchars()
Password Theft	password_hash() & password_verify()
Session Hijacking	Session validation on every page
Unauthorized Access	Role-based access control (RBAC)
CSRF	Tokens on login form
Brute Force	Rate limiting on contact form
🚀 Future Scope
Payment gateway integration (Stripe/PayPal)

Email notifications (PHPMailer)

Real-time chat between client and admin

Mobile application (API development)

Social media login for clients

Multi-language support

Advanced analytics dashboard

Bulk email/SMS campaigns

🤝 Contributing
Fork the repository

Create your feature branch (git checkout -b feature/AmazingFeature)

Commit your changes (git commit -m 'Add some AmazingFeature')

Push to the branch (git push origin feature/AmazingFeature)

Open a Pull Request

📄 License
This project is licensed under the MIT License - see the LICENSE file for details.
👩‍💻 Author
Laiba Dilshad

GitHub: @laibadilshad55-sys

🙏 Acknowledgments
Bootstrap 5 for UI components

Owl Carousel for sliders

Font Awesome for icons

html2pdf for PDF generation

📞 Contact
For any inquiries or support:

Email: info@developershub.com

Phone: 051-8447063

⭐ If you like this project, don't forget to give it a star on GitHub!

