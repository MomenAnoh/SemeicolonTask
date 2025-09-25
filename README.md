# 🚀 Semeicolon Task: RESTful API for Role and Access Management

This project is a comprehensive API built with **Laravel** that implements a robust **Groups-Based Access Control** system. It features complete User, Group, and Permission management, utilizing core Laravel Authorization features for clean and maintainable code.

**Repository Link:** `https://github.com/MomenAnoh/SemeicolonTask.git`

---

## ✨ Key Features and Technical Achievements

| Feature Area | Implementation Details | Status |
| :--- | :--- | :--- |
| **Access Control (Authorization)** | Implemented using **Laravel Policies** (`UserPolicy.php`) via `$this->authorize()`. Uses the **`before()`** method to enforce **Admin Exemption** (Role Hierarchy). | ✅ Achieved |
| **Permissions Model** | **Groups** hold **Permissions** (Many-to-Many), and **Users** inherit permissions from their assigned Groups. | ✅ Achieved |
| **User Management** | Complete CRUD with explicit roles (`Admin`, `Manager`, `User`) and secure authentication via **Laravel Sanctum**. | ✅ Achieved |
| **Querying & Performance** | Implemented Search and Pagination for the user listing endpoint. | ✅ Achieved |

---

## 🛠️ Setup and Installation

### Prerequisites

* PHP 8.2+
* Composer
* Laravel (Latest Stable Version)
* Database (e.g., MySQL)

### Installation Steps

**Clone the repository:**
    ```bash
    git clone [https://github.com/MomenAnoh/SemeicolonTask.git](https://github.com/MomenAnoh/SemeicolonTask.git)
    cd SemeicolonTask
    ```

**Install dependencies and configure environment:**
    ```bash
    composer install
    cp .env.example .env
    php artisan key:generate
    # Configure your DB settings in .env
    ```

**Run migrations and seed the initial data:**
    ```bash
    php artisan migrate --seed
    ```
    *(Ensure seeders create an Admin user and initial permissions for testing.)*

**Start the local server:**
    ```bash
    php artisan serve
    ```

---


## 🌐 API Documentation

All secured endpoints are fully documented and ready for testing within the Postman Collection.

**Postman Collection Link:**
[https://drive.google.com/file/d/1j7SmSqGguiJGYIM0u9CE3ZpdJ-PQ8nx_/view?usp=sharing]
