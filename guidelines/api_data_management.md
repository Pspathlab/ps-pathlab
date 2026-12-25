# API Design & Data Management Guidelines

This document details coding conventions and state management standards for handling diagnostic products, booking carts, addresses, and JSON endpoints.

---

## 1. Naming Conventions

### 1.1 Database & Eloquent Models
*   **Models**: Singular PascalCase (e.g., `Lab`, `Package`, `Test`, `Appointment`, `Review`).
*   **Database Tables**: Plural snake_case (e.g., `labs`, `packages`, `tests`, `appointments`).
*   **Foreign Keys**: Singular model name suffixed with `_id` (e.g., `appointment_id`, `lab_id`).
*   **Boolean Columns**: Prefix with `is_` or `show_` or `display_` (e.g., `is_public`, `show_to_public`, `display_popup`).

---

## 2. API Response Formatting

All AJAX endpoints return standardized JSON packages. Developers must maintain uniform key-naming conventions (camelCase or snake_case) depending on application rules:

### 2.1 Standard JSON Structures
For searches and live autocompletes, return items with distinct arrays:

*Review Code Reference:* [web.php (Search Route)](file:///c:/xampp/htdocs/pspathlab/routes/web.php)
```json
{
  "tests": [
    { "id": 1, "test_name": "Thyroid Profile" }
  ],
  "packages": [
    { "id": 5, "package_name": "Full Body Checkup" }
  ]
}
```

---

## 3. Cart & Checkout State Flow

### 3.1 Cart Session Storage
*   The cart session stores items using a prefix syntax (e.g., `test_` prefix for standard laboratory tests and mapped packages).
*   State adjustments should be handled through AJAX handlers to prevent page-refresh delays.
*   Upon patient changes or address updates, clear outdated or invalid cache files or session keys.

### 3.2 Key Verification Points in Checkout
1.  **Patient Selection Verification**: Before checkout completion, verify that the patient profile exists and is assigned to the authenticated user.
2.  **Slot Booking Validation**: Check that the requested booking slot has availability before initiating the payment gateway loop.
