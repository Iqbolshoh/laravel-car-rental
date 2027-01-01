# 🚗 EliteDrive — Laravel Car Rental

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-6-528DD7?style=flat-square&logo=fontawesome&logoColor=white)
![Tests](https://img.shields.io/badge/tests-PHPUnit-3C9CD7?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**EliteDrive** is a clean, dark-themed car rental website built with **Laravel 13**. Visitors browse a fleet of luxury and exotic cars, filter it by category, open a car's page and book it for a date range. The price is calculated on the server, the car is locked as **reserved**, and the visitor sees their own bookings on **My Orders**, where they can cancel them.

![EliteDrive home page](./screenshots/home.jpg)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How It Works](#-how-it-works)
- [📏 Booking Rules](#-booking-rules)
- [🚀 Getting Started](#-getting-started)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🏠 **Landing page** — a full-screen hero and the three most expensive available cars as "Featured Models".
- 🚘 **Fleet catalogue** — every car with its photo, status, daily price, horsepower, transmission, seats and fuel type.
- 🔎 **Category filter** — Exotic, Sports, Supercar, Luxury SUV and more, with a friendly empty state when nothing matches.
- 📄 **Car details** — large photo, overview, key specs and a sticky booking card with the daily rate.
- 📝 **Online booking** — name, email, phone, pick-up and return dates, all validated on the server with clear error messages.
- 💵 **Automatic pricing** — `total = rental days × daily rate`, stored with the order.
- 🔒 **Availability lock** — a booked car becomes **reserved** inside a database transaction, so it cannot be booked twice.
- 📋 **My Orders** — order number, car, dates, rental length, total and a coloured status badge (pending, confirmed, completed, cancelled).
- 🕶 **Private orders** — each visitor sees and cancels only the orders placed in their own browser session.
- ❌ **Cancel a reservation** — pending and confirmed orders can be cancelled, which frees the car again.
- 📱 **Responsive design** — premium dark look with a working mobile menu.
- 🌱 **Demo data** — seeders add 7 cars and 3 sample orders.
- 🧪 **Feature tests** — pages, booking, privacy and cancelling are covered by PHPUnit.

## 📸 Screenshots

### 🖥 Desktop

| Home — hero | Home — featured models |
| :---: | :---: |
| ![Home](./screenshots/home.jpg) | ![Featured models](./screenshots/featured.jpg) |
| **Fleet filtered by category** | **Empty category** |
| ![Fleet filter](./screenshots/fleet-filter.jpg) | ![Empty category](./screenshots/fleet-empty.jpg) |
| **Booking form filled in** | **Validation errors** |
| ![Booking form](./screenshots/booking-form.jpg) | ![Validation errors](./screenshots/booking-errors.jpg) |
| **Booking submitted** | **Reserved car (booking disabled)** |
| ![Booking submitted](./screenshots/booking-success.jpg) | ![Reserved car](./screenshots/car-reserved.jpg) |
| **My Orders — nothing booked yet** | **My Orders — order cancelled** |
| ![No orders](./screenshots/orders-empty.jpg) | ![Order cancelled](./screenshots/order-cancelled.jpg) |

<details>
<summary>📜 Full-page captures</summary>

| Home page | Fleet page |
| :---: | :---: |
| ![Full home page](./screenshots/home-full.jpg) | ![Full fleet page](./screenshots/fleet.jpg) |
| **Car details page** | **My Orders with two bookings** |
| ![Car details](./screenshots/car-details.jpg) | ![Orders](./screenshots/orders.jpg) |

</details>

### 📱 Mobile

| Home | Menu | Fleet |
| :---: | :---: | :---: |
| ![Mobile home](./screenshots/mobile-home.jpg) | ![Mobile menu](./screenshots/mobile-menu.jpg) | ![Mobile fleet](./screenshots/mobile-fleet.jpg) |
| **Car page** | **Booking form** | **My Orders** |
| ![Mobile car](./screenshots/mobile-car.jpg) | ![Mobile booking](./screenshots/mobile-booking.jpg) | ![Mobile orders](./screenshots/mobile-orders.jpg) |

## 🧭 How It Works

1. 🏠 Open the home page and pick a featured car, or press **Cars** to see the whole fleet.
2. 🔎 Choose a category in the filter to narrow the list.
3. 📄 Open a car and fill in the booking card: full name, email, phone, start and end date.
4. ✅ Press **Confirm Order**. The order is saved as **pending**, the car becomes **reserved** and you land on **My Orders**.
5. ❌ Changed your mind? Press **Cancel Order** — the order is marked **cancelled** and the car is available again.

## 📏 Booking Rules

| Rule | Details |
| --- | --- |
| 📅 Start date | Today or later |
| 📅 End date | Must be after the start date |
| ⏱ Rental length | Number of days between the two dates (3 nights = 3 days) |
| 💵 Total price | Rental days × the car's daily rate |
| 🔒 Availability | Only cars with status `available` can be booked; a booking sets the car to `reserved` |
| 🕶 Privacy | My Orders lists only the orders created in the current browser session |
| ❌ Cancelling | Only your own `pending` and `confirmed` orders; the car returns to `available` |

Car statuses: `available`, `reserved`, `maintenance`. Order statuses: `pending`, `confirmed`, `completed`, `cancelled`.

> ℹ️ There are no user accounts. Orders are tied to the visitor's session, which keeps the project a small, easy-to-read demo of a booking flow.

## 🚀 Getting Started

### ✅ Requirements

- PHP **8.3+** with the usual Laravel extensions (`pdo_sqlite` or `pdo_mysql`)
- Composer
- SQLite for a quick start, or MySQL / MariaDB

The pages load Tailwind CSS and Font Awesome from a CDN, so **no Node.js build is needed** to run the site.

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/laravel-car-rental.git
cd laravel-car-rental
```

### 2️⃣ Install and configure

```bash
composer install
cp .env.example .env
php artisan key:generate
```

The default `.env` uses MySQL with the database `laravel_rent_car` — create it, or switch to SQLite:

```env
DB_CONNECTION=sqlite
# DB_DATABASE is not needed; Laravel uses database/database.sqlite
```

```bash
touch database/database.sqlite   # only for SQLite
```

### 3️⃣ Create the tables with demo data

```bash
php artisan migrate --seed
```

### 4️⃣ Run it

```bash
php artisan serve
```

Open <http://localhost:8000> 🎉

### 🧪 Tests

```bash
php artisan test
```

The feature tests load every page, check that bad URLs return 404, make a booking, and make sure a visitor can neither see nor cancel someone else's order.

## 🗂 Structure

```
laravel-car-rental/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php     # Featured cars on the landing page
│   │   ├── CarController.php      # Fleet list, category filter, car details
│   │   └── OrderController.php    # My Orders, booking, cancelling
│   └── Models/
│       ├── Car.php                # Car with its orders
│       └── Order.php              # Order that belongs to a car
├── database/
│   ├── migrations/                # cars and orders tables
│   └── seeders/                   # CarSeeder (7 cars), OrderSeeder (3 orders)
├── resources/views/
│   ├── layouts/app.blade.php      # Navbar, mobile menu, alerts, footer
│   ├── home.blade.php
│   ├── cars/                      # index (fleet), show (details + booking form)
│   └── orders/index.blade.php     # My Orders
├── routes/web.php                 # All routes
├── screenshots/                   # Images used in this README
└── tests/Feature/                 # Page, booking and privacy tests
```

### 🛣 Routes

| Method | URL | Action |
| --- | --- | --- |
| GET | `/` | Home page with featured cars |
| GET | `/cars` | Fleet list (`?category=` to filter) |
| GET | `/cars/{car}` | Car details and booking form |
| GET | `/orders` | The visitor's reservations |
| POST | `/orders` | Create a reservation |
| PATCH | `/orders/{order}/cancel` | Cancel one of the visitor's reservations |

## 🛠 Tech Stack

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-3C9CD7?style=for-the-badge&logo=php&logoColor=white)

## 🤝 Contributing

Ideas and pull requests are welcome! A few things that would make EliteDrive better:

- 👤 User accounts so customers see their orders on any device
- 🛠 An admin panel to add cars and confirm or complete orders
- 📆 Date-based availability instead of a single `reserved` flag
- 🖼 Uploaded car photos instead of external image links
- 💳 Online payments and email confirmations

How to contribute:

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
