# Panduan Deploy Manual Fruitify ke Azure App Service (Linux)

File ini berada di `.gitignore` sehingga hanya tersimpan di komputer lokal kamu dan tidak ikut ter-push ke GitHub.

---

## Ringkasan File yang Sudah Disiapkan
- `bootstrap/app.php`: sudah mengaktifkan `trustProxies(at: '*')` agar login, CSRF, dan HTTPS berjalan mulus di Azure.
- `database/seeders/DatabaseSeeder.php`: mendukung `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` dari Environment Variables Azure.
- `azure/default` & `azure/startup.sh`: konfigurasi Nginx (root ke `/public`) dan skrip startup otomatis (migrasi, link storage, auto-seed admin jika `users` masih kosong).

---

## Langkah 1: Buat Web App di Azure Portal

1. Buka **Azure Portal** -> **Create a resource** -> **Web App**.
2. Pengaturan dasar:
   - **Publish:** `Code`
   - **Runtime stack:** `PHP 8.4`
   - **Operating System:** `Linux`
   - **Pricing Plan:** `F1 (Free)` atau `B1 (Basic)`

---

## Langkah 2: Atur Environment Variables di Azure Portal

Masuk ke Web App -> **Settings -> Environment variables -> App settings**, lalu tambahkan:

```env
APP_NAME=Fruitify
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:ISI_DARI_KEY_GENERATE
APP_URL=https://NAMA-APP-KAMU.azurewebsites.net

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database

# Akun Admin otomatis (ganti password yang kuat)
ADMIN_NAME=Admin Fruitify
ADMIN_EMAIL=admin@fruitify.test
ADMIN_PASSWORD=GantiPasswordAdminYangKuat123
```

Generate `APP_KEY` di terminal lokal:
```powershell
php artisan key:generate --show
```

### Database (pilih salah satu):
**Opsi A — SQLite Persistent (paling praktis untuk demo/tugas):**
```env
DB_CONNECTION=sqlite
DB_DATABASE=/home/database.sqlite
```

**Opsi B — Azure Database for MySQL Flexible Server:**
```env
DB_CONNECTION=mysql
DB_HOST=NAMA-SERVER.mysql.database.azure.com
DB_PORT=3306
DB_DATABASE=fruitify
DB_USERNAME=USERNAME_MYSQL
DB_PASSWORD=PASSWORD_MYSQL
```

Klik **Apply** lalu **Confirm**.

---

## Langkah 3: Atur Startup Command di Azure Portal

Masuk ke Web App -> **Settings -> Configuration -> General settings** -> **Startup Command**:

```bash
bash /home/site/wwwroot/azure/startup.sh
```

Klik **Save**.

---

## Langkah 4: Build & Deploy Manual dari Komputer Lokal

Pastikan aset frontend dan dependency produksi sudah siap di lokal:
```powershell
npm ci
npm run build
composer install --no-dev --optimize-autoloader
```

### Cara A: Deploy via VS Code Extension (Paling Mudah)
1. Install ekstensi **Azure App Service** di VS Code dan login ke akun Azure kamu.
2. Pastikan folder `public/build`, `vendor`, dan `azure/` sudah ada di workspace.
3. Klik kanan pada Web App kamu di sidebar Azure -> **Deploy to Web App...** -> pilih folder proyek `f:\CODE\web-jb-buah`.

### Cara B: Deploy ZIP via Azure CLI
```powershell
az login

# Buat paket zip (pastikan public/build, vendor, dan azure ikut masuk; jangan sertakan .env, node_modules, .git)
Compress-Archive -Path app,azure,bootstrap,config,database,public,resources,routes,storage,vendor,artisan,composer.json,composer.lock -DestinationPath fruitify-deploy.zip -Force

# Upload & deploy manual ke Azure Web App
az webapp deploy --resource-group <NAMA_RESOURCE_GROUP> --name <NAMA_WEBAPP> --src-path fruitify-deploy.zip --type zip

# Hapus file zip lokal setelah selesai
Remove-Item fruitify-deploy.zip
```

*(Setelah deploy selesai, kembalikan dev dependencies lokal jika ingin lanjut coding/test: `composer install`.)*

---

## Langkah 5: Verifikasi & Login Admin

1. Buka `https://NAMA-APP-KAMU.azurewebsites.net` (saat pertama kali jalan, `azure/startup.sh` otomatis menjalankan Nginx config, `storage:link`, `migrate --force`, dan `db:seed --force` jika tabel `users` kosong).
2. Jika ingin memastikan atau menjalankan manual lewat **Azure Portal -> Development Tools -> SSH**:
   ```bash
   cd /home/site/wwwroot
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan optimize
   ```
3. Buka `/login` dan masuk dengan `ADMIN_EMAIL` & `ADMIN_PASSWORD` yang kamu atur di Azure Environment Variables.
