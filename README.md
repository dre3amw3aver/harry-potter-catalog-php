# Harry Potter Book Shop

A simple Harry Potter book shop catalog built for a PHP fundamentals activity. Book cards come from a multidimensional associative array; PHP formats prices, calculates inventory value, and displays stock badges.

## Run locally

1. Install PHP 8.0 or newer, or use the PHP included with XAMPP.
2. Open a terminal in this project folder.
3. Start PHP's built-in development server:

   ```powershell
   php -S localhost:8000
   ```

4. Visit <http://localhost:8000>.

With XAMPP, place the folder in `htdocs` and visit `http://localhost/harry-potter-catalog-php/`.

## Project files

- `index.php` — book data, formatting and summary functions, dynamic catalog rendering
- `partials/header.php` and `partials/footer.php` — shared layout loaded with `require`
- `assets/style.css` — responsive custom styling
- Open Library cover images are loaded by ISBN and attributed in the footer.
- `docs/` — static HTML and CSS copy for GitHub Pages

The page uses original book descriptions and CSS-generated artwork; no images or JavaScript libraries are required.

## GitHub Pages

GitHub Pages serves static files and does not execute PHP. The `docs/` folder contains the generated HTML version, while the PHP source remains available for running locally. GitHub Pages is configured to deploy from the `main` branch's `/docs` folder. The site will be available at <https://dre3amw3aver.github.io/harry-potter-catalog-php/>.

## Assignment screenshots

1. Open <http://localhost:8000> and capture the browser window with the address bar visible as `screenshots/catalog.png`.
2. Press **Ctrl+U** to open View Page Source, then capture the rendered HTML and source URL as `screenshots/page-source.png`. The source should contain regular HTML, not PHP code.
