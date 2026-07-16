# 📘 API Guide: CouponUsage

This documentation is auto-generated for the **coupon_usages** table.

### 🚀 Endpoints
| Action | Method | Endpoint | Auth |
| :--- | :--- | :--- | :--- |
| List All | `GET` | `/coupon-usages` | Bearer |
| View One | `GET` | `/coupon-usages/{id}` | Bearer |
| Create | `POST` | `/coupon-usages` | Bearer |
| Update | `PUT` | `/coupon-usages/{id}` | Bearer |
| Delete | `DELETE` | `/coupon-usages/{id}` | Bearer |

### 📋 Database Schema
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | *bigint* | Field from database |
| `coupon_id` | *bigint* | Field from database |
| `user_id` | *bigint* | Field from database |
| `order_id` | *bigint* | Field from database |
| `discount_amount` | *decimal* | Field from database |
| `created_at` | *timestamp* | Field from database |
| `updated_at` | *timestamp* | Field from database |
