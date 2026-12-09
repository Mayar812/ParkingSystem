<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
# CLAUDE.md: LIMU Parking Management System

Context for Claude Code. Read this before reviewing or changing code.

## Project
University Parking Management System for Libyan International University (LIMU).
Class project by Malak and Mayar (both share back end, front end, testing).
Laravel 11/12, PHP 8.2+, MySQL 8, run locally with Laragon (http://parking-system.test).
Students reserve a parking space **for today only** and must check in within **15 minutes**.

## Pages needed (10)
| # | Page | User | Requirements | Sketch |
|---|---|---|---|---|
| 1 | Login | Both | FR-01 | UI 01 |
| 2 | Student Dashboard | Student | FR-02 | UI 02 |
| 3 | Find Parking | Student | FR-02, FR-03 | UI 03 |
| 4 | Reserve Parking Space | Student | FR-04, FR-05, FR-06, FR-18 | UI 04 |
| 5 | My Reservation (Confirmed / Checked In states) | Student | FR-07, FR-08, FR-09, FR-11, FR-17 | UI 05, UI 06 |
| 6 | Admin Dashboard: parking spaces table | Admin | FR-12, FR-13, FR-14 | UI 07 |
| 7 | Add Parking Space | Admin | FR-12 | none |
| 8 | Edit Parking Space | Admin | FR-12, FR-14 | none |
| 9 | View Reservations (today) | Admin | FR-15 | tab in UI 07 |
| 10 | Parking Statistics (today) | Admin | FR-16 | tab in UI 07 |
FR-10 (auto expiry) is a scheduled job, not a page. Profile page is optional.

**Status:** Mayar built pages 1 to 3 (Login, Student Dashboard, Find Parking). Pages 4 to 10 are not built yet.
Repository: github.com/Mayar812/ParkingSystem. Keep new pages consistent with her existing pages.

## Functional requirements
- FR-01 Students and administrators log in with valid credentials.
- FR-02 Show all parking spaces and their availability for the current day.
- FR-03 Search parking spaces by space number or lot name.
- FR-04 Reserve an available space for the current day.
- FR-05 Record reservation date and time automatically (server time).
- FR-06 Prevent reserving a space that is already reserved or unavailable.
- FR-07 Students view their own reservations.
- FR-08 Students cancel their active reservation.
- FR-09 Students check in within 15 minutes of reserving.
- FR-10 Reservations not checked in within 15 minutes expire automatically.
- FR-11 Confirmation shows space number, reservation time, status and check-in deadline.
- FR-12 Admins add, edit and remove parking spaces.
- FR-13 Admins cannot remove a space with an active reservation.
- FR-14 Admins mark spaces available or unavailable.
- FR-15 Admins view all reservations for the current day.
- FR-16 Parking statistics for the current day.
- FR-17 Students check out: record check-out time, status Completed, space free again.
- FR-18 One active reservation (Confirmed or Checked In) per student at a time.

## Non-functional requirements
NFR-01 simple, user-friendly UI · NFR-02 availability and confirmation within 3 s ·
NFR-03 login required, passwords hashed · NFR-04 students see only their own reservations ·
NFR-05 only admins reach management, all reservations, statistics ·
NFR-06 reservations created atomically, no double booking ·
NFR-07 server time for deadline and check-out · NFR-08 auto-expire and free the space ·
NFR-09 works in a browser during university hours · NFR-10 desktop and mobile browsers ·
NFR-11 modular structure · NFR-12 responsive: desktop, tablet, mobile.

## Database (4 tables, MySQL 8)
- **users**: user_id PK INT UNSIGNED AI, full_name VARCHAR(100), email VARCHAR(120) UNIQUE,
  password_hash VARCHAR(255), role ENUM('Student','Administrator'), created_at.
  Student and Administrator share this table; role decides the dashboard.
- **parking_lots**: lot_id PK, lot_name VARCHAR(30) UNIQUE, description VARCHAR(100) NULL.
- **parking_spaces**: space_id PK, space_number VARCHAR(10) UNIQUE (e.g. A-01),
  lot_id FK → parking_lots, is_unavailable BOOLEAN DEFAULT FALSE,
  managed_by FK → users NULL, created_at, updated_at.
- **reservations**: reservation_id PK, student_id FK → users, space_id FK → parking_spaces,
  reservation_date DATE, reserved_at DATETIME, check_in_deadline = reserved_at + 15 min (generated),
  checked_in_at, checked_out_at, cancelled_at (NULL),
  status ENUM('Confirmed','Checked In','Completed','Cancelled','Expired') DEFAULT 'Confirmed',
  active_space / active_student: generated, = space_id / student_id only while status is
  Confirmed or Checked In, otherwise NULL, both UNIQUE (blocks double booking and a 2nd booking).
- Foreign keys use ON DELETE RESTRICT. Indexes: reservations(reservation_date, status).

## Rules
- Reserve inside a DB transaction; unique active_* columns are the last guard (FR-06, FR-18, NFR-06).
- Job every minute: Confirmed and check_in_deadline < now → Expired (FR-10, NFR-08).
- Job at midnight: Checked In → Completed.
- Remove a space only with no active reservation; a space with past reservations is marked Unavailable instead.
- Availability is calculated, never stored: available = not is_unavailable and no Confirmed/Checked In reservation.

## Design: LIMU Design System v1.2 (ds.limu.edu.ly) + Figma sketches
Colors: use these exact values as CSS variables, not near copies (e.g. not #0e3466, #0c2a4a, #e8194b):
- Sidebar: navy gradient #0B335F → #06182B, active item #134272, inactive text white 75%.
- Main buttons: LIMU primary red #EC1847 (hover #C81139), white text. This is what the built pages use
  (the Figma sketches used blue; LIMU allows both: red = brand/important actions, blue #1D6FCC = "Filled Blue").
  Use ONE choice everywhere. Secondary buttons: white with #E2E5EA border.
- Text #003049, secondary text #6B7280. Page background #F5F6F8, cards #FFFFFF.
- Borders #E2E5EA, input borders #C7CCD4.
- Success #1E8E4F on #DEF3E6 · Warning #B8860B on #FBF0D6 · Error #EC1847 on #FDD8DF · Info #1D6FCC on #DDEBFB.
Font: Plus Jakarta Sans (English), Somar (Arabic). H1 28px/800, H2 20px/700, body 15px/400.
Radius (LIMU Component Specs): buttons pill (20px or full), inputs pill (full radius, 1.5px #C7CCD4 border,
focus ring #D9E4F1), nav items 12px, cards 16px, badges full. The built pages already use pills.
Spacing: multiples of 4px; card padding 16–20px; page gutter 32px desktop, 16px mobile.
Card shadow: 0 4px 16px rgba(11,51,95,.08).

Sketch layout (all logged-in pages): navy sidebar on the left with "P" logo and
"University Parking Management System", links, Log Out at the bottom; user chip (avatar,
name, role) top right; page title + grey subtitle.
- UI 01 Login: left half navy panel with logo, title, tagline; right half "Welcome Back",
  email field with user icon, password with lock icon and show/hide eye, blue Log In button,
  light-blue box "Same-Day Reservations Only".
- UI 02 Student Dashboard: "Good Morning, <name>", date chip "Today: Mon, Nov 16, 2026";
  card "Available Spaces Now" (green, big number); card "My Reservation Today" (space number,
  status badge, red "Check in by 8:17 AM"); Quick Actions: blue Find Parking, outlined My Reservation;
  light-blue banner about the 15-minute rule.
- UI 03 Find Parking: search bar "Search by space number or lot name..."; filter chips
  (All Lots active in navy); lot map/cards with available counts; table "Available Lots (Today)"
  with Lot, Total, Available, Status (green Available / orange Low Availability).
- UI 04 Reserve: Select Parking Lot, Select Parking Space dropdowns, info box, blue Reserve Space;
  right card "Selected Space" with lot, space, date, status.
- UI 05/06 My Reservation: details card, red countdown box (Confirmed) or green "Parked" box
  (Checked In); Check In + Cancel Reservation, or Check Out.
- UI 07 Admin Dashboard: 4 stat cards (Total, Available, Reserved, Unavailable); tabs Parking
  Spaces / Reservations / Parking Statistics; Remove (red outline) and + Add Space (blue);
  table with checkbox, Space Number, Parking Lot, Status dot, Edit and Change Status.

## When reviewing
Report problems first and do not edit files unless asked. Check requirements coverage,
the LIMU colors/fonts/radii above, responsiveness, security (auth, roles, CSRF, validation,
hashed passwords), and whether the database matches the schema above.
