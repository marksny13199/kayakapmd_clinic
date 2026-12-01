# Implementation Plan: Responsive Clinical Login Page

## Goal Description
Port the requested full-screen, clinical/admin login presentation into
`resources/views/login.blade.php` while preserving the existing authentication
form, validation alert, CSRF token, dynamic clinic logo, and named routes.

The current view already has the core visual arrangement but uses a fixed
`w-25` card, a fixed 320px logo, `overflow-hidden` on the body, a dark-mode
theme switcher, and admin-theme-driven button/accent colors. Those details
conflict with the requested fixed clinical palette and small-screen usability.

## Proposed Changes

### 1. `resources/views/login.blade.php`
- Replace the FOUC/theme script and dynamic CSS variables with a self-contained
  login-only stylesheet using a system sans-serif stack and fixed Bootstrap 5
  primary blue (`#0d6efd`).
- Render the hero photo as a centered, cover-scaled background on a
  full-viewport shell and add a 25%-opacity blue overlay via a pseudo-element.
- Center a white login card with auto margins, `clamp()`-based desktop width,
  a `max-width` cap, 2rem radius, and Bootstrap-style shadow.
- Keep the configured active-theme logo (falling back to
  `images/logo.png`) but scale it down on tablet/phone breakpoints.
- Keep the form at roughly 75% of the card width with bold labels, compact
  validation alert, blue submit button, and underlined recovery link.
- Replace `overflow-hidden` with vertical scrolling and responsive padding so
  short viewports can reach the whole card.
- Add light-mode overrides scoped to the login page so a globally persisted
  dark theme cannot change the white card, blue controls, or input colors.
- Remove the top-right theme switcher because the brief specifies no extra
  decoration and a fixed white/blue presentation.

### 2. `tests/Feature/AdminThemeSettingsTest.php`
- Update the login-page theme test to assert the dynamic logo is still honored
  while the fixed clinical palette, hero background, responsive card classes,
  copyright line, and absence of the removed theme switcher are enforced.

### 3. Documentation
- Persist this plan and the post-implementation walkthrough under `.gemini/`.

## Interface Contracts Preserved
- `GET login` still returns `view('login')`.
- `POST login.authenticate` still receives `username`, `password`, and `_token`.
- `$errors->first()` still renders above the username input.
- `#login_header_logo` remains the login logo element ID.

## Verification Plan
- Run `php artisan test --filter=AuthTest`.
- Run `php artisan test --filter=AdminThemeSettingsTest`.
- Refresh the live preview and check desktop, tablet, and phone widths with
  `SetPreviewSize` + `TakePreviewScreenshot` when the preview bridge allows it.
- Do not commit; leave changes in the working tree for review.
