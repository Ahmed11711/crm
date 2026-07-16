# 📘 API Guide: Client

This documentation is auto-generated for the **clients** table.

### 🚀 Endpoints
| Action | Method | Endpoint | Auth |
| :--- | :--- | :--- | :--- |
| List All | `GET` | `/clients` | Bearer |
| View One | `GET` | `/clients/{id}` | Bearer |
| Create | `POST` | `/clients` | Bearer |
| Update | `PUT` | `/clients/{id}` | Bearer |
| Delete | `DELETE` | `/clients/{id}` | Bearer |

### 📋 Database Schema
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | *bigint* | Field from database |
| `name` | *varchar* | Field from database |
| `phone` | *varchar* | Field from database |
| `whatsapp` | *varchar* | Field from database |
| `email` | *varchar* | Field from database |
| `company_name` | *varchar* | Field from database |
| `city` | *varchar* | Field from database |
| `category` | *enum* | Field from database |
| `status` | *enum* | Field from database |
| `source` | *varchar* | Field from database |
| `campaign_name` | *varchar* | Field from database |
| `interested_service` | *varchar* | Field from database |
| `assigned_to` | *bigint* | Field from database |
| `lead_next_action` | *enum* | Field from database |
| `last_contact_date` | *timestamp* | Field from database |
| `next_follow_up_date` | *timestamp* | Field from database |
| `created_at` | *timestamp* | Field from database |
| `updated_at` | *timestamp* | Field from database |
| `deleted_at` | *timestamp* | Field from database |
