# Deployment instructions

The site is plain PHP 8.1+ with **no build step, no database and no Composer dependencies**. It runs on the same type of hosting as the current blegal.me.

## 0. Before you start
1. **Back up the current site.** Download the whole document root (`public_html/` or similar) by FTP or the hosting file manager, and keep it as `blegal-backup-YYYYMMDD.zip`.
2. Confirm the server runs **PHP ≥ 8.1** (cPanel › *Select PHP Version*, or ask the host).
3. Confirm that PHP `mail()` works on the host, or plan to configure SMTP (see section 4).

## 1. Option A: upload by FTP/SFTP (shared hosting, the usual case)
1. Upload **the contents of the `site/` folder** (not the folder itself) into the document root, replacing the old files.
   - The new files have the same names (`index.php`, `about.php`, `team.php`, `services.php`, `contact.php`), so all existing links keep working.
   - The old folders `css/`, `js/`, `img/` and `fonts/` can stay during a transition, because nothing in the new site references them. Delete them once you are happy.
2. Check that `.htaccess` was uploaded. Dotfiles are hidden in some FTP clients, so enable "show hidden files".
3. Create `app/config.local.php` on the server **only if you need to override settings**:
   ```php
   <?php return ['mail_to' => 'info@blegal.me', 'mail_from' => 'website@blegal.me'];
   ```

## 2. Option B: Git deployment (recommended long term)
```bash
# On the server (SSH), once:
git clone git@github.com:<your-org>/blegal-website.git ~/blegal-website
ln -sfn ~/blegal-website/site ~/public_html     # or point the domain's document root to …/site
# For each release:
cd ~/blegal-website && git pull --ff-only
```
cPanel users can use **Git™ Version Control** with a `.cpanel.yml` deploy task that copies `site/` to `public_html/`.

## 3. Nginx (if the host uses Nginx instead of Apache)
`.htaccess` is ignored on Nginx. Use the following equivalent instead:
```nginx
server {
  listen 443 ssl http2;
  server_name blegal.me;
  root /var/www/blegal/site;
  index index.php;
  error_page 404 /404.php;

  location ^~ /app/ { deny all; }
  location ~ /\.(?!well-known) { deny all; }
  location ~* \.(css|js|woff2|webp|jpg|png|ico)$ { expires 1y; add_header Cache-Control "public, immutable"; }
  location ~ \.php$ { include fastcgi_params; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; fastcgi_pass unix:/run/php/php8.2-fpm.sock; }
  gzip on; gzip_types text/css application/javascript image/svg+xml application/xml;
}
server { listen 80; listen 443 ssl; server_name www.blegal.me; return 301 https://blegal.me$request_uri; }
```

## 4. E-mail delivery for the contact form
- The form uses PHP `mail()`, sent **from** `website@blegal.me` **to** `info@blegal.me`, with the visitor's address as Reply-To.
- Make sure the domain's **SPF** record allows the web server, and enable **DKIM** in cPanel › *Email Deliverability*. Otherwise messages may land in spam.
- If the host blocks `mail()`, change `contact_form_handle()` in `app/contact-form.php` to send through SMTP (for example with PHPMailer). The rest of the code stays the same.
- Test: submit the form and confirm the e-mail arrives. If sending fails, the visitor sees a fallback message with the phone number and e-mail address, and the failure is logged to the PHP error log.

## 5. After go-live checklist
- [ ] `https://blegal.me` loads; `http://` and `www.` redirect to `https://blegal.me`.
- [ ] Old URLs work: `/index.php?l=1`, `/about.php?l=1`, `/team.php?l=1`, `/services.php?l=1`, `/contact.php?l=1`.
- [ ] `https://blegal.me/app/config.php` returns **403**.
- [ ] The contact form sends an e-mail, and the success message appears.
- [ ] **Google Search Console:** add the property, submit `https://blegal.me/sitemap.xml` and request indexing of the home page. The old site carried `noindex`, so this step matters.
- [ ] Test with [PageSpeed Insights](https://pagespeed.web.dev/) (target ≥ 90 on mobile) and the [Rich Results Test](https://search.google.com/test/rich-results) for the LegalService and Person data.
- [ ] Update the Google Business Profile website link if needed.

## 6. Editing content later
All text is in **`site/app/content/en.php`**: firm details, practice areas, team members and bios. To add a lawyer, copy one entry in the `team` array, add the photo to `source-assets/img/`, register it in `tools/optimize_images.py`, then run:
```bash
python3 tools/optimize_images.py     # requires: pip install Pillow
```
Also add the new profile URL to `site/sitemap.xml`.

## 7. Local preview
```bash
cd site
printf "<?php return ['base_url'=>'http://localhost:8080','force_https'=>false,'debug'=>true];" > app/config.local.php
php -S localhost:8080
```
Then open http://localhost:8080.
