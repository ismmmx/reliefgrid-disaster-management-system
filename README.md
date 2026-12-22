<div align="center">

# 🚨 ReliefGrid — Disaster Management System
### Flood Relief & Emergency Response Coordination Platform

**A centralized, role-based web platform for flood relief coordination, shelter tracking, resource inventory, and emergency rescue management—developed by a four-member team using an MVC-inspired modular architecture.**

![Type](https://img.shields.io/badge/Type-Academic%20Course%20Project-0d6efd?style=flat-square)
![Course](https://img.shields.io/badge/Course-CSC%203215%20%7C%20Group%2003-0a58ca?style=flat-square)
![Architecture](https://img.shields.io/badge/Architecture-MVC%20Modular-198754?style=flat-square)
![Frontend](https://img.shields.io/badge/Frontend-HTML5%20%7C%20CSS3%20%7C%20JS-e34f26?style=flat-square)
![Backend](https://img.shields.io/badge/Backend-PHP%208%2B%20%7C%20MySQL%20(XAMPP)-777bb4?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-28a745?style=flat-square)

**Quick Links:** [Team Allocation](#-team--module-allocation) · [Folder Structure](#-repository-structure) · [PHP & AJAX Architecture](#-server-side-php--ajax-architecture) · [Run Locally](#-how-to-run-locally-xampp) · [Git Workflow](#-git-workflow-for-team-members)

</div>

---

During severe flood crises in Bangladesh, relief operations often suffer from fragmented communication between field teams, shelter coordinators, supply handlers, and affected citizens. **ReliefGrid** solves this bottleneck by unifying four specialized operational portals into a single web system with strict client-side and server-side validation, prepared database queries, AJAX/JSON live search, clean MVC-inspired separation of concerns, and isolated module workspaces for parallel team development.

---

## 📑 Table of Contents

- [Overview](#overview)
- [Problem Statement](#problem-statement)
- [Objectives](#objectives)
- [User Roles](#user-roles)
- [Team & Module Allocation](#-team--module-allocation)
- [Key Features](#key-features)
- [Tech Stack](#tech-stack)
- [Server-Side PHP & AJAX Architecture](#-server-side-php--ajax-architecture)
- [Repository Structure](#-repository-structure)
- [How to Run Locally (XAMPP)](#-how-to-run-locally-xampp)
- [Git Workflow for Team Members](#-git-workflow-for-team-members)
- [Testing & Verification](#testing--verification)
- [License](#license)

---

## Overview

**ReliefGrid — Flood Relief & Disaster Management System** is developed for **CSC 3215: Web Technologies (Group 03)** at the **Department of Computer Science & Engineering, American International University-Bangladesh (AIUB)**.

The project implements a structured **MVC-inspired PHP & MySQL web application** (`control/`, `css/`, `images/`, `js/`, `model/`, `uploads/`, `view/`, and root `index.php`) aligned with course coding guidelines, where processing controllers are separated from view templates and each role module has dedicated subfolders (`admin/`, `shelter/`, `inventory/`, `emergency/`).

---

## Problem Statement

- **Decentralized Relief Tracking:** Manual coordination across shelters, relief warehouses, and rescue teams causes delays during active flood emergencies.
- **Unverified Emergency & Admin Entries:** Lack of strict input validation leads to incomplete victim requests, invalid contact details, and unauthorized administrative access.
- **Collaborative Codebase Conflicts:** Multiple developers working simultaneously on shared root directories risk overwriting each other's forms, styles, and backend controllers.

---

## Objectives

1. Provide a unified landing portal (`view/home.php`) and role-based login gateway (`view/login.php`) for four distinct user categories.
2. Enforce dual-layer validation combining instant **JavaScript client-side checks** with robust **PHP server-side validation** (`control/`).
3. Follow an **MVC-inspired folder hierarchy** (`model/db.php`, `control/`, `view/`) with isolated module subfolders so faculty and teammates can inspect or extend each module cleanly.
4. Use sessions, cookies, prepared statements, and AJAX/JSON endpoints for authenticated workflows, profile management, and live directory search.
5. Maintain clean version control using dedicated Git branches (`admin`, `shelter`, `inventory`, `emergency`) merged into `main` via Pull Requests.

---

## User Roles

| Role | Core Responsibilities | Portal Entry |
| :--- | :--- | :--- |
| **1. System Admin** | Oversees platform governance, verifies regional jurisdictions, authorizes admin tokens, manages admin accounts (CRUD), and searches records via AJAX/JSON. | `view/admin/admin_registration.php` & `view/admin/admin_dashboard.php` |
| **2. Shelter & Volunteer Manager** | Tracks active flood shelters, monitors bed/capacity limits, and assigns field volunteers. | `view/shelter/shelter_registration.php` |
| **3. Relief Inventory Handler** | Manages relief stock levels, tracks incoming donations, and coordinates supply distribution. | `view/inventory/inventory_registration.php` |
| **4. Emergency Request Victim** | Submits urgent rescue requests, emergency location alerts, and immediate relief needs. | `view/emergency/emergency_registration.php` |

---

## 👥 Team & Module Allocation

| No. | Module / Role | Team Member | GitHub | Git Branch | Dedicated Subfolders | Status |
| :---: | :--- | :--- | :--- | :--- | :--- | :--- |
| **01** | **System Admin & Core MVC** | **Ishmam Mubtasim** | [@ismmmx](https://github.com/ismmmx) | `admin` | `control/admin/`, `view/admin/`, `css/admin/`, `js/admin/`, `uploads/admin/` | ✅ MVC + CRUD + AJAX Search Complete |
| **02** | **Shelter & Volunteer Manager** | **Tanmay Roy Rony** | [@tonmoyos](https://github.com/tonmoyos) | `shelter` | `control/shelter/`, `view/shelter/`, `css/shelter/`, `js/shelter/`, `uploads/shelter/` | 🔄 Frontend Ready · Backend In Progress |
| **03** | **Relief Inventory Handler** | **Sanjida Affrin Bristi** | [@sanjidaaffrinbristi](https://github.com/sanjidaaffrinbristi) | `inventory` | `control/inventory/`, `view/inventory/`, `css/inventory/`, `js/inventory/`, `uploads/inventory/` | 🔄 Frontend Ready · Backend In Progress |
| **04** | **Emergency Request Victim** | **Progma Hossain** | [@progmahossain-stack](https://github.com/progmahossain-stack) | `emergency` | `control/emergency/`, `view/emergency/`, `css/emergency/`, `js/emergency/`, `uploads/emergency/` | 🔄 Frontend Ready · Backend In Progress |

---

## Key Features

- **Centralized Department Hub (`view/home.php`):** Responsive portal cards linking directly to each department's registration page, paired with an interactive JavaScript role-permission inspector (`onchange` / `onclick`) and national disaster helpline banner (`1090 / 999`).
- **Role-Based Authentication & Session/Cookie Support (`view/login.php`, `control/login_control.php`, `control/logout_control.php`):** Authenticates users, manages PHP sessions, tracks visit timestamps via cookies, and handles clean logout/session teardown.
- **System Admin Registration (`view/admin/admin_registration.php` & `control/admin/admin_registration_control.php`):** Full registration workflow featuring age verification (`18+`), Bangladeshi phone format check (`01XXXXXXXXX`), `ADMIN` prefix authorization token validation, password confirmation, and MIME/extension-verified identity proof upload (`PDF`, `JPG`, `PNG`, `AVIF`) saved under `uploads/admin/`.
- **System Admin Dashboard & CRUD (`control/admin/admin_dashboard_control.php` & `view/admin/admin_dashboard.php`):** Separated controller and view files supporting session/role access guard, cookie visit tracking, profile read/update, file re-upload, and confirmed account deletion via `mydb` prepared statements.
- **AJAX + JSON Live Directory Search (`control/admin/admin_search_control.php` & `js/admin/admin_search.js`):** Real-time search across fields (`all`, `fullname`, `email`, `phone`, `region`, `gender`, `secret_key`) without page reloads, returning structured JSON responses.
- **Refined Navigation & Action Button Styling (`css/admin/admin_registration.css`):** Distinct visual styling separating standard navigation links, danger/logout actions (red styling), and form action buttons cleanly across registration and dashboard views.

---

## Tech Stack

| Layer | Technologies Used |
| :--- | :--- |
| **Structure & Views** | HTML5, PHP 8+ (`view/*.php`) |
| **Styling & Layout** | CSS3, Flexbox, CSS Grid (`css/*.css`) |
| **Client-Side Scripting** | Vanilla JavaScript ES6+ (`js/*.js`), AJAX (`XMLHttpRequest` / Fetch) & JSON |
| **Server-Side Logic** | PHP Controllers, Sessions, Cookies & Prepared Statements (`control/*.php`, `model/db.php`) |
| **Database** | MySQL / MariaDB (via XAMPP) |
| **Local Server Environment** | XAMPP (Apache & MySQL) |
| **Version Control** | Git & GitHub (Branch-per-Module + Pull Requests) |

---

## 🔒 Server-Side PHP & AJAX Architecture

Controllers and database helpers enforce input validation, session protection, and parameterized queries:

| File | Responsibility | Key Mechanisms & Rules |
| :--- | :--- | :--- |
| `model/db.php` | Database connection & CRUD queries | `mydb` class (`openConn()`, `closeConn()`) with prepared statements (`prepare()`, `bind_param()`, `execute()`) and `password_hash()` / `password_verify()`. |
| `control/login_control.php` | Login validation & session setup | Validates email, password, and role; starts session and routes authenticated users appropriately. |
| `control/logout_control.php` | Session cleanup & redirect | Clears session data/cookies, destroys session, and redirects to login. |
| `control/admin/admin_registration_control.php` | Admin registration validation & upload | Validates name, email, 11-digit BD phone (`01XXXXXXXXX`), `18+` DOB, password & confirmation, region (`>= 3` chars), gender, `ADMIN` token prefix, address (`>= 10` chars), and `PDF/JPG/PNG/AVIF` file upload (`<= 2 MB`). |
| `control/admin/admin_dashboard_control.php` | Admin dashboard session, cookie & CRUD | Enforces `admin` session/role check, updates/reads `admin_last_visit` cookie, handles profile update & file replacement, and processes account deletion. |
| `control/admin/admin_search_control.php` | AJAX/JSON live search endpoint | Checks `admin` session/role, sanitizes `searchkey` and `field` against an allowlist, queries `mydb`, and outputs JSON (`application/json`). |

---

## 📂 Repository Structure

```text
reliefgrid-disaster-management-system/
├── control/                                      # Server-side PHP controllers & validation logic
│   ├── login_control.php                         # Login form processing & session initialization
│   ├── logout_control.php                        # Session destruction & logout handler
│   ├── admin/
│   │   ├── admin_dashboard_control.php           # Admin dashboard session, cookie & CRUD logic
│   │   ├── admin_registration_control.php        # System Admin registration & upload validation
│   │   └── admin_search_control.php              # AJAX/JSON live search endpoint for admins
│   ├── emergency/
│   │   └── emergency_registration_control.php    # Emergency Victim controller (Team Member 4)
│   ├── inventory/
│   │   └── inventory_registration_control.php    # Inventory Handler controller (Team Member 3)
│   └── shelter/
│       └── shelter_registration_control.php      # Shelter Manager controller (Team Member 2)
├── css/                                          # Modular external stylesheets
│   ├── index.css
│   ├── login.css
│   ├── admin/
│   │   └── admin_registration.css
│   ├── emergency/
│   │   └── emergency_registration.css
│   ├── inventory/
│   │   └── inventory_registration.css
│   └── shelter/
│       └── shelter_registration.css
├── images/                                       # Project images and icons
├── js/                                           # Client-side JavaScript validation & AJAX
│   ├── index.js
│   ├── login.js
│   ├── admin/
│   │   ├── admin_registration.js
│   │   └── admin_search.js
│   ├── emergency/
│   │   └── emergency_registration.js
│   ├── inventory/
│   │   └── inventory_registration.js
│   └── shelter/
│       └── shelter_registration.js
├── model/                                        # Database access layer
│   └── db.php                                    # mydb connection & prepared-statement methods
├── uploads/                                      # Validated uploaded documents categorized by role
│   ├── admin/
│   ├── emergency/
│   ├── inventory/
│   └── shelter/
├── view/                                         # Presentation layer (PHP view templates)
│   ├── home.php                                  # Main landing page
│   ├── login.php                                 # System login page
│   ├── submit.php                                # Submission / confirmation page
│   ├── admin/
│   │   ├── admin_dashboard.php                   # System Admin dashboard view
│   │   └── admin_registration.php                # System Admin registration view
│   ├── emergency/
│   │   └── emergency_registration.php
│   ├── inventory/
│   │   └── inventory_registration.php
│   └── shelter/
│       └── shelter_registration.php
├── index.php                                     # Root entry point (redirects to view/home.php)
├── LICENSE                                       # MIT License
└── README.md                                     # Project documentation
