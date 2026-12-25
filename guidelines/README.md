# PS PathLab — Engineering & Architecture Guidelines

Welcome to the PS PathLab development documentation hub. To maintain high code quality, security, performance, and scalability across our diagnostic laboratory platform, all contributors and developers must adhere to the standards outlined in these documents.

---

## 📚 Guideline Index

| Document | Description | Target Areas |
| :--- | :--- | :--- |
| 🚀 **[Laravel 12 Coding Guidelines](laravel_12_coding_guidelines.md)** | Core backend architectural principles, strict PHP 8.2+ practices, Actions/Services pattern, Eloquent optimizations, Filament v3 standards, error handling, queues, and testing. | PHP, Laravel 12, Filament v3, Backend Architecture |
| 🔒 **[Patient Security & Privacy Guidelines](security_privacy.md)** | Protected Health Information (PHI) compliance, secure private disk storage, authorized report downloads, OTP authentication, and payment webhooks. | Security, HIPAA/PHI, Storage, Razorpay |
| ⚡ **[API Design & Data Management](api_data_management.md)** | REST & AJAX JSON payload standards, Cart & Checkout state management, booking slot validation, and database conventions. | APIs, State Flow, Session, Cart |
| 🎨 **[Design System Guidelines](design_system.md)** | Color tokens, typography, UI components, micro-animations, glassmorphism, and responsive CSS styling. | Frontend, CSS, UI/UX, Bootstrap / Tailwind |
| 📱 **[Accessibility & Responsive Standards](accessibility_responsive.md)** | WCAG 2.1 compliance, contrast ratios, touch target sizing (48x48px), offcanvas navigation, and mobile UX. | Accessibility, Mobile UI, WCAG |

---

## 🛠️ Quick Quality Checklist

Before submitting code or pushing changes:
1. **Linting**: Run `vendor/bin/pint` to ensure PSR-12 and Laravel code style compliance.
2. **Type Safety**: Ensure `declare(strict_types=1);` and full parameter/return type hinting across all new PHP classes.
3. **PHI Security**: Verify all medical reports are stored in `Storage::disk('private')` and served through authenticated routes with policy checks.
4. **No Direct `env()`**: Ensure `config('...')` is used instead of `env('...')` in application logic.
5. **No N+1 Queries**: Ensure all relationships inside loops or table listings are eager loaded (`with()`).
6. **Tests**: Run `php artisan test` to verify automated test suites pass.
