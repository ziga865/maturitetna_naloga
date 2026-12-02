# 📦 KERstocks — Inventory & Loan Management (high-school final project)

Web application for managing a stock of computer equipment (keyboards, mice, headphones …) and tracking who borrowed what. Made as my **matura final project** (maturitetna naloga).

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)

## ✨ Features

- 🔐 Login with sessions, forgotten-password page
- 📦 **Stock** — list of items with quantities, add / edit / remove
- 🔄 **Loan history** — who borrowed which item and when; admin can delete records
- 👤 **User management** — admin adds, edits and deletes users
- 📞 Contact page and landing page with product showcase

## 🗄️ Database

MySQL database `SCCStock` with 3 tables — `uporabniki` (users), `zaloga` (stock), `zgodovina_izposoj` (loan history). The SQL dump is in [`SQL/sccstock.sql`](SQL/sccstock.sql).

## 🚀 Run locally

1. Install [XAMPP](https://www.apachefriends.org/), copy the project folder into `C:\xampp\htdocs\`
2. Start **Apache** and **MySQL**
3. In phpMyAdmin create the database `SCCStock` and import `SQL/sccstock.sql`
4. Open `http://localhost/maturitetna_naloga/login.php`

## 📁 Structure

```
├── login.php / logout.php / pozabljeno_geslo.php
├── home.php, kontakt.php
├── zaloga.php (+ .js, .css)                 # stock
├── zgodovinaizposoj.php (+ .js, .css)       # loan history
├── upravljanje_uporabnikov.php (+ .js, .css)# user management
├── SQL/sccstock.sql                         # database dump
└── Slike/                                   # images
```

## 🔭 What I would improve today

- Hash passwords with `password_hash()` / `password_verify()`
- Move DB credentials into one config file
- Add CSRF protection to forms
