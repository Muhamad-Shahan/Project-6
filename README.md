# 🦁 PZIMS: Peshawar Zoo Information Management System

[![Stack](https://img.shields.io/badge/Stack-PHP%20%7C%20MySQL%20%7C%20HTML-blue)]()
[![Database](https://img.shields.io/badge/Database-Relational%20(3NF)-orange)]()

## 📋 Project Overview
**PZIMS** is a centralized web-based management system designed to digitize the operations of the Peshawar Zoo. Prior to this system, data regarding animals, ticket sales, and staff was maintained manually, leading to data redundancy and operational inefficiencies.

This project implements a **Relational Database Management System (RDBMS)** to handle CRUD operations for zoo entities, ensuring data integrity and 3rd Normal Form (3NF) compliance.

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3
* **Backend:** PHP (Native)
* **Database:** MySQL (MariaDB)
* **Server:** XAMPP / Apache

## 🗄️ Database Architecture
The system is built on a normalized schema with the following core entities:

| Entity | Description | Key Attributes |
| :--- | :--- | :--- |
| **🦁 Animal** | Tracks inventory of species. | `Species`, `Diet`, `HealthStatus` |
| **🎫 Ticket** | Manages revenue & visitor flow. | `EntryTime`, `Price`, `VisitorID` (FK) |
| **👨‍⚕️ Health** | Medical history for animals. | `Diagnosis`, `Medication`, `AnimalID` (FK) |
| **👷 Staff** | Employee payroll & roles. | `Position`, `Salary`, `Department` |

> **[📄 View Full Project Report & ERD](docs/PZIMS_Project_Report.docx)**

## 🚀 Installation & Setup
1.  **Clone the Repo:**
    ```bash
    git clone [https://github.com/Muhammad-Shahan/PZIMS-Zoo-Management-System.git](https://github.com/Muhammad-Shahan/PZIMS-Zoo-Management-System.git)
    ```
2.  **Setup Database:**
    * Open **PHPMyAdmin**.
    * Create a database named `pzims`.
    * Import `database/schema.sql`.
3.  **Configure:**
    * Ensure `src/db.php` matches your local server credentials.
4.  **Run:**
    * Place the `src` folder in your `htdocs` directory.
    * Visit `localhost/src/index.php`.

## 👥 Contributors
* **Muhammad Shahan Ibad** - *Database Design & Backend*
* **Syed Noor Hussain Shah** - *Frontend & Documentation*

---
*Developed for the Database Management Systems (DBMS) Course.*
