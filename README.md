# MicroCRM

A lightweight CRM built with [Laravel 12](https://laravel.com) and [Filament 5](https://filamentadmin.com), featuring a Kanban sales pipeline, role-based access control, and team management.

## Features

- **Role-based access** — Admin, Sales Manager, and Sales Person roles with granular permissions via Spatie Permission + Filament Shield
- **Pipeline Kanban** — Drag-and-drop deal management with customizable stages, colored columns, and per-user scoping
- **Customer management** — Full CRUD with soft deletes, activity logging, and assignment to sales team members
- **Deal tracking** — Multi-stage pipeline with won/lost tracking and expected close dates
- **Team management** — Managers oversee sales persons; customers and deals are scoped per role
- **Activity log** — Track all changes across customers, deals, and notes (admin only)
- **Notes** — Rich relation manager for adding notes to customers and deals
- **Dashboard** — Stats overview + admin charts (deals by stage, monthly revenue)
- **Public landing page** — System info and registration link for new users

## Requirements

- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js + NPM (for building assets)

## Installation

```bash
git clone https://github.com/your-username/micro-crm.git
cd micro-crm
composer install
cp .env.example .env
php artisan key:generate
```

Set your database credentials in `.env`, then:

```bash
php artisan migrate --seed
npm install && npm run build
```

## Default accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@admin.com | 12345678 |
| Sales Manager | manager@admin.com | 12345678 |
| Sales Person | sales@admin.com | 12345678 |

## Login

Access the admin panel at `/admin`. New users can register via the registration page.

## Role capabilities

| Capability | Admin | Manager | Sales |
|------------|-------|---------|-------|
| View all customers | ✓ | Unassigned + team's | Own assigned |
| Create/Edit customers | ✓ | ✓ (auto-assigns to team) | — |
| View all deals | ✓ | Team's deals | Own deals |
| Create/Edit deals | ✓ | ✓ | ✓ (self-assigned) |
| Manage users | ✓ | — | — |
| Manage stages | ✓ | — | — |
| Activity log | ✓ | — | — |
| Dashboard stats | All | Team scope | Personal scope |
| Charts | ✓ | — | — |

