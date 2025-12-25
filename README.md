# ☕ Kopi Senja POS System

<div align="center">
  <img src="public/assets/images/logos/favicon.png" alt="logo" width="100" />
  <br/>
  <h3>Modern Point of Sales Application</h3>
  
  <p>
    <a href="https://laravel.com">
      <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel" />
    </a>
    <a href="https://getbootstrap.com">
      <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap" alt="Bootstrap" />
    </a>
    <a href="https://mysql.com">
      <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql" alt="MySQL" />
    </a>
  </p>
</div>

<br/>

## 📖 About The Project

**Kopi Senja** is a comprehensive, web-based Point of Sale application designed for coffee shops and cafes. It streamlines the ordering process with a modern, touch-friendly interface for cashiers and a powerful dashboard for administrators to track sales and manage menus.

Built with **Laravel 12**, it features a robust backend, real-time calculation logic, and a dynamic receipt printing system that adapts to store configurations.

<details>
<summary>📸 View Screenshots</summary>
<br>
<!-- Add screenshots here -->
<p align="center">
  <b>POS Interface</b><br>
  (Add screenshot of POS page here)
  <br><br>
  <b>Admin Dashboard</b><br>
  (Add screenshot of Dashboard here)
</p>
</details>

## ✨ Key Features

-   **🛒 Dynamic POS Interface**:
    -   Filter by Food, Drink, Snack categories.
    -   **Variant System**: Support for Size (Regular/Medium/Large), Sambal Types, and Spiciness Levels with flexible pricing adjustments.
    -   Real-time Cart calculation with Tax.
-   **🧾 Smart Receipt Printing**:
    -   Generates thermal-printer friendly receipts (80mm).
    -   **Dynamic Footer**: Automatically includes configured Wi-Fi SSID & Password on the receipt.
-   **📊 Admin Dashboard**:
    -   Real-time summary of Daily Revenue, Orders, and Active Menus.
    -   Interactive **Sales Chart** (Last 30 Days) to track performance.
    -   Recent Transactions log.
-   **⚙️ System Configuration**:
    -   Manage Store Name, Address, Tax Percentage, and Wi-Fi credentials directly from the Admin Panel without touching code.
-   **📱 Responsive Design**: Optimized for desktops and tablets.

## 🛠️ Tech Stack

-   **Backend**: Laravel 12 (PHP 8.2+)
-   **Frontend**: Blade Templates, Bootstrap 5 (Modernize Admin Template), Vanilla JavaScript
-   **Database**: MySQL
-   **Icons**: Bootstrap Icons & Tabler Icons
-   **Charts**: ApexCharts

## 🚀 Installation Guide

Follow these steps to set up the project locally:

1.  **Clone the Repository**

    ```bash
    git clone https://github.com/yourusername/pos-app.git
    cd pos-app
    ```

2.  **Install Dependencies**

    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**
    Copy the `.env` file and generate the application key:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    _Configure your database credentials in the `.env` file._

4.  **Database Setup**
    Run migrations and seed the database with default data (Menus, Users, Settings):

    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Run the Application**
    Start the development server and asset compiler:
    ```bash
    npm run build
    php artisan serve
    ```
    Access the app at `http://127.0.0.1:8000`

## 👤 Default Accounts

The seeder creates the following accounts for testing:

| Role        | Email                 | Password   | Access                       |
| :---------- | :-------------------- | :--------- | :--------------------------- |
| **Admin**   | `admin@example.com`   | `password` | Dashboard, Reports, Settings |
| **Cashier** | `cashier@example.com` | `password` | POS Interface                |

---

<p align="center">
  Start your coffee shop journey with <b>Kopi Senja</b> ☕
</p>
