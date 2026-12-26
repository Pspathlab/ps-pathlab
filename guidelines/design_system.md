# PS PathLab Design System & UI Guidelines

This document establishes the official Design System and UI Guidelines for **PS PathLab**, derived from a comprehensive audit of the existing codebase. The goal of this guideline is to unify the visual experience across all patient-facing portals, resolve structural redundancies, and establish clear patterns for future frontend development.

---

## 1. Technical Stack Overview

The PS PathLab frontend architecture relies on a hybrid asset delivery pipeline:

*   **Core Backend/Routing**: Laravel 12.x
*   **Patient-Facing CSS Framework**: Bootstrap 5.3.3 (via CDN inside layouts)
*   **Utility & Core Styling**: Tailwind CSS v4.0.0 (Vite pipeline)
*   **Administration Console**: Filament 3.3 (Isolated Tailwind configuration)
*   **Micro-interactions**: Alpine.js v3.4.2 & Custom JavaScript
*   **Carousels / Sliders**: Swiper 9 (via CDN)
*   **Iconography**: FontAwesome 6.4.0 & Bootstrap Icons (via CDNs)

---

## 2. Design Audit & Current Visual Inconsistencies

During the project audit, several architectural and design inconsistencies were identified that require alignment:

### ⚠️ A. Structural Redundancy (Nested HTML Scaffolding)
A critical issue exists in the templating structure where root HTML layout wrappers are duplicated:
*   [app.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/layouts/app.blade.php) declares `<!DOCTYPE html>`, `<head>`, and `<body>`.
*   It includes [header.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/layouts/header.blade.php) at the top of the body, which **declares its own duplicate** `<!doctype html>`, `<head>`, and `<body>` tags.
*   Similarly, [footer.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/layouts/footer.blade.php) contains closing `</body>` and `</html>` tags, duplicating the closing wrapper structure.
*   *Impact:* This creates malformed, non-semantic HTML outputs.

### ⚠️ B. Typography Drift
Three distinct font systems are loaded and applied across different pages:
1.  **Instrument Sans**: Loaded via `fonts.bunny.net` on the fallback welcome page.
2.  **Inter**: Declared in [frontend.css](file:///c:/xampp/htdocs/pspathlab/resources/css/frontend.css) as the body default, and hardcoded in [login.css](file:///c:/xampp/htdocs/pspathlab/resources/css/login.css) and [verifyotp.css](file:///c:/xampp/htdocs/pspathlab/resources/css/verifyotp.css).
3.  **Poppins**: Loaded and hardcoded specifically in [registration.css](file:///c:/xampp/htdocs/pspathlab/resources/css/registration.css).
*   *Impact:* Interrupted text aesthetics when navigating from registration to login or home.

### ⚠️ C. Ad-Hoc Style Elements
Many Blade templates (e.g., [dashboard.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/dashboard.blade.php), [contact.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/contact.blade.php), [checkout.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/checkout.blade.php)) embed page-specific `<style>` tags directly inside `@section('content')`.
*   *Impact:* Style duplication, selector collision risks, and difficulty implementing global adjustments (like Dark Mode).

---

## 3. Design Tokens & Core Theme

### 3.1 Color Palette
The brand colors represent a medical/diagnostics theme utilizing a primary Blue, a bright Accent Red for highlights and urgent actions, and soft neutral backgrounds.

| Role | Color Name | Hex / Value | Usage in CSS / Blade |
| :--- | :--- | :--- | :--- |
| **Primary Corporate Blue** | Main Corporate Blue | `#2957a4` | `var(--teal)`, `.main_color`, `.btn-login` border |
| **Primary Accent Red** | Bright Highlight Red | `#e02b20` | `var(--primary)`, `.highlight`, active nav status, heartbeat line |
| **Secondary Accent Red** | Alert/Subscribe Red | `#eb2f2f` | Footer subscribe hover controls |
| **Muted Alert Orange** | Warning / Popups | `#fd7e14` | Announcement headers and notices |
| **Validation Blue** | Bootstrap Standard Blue | `#0d6efd` | Primary buttons, form inputs, titles in auth forms |
| **Success Emerald** | Lab Selection Green | `#20c997` / `#00bfa6` | Selected lab states, checkout badges |
| **Authentication BG** | Teal-Green Gradient | `linear-gradient(90deg, #057AE1 0%, #01D57F 100%)` | Main background for auth wrappers |
| **Neutral Dark Grey** | Search Banner BG | `#2b2b2b` | Home page search container background |
| **Neutral Soft Grey** | Container / Card BG | `#f5f6f7` / `#fafafa` | Card backdrops (`--muted`) |
| **Body Background** | Off-White Slate | `#FDFDFC` / `#ffffff` | Page body background |

---

### 3.2 Typography Guidelines
To resolve typography drift, **Inter** is designated as the primary font face for all content, interfaces, inputs, and titles, while **Poppins** is reserved exclusively as a secondary heading font if needed.

*   **Primary Font Face:** `Inter, system-ui, -apple-system, sans-serif`
*   **Fallback Font Face:** `sans-serif`

#### Font Weights
*   `400` (Regular): Default body text, descriptions, paragraph text.
*   `600` (Semi-Bold): Subheadings, form labels, secondary button text.
*   `700` (Bold): Page titles, primary actions, callouts, alerts.

---

### 3.3 Border Radius Standards
Components currently use inconsistent radiuses ranging from 6px to 20px. The design system standardizes these sizes:

```scss
$radius-xs: 4px;   // Small utilities, badges, helper borders
$radius-sm: 8px;   // Default cards (reviews, blog, small lists), topbar action buttons
$radius-md: 12px;  // Default buttons (pill / rounded-pill exceptions apply), input fields, standard modals
$radius-lg: 16px;  // Content wrappers, popups, enquiry header wraps
$radius-xl: 20px;  // Registration wrappers, hero cards
```

---

### 3.4 Depth, Elevation & Shadows
Shadow configurations are consolidated into three tiers to establish consistent vertical levels:

```css
/* Elevation Level 1 (Default Cards & Inputs) */
.shadow-sm {
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

/* Elevation Level 2 (Hover states & Active packages) */
.shadow-md {
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

/* Elevation Level 3 (Authentication containers & Modals) */
.shadow-lg {
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
}
```

---

## 4. UI Components Specification

### 4.1 Buttons
Buttons must maintain standard layouts depending on their type.

1.  **Brand Call-To-Action (Prescription & Callback):**
    *   *Color:* Accent Red (`#e02b20`).
    *   *Border:* None.
    *   *Radius:* `6px` for navigation-integrated buttons; `30px` (rounded-pill) for content-based triggers.
2.  **Corporate Outline Buttons (Header Login):**
    *   *Border:* `2px solid #2957a4`.
    *   *Background:* `#ffffff` (transparent default).
    *   *Hover state:* Color changes to white, background shifts to Blue (`#2957a4`).
    *   *Radius:* `50px` (fully rounded pill).
3.  **Form Submission Actions (Login, Registration, Enquiry Submit):**
    *   *Color:* Bootstrap Blue (`#0d6efd`) or Accent Red (`#e02b20`).
    *   *Radius:* `12px` (matching input radiuses).
    *   *Height:* `45px` - `50px` with thick font weights (`600` or `700`).

---

### 4.2 Form Controls & Inputs
Fields must remain consistent, especially inside modal panels:
*   **Dimensions:** Default height: `50px` for text inputs. OTP inputs: `50px width x 55px height`.
*   **Border:** `2px solid #d0d7de` or `1px solid #ced4da` with a border radius of `10px` or `12px`.
*   **Focus State:** Shift border to Bootstrap Blue (`#0d6efd`) with a subtle glow:
    ```css
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
    }
    ```
*   **Icons:** Positioned at `left: 16px` with custom padding (`ps-5`) to avoid text overlap. Icon color should reflect the field category (e.g. Blue `#0d6efd` or Red `#e02b20` tags).

---

### 4.3 Content Cards (`.pkg-card`, `.service-card`, `.review-card`)
Cards are the primary vehicle for presenting diagnostic packages:
*   **Default State:** Background `#fff`, border-radius `10px` or `12px`, padding `20px`, box-shadow `shadow-sm`.
*   **Hover State:**
    ```css
    .pkg-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    ```

---

## 5. Architectural Recommendations for Frontend Developers

### 🛠️ Recommendation 1: Unify HTML Shell Scaffolding
Move all HTML scaffolding to [app.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/layouts/app.blade.php). Remove nested `<!DOCTYPE html>`, `<head>`, and `<body>` tags from [header.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/layouts/header.blade.php) and [footer.blade.php](file:///c:/xampp/htdocs/pspathlab/resources/views/patient/layouts/footer.blade.php).

*Ideal Flow:*
```html
<!-- app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- CSS imports, CDN links, Meta properties -->
</head>
<body>
    @include('patient.layouts.header')
    <main>@yield('content')</main>
    @include('patient.layouts.footer')
    <!-- JS scripts -->
</body>
</html>
```

---

### 🛠️ Recommendation 2: Centralize Page-Specific Styles
Extract nested style blocks from Blade views into dedicated files or reference them using CSS custom properties inside [frontend.css](file:///c:/xampp/htdocs/pspathlab/resources/css/frontend.css) or Tailwind utilities.

*Example - Standardizing custom card colors:*
Avoid:
```html
<!-- In checkout.blade.php -->
<style>
    .lab-header { background: #e9faf6; border-radius: 12px; }
</style>
```
Preferred (add utility/component classes in frontend.css):
```css
/* In frontend.css */
.lab-header {
    background: var(--muted-green, #e9faf6);
    border-radius: var(--radius-md, 12px);
}
```

---

### 🛠️ Recommendation 3: Utilize Tailwind CSS Utility Migration
Since Tailwind CSS v4.0 is installed, developers are encouraged to leverage utility classes instead of writing custom CSS rules for spacing (`margin`, `padding`), shadows, and colors:

*   Instead of writing `.container { margin-top: 30px; }` in a `<style>` block, use Tailwind classes: `<div class="container my-8">`.
*   Replace manual card styling hover animations with Tailwind: `class="transition duration-300 hover:-translate-y-1 hover:shadow-md"`.
