# Codebase Concerns & Historical Fixes

## Critical Issues Resolved
1. **Broken Styling / Missing Assets upon Initial Run**:
   - **Root Cause**: 
     - `.env` configured with `PHP_CLI_SERVER_WORKERS=4` on Windows. Windows PHP CLI lacks PCNTL process forking, printing `forking is not supported on this platform` and hanging or failing to serve concurrent asset requests from browsers.
     - `APP_URL=http://localhost` omitted the port `:8000` when running via `php artisan serve`.
     - `customizer.min.js` (an obsolete Cartzilla demo color switcher script) threw an unhandled `TypeError: Cannot set properties of null (setting 'checked')` on page load.
     - PWA `manifest.json` returned 404.
   - **Resolution**:
     - Disabled `PHP_CLI_SERVER_WORKERS` in `.env`.
     - Updated `APP_URL` to `http://localhost:8000`.
     - Removed `customizer.min.js` from master layout.
     - Generated standard `public/manifest.json`.
     - Created `C:\xampp\htdocs\product` directory junction for developers running Apache via XAMPP.
     - Standardized root `.htaccess` to handle Apache subrequests seamlessly.

## Additional Codebase Notes
- **Direct Public File Uploads**:
  - Uploaded banners, categories, and products are stored directly in `public/banner/`, `public/Category/`, and `public/product/` rather than Laravel's `storage/app/public`.
- **Database Switching**:
  - Application defaults to SQLite (`database.sqlite`). An SQL export (`informativewebsite.sql`) from MariaDB/MySQL is available if deploying to a MySQL host.
