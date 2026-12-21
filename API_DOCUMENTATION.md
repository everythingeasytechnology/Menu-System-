# API Documentation

Base URL: `/api/v1`

Standard success:

```json
{
  "success": true,
  "message": "OK",
  "data": {}
}
```

Standard validation error:

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {}
}
```

Authenticated endpoints require:

```http
Authorization: Bearer <access_token>
Accept: application/json
```

## Business Types

`GET /business-types`

Auth required: No

Returns the active business types for registration, ordered by `sort_order`. No request body or validation is required.

```json
{
  "success": true,
  "message": "Business types",
  "data": [
    {
      "id": 1,
      "name": "Hotels",
      "slug": "hotels",
      "icon": "🏨"
    }
  ]
}
```

## Business Location

`GET /businesses/{business_id}/location`

Auth required: No

Pass only the business ID in the URL. The response exposes only its saved coordinates.

```json
{
  "success": true,
  "message": "Business location",
  "data": {
    "latitude": "28.4143580",
    "longitude": "76.9801300"
  }
}
```

### Update Authenticated Business Location

`PATCH /business/location` (also accepts `PUT`)

Auth required: Yes

The bearer token determines which business is updated; do not send a business ID.

```json
{
  "latitude": 28.7041,
  "longitude": 77.1025
}
```

```json
{
  "success": true,
  "message": "Business location updated",
  "data": {
    "latitude": "28.7041",
    "longitude": "77.1025"
  }
}
```

### Location by Table/Service Point Code

`GET /service-points/code/{code}/business-location`

Auth required: No

Pass the value of `service_points.code`, such as `SP-EBWIKAIG`. The API resolves its business and returns only the saved coordinates.

```json
{
  "success": true,
  "message": "Business location",
  "data": {
    "latitude": "28.4143580",
    "longitude": "76.9801300"
  }
}
```

### Active Orders by Table/Service Point Code

`GET /service-points/code/{code}/active-orders`

Auth required: No

Returns every active (`preparing`, `ready`, or `served`) order for a value of `service_points.code`, such as `SP-EBWIKAIG`. Completed and cancelled orders are excluded. `customer_name`, `customer_email`, and `customer_phone` are always included and return `null` when the customer did not provide them.

```json
{
  "success": true,
  "message": "Active service point orders",
  "data": [
    {
      "id": 101,
      "order_number": "ORD-SP-101",
      "order_status": "preparing",
      "payment_status": "unpaid",
      "total": 525,
      "customer_name": "Guest Customer",
      "customer_email": "guest@example.com",
      "customer_phone": "+919876543210",
      "items": []
    }
  ]
}
```

## Authentication

### Register

`POST /auth/register`

Auth required: No

Body:

```json
{
  "name": "Owner Name",
  "email": "owner@example.com",
  "phone": "+919999999999",
  "password": "password123",
  "password_confirmation": "password123",
  "business_name": "Cafe Name",
  "business_type": "restaurant",
  "latitude": 28.6139,
  "longitude": 77.2090
}
```

Creates an owner user, business with its selected location, and bearer token. Latitude and longitude are required.

### Login

`POST /auth/login`

Auth required: No

Body:

```json
{
  "email": "owner-or-staff@example.com",
  "password": "password123",
  "device_name": "iPhone"
}
```

Returns bearer token, user, and business for active owner or staff accounts. Use `data.user.role` to identify permissions such as `owner`, `manager`, `waiter`, `kitchen_staff`, or `cashier`.

### Availability Checks

`POST /auth/check-email`

Auth required: No

```json
{
  "email": "owner@example.com"
}
```

`POST /auth/check-phone`

Auth required: No

```json
{
  "phone": "+919999999999"
}
```

Both endpoints return `data.exists` and `data.available` for step forms.

### Email OTP

`POST /auth/email-otp`

Auth required: No

```json
{
  "email": "owner@example.com"
}
```

This is a temporary dummy endpoint and returns fixed OTP `1234` until SMTP/real OTP storage is added.

### Logout

`POST /auth/logout`

Auth required: Yes

Revokes current bearer token.

### Current User

`GET /auth/me`

Auth required: Yes

Returns current user and business.

### Forgot Password

`POST /auth/forgot-password`

Auth required: No

Body:

```json
{
  "email": "owner@example.com"
}
```

### Reset Password

`POST /auth/reset-password`

Auth required: No

Body:

```json
{
  "email": "owner@example.com",
  "token": "reset-token",
  "password": "new-password",
  "password_confirmation": "new-password"
}
```

### Change Password

`POST /auth/change-password`

Auth required: Yes

Body:

```json
{
  "current_password": "old-password",
  "password": "new-password",
  "password_confirmation": "new-password"
}
```

### Update Profile

`PUT /auth/profile`

Auth required: Yes

Body:

```json
{
  "name": "New Name",
  "email": "new@example.com",
  "phone": "+919999999999"
}
```

## Business

- `GET /business` - business profile.
- `PUT /business` - update profile.
- `GET /business/settings` - settings/payment flags without secrets.
- `GET /business/status` - current business status.
- `GET /business-owner/profile` - owner, business, settings, and payment profile.
- `POST /business-owner/profile` - multipart/form-data owner/business profile update with image uploads.

Update body supports `name`, `type`, `gst_number`, `phone`, `email`, `address`, `city`, `state`, `country`, `opening_time`, `closing_time`, `timezone`, and `status`.

Authorization rule: business is inferred from authenticated user. Users cannot request another business by ID.

Business owner profile update uses multipart/form-data. Supported fields include `owner_name`, `owner_email`, `owner_phone`, `profile_image`, `remove_profile_image`, `business_name`, `business_type`, `business_email`, `business_phone`, `gst_number`, `shop_no`, `address`, `city`, `state`, `district`, `country`, `pincode`, `opening_time`, `closing_time`, `timezone`, `logo`, and `remove_logo`.

## Staff

- `GET /staff`
- `POST /staff`
- `GET /staff/{id}`
- `PUT /staff/{id}`
- `POST /staff/{id}` - multipart/form-data edit, recommended when uploading profile images.
- `DELETE /staff/{id}`
- `POST /staff/{id}/status`
- `GET /staff/roles`

Auth required: Yes

List filters:

- `role`
- `status`
- `search`
- `per_page`

Create body supports JSON or multipart/form-data. Use multipart/form-data when sending `profile_image`.

```json
{
  "name": "Rahul Waiter",
  "email": "rahul@example.com",
  "phone": "+919999999999",
  "role": "waiter",
  "status": "active",
  "password": "password123",
  "password_confirmation": "password123",
  "profile_image": "<file>"
}
```

Edit body supports JSON with `PUT /staff/{id}`. For profile image upload, send multipart/form-data to `POST /staff/{id}`.

```json
{
  "name": "Rahul Kumar",
  "email": "rahul.kumar@example.com",
  "phone": "+919999999999",
  "role": "manager",
  "status": "active",
  "password": "newpassword123",
  "password_confirmation": "newpassword123",
  "profile_image": "<file>",
  "remove_profile_image": false
}
```

For edit, omit `password` when you do not want to change it. Send `remove_profile_image=1` to remove the existing profile image.

Status body:

```json
{
  "status": "inactive"
}
```

Allowed roles:

```text
admin, manager, waiter, kitchen_staff, cashier
```

Allowed statuses:

```text
active, inactive, suspended
```

Delete deactivates staff and revokes active API tokens. Staff APIs are tenant-scoped; one business cannot access another business's staff.

## Tables

- `GET /tables`
- `POST /tables`
- `GET /tables/{id}`
- `PUT /tables/{id}`
- `DELETE /tables/{id}`
- `GET /tables/{id}/qr`

Create/update body:

```json
{
  "name": "Table 1",
  "capacity": 4,
  "status": "available",
  "is_active": true
}
```

Delete deactivates a table instead of removing history. QR identifiers are generated server-side.

## Rooms

- `GET /rooms`
- `POST /rooms`
- `GET /rooms/{id}`
- `PUT /rooms/{id}`
- `DELETE /rooms/{id}`
- `GET /rooms/{id}/qr`

Create/update body:

```json
{
  "name": "Room 101",
  "status": "available",
  "is_active": true
}
```

Delete deactivates a room.

## Service Points

- `GET /service-points`
- `POST /service-points`
- `GET /service-points/{id}`
- `PUT /service-points/{id}`
- `DELETE /service-points/{id}`
- `GET /service-points/{id}/qr`

Auth required: Yes

Create body:

```json
{
  "name": "Table 1",
  "seats": 4,
  "category": "Dining Hall",
  "point_type": "table",
  "status": "available",
  "is_active": true
}
```

`code` and `qr_identifier` are generated by the backend. Delete deactivates the service point instead of removing history.

Service point responses include live occupancy: if a point has active orders (`preparing`, `ready`, or `served`), `status` is returned as `occupied` with `active_order_count` and `active_orders`. The `status=occupied` list filter also includes points occupied because of active orders.

Create response includes:

```json
{
  "qr_identifier": "sp_xxxxx",
  "scan_url": "https://your-domain.com/api/v1/public/menu/SP-V5KGADQF",
  "scanner_download_url": "https://your-domain.com/api/v1/service-points/1/scanner?code=SP-V5KGADQF"
}
```

Download scanner:

`GET /service-points/{id}/scanner`

Returns a branded 1100 × 1560 PNG scanner card with `Content-Disposition: attachment`, including the business name, service point name, and Smart Menu logo. The QR encodes the service point `scan_url`, which uses the value of `service_points.code`.

## Categories

- `GET /categories`
- `POST /categories`
- `GET /categories/{id}`
- `PUT /categories/{id}`
- `DELETE /categories/{id}`
- `POST /categories/{id}/toggle`
- `POST /categories/reorder`

Create/update body:

```json
{
  "name": "Starters",
  "description": "Small plates",
  "image_path": "storage/categories/starters.jpg",
  "sort_order": 1,
  "active": true,
  "status": "active"
}
```

Reorder body:

```json
{
  "categories": [
    { "id": 1, "sort_order": 1 },
    { "id": 2, "sort_order": 2 }
  ]
}
```

## Menu

- `GET /menu-items`
- `GET /menu-items/filter`
- `POST /menu-items`
- `GET /menu-items/{id}`
- `PUT /menu-items/{id}`
- `DELETE /menu-items/{id}`
- `POST /menu-items/{id}/availability`

Filters:

- `search`
- `type` (`veg`, `non-veg`)
- `category_id`
- `category`
- `status`
- `available`
- `per_page`

Example:

```text
GET /api/v1/menu-items/filter?type=veg&category_id=1
GET /api/v1/menu-items/filter?type=non-veg&category=Starters
```

Create/update body (JSON):

```json
{
  "category_id": 1,
  "name": "Paneer Tikka",
  "description": "Grilled paneer",
  "type": "veg",
  "price": 220,
  "tax_rate": 5,
  "preparation_time_minutes": 15,
  "availability": true,
  "status": "active",
  "preset_food_image_id": 12,
  "variants": [
    { "label": "Half", "price": 160 },
    { "label": "Full", "price": 280 }
  ]
}
```

Create/update body (`multipart/form-data`, for uploading a custom image):

Send the same fields above as form fields (variants as `variants[0][label]`, `variants[0][price]`, etc.) plus one of:

- `image` — an image file (`jpeg`, `png`, `jpg`, `gif`, `svg`, max 2MB). Uploading compresses and stores the file, adds it to the shared preset image library, and attaches it to the item.
- `preset_image_id` — an existing `preset_food_images` id to attach instead of uploading.
- `remove_image` — send `"1"` to clear the item's image.

`PUT` does not support file uploads in most HTTP clients/browsers. For updates with an image, `POST` to `/menu-items/{id}` with a `_method=PUT` form field (Laravel method spoofing) instead of sending a real `PUT` request.

Delete deactivates an item and marks it unavailable.

## Public QR Menu

Auth required: No

- `GET /public/menu/{qr}` - menu for active table/room QR.
- `GET /public/menu/{qr}/items/{menuItem}` - item details.
- `POST /public/menu/{qr}/orders` - create customer order.
- `GET /public/orders/{orderNumber}` - public order status.

Public order body:

```json
{
  "customer_name": "Guest",
  "customer_phone": "+919999999999",
  "coupon_code": "SAVE10",
  "payment_method": "cash",
  "notes": "No onion",
  "items": [
    {
      "menu_item_id": 1,
      "variant_id": 2,
      "quantity": 2,
      "special_instructions": "Less spicy"
    }
  ]
}
```

Server validates QR, business, menu item availability, and calculates all prices/tax/discounts.

## Orders

- `GET /orders`
- `POST /orders`
- `GET /orders/{id}`
- `GET /orders/active`
- `GET /orders/status/{status}`
- `GET /orders/service-point/{servicePointId}`
- `POST /orders/direct`
- `POST /orders/{id}/status`
- `POST /orders/{id}/items/{itemId}/status`
- `POST /orders/{id}/cancel`

Statuses:

- `preparing`
- `ready`
- `served`
- `completed`
- `cancelled`

New orders start at `preparing`. `completed` is order-level only (set manually once payment/service is fully settled); item statuses only ever move through `preparing` → `ready` → `served` (or `cancelled`).

`GET /orders/service-point/{servicePointId}` returns paginated orders placed against that table/room/counter, newest first, with the same `from`/`to`/`status`/`payment_status`/`order_type`/`search`/`per_page` filters as `/orders`. 404s if the service point does not belong to the authenticated user's business.

`GET /orders/active` returns active orders with `service_point_id` and a nested `service_point` object when the order belongs to a service point.

Authenticated order body:

```json
{
  "table_id": 1,
  "room_id": null,
  "order_type": "dine_in",
  "coupon_code": "SAVE10",
  "payment_method": "cash",
  "items": [
    { "menu_item_id": 1, "variant_id": 2, "quantity": 1 }
  ]
}
```

Direct order body (`POST /orders/direct`):

```json
{
  "order_id": 1,
  "customer_name": "Walk-in Customer",
  "payment_method": "cash",
  "items": [
    { "menu_item_id": 1, "variant_id": 2, "quantity": 1 }
  ]
}
```

Omit `order_id` to create a new direct takeaway order. Send `order_id` to add the supplied `items` to that existing order instead; the order must belong to the authenticated user's business and must not be `completed` or `cancelled`.

Status update body (`POST /orders/{id}/status`):

```json
{
  "status": "preparing",
  "items": [
    { "id": 11, "status": "ready" },
    { "id": 12, "status": "preparing" }
  ]
}
```

`status` and `items` are both optional but at least one is required. Send `status` alone to update the whole order (this also cascades that status to every item, same as before). Send `items` alone to update specific items without forcing the order status — the order's overall status is then recalculated automatically from all of its items. Send both to set the order status first and then override specific items afterward. Every `items[].id` must belong to the given order or the request is rejected with 404.

Item status update body (`POST /orders/{id}/items/{itemId}/status`):

```json
{
  "status": "preparing"
}
```

A focused single-item alternative to the combined endpoint above.

Item statuses: `pending`, `confirmed`, `preparing`, `ready`, `served`, `cancelled`.

Updating an item's status recalculates the parent order's overall status from all of its items (e.g. the order moves to `preparing` once any item is `preparing`, and to `ready`/`served` once all items reach that stage). Returns the full updated order. Rejected with a validation error if the order is already `completed` or `cancelled`, or if the item does not belong to the given order.

Authorization rule: order must belong to authenticated user's business.

## Kitchen

- `GET /kitchen/orders`
- `POST /kitchen/orders/{id}/accept`
- `POST /kitchen/orders/{id}/preparing`
- `POST /kitchen/orders/{id}/ready`
- `POST /kitchen/orders/{id}/completed`

Optimized for KDS polling by tenant/status.

## Waiter

- `GET /waiter/dashboard`
- `POST /waiter/orders/{id}/served`

Waiter dashboard returns active tables and active orders.

## Payments

- `GET /payments`
- `POST /payments`
- `GET /payments/{id}`

Create body:

```json
{
  "order_id": 1,
  "payment_method": "cash",
  "payment_gateway": null,
  "transaction_id": "txn_123",
  "amount": 420,
  "status": "paid",
  "paid_at": "2026-08-08T12:00:00Z"
}
```

Gateway response/secrets are not returned.

## Offers

- `GET /offers`
- `POST /offers`
- `GET /offers/{id}`
- `PUT /offers/{id}`
- `DELETE /offers/{id}`

Body:

```json
{
  "name": "Monday Offer",
  "description": "Monday discount",
  "offer_type": "percentage",
  "discount_value": 50,
  "rules": { "day": "monday" },
  "starts_at": "2026-08-08T00:00:00Z",
  "ends_at": "2026-08-31T23:59:59Z",
  "is_active": true
}
```

Delete deactivates an offer.

## Coupons

- `GET /coupons`
- `POST /coupons`
- `GET /coupons/{id}`
- `PUT /coupons/{id}`
- `DELETE /coupons/{id}`
- `POST /coupons/validate`
- `POST /coupons/apply`

Create/update body:

```json
{
  "code": "SAVE10",
  "type": "percentage",
  "value": 10,
  "minimum_order": 100,
  "maximum_discount": 50,
  "usage_limit": 1000,
  "per_user_limit": 1,
  "starts_at": "2026-08-08T00:00:00Z",
  "expires_at": "2026-08-31T23:59:59Z",
  "is_active": true
}
```

Validate/apply body:

```json
{
  "code": "SAVE10",
  "subtotal": 300
}
```

Coupon validation is server-side.

## Notifications

- `POST /device-tokens`
- `DELETE /device-tokens`
- `GET /notifications`
- `GET /notifications/unread-count`
- `POST /notifications/{id}/read`
- `POST /notifications/read-all`

Device token body:

```json
{
  "device_token": "ExponentPushToken[...]",
  "expo_push_token": "ExponentPushToken[...]",
  "platform": "expo",
  "app_version": "1.0.0",
  "device_id": "device-id"
}
```

`device_token` and `expo_push_token` are both accepted; the backend stores the token on `users.expo_push_token`.

Notification data supports future order/payment/offer/coupon/system payloads.

## Dashboard

`GET /dashboard`

Returns:

- today's orders, and pending/preparing/ready/served/completed/cancelled counts
- today's revenue (paid orders only) and this month's revenue with month-over-month growth percent
- last 5 days revenue trend (`revenue_trend`, one entry per day with orders)
- average order value and average order fulfillment time in minutes (`avg_order_value`, `avg_order_minutes`)
- active/unavailable item counts
- service point status summary (`service_points_status` keyed by status, plus a flattened `service_points_summary` with `total`/`occupied`/`available`/`bill_pending`)
- `recent_orders`: last 10 orders pre-formatted for UI display (`table` location label, `items` as a "2x Paneer Tikka, 1x Cola" summary string, `total`, `status`, `payment_status`, `time`)
- `top_selling_items`: top 5 items this month by quantity sold, with `sold` count and `percentage` relative to the top item
- unread notifications count

## Reports

- `GET /reports/daily-sales?from=2026-08-01&to=2026-08-08`
- `GET /reports/monthly-sales`
- `GET /reports/orders`
- `GET /reports/item-sales`
- `GET /reports/category-sales`
- `GET /reports/payments`
- `GET /reports/cancelled-orders`
- `GET /reports/top-selling-items`

Reports are tenant-scoped and support date filters where appropriate.

## Authorization Rules

- Authenticated user's `business_id` is the tenant boundary.
- Changing IDs in URLs does not grant access to another business.
- Public QR endpoints never expose payment secrets or internal configuration.
- Public order status uses `order_number`, not an internal database ID.
