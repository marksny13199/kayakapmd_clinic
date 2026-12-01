# Walkthrough: Responsive Clinical Login Page

## Overview
The login screen now uses the requested calm, clinical/admin presentation:
a full-viewport cover hero photo, a 25%-opacity Bootstrap-blue overlay, and a
single centered white card with a 2rem radius and soft Bootstrap-style shadow.
The form, validation alert, logo, copyright line, CSRF token, and named routes
are preserved. Fixed desktop dimensions were replaced with capped, responsive
rules so the page scrolls and the logo scales on smaller screens.

## Changes Made

### 1. `resources/views/login.blade.php`
- Removed the login-specific FOUC theme script and the admin-theme CSS
  variables that previously recolored the card border and primary button.
- Added a self-contained login stylesheet using a system sans-serif stack,
  1rem base size, 1.5 line height, `#212529` text, and fixed `#0d6efd`
  primary blue.
- Moved the hero photo to `.login-page-shell` with centered `cover` sizing and
  `no-repeat`; `.login-page-shell::before` paints the 25%-opacity blue layer.
- Replaced `w-25` with `clamp(18rem, 25vw, 28rem)` plus `max-width: 100%`,
  auto margins, 3rem vertical padding, a 2rem radius, and a
  `0 0.5rem 1rem rgba(0,0,0,.15)` shadow.
- Kept `$activeTheme->logo_path` with the `images/logo.png` fallback and set a
  320px base width with percentage and breakpoint ceilings (16rem tablet,
  14rem phone, 11rem very small phone).
- Kept the form at 75% of the card, 1rem group gaps, bold zero-margin labels,
  standard bordered inputs with subtle focus transitions, and the compact red
  alert above the username field.
- Kept the solid blue Login button and small underlined blue recovery button,
  now in a tight 0.5rem stack.
- Replaced body `overflow-hidden` with `overflow-y: auto`, added responsive
  shell/card padding, and fixed the white copyright line at bottom-right.
- Removed the top-right theme switcher and added login-scoped light overrides
  so a persisted global dark theme cannot alter the white card or blue controls.

### 2. `tests/Feature/AdminThemeSettingsTest.php`
- Renamed and rewrote the login theme assertion to verify the dynamic logo is
  still honored while the fixed clinical palette, hero image, responsive card,
  copyright line, and absence of the removed theme switcher are enforced.

## Verification

### Automated Tests
```text
php artisan test --filter=AuthTest
Tests: 18 passed (60 assertions)

php artisan test --filter=AdminThemeSettingsTest
Tests: 8 passed (39 assertions)
```

### Live Preview
- The Herd preview bridge reported a cross-origin `SecurityError` when reading
  `document`/`Location`, so screenshot verification was unavailable in this
  session. No JavaScript errors were introduced by the Blade/CSS-only change.

## Result
The authentication flow is unchanged; only the login page presentation and its
theme-focused test were updated. Changes were left uncommitted for review.
