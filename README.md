# KikundiVault - Digital Chama & Table-Banking Platform

**KikundiVault** is a full-stack Laravel web application built to digitize Kenyan **Chama** (savings group) operations-replacing manual notebooks with transparent M-Pesa contribution tracking, automated Merry-Go-Round payout rotations, internal table-banking loans, and role-based governance.

## Key Features
- **Chama Group Management:** Create savings groups with customizable target contribution amounts (KES) and billing frequencies (weekly/monthly).
- **Merry-Go-Round Rotation & Payouts:** Invite registered members by email, auto-assign rotational turn order ('#1. #2, #3...'), and record payouts that automatically deduct fomm the available pot balance.
- **M-Pesa contribution Ledger:** Members log M-Pesa transaction codes, and Treasurers/Chairpersons verify payments before funds added to the group's verified pot.
- **Table-Banking Loans:** Members request internal loans capped against the available pot balance, with automtic 10% flat interest calculation, Chairperson approval, and repayment tracking.
- **Role-based Access Control:** Enforces Chairperson and Treasurer permission across both backend routes and Blade UI views

## Tech Stack
- **Backend:** PHP 8.2+, Laravel 12, Laravel Breeze
- **Frontend:** Blade, Tailwind CSS, Vite
- **Database:** SQLite / MySQL

##Local Setup

'''bash
git clone https://github.com/ELISE-GICHERU/KikundiVault.git
cd KikundiVault
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
'''