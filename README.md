# 🚗 EliteDrive — Laravel Car Rental

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-6-528DD7?style=flat-square&logo=fontawesome&logoColor=white)
![Tests](https://img.shields.io/badge/tests-PHPUnit-3C9CD7?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**EliteDrive** is a small, clean car rental website built with **Laravel 13**. Visitors browse a fleet of luxury and exotic cars, filter them by category, open a car's detail page and book it for a date range. The booking total is calculated automatically, the car is marked as reserved, and every reservation appears on the **My Orders** page where it can be cancelled.

![EliteDrive home page](./screenshots/home.jpg)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Booking Rules](#-booking-rules)
- [Getting Started](#️-getting-started)
- [Project Structure](#-project-structure)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## 🚀 Features

- 🏠 **Landing page** — a full-screen hero and the three most expensive available cars as "Featured Models".
- 🚘 **Fleet catalogue** — every car with its photo, status, daily price, horsepower, transmission, seats and fuel type.
- 🔎 **Category filter** — pick a category (Exotic, Sports, Luxury SUV…) and the list updates instantly; a friendly empty state when nothing matches.
- 📄 **Car details** — large photo, overview, key specs and a sticky booking card with the daily rate.
- 📝 **Online booking** — name, email, phone, pick-up and return dates, all validated on the server.
- 💵 **Automatic pricing** — `total = rental days × daily rate`, saved with the order.
- 🔒 **Availability lock** — a booked car becomes **reserved** and cannot be booked again until the order is cancelled.
- 📋 **My Orders** — order number, car, customer, dates, rental length, total and a coloured status badge (pending, confirmed, completed, cancelled).
- ❌ **Cancel a reservation** — pending and confirmed orders can be cancelled, which frees the car again.
- 📱 **Responsive design** — dark, premium look with a working mobile menu.
- 🌱 **Demo data** — seeders add 7 cars and 3 sample orders.

## 👀 Screenshots

| Home — featured models | Fleet catalogue |
| :---: | :---: |
| ![Featured models](./screenshots/featured.jpg) | ![Fleet](./screenshots/fleet-filter.jpg) |
| **Car details and booking form** | **Reserved car (booking disabled)** |
| ![Car details](./screenshots/car-details.jpg) | ![Reserved car](./screenshots/car-reserved.jpg) |
| **My Orders** | **Full fleet page** |
| ![Orders](./screenshots/orders.jpg) | ![Full fleet](./screenshots/fleet.jpg) |

### 📱 Mobile

| Home | Menu | Fleet | Booking | Orders |
| :---: | :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.jpg" alt="Mobile home" width="160"> | <img src="./screenshots/mobile-menu.jpg" alt="Mobile menu" width="160"> | <img src="./screenshots/mobile-fleet.jpg" alt="Mobile fleet" width="160"> | <img src="./screenshots/mobile-booking.jpg" alt="Mobile booking form" width="160"> | <img src="./screenshots/mobile-orders.jpg" alt="Mobile orders" width="160"> |

## 🧭 How to Use

1. **Open the home page** and click **Explore Fleet**, or pick one of the featured models.
2. **Browse the fleet** on `/cars`. Use the category dropdown to narrow the list.
3. **Open a car** with **Reserve Now** to see its details and daily rate.
4. **Fill in the booking form** — full name, email, phone, start date and end date — and press **Confirm Order**.
5. You are taken to **My Orders** (`/orders`), where the new reservation shows as **pending** with its total price.
6. Changed your mind? Press **Cancel Order** — the order becomes **cancelled** and the car is available again.

## 📏 Booking Rules

| Rule | Details |
| --- | --- |
| Start date | Today or later |
| End date | Must be after the start date |
| Rental length | Number of days between the two dates (3 nights = 3 days) |
| Total price | Rental days × the car's daily rate |
| Availability | Only cars with status `available` can be booked; a booking sets the car to `reserved` |
| Cancelling | Allowed only for `pending` and `confirmed` orders; the car returns to `available` |

Car statuses: `available`, `reserved`, `maintenance`. Order statuses: `pending`, `confirmed`, `completed`, `cancelled`.

> There is no login: the orders page lists all reservations, which makes the project a simple, easy-to-read demo of a booking flow.

## 🛠️ Getting Started

### Requirements

- PHP **8.3+** with the usual Laravel extensions (`pdo_sqlite` or `pdo_mysql`)
- Composer
- MySQL / MariaDB, or SQLite for a quick start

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

Open <http://localhost:8000>.

### 🧪 Tests

```bash
php artisan test
```

The feature tests load every page, make a booking and check that only pending or confirmed orders can be cancelled.

## 📂 Project Structure

```
laravel-car-rental/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php     # Featured cars on the landing page
│   │   ├── CarController.php      # Fleet list, category filter, car details
│   │   └── OrderController.php    # Orders list, booking, cancelling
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
└── tests/Feature/                 # Page and booking tests
```

### Routes

| Method | URL | Action |
| --- | --- | --- |
| GET | `/` | Home page with featured cars |
| GET | `/cars` | Fleet list (`?category=` to filter) |
| GET | `/cars/{id}` | Car details and booking form |
| GET | `/orders` | All reservations |
| POST | `/orders` | Create a reservation |
| PATCH | `/orders/{order}/cancel` | Cancel a reservation |

## 🖥 Technologies Used

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)

## 🤝 Contributing

Contributions are welcome! Some ideas:

- user accounts, so each customer sees only their own orders;
- an admin panel to add cars and confirm or complete orders;
- block only the booked dates instead of the whole car (date-range availability);
- price filters and sorting on the fleet page;
- uploaded car photos instead of external image links.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📜 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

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
