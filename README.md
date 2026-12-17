# Wizarding Supply Co. Catalog

A server-rendered, Harry Potter-inspired PHP catalog built for a PHP fundamentals activity. Product cards come from an associative array; PHP formats the prices, calculates the inventory summary, and displays stock badges.

## Run locally

1. Install PHP 8.0 or newer, or use the PHP included with XAMPP.
2. Open a terminal in this project folder.
3. Start PHP's built-in development server:

   ```powershell
   php -S localhost:8000
   ```

4. Visit <http://localhost:8000>.

With XAMPP, place the folder in `htdocs` and visit `http://localhost/harry-potter-catalog/`.

## Project files

- `index.php` — product data, formatting and summary functions, dynamic catalog rendering
- `partials/header.php` and `partials/footer.php` — shared layout loaded with `require`
- `assets/style.css` — responsive custom styling

The page uses original product descriptions and CSS-generated artwork; no images or JavaScript libraries are required.
