# 🏛️ Neo Bank - Premium Online Banking System

Welcome to **Neo Bank**, a state-of-the-art Online Banking Management System. This project is designed with a "Neo-Premium" aesthetic, combining luxury design with robust financial functionality.

---

## 🚀 Step-by-Step Setup Guide (XAMPP)

Follow these simple steps to get the system running on your local computer:

### 1. Prepare the Workspace
*   **Download/Clone**: Get the project folder.
*   **Move to htdocs**: Copy the `Banking` folder and paste it into your XAMPP's `htdocs` directory.
    *   **Windows**: `C:\xampp\htdocs\Banking`
    *   **Mac**: `/Applications/XAMPP/xamppfiles/htdocs/Banking`

### 2. Start the Servers
*   Open the **XAMPP Control Panel**.
*   Click **Start** for both **Apache** and **MySQL**.

### 3. Setup the Database
*   Open your web browser and go to: `http://localhost/phpmyadmin`
*   **Create Database**: Click "New" on the left, type `online_banking_db`, and click **Create**.
*   **Import Table**:
    1. Click on `online_banking_db` from the list.
    2. Click the **Import** tab at the top.
    3. Click **Choose File** and select: `htdocs/Banking/sql/banking_system.sql`.
    4. Click **Import** at the bottom.

### 4. Check Connection (Optional)
*   The system works automatically with default XAMPP settings (Host: localhost, User: root, Password: empty).
*   If you changed your MySQL password, update it in `config/db.php`.

### 5. Start Banking!
*   **User Portal**: `http://localhost/Banking/index.php`
*   **Admin Portal**: `http://localhost/Banking/admin/login.php`

---

## 🏦 Feature Categories

### 👤 User Portal Features
*   **Secure Registration**: Get a unique 10-digit account number instantly.
*   **Dashboard**: Overview of balance, recent activities, and quick actions.
*   **Fund Transfer**: Send money to other Neo Bank users using their account number.
*   **Transaction History**: Track every penny with detailed logs.
*   **Bill Payments**: Pay your utility bills (Electricity, Water, Internet, etc.) directly from your balance.
*   **Loan Requests**: Apply for loans and check approval status.
*   **Notification Center**: Real-time alerts for all activities.
*   **Security Control**: Change your Transaction PIN and Password anytime.

### 👑 Admin Portal Features
*   **User Management**: View, edit, or delete any user account.
*   **Transaction Audit**: A master ledger of all transfers, deposits, and bill payments across the system.
*   **Loan Management**: Review loan applications and Approve or Reject them with one click.
*   **System Oversight**: Monitor total users and system-wide transactions.

---

## 📖 How to Perform Common Tasks

### How to Send Money (Transfer)
1. Log in to your **User Dashboard**.
2. Click on **Transfer Funds** in the sidebar.
3. Enter the **Receiver's Account Number** and the **Amount**.
4. Enter your **4-digit Transaction PIN** (Default is `1234`).
5. Click **Transfer Now** - the money is sent instantly!

### How to Pay a Bill
1. Go to the **Bill Payments** section.
2. Select the **Bill Type** (e.g., Electricity).
3. Enter the **Amount** and your **Transaction PIN**.
4. Click **Pay Bill**. The status will be updated to "Paid" immediately.

### How to Apply for a Loan
1. Go to the **Loans** section in the User Portal.
2. Enter the amount you wish to borrow and the reason.
3. Once submitted, it will show as **Pending**.
4. Check back later once the Admin has reviewed it.

### How Admin Approves a Loan
1. Log in to the **Admin Portal** (`admin/login.php`).
2. Go to **Manage Loans**.
3. You will see a list of pending requests. Click **Approve** to add funds to the user's account or **Reject** to deny.

---

## 🔑 Default Credentials

| Role | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `Admin@123` |
| **New User** | *(Register one!)* | *(Your choice)* |

*   **Default Transaction PIN (User)**: `1234`

---

## 📁 Folder Structure
*   `/admin`: All administrative management tools.
*   `/assets`: Beautiful CSS animations and design tokens.
*   `/config`: Database connection files.
*   `/includes`: Reusable UI parts like headers and footers.
*   `/sql`: The core database file (`banking_system.sql`).
*   `/user`: All features for the banking customer.

---
*Created for a modern, seamless digital banking experience.*
