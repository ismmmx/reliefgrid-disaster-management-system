# ReliefGrid - Flood Relief & Disaster Management System 🚨

**Course:** CSC 3215: Web Technologies | **Group:** 4  
**Institution:** Department of Computer Science & Engineering (CSE), American International University-Bangladesh (AIUB)  
**Repository:** [github.com/ismmmx/reliefgrid-disaster-management-system](https://github.com/ismmmx/reliefgrid-disaster-management-system)

---

## Project Overview

**ReliefGrid** is a centralized, web-based flood relief and disaster management platform designed to streamline emergency coordination across four core operational roles: **System Administrators**, **Shelter & Volunteer Managers**, **Relief Inventory Handlers**, and **Emergency Victims**.

The application follows a clean **MVC-inspired modular folder structure** (`control/`, `css/`, `images/`, `js/`, `uploads/`, `view/`, and root `index.php`) with dedicated module subfolders so each team member's frontend and PHP backend logic remain organized, isolated, and easy to evaluate.

---

## System Users & Team Allocation

| Module No. | System Role | Assigned Team Member | GitHub Handle | Git Branch | Module Folder Path |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **01** | **System Admin** | **Ishmam Mubtasim** | `@ismmmx` | `admin` | `control/admin/`, `view/admin/`, `css/admin/`, `js/admin/` |
| **02** | **Shelter & Volunteer Manager** | **Tanmay Roy Rony** | `@tonmoyos` | `shelter` | `control/shelter/`, `view/shelter/`, `css/shelter/`, `js/shelter/` |
| **03** | **Relief Inventory Handler** | **Sanjida Affrin Bristi** | `@sanjidaaffrinbristi` | `inventory` | `control/inventory/`, `view/inventory/`, `css/inventory/`, `js/inventory/` |
| **04** | **Emergency Request Victim** | **Progma Hossain** | `@progmahossain-stack` | `emergency` | `control/emergency/`, `view/emergency/`, `css/emergency/`, `js/emergency/` |

---

## Project Folder Structure

```text
reliefgrid-disaster-management-system/
├── control/                                      # Server-side PHP form validation & business logic
│   ├── login_control.php                         # PHP validation for unified system login
│   ├── admin/
│   │   └── admin_registration_control.php        # PHP validation for System Admin registration
│   ├── emergency/
│   │   └── emergency_registration_control.php    # PHP validation for Emergency Victim requests
│   ├── inventory/
│   │   └── inventory_registration_control.php    # PHP validation for Inventory Handler registration
│   └── shelter/
│       └── shelter_registration_control.php      # PHP validation for Shelter Manager registration
├── css/                                          # External stylesheets organized by module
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
├── images/                                       # Static image assets
├── js/                                           # Client-side JavaScript validation & DOM interactivity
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
├── uploads/                                      # Validated user-uploaded files categorized by role
│   ├── admin/
│   ├── emergency/
│   ├── inventory/
│   └── shelter/
├── view/                                         # Presentation layer (PHP views)
│   ├── home.php                                  # Main landing page & department portal selector
│   ├── login.php                                 # Role-based system login page
│   ├── submit.php                                # Server-side validation confirmation page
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
