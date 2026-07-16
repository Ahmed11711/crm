# 📘 API Guide: Coupon

This documentation is auto-generated for the **coupons** table.

### 🚀 Endpoints
| Action | Method | Endpoint | Auth |
| :--- | :--- | :--- | :--- |
| List All | `GET` | `/api/v1/front/coupons` | Bearer |
| View One | `GET` | `/api/v1/front/coupons/{id}` | Bearer |
| Create | `POST` | `/api/v1/front/coupons` | Bearer |
| Update | `PUT` | `/api/v1/front/coupons/{id}` | Bearer |
| Delete | `DELETE` | `/api/v1/front/coupons/{id}` | Bearer |

### 📋 Database Schema
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | *bigint* | Field from database |
| `code` | *varchar* | Field from database |
| `type` | *enum* | Field from database |
| `value` | *decimal* | Field from database |
| `min_order_amount` | *decimal* | Field from database |
| `max_uses` | *int* | Field from database |
| `used_count` | *int* | Field from database |
| `expires_at` | *timestamp* | Field from database |
| `is_active` | *tinyint* | Field from database |
| `max_uses_per_user` | *int* | Field from database |
| `created_at` | *timestamp* | Field from database |
| `updated_at` | *timestamp* | Field from database |
