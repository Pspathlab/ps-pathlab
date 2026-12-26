# Accessibility & Mobile Responsiveness Guidelines

PS PathLab is used by a diverse set of patients, including elderly individuals, visually impaired users, and users operating on slow mobile devices. The interface must remain fully responsive, readable, and accessible under WCAG 2.1 specifications.

---

## 1. Typography & Contrast (WCAG Compliance)

### 1.1 Contrast Ratios
*   Text elements must maintain a minimum contrast ratio of **4.5:1** against their background for standard text, and **3:1** for large text (above 18pt or bold 14pt).
*   **Audit finding**: Off-white headers (e.g. `.text-white-50` text on gradient headers) must be verified to ensure clear contrast. Avoid blending brand primary `#2957a4` with dark backgrounds without proper overlay dividers.

### 1.2 Text Scalability
*   Avoid absolute font sizing (e.g., `px` values) for long body content.
*   **Preferred standard**: Use relative units (`rem`, `em`, or percentage values) so that text scales dynamically if a user changes their browser's default font size.
*   Do not disable viewport scaling in the document head:
    *   *Correct Header:* `<meta name="viewport" content="width=device-width, initial-scale=1">`

---

## 2. Touch Target Sizing & Spacing for Mobile Devices

### 2.1 Min Target Area
*   Any interactive element (buttons, test add-to-cart icons, dropdown items) must have a minimum interactive size of **48 x 48 pixels** to prevent accidental clicks.
*   Provide adequate margins or padding between adjacent links (e.g., list items in the footer navigation).

### 2.2 Hover & Focus States
*   Provide visible focus indicators (`:focus` or `:focus-visible`) for form inputs, interactive links, and custom dropdown buttons.
*   **Focus Ring Rule**: Focus rings must be clearly visible, using distinct high-contrast colors (e.g. outline styling or specific border-color glows).

---

## 3. Mobile Navigation & Interactive Menus

### 3.1 Mobile Offcanvas Behavior
The offcanvas sidebar menu is loaded for narrow screens:
*   Ensure that when the offcanvas menu opens, keyboard focus is trapped inside the menu container.
*   Pressing the `Escape` key must close the offcanvas state.
*   Verify the close button (`.btn-close-white`) has a legible `aria-label="Close"` attribute.

### 3.2 Mobile Sticky Bottom Nav
*   The `.mobile-bottom-nav` bar is fixed at `bottom: 0` for mobile users.
*   Icons should always accompany descriptive labels (e.g. "Home", "Packages", "Cart") to ensure readability rather than showing isolated icons.
*   Check that the z-index is set high enough (`1050`) to overlay modal backdrops without visual truncation.
