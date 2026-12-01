<div align="center">

# ReliefGrid - Flood Relief & Disaster Management System 🚨

**A centralized, role-based web platform for flood relief coordination, shelter tracking, resource inventory, and emergency rescue management—developed by a four-member team using an MVC-inspired modular architecture.**

![Type](https://img.shields.io/badge/Type-Academic%20Course%20Project-0d6efd?style=flat-square)
![Course](https://img.shields.io/badge/Course-CSC%203215%20%7C%20Group%204-0a58ca?style=flat-square)
![Architecture](https://img.shields.io/badge/Architecture-MVC%20Modular-198754?style=flat-square)
![Frontend](https://img.shields.io/badge/Frontend-HTML5%20%7C%20CSS3%20%7C%20JS-e34f26?style=flat-square)
![Backend](https://img.shields.io/badge/Backend-PHP%208%2B%20(XAMPP)-777bb4?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-28a745?style=flat-square)

**Quick Links:** [Team Allocation](#-team--module-allocation) · [Folder Structure](#-repository-structure) · [PHP Validation](#-server-side-php-validation) · [Run Locally](#-how-to-run-locally-xampp) · [Git Workflow](#-git-workflow-for-team-members)

</div>

---

During severe flood crises in Bangladesh, relief operations often suffer from fragmented communication between field teams, shelter coordinators, supply handlers, and affected citizens. **ReliefGrid** solves this bottleneck by unifying four specialized operational portals into a single web system with strict client-side and server-side validation, clean separation of concerns, and isolated module workspaces for parallel team development.

---

## 📑 Table of Contents

- [Overview](#overview)
- [Problem Statement](#problem-statement)
- [Objectives](#objectives)
- [User Roles](#user-roles)
- [Team & Module Allocation](#-team--module-allocation)
- [Key Features](#key-features)
- [Tech Stack](#tech-stack)
- [Server-Side PHP Validation](#-server-side-php-validation)
- [Repository Structure](#-repository-structure)
- [How to Run Locally (XAMPP)](#-how-to-run-locally-xampp)
- [Git Workflow for Team Members](#-git-workflow-for-team-members)
- [Testing & Verification](#testing--verification)
- [License](#license)

---

## Overview

**ReliefGrid - Flood Relief & Disaster Management System** is developed for **CSC 3215: Web Technologies (Group 4)** at the **Department of Computer Science & Engineering, American International University-Bangladesh (AIUB)**.

The project transitions from static frontend prototypes into a structured **MVC-inspired PHP web application** (`control/`, `css/`, `images/`, `js/`, `uploads/`, `view/`, and root `index.php`) where every user module resides in its own dedicated subfolder (`admin/`, `shelter/`, `inventory/`, `emergency/`).

---

## Problem Statement

- **Decentralized Relief Tracking:** Manual coordination across shelters, relief warehouses, and rescue teams causes delays during active flood emergencies.
- **Unverified Emergency & Admin Entries:** Lack of strict input validation leads to incomplete victim requests, invalid contact details, and unauthorized administrative access.
- **Collaborative Codebase Conflicts:** Multiple developers working simultaneously on shared root directories risk overwriting each other's forms, styles, and backend controllers.

---

## Objectives

1. Provide a unified landing portal (`view/home.php`) and role-based login gateway (`view/login.php`) for four distinct user categories.
2. Enforce dual-layer validation combining instant **JavaScript client-side checks** with robust **PHP server-side validation** (`control/`).
3. Organize the entire codebase into an **MVC folder hierarchy** with isolated module subfolders so faculty and teammates can inspect or extend each module independently.
4. Maintain clean version control using dedicated Git branches (`admin`, `shelter`, `inventory`, `emergency`) merged into `main` via Pull Requests.

---

## User Roles

| Role | Core Responsibilities | Portal Entry |
| :--- | :--- | :--- |
| **1. System Admin** | Oversees platform governance, verifies regional jurisdictions, authorizes admin tokens, and manages system-wide workflows. | `view/admin/admin_registration.php` |
| **2. Shelter & Volunteer Manager** | Tracks active flood shelters, monitors bed/capacity limits, and assigns field volunteers. | `view/shelter/shelter_registration.php` |
| **3. Relief Inventory Handler** | Manages relief stock levels, tracks incoming donations, and coordinates supply distribution. | `view/inventory/inventory_registration.php` |
| **4. Emergency Request Victim** | Submits urgent rescue requests, emergency location alerts, and immediate relief needs. | `view/emergency/emergency_registration.php` |

---

## 👥 Team & Module Allocation

| No. | Module / Role | Team Member | GitHub | Git Branch | Dedicated Subfolders | Status |
| :---: | :--- | :--- | :--- | :--- | :--- | :--- |
| **01** | **System Admin & Core MVC** | **Ishmam Mubtasim** | [@ismmmx](https://github.com/ismmmx) | `admin` | `control/admin/`, `view/admin/`, `css/admin/`, `js/admin/`, `uploads/admin/` | ✅ MVC + PHP Validation Complete |
| **02** | **Shelter & Volunteer Manager** | **Tanmay Roy Rony** | [@tonmoyos](https://github.com/tonmoyos) | `shelter` | `control/shelter/`, `view/shelter/`, `css/shelter/`, `js/shelter/`, `uploads/shelter/` | 🔄 Frontend Ready · PHP In Progress |
| **03** | **Relief Inventory Handler** | **Sanjida Affrin Bristi** | [@sanjidaaffrinbristi](https://github.com/sanjidaaffrinbristi) | `inventory` | `control/inventory/`, `view/inventory/`, `css/inventory/`, `js/inventory/`, `uploads/inventory/` | 🔄 Frontend Ready · PHP In Progress |
| **04** | **Emergency Request Victim** | **Progma Hossain** | [@progmahossain-stack](https://github.com/progmahossain-stack) | `emergency` | `control/emergency/`, `view/emergency/`, `css/emergency/`, `js/emergency/`, `uploads/emergency/` | 🔄 Frontend Ready · PHP In Progress |

---

## Key Features

- **Centralized Department Hub (`view/home.php`):** Responsive portal cards linking directly to each department's registration page, paired with an interactive JavaScript role-permission inspector (`onchange` / `onclick`) and national disaster helpline banner (`1090 / 999`).
- **Role-Based System Login (`view/login.php` & `control/login_control.php`):** Validates user email, password length, and authorized system role (`admin`, `shelter`, `inventory`, `emergency`) before routing to `view/submit.php`.
- **System Admin Registration (`view/admin/admin_registration.php` & `control/admin/admin_registration_control.php`):** Full 11-field registration workflow featuring age verification (`18+`), Bangladeshi phone format check (`01XXXXXXXXX`), `ADMIN` prefix authorization token validation, and MIME-verified identity proof upload (`PDF`, `JPG`, `PNG`) saved to `uploads/admin/`.
- **Input Sanitization & Retention:** Preserves user-entered values on validation failure using `trim()` and `htmlspecialchars()` while displaying clear inline error messages.

---

## Tech Stack

| Layer | Technologies Used |
| :--- | :--- |
| **Structure & Views** | HTML5, PHP 8+ (`view/*.php`) |
| **Styling & Layout** | CSS3, Flexbox, CSS Grid (`css/*.css`) |
| **Client-Side Scripting** | Vanilla JavaScript ES6+ (`js/*.js`) |
| **Server-Side Logic** | PHP Form Handling & Validation (`control/*.php`) |
| **Local Server Environment** | XAMPP (Apache Web Server) |
| **Version Control** | Git & GitHub (Branch-per-Module + Pull Requests) |

---

## 🔒 Server-Side PHP Validation

All implemented PHP controllers follow standard server-side validation practices using built-in PHP functions:

| Controller File | Predefined PHP Functions Used | Validation Rules Enforced |
| :--- | :--- | :--- |
| `control/login_control.php` | `isset()`, `trim()`, `empty()`, `filter_var()`, `strlen()`, `in_array()` | Required & valid email format; password $\ge 6$ characters; valid role selection from whitelist; redirects to `view/submit.php`. |
| `control/admin/admin_registration_control.php` | `isset()`, `trim()`, `empty()`, `preg_match()`, `filter_var()`, `strtotime()`, `date()`, `strlen()`, `in_array()`, `str_starts_with()`, `mime_content_type()`, `move_uploaded_file()` | Letters-only name; valid email; 11-digit BD mobile (`01XXXXXXXXX`); age $\ge 18$ years; password $\ge 6$ chars & confirm match; region $\ge 3$ chars; valid gender; token starting with `ADMIN`; verified `PDF/JPG/PNG` file MIME type; address $\ge 10$ chars. |

---

## 📂 Repository Structure

```text
reliefgrid-disaster-management-system/
├── control/                                      # Server-side PHP controllers & validation logic
│   ├── login_control.php                         # Login form server-side validation
│   ├── admin/
│   │   └── admin_registration_control.php        # System Admin server-side validation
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
├── js/                                           # Client-side JavaScript validation & interactivity
│   ├── index.js
│   ├── login.js
│   ├── admin/
│   │   └── admin_registration.js
│   ├── emergency/
│   │   └── emergency_registration.js
│   ├── inventory/
│   │   └── inventory_registration.js
│   └── shelter/
│       └── shelter_registration.js
├── uploads/                                      # Validated uploaded documents categorized by role
│   ├── admin/
│   ├── emergency/
│   ├── inventory/
│   └── shelter/
├── view/                                         # Presentation layer (PHP pages)
│   ├── home.php                                  # Main landing page
│   ├── login.php                                 # System login page
│   ├── submit.php                                # Validation success confirmation page
│   ├── admin/
│   │   └── admin_registration.php
│   ├── emergency/
│   │   └── emergency_registration.php
│   ├── inventory/
│   │   └── inventory_registration.php
│   └── shelter/
│       └── shelter_registration.php
├── index.php                                     # Root entry point (redirects to view/home.php)
├── LICENSE                                       # MIT License
└── README.md                                     # Project documentation
