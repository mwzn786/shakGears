# Shak Gears

Website for Shak Gears Athletic Teamwear. Pages are rendered with PHP from editable content, so the admin panel can update text and images.

## Preview

```bash
php -S 127.0.0.1:8080 router.php
```

Then open `http://127.0.0.1:8080`. Product images and the uniform designer can be rotated by dragging.

## Admin

1. Open `/admin/`.
2. On a new install, read `data/setup-key.txt` and use that key to create a password.
3. Use the admin panel to edit the homepage, pages, products, gallery, FAQ, testimonials, size charts, and contact details.
4. Quote requests are saved under Quote requests. They are not emailed until a mail service is connected.

`data/content.json` is created from `data/content.default.json` the first time the site runs. Keep a copy of `data/content.json` and the `uploads/` folder before replacing the site files.

## Hosting

Upload the site to a PHP host such as Hostinger. The web root should contain `index.php`. `data/` and `includes/` are blocked by `.htaccess`.

Public phone, email, address, prices, minimums, size measurements, and turnaround times are left blank until they are added in the admin panel.
