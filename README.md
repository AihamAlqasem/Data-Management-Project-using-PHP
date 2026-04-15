# Data Management Project using PHP - Third Year Artificial Intelligence

## Overview

This project is a simple web application built using PHP and MySQL, designed to manage and display various data such as banners, departments, helps, photos, producers, and works. It includes a basic login system and a dashboard to display data in organized cards.

## Author

**Aiham Alqasem**

This project was developed during the early stages of my journey in learning PHP, as part of my third-year Artificial Intelligence studies.

## Key Features

- 🔐 **Login System**: User verification via phone number and password
- 📊 **Dashboard**: Display data from various database tables in a beautiful interface
- 🎨 **Responsive Design**: Using Bootstrap to ensure functionality on all devices
- 🌐 **Arabic Language Support**: Interface in Arabic with right-to-left text direction
- 📱 **User-Friendly Interface**: Clean and organized design

## Technologies Used

- **Backend**: PHP 7+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Security**: Password encryption using SHA1

## Installation and Setup

### Project Configuration

1. Open the `config.php` file and modify the database settings:
```php
$host = '127.0.0.1';
$db = 'project'; // Database name
$user = 'root'; // Username
$pass = ''; // Password
```

2. Ensure the `photo/` folder exists in the project root for storing images

### Running the Project

1. Move the folder to the `htdocs` directory in XAMPP
2. Start XAMPP (Apache and MySQL)
3. Open the browser and go to: `http://localhost/project/`

## Project Structure

```
project/
├── index.php              # Login page
├── dashboard.php          # Data display dashboard
├── logout.php             # Logout
├── config.php             # Database configuration
├── init.php               # Initialization file
├── 2.php                  # Table sorting example
├── 6.php                  # Registration form (experimental)
├── j.php                  # Number to words converter
├── include/
│   └── template/
│       ├── header.php     # Page header
│       ├── footer.php     # Page footer
│       └── navbar.php     # Navigation bar
├── design/
│   └── css-design/
│       └── ai_1.css       # Main design file
└── photo/                 # Images folder
    ├── 11.avif
    └── 12.avif
```

## Usage

### Login

1. Open the main page (`index.php`)
2. Enter phone number and password
3. Click "Login"

### Dashboard

After logging in, you will be redirected to `dashboard.php` where you can:

- View data from all tables
- See images associated with records
- Navigate between different sections

### Logout

Click "Logout" in the navigation bar to exit the system.

## Experimental Files

### 2.php
Example of sorting data in a table using PHP.

### 6.php
Basic registration form (contains some experimental errors).

### j.php
Tool to convert numbers to words in English.

## Security

⚠️ **Important Note**: This project is educational and not recommended for use in a production environment without additional security improvements.

- Passwords are encrypted with SHA1 (not secure, prefer bcrypt)
- No SQL Injection protection in all places
- No advanced session management system

## Future Development

- Add Content Management System (CRUD)
- Improve security
- Add API
- Support image uploads
- Add more reports and statistics

## Contributing

To contribute to the project development:

1. Fork the repository
2. Create a new feature branch
3. Send a Pull Request

## License

This project is open source and available under the MIT license.

---

**Developed as part of academic curriculum - Third Year Artificial Intelligence**