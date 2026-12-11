# Tech News (CodeIgniter 4)

Simple CodeIgniter 4 MVC News App built for **ECS303: Web Technologies**.

## Features
- Public pages: home with pagination, category filter, search, and article view with comments
- Authentication: register, login, logout with `password_hash` / `password_verify` and CSRF protection
- Four roles: `reader`, `reporter` (own drafts only), `editor` (publish articles, categories, moderate comments), `admin` (all + user roles)

## Setup
1. Copy `.env.example` to `.env` and create database `newstech_ci4` in MySQL.
2. Run `composer install`.
3. Run `php spark migrate` and `php spark db:seed NewsSeeder`.
4. Run `php spark serve` and open `http://127.0.0.1:8080`.
