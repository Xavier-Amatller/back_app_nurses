# 🏥 TCAI Hospital

## 📋 Overview

TCAI Hospital is a hospital information system developed with Symfony, specifically designed for educational purposes for nursing students and web application development. This project simulates a real hospital environment where patients, auxiliary staff, rooms, and medical records can be managed.

## 🎯 Purpose

The application is designed to simulate a complete hospital information system that allows nursing students to:

- Familiarize themselves with digital hospital management systems
- Practice patient registration and tracking
- Manage appointments and room assignments
- Understand auxiliary staff workflow
- Learn about documentation and traceability in healthcare environments

This project has an educational and learning focus, providing a safe environment to practice without risks to real data.

## 🛠️ Prerequisites

Before starting, make sure you have installed:

- **PHP** >= 8.1
- **Composer** (PHP dependency manager)
- **Symfony CLI** (optional, but recommended)
- **MySQL** or **MariaDB** >= 5.7
- **Web server** (Apache/Nginx) or use Symfony's built-in server
- **Git** to clone the repository
-  **[Scoop](https://scoop.sh/)** (Windows package manager, optional but recommended)
  
### Typical Installation of Scoop

**1️⃣ Normal user mode** (recommended, simplest):

```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
Invoke-RestMethod -Uri https://get.scoop.sh | Invoke-Expression
```

**2️⃣ Administrator mode** (required only for global/admin installation):

```powershell
irm get.scoop.sh -outfile 'install.ps1'
.\install.ps1 -RunAsAdmin [-OtherParameters ...]
# I don't care about other parameters and want a one-line command
iex "& {$(irm get.scoop.sh)} -RunAsAdmin"
```

## 📦 Installation

Follow these steps to set up the project in your local environment:

### 1. Clone the repository
```bash
git clone https://github.com/Stucom-Pelai/MP0616_Symfony_Hospital_TCAI.git
cd MP0616_Symfony_Hospital_TCAI
```

### 2. Install dependencies
```bash
composer install
```

### 3. Configure environment variables

Copy the `.env` file and configure your database variables:
```bash
cp .env .env.local
```

Edit the `.env.local` file and configure your database connection:
```env
DATABASE_URL="mysql://username:password@127.0.0.1:3306/tcai?serverVersion=8.0"
```

### 4. Create the database

**Option A: With Symfony commands (automatic)**
```bash
 php bin/console doctrine:database:create --env=dev  
```

**Option B: Manually with XAMPP/phpMyAdmin**

1. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`
2. Create a new database named **`tcai`**
3. Run the migrations to create the tables:
```bash
php bin/console doctrine:migrations:migrate
```

> **⚠️ Important:** The database MUST be named `tcai` to match the project configuration.

### 5. Load test data (Fixtures)

To populate the database with sample data using Doctrine Fixtures and Faker:

```bash
php bin/console doctrine:schema:update --force --env=dev
```
```bash
php bin/console doctrine:fixtures:load --env=dev    
```

This will generate realistic data for:
- Auxiliary
- Rooms
- Patients
- Medical records

### Reset / Reload Database

If you want to reset the database and reload the fixtures, run the following commands:

- ### Drop the existing database
```
php bin/console doctrine:database:drop --force --env=dev
```
- ### Recreate the database
```
php bin/console doctrine:database:create --env=dev
```
- ### Update the database schema
```
php bin/console doctrine:schema:update --force --env=dev
```
- ### Load the fixtures
```
php bin/console doctrine:fixtures:load --env=dev
```
### 6. Start the development server

With Symfony CLI:
```bash
symfony server:start --allow-http --no-tls --port=8000 --listen-ip=0.0.0.0
```

Or with PHP's built-in server:
```bash
php -S 127.0.0.1:8000 -t public
```

Access the application at: `http://127.0.0.1:8000` or `http://localhost:8000`

> **💡 Note:** Both URLs work the same way, as `localhost` resolves to `127.0.0.1`

## ✨ Features

### Patient Management
- ✅ Complete patient registration with personal data
- ✅ Medical history and tracking
- ✅ Room assignment
- ✅ Patient status and condition

### Auxiliary Management
- ✅ Healthcare staff registration
- ✅ Task and shift assignment
- ✅ Availability control

### Room Management
- ✅ Catalog of available rooms
- ✅ Occupancy status
- ✅ Patient assignment
- ✅ Last observation of assigned patient
  
### Registry System
- ✅ Admission and discharge records
- ✅ Movement history
- ✅ Complete event traceability

### Test Data
- ✅ Automatic generation of realistic data with Faker
- ✅ Predefined fixtures for development and testing

## 🚀 Production Deployment

### Production preparation

1. **Configure production environment variables**
```bash
APP_ENV=prod
APP_DEBUG=0
```

2. **Optimize Composer autoloader**
```bash
composer install --no-dev --optimize-autoloader
```

3. **Clear and warm up cache**
```bash
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod
```

4. **Run migrations in production**
```bash
php bin/console doctrine:migrations:migrate --no-interaction
```

### Server deployment

#### Option 1: Traditional server (Apache/Nginx)

1. Configure the DocumentRoot pointing to the `/public` folder
2. Make sure the web server has permissions on `/var`
3. Configure the appropriate virtual host

Apache configuration example:
```apache
<VirtualHost *:80>
    ServerName tcai-hospital.com
    DocumentRoot /var/www/tcai-hospital/public
    
    <Directory /var/www/tcai-hospital/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Option 2: Cloud Platforms

- **Heroku**: Use PHP buildpack
- **Platform.sh**: Native Symfony compatibility
- **AWS/DigitalOcean**: Configure web server manually

### Security considerations

- ⚠️ Never upload the `.env.local` file to the repository
- ⚠️ Use strong passwords for the database in production
- ⚠️ Configure HTTPS with SSL certificates
- ⚠️ Limit write permissions only to necessary directories (`/var`)

## 📚 Technologies Used

- **Symfony** 6.x/7.x - PHP Framework
- **Doctrine ORM** - Object-relational mapping
- **Twig** - Template engine
- **MySQL/MariaDB** - Database
- **Doctrine Fixtures** - Test data
- **FakerPHP** - Realistic data generation

## 🤝 Contributing

Contributions are welcome. Please:

1. Fork the project
2. Create a branch for your feature (`git checkout -b feature/new-feature`)
3. Commit your changes (`git commit -m 'Add new feature'`)
4. Push to the branch (`git push origin feature/new-feature`)
5. Open a Pull Request

---

⭐ If this project has been useful to you, consider giving it a star on GitHub!
