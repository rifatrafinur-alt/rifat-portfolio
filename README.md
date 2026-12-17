# RNR Portfolio (PHP)

One-page bilingual (English/Bengali) portfolio. Contact messages are saved in a database and can be read at `/admin.php`.

## Run locally
**Option A (XAMPP, easiest):** install XAMPP, copy this folder into `C:\xampp\htdocs\rnr`, start Apache, open http://localhost/rnr
**Option B (PHP installed):** double-click `START.bat`, or run `php -S localhost:8000` in this folder.

## Edit your content
- Email, phone, social links, admin password, database: `config.php`
- Projects: `projects.php` (put images in `assets/img/`, then use `assets/img/name.jpg` as `image`)
- English/Bengali text: `assets/js/i18n.js`
- Colors: top of `assets/css/style.css`

## Deploy
Any PHP host (cPanel shared hosting, Hostinger, etc.): upload all files into `public_html` via File Manager or FTP. Make sure the `data` folder is writable. Set `admin_password` in `config.php`. For MySQL, put your DB details in `config.php`.
