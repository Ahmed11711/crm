# 📘 API Guide: Pages

This documentation is auto-generated for the **pages** table.

### 🚀 Endpoints
| Action | Method | Endpoint | Auth |
| :--- | :--- | :--- | :--- |
| List All | `GET` | `/api/v1/pages` | Bearer |
| View One | `GET` | `/api/v1/pages/{id}` | Bearer |
| Create | `POST` | `/api/v1/pages` | Bearer |
| Update | `PUT` | `/api/v1/pages/{id}` | Bearer |
| Delete | `DELETE` | `/api/v1/pages/{id}` | Bearer |

### 📋 Database Schema
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | *bigint* | Field from database |
| `title` | *varchar* | Field from database |
| `slug` | *varchar* | Field from database |
| `status` | *varchar* | Field from database |
| `is_active` | *tinyint* | Field from database |
| `created_at` | *timestamp* | Field from database |
| `updated_at` | *timestamp* | Field from database |
