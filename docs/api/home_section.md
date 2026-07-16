# 📘 API Guide: HomeSection

This documentation is auto-generated for the **home_sections** table.

### 🚀 Endpoints
| Action | Method | Endpoint | Auth |
| :--- | :--- | :--- | :--- |
| List All | `GET` | `/api/v1/home_sections` | Bearer |
| View One | `GET` | `/api/v1/home_sections/{id}` | Bearer |
| Create | `POST` | `/api/v1/home_sections` | Bearer |
| Update | `PUT` | `/api/v1/home_sections/{id}` | Bearer |
| Delete | `DELETE` | `/api/v1/home_sections/{id}` | Bearer |

### 📋 Database Schema
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | *bigint* | Field from database |
| `title` | *varchar* | Field from database |
| `color` | *varchar* | Field from database |
| `sort_order` | *int* | Field from database |
| `is_active` | *tinyint* | Field from database |
| `created_at` | *timestamp* | Field from database |
| `updated_at` | *timestamp* | Field from database |
