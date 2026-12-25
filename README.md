# TakaTrack

TakaTrack is a web app built with Laravel to help students keep track of their money—logging daily income and expenses, managing cash/bank/wallet balances, setting monthly budgets, saving for goals, and eventually splitting shared expenses with friends or roommates.

We're building this for our CSE470 (Software Engineering) course project using PHP, Laravel, MySQL, Blade, Tailwind CSS, and Chart.js.

## What's Working So Far

**Core Tracking (Sprint 1)**
- Custom income and expense categories (with subcategories) on top of default ones
- Multiple accounts (cash, bank, mobile wallet) with live balances
- Adding, editing, and deleting transactions
- Transfers between accounts (without messing up income/expense totals)
- Searching, filtering, and sorting transaction history

**Budgets, Goals & Automation (Sprint 2)**
- Recurring transactions (daily, weekly, monthly, yearly) generated automatically via the scheduler
- Monthly category budgets, including copying last month's limits over
- Budget progress bars with warnings at 80% and 100%
- Savings goals with account-based contributions and progress tracking
- Bill tracking with repeat options, mark-as-paid support, and in-app/email reminders

**Coming Up (Sprints 3 & 4)**
- Loan and debt tracking with repayments and overdue flags
- Shared expense groups, bill splitting (equal, exact, or percentage), and settlement tracking
- Monthly PDF reports, category charts, and period comparisons
- CSV export and backup/restore
- Simple rule-based budget tips and an admin panel

## Tech Stack
- Laravel (PHP 8.2+) & MySQL 8
- Blade, Tailwind CSS, Vite
- Chart.js

## Running It Locally

Make sure you have PHP 8.2+, Composer, MySQL, and Node.js installed.

```bash
git clone [https://github.com/Aggression09/TakaTrack.git](https://github.com/Aggression09/TakaTrack.git)
cd TakaTrack

composer install
npm install

cp .env.example .env
php artisan key:generate
