# CampusBite – Smart Canteen Ordering System

## 1. Project Description
CampusBite is a web-based smart canteen ordering system designed for college students. It aims to simplify food ordering and reduce waiting time in college canteens.

## 2. Problem Statement
Students often spend time waiting in long queues at college canteens. Manual ordering can also create confusion during busy hours.

CampusBite provides a digital platform where students can browse food items and place orders conveniently.

## 3. Objectives
- Reduce waiting time in college canteens.
- Provide an easy-to-use food ordering platform.
- Display food items with prices and descriptions.
- Simplify the ordering process.
- Improve canteen management.

## 4. Technologies Used
- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL / MariaDB
- Development Tool: Visual Studio Code
- Local Server: XAMPP
- Version Control: Git
- Repository: GitHub

## 5. Features
- Student registration and login
- Food menu display
- Food categories
- Food search and filtering
- Add-to-cart interface
- Responsive user interface

## 6. Project Structure

```text
CampusBite/
│
├── index.php
├── README.md
├── .gitignore
│
├── config/
│   └── database.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
│
├── student/
│   ├── login.php
│   └── register.php
│
└── admin/
```

## 7. Installation and Setup

### Prerequisites
- macOS
- XAMPP for macOS
- Visual Studio Code
- Git
- Web browser

### Steps

1. Install and start Apache and MySQL using XAMPP.
2. Place the CampusBite project inside the XAMPP htdocs folder.
3. Open phpMyAdmin.
4. Create a database named `campusbite_db`.
5. Create the required database tables.
6. Configure database credentials in `config/database.php`.
7. Open the browser and visit:

`http://localhost/CampusBite/`

## 8. Sample Input and Output

### Sample Input
- Student name: Arun
- Email: arun@example.com
- Food item: Veg Burger
- Quantity: 2

### Expected Output
The system displays available food items and their prices. The student can browse the menu and use the cart interface.

## 9. Testing
The following tests are planned or to be verified:

- Homepage loading
- Database connection
- Student registration
- Student login
- Food menu display
- Search and category filtering
- Cart functionality

## 10. Version Control Using Git

Git and GitHub are used to maintain project versions.

- Initial project commit
- Feature branch creation
- README documentation commit
- Branch merging
- Push to GitHub

Feature branch: `feature/student-registration`

Main branch: `main`

## 11. Developer Contribution

**Developer:** Romi Jenat

Responsible for:
- Project design and development
- Frontend implementation
- PHP backend development
- Database integration
- Git and GitHub version control
- Documentation

## 12. Limitations
- The current cart interface is a basic implementation.
- Complete order processing and tracking are yet to be implemented.
- Online payment integration is not included.

## 13. Future Enhancements
- Complete shopping cart and checkout
- Order history and tracking
- Admin dashboard
- Food item management
- Order status updates
- Improved security and validation

## 14. GitHub Repository

https://github.com/rromijenat-oss/CampusBite

## Live Deployment

Website URL: https://campusbitee.infinityfreeapp.com

The application is deployed using InfinityFree hosting.