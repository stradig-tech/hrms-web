````markdown
# 🏢 Skills Hut HR Management System (HRMS)

A production-level Human Resource Management System (HRMS) built with **Laravel** to streamline employee management, leave workflows, department administration, and role-based access control.

> This project was developed as an internal business application to automate HR operations and improve organizational workflows.

---

## 📸 Screenshots

> Add screenshots here.

| Dashboard | Employee List |
|-----------|---------------|
| ![](screenshots/dashboard.png) | ![](screenshots/employees.png) |

| Leave Management | Department |
|-----------------|------------|
| ![](screenshots/leave.png) | ![](screenshots/department.png) |

---

# ✨ Features

## 🔐 Authentication & Authorization

- Multi-role Authentication
- Role-Based Access Control (RBAC)
- Secure Login & Logout
- Middleware Protection
- Session Management

---

## 👥 Employee Management

- Employee CRUD
- Employee Approval Workflow
- Employee Status Management
- Employee Profile

---

## 🏢 Department Management

- Department CRUD
- Employee Department Assignment
- Department Head Assignment

---

## 👨‍💼 Team Lead Management

- Team Lead Assignment Request
- Team Lead Approval
- Multiple Department Support
- Team Member Management

---

## 📝 Leave Management

- Leave Application
- Team Lead Recommendation
- HR/Admin Approval
- Leave History
- Dynamic Leave Balance

Supported Leave Types

- Annual Leave
- Casual Leave
- Sick Leave

---

## 🔔 Notification System

- Leave Notifications
- Approval Notifications
- Team Lead Assignment Notification
- Activity Notifications

---

## 📊 Dashboard

Separate dashboards for:

- Super Admin
- HR
- Team Lead
- Employee

Dashboard includes:

- KPI Cards
- Recent Activities
- Pending Requests
- Employee Statistics

---

# 👤 User Roles

## Super Admin

- Full System Access
- Manage Departments
- Manage Employees
- Manage HR
- Approve Team Leads
- Approve Leave
- System Settings

---

## HR

- Employee Management
- Department Management
- Leave Approval
- Team Lead Request
- Notifications

---

## Team Lead

- Team Management
- Recommend Leave
- View Team Employees

---

## Employee

- Apply Leave
- Leave History
- Leave Balance
- Profile Management

---

# 🛠 Technology Stack

## Backend

- Laravel
- PHP

## Frontend

- Blade
- Bootstrap
- JavaScript
- jQuery

## Database

- MySQL

## Development Tools

- Composer
- Vite
- Git
- GitHub
- Postman

---

# 📂 Project Structure

```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
```

---

# ⚙️ Installation

## Clone Repository

```bash
git clone https://github.com/mahadishanto082/Hrm_System.git
```

---

## Go to Project Directory

```bash
cd Hrm_System
```

---

## Install Dependencies

```bash
composer install
```

```bash
npm install
```

---

## Create Environment File

Linux / macOS

```bash
cp .env.example .env
```

Windows

```cmd
copy .env.example .env
```

---

## Generate Application Key

```bash
php artisan key:generate
```

---

## Configure Database

### Option A: Local SQLite (Quickest Demo Setup)

Ensure `database/database.sqlite` exists and set in `.env`:

```env
DB_CONNECTION=sqlite
```

### Option B: MySQL

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hrm_system
DB_USERNAME=root
DB_PASSWORD=
```

---

## Run Migration & Demo Seeder

```bash
php artisan migrate --seed
```

### Local demo accounts

`php artisan migrate --seed` (or `php artisan db:seed --class=DemoSeeder`) seeds realistic departments, employees, leave types, team leads, sample leave requests, and safe demo accounts (skipped automatically if `APP_ENV=production`). All four primary demo accounts use password `Demo@12345`:

| Role | Name | Email | Password | Portal |
|------|------|-------|----------|--------|
| Super Admin | Tanvir Ahmed | `admin@example.com` | `Demo@12345` | `/admin/dashboard` |
| HR Admin | Nusrat Jahan | `hr@example.com` | `Demo@12345` | `/hr_admin/dashboard` |
| Team Lead | Rafiqul Islam | `teamlead@example.com` | `Demo@12345` | `/team_lead/dashboard` |
| Employee | Farhana Rahman | `employee@example.com` | `Demo@12345` | `/employee/dashboard` |

The login page (`/admin/login`) displays these credentials only in the local environment, and each entry fills the login form when clicked. Do not use these demo credentials in production.

---

## Storage Link

```bash
php artisan storage:link
```

---

## Run Development Server

Terminal 1

```bash
php artisan serve
```

Terminal 2

```bash
npm run dev
```

For production build

```bash
npm run build
```

---

# 🧹 Useful Artisan Commands

Clear Cache

```bash
php artisan optimize:clear
```

Optimize

```bash
php artisan optimize
```

Generate Storage Link

```bash
php artisan storage:link
```

Run Seeder

```bash
php artisan db:seed
```

Queue Worker

```bash
php artisan queue:work
```

List Routes

```bash
php artisan route:list
```

---

# 🔄 System Workflow

```
Employee
      │
      ▼
Apply Leave
      │
      ▼
Team Lead Recommendation
      │
      ▼
HR Approval
      │
      ▼
Leave Approved / Rejected
```

---

# 🚀 Future Scope

- Attendance Management
- QR Attendance
- Biometric Integration
- Payroll Management
- Shift Management
- Recruitment Module
- Employee Onboarding
- Performance Evaluation (KPI)
- Asset Management
- Reports & Analytics
- Holiday Management
- Email Notifications
- SMS Notifications

---

# 📚 Learning Outcomes

During this project I gained hands-on experience in:

- Software Development Life Cycle (SDLC)
- Requirement Analysis
- Workflow Design
- Database Design
- Role-Based Access Control
- Laravel Authentication
- Business Logic Implementation
- Production-Level Development
- Quality Assurance
- Deployment

---

# 🤝 Contributing

Contributions are welcome.

1. Fork the repository

2. Create a feature branch

```bash
git checkout -b feature/new-feature
```

3. Commit your changes

```bash
git commit -m "Add new feature"
```

4. Push

```bash
git push origin feature/new-feature
```

5. Create a Pull Request

---

# 📄 License

This project is intended for educational and portfolio purposes.

---

# 👨‍💻 Author

**Mahadi Hasan Shanto**

Software Engineer | Laravel Developer

📧 Email: mahadishanto26@gmail.com

💼 LinkedIn

https://linkedin.com/in/mahadishanto

🐙 GitHub

https://github.com/mahadishanto082

---

⭐ If you found this project useful, consider giving it a star.
````

