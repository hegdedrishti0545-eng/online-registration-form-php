# Online Application / Registration Form

A responsive PHP registration form built with HTML, CSS, JavaScript, jQuery and PHP.

## Features
- Personal details, contact details, programme selection and address fields
- Client-side validation using jQuery
- Server-side validation using PHP
- Escaped output to help prevent HTML injection
- CSRF token check
- Styled submission confirmation page
- Print application button
- Mobile-friendly layout

## Requirements
- PHP 7.4+ (PHP 8.x recommended)
- A web server with PHP support (Apache or Nginx)
- Internet connection for the jQuery and Google Fonts CDN links

## Run locally
1. Install XAMPP (or another PHP-enabled local server).
2. Copy the `online_registration_app` folder into XAMPP's `htdocs` directory.
3. Start **Apache** in the XAMPP Control Panel.
4. Open `http://localhost/online_registration_app/` in your browser.
5. Complete the form and click **Submit application**.

You can also use PHP's built-in development server from this folder:
```bash
php -S localhost:8000
```
Then open `http://localhost:8000`.

## Host on a cloud platform
This is a PHP application, so deploy it to a host that supports PHP. Vercel's standard static hosting does not run PHP files directly.

One beginner-friendly route is a PHP shared host such as InfinityFree (check its current free-plan limits and terms):
1. Create an account with a PHP hosting provider.
2. Create a hosting account and open its File Manager (or connect using the FTP details provided).
3. Upload the **contents** of this project folder into the website's document root (often named `htdocs`).
4. Make sure `index.php` is in the document root and the `assets` folder is beside it.
5. Open the domain/subdomain supplied by the host and test a sample submission.

For a managed cloud deployment, choose a provider that explicitly supports PHP applications and follow its current PHP deployment guide. Do not upload this project to a static-only hosting target.

## Important project note
This is a demonstration form. Submitted details are validated and displayed in the browser, but they are **not saved to a database or sent by email**. Add a database and appropriate privacy/security controls before using it for real registrations. Do not collect sensitive personal information in a public demo.
