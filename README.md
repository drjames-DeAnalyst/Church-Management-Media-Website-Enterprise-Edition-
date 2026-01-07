DRWEB Church Management System — Offline Prototype (Enterprise Edition)

What this is

A full-stack, offline-ready Church Management & Media Website built with PHP, MySQL, HTML, inline CSS, and JavaScript for local development, demos, and portfolio use. The system simulates real church operations including member management, sermons, events, blogs, prayer & counselling, online giving (Paystack sandbox), media gallery, live streaming embeds, and a full admin dashboard.

This project is designed for XAMPP localhost usage and showcases professional backend architecture suitable for churches, ministries, and faith-based organizations.

⚠️ NOT for direct production deployment without hardening.


---

Core Features Overview

Public Website

Home, About, Ministries

Sermons (Audio, Video, Text)

Events & Programs

Blog / Devotionals

Media Gallery

Live Service Streaming (YouTube/Facebook embed)

Contact & Prayer Request


Member System

Gmail-only registration

Strong password rules

CAPTCHA support (Phase 1)

Member dashboard

Prayer requests

Counselling booking

Online giving

Donation history

Email notifications


Admin System

Secure admin dashboard

Member management

Sermon management

Blog CMS

Event management

Prayer & counselling moderation

Donation & finance dashboard

Media gallery upload

Email notification engine



---

Technology Stack

PHP (procedural, helpers)

MySQL (InnoDB)

HTML5 (semantic)

Inline & internal CSS

JavaScript (basic interactivity)

PHPMailer (SMTP email)

Paystack (sandbox ready)

XAMPP (Apache + MySQL)



---

Project Folder Structure

drweb_church/
│
├── admin/
│   ├── dashboard.php
│   ├── manage_sermons.php
│   ├── manage_events.php
│   ├── manage_blogs.php
│   ├── manage_prayers.php
│   ├── manage_counselling.php
│   ├── manage_donations.php
│   ├── manage_media.php
│
├── includes/
│   ├── db.php
│   ├── helpers.php
│   ├── email.php
│   ├── header.php
│   ├── footer.php
│
├── assets/
│   ├── images/
│   ├── sermons/
│
├── auth/
│   ├── login_register.php
│   ├── logout.php
│
├── index.php
├── sermons.php
├── events.php
├── blog.php
├── prayer.php
├── counselling.php
├── give.php
├── donations.php
├── gallery.php
├── live.php
├── member_dashboard.php
├── paystack_init.php
├── paystack_verify.php
├── drweb_church.sql
├── phase2_update.sql
├── phase3_update.sql
├── phase4_update.sql
└── README.md


---

Setup (Exact Steps)

1️⃣ Install XAMPP

Download and install XAMPP

Start Apache and MySQL from XAMPP Control Panel


2️⃣ Create Project Folder

C:\xampp\htdocs\drweb_church\

3️⃣ Copy Files

Copy all PHP files and folders into the directory above


4️⃣ Create Database

Open browser: http://localhost/phpmyadmin

Create database named:


drweb_church

5️⃣ Import SQL Files (IN ORDER)

1. Import drweb_church.sql


2. Import phase2_update.sql


3. Import phase3_update.sql


4. Import phase4_update.sql



Ensure tables are created successfully.


---

Running the System

Public Website

http://localhost/drweb_church/

Member Registration

http://localhost/drweb_church/auth/login_register.php

Admin Dashboard

http://localhost/drweb_church/admin/dashboard.php

(Default admin credentials should be created manually in the database or via Phase 1 setup.)


---

Online Giving (Paystack Setup)

Replace YOUR_PAYSTACK_SECRET_KEY in:

paystack_init.php

paystack_verify.php


Use Paystack test keys only on localhost



---

Email Notifications Setup

Open /includes/email.php

Replace:

SMTP email

App password



Uses PHPMailer with Gmail SMTP.


---

Security Notes (MUST FOLLOW FOR PRODUCTION)

Do NOT deploy as-is to live server

Use HTTPS only

Restrict DB user privileges

Enable CSRF protection

Add rate-limiting

Sanitize all file uploads

Store Paystack keys securely

Implement role-based access control

Add audit logging



---

Quick Testing Checklist

Start Apache & MySQL

Import all SQL files

Register a new member

Login as member

Submit prayer & counselling request

Create sermon, blog, and event (admin)

Upload media

Test donation (sandbox)

Verify admin dashboards update correctly



---

Next Enhancements You Can Ask For

Multi-branch church support

SMS notifications

Mobile app API backend

Attendance tracking

Multi-language support

SaaS church platform



---

Author

DR WEB INSTITUTE
Full-Stack Web Development & Training
Nigeria


---

© 2026 DR WEB INSTITUTE. All rights reserved.