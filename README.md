# 🚗 Car Parking Management System

A web-based **Car Parking Management System** developed using **PHP and MySQL** to efficiently manage vehicle parking operations such as entry, exit, slot allocation, and receipt generation.

---

## 📌 Features

### 👤 Admin Panel
- Admin login authentication
- Dashboard overview
- Add and manage parking slots
- View parked vehicles (IN)
- Manage exited vehicles (OUT)
- Generate and print parking receipts
- View parking reports

### 🚘 User Panel
- User login
- View available parking slots
- View vehicle parking details
- Print parking receipt

### 🧾 System Features
- Vehicle entry and exit time tracking
- Automatic parking receipt generation
- Clean and simple UI
- Secure database connection

---

## 🛠️ Technologies Used

- **Frontend:** HTML, CSS  
- **Backend:** PHP  
- **Database:** MySQL  
- **Server:** XAMPP / WAMP  
- **Code Editor:** VS Code  

---

## 📂 Project Structure

```

car_parking_project/
│
├── index.php
├── login.php
├── admin_login.php
├── dashboard.php
├── admin_dashboard.php
├── add_slot.php
├── in_cars.php
├── out-cars.php
├── print_car.php
├── oprint_receipt.php
│
├── css/
│   ├── index.css
│   ├── in_cars.css
│   ├── out_cars.css
│   └── print_receipt.css
│
├── images/
│   ├── car-banner.jpeg
│   ├── car-logo.png
│   └── Car Parking Receipt.pdf
│
├── include/
│   └── car_parking_db.sql
│
├── db.php
├── header.php
└── footer.php

```

---

## ⚙️ How to Run the Project

### Step 1: Install Software
- Install **XAMPP** or **WAMP Server**

### Step 2: Setup Project
- Extract the project folder
- Copy it to:
```

xampp/htdocs/

```

### Step 3: Database Setup
- Open **phpMyAdmin**
- Create a database named:
```

car_parking

```
- Import SQL file:
```

include/car_parking_db.sql

````

### Step 4: Configure Database
Edit `db.php` if required:
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_parking";
````

### Step 5: Run Project

Open browser and visit:

```
http://localhost/car_parking_project/
```

---

🔐 Login Credentials (Sample)

Admin Login

* Username: `admin`
* Password: `admin`

> ⚠️ Change default credentials after first login.



 🎯 Use Cases

* Shopping malls
* Office buildings
* Colleges
* Hospitals
* Commercial parking areas

🚀 Future Enhancements

* Online parking slot booking
* QR code-based parking receipt
* Payment gateway integration
* Role-based access control
* Responsive UI using Bootstrap

👨‍💻 Developed By

Narasagonda Patil
MCA Student | Software Developer

