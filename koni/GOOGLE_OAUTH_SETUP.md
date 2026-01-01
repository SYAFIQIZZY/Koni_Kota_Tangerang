# Setup Google OAuth Login

## Langkah-langkah Setup:

### 1. Buat Google OAuth Credentials

1. Buka [Google Cloud Console](https://console.cloud.google.com/)
2. Buat project baru atau pilih project yang sudah ada
3. Aktifkan **Google+ API** atau **Google Identity API**
4. Buka **Credentials** → **Create Credentials** → **OAuth client ID**
5. Pilih **Web application**
6. Tambahkan **Authorized redirect URIs**:
   ```
   http://localhost:8000/auth/google/callback
   http://yourdomain.com/auth/google/callback
   ```
7. Copy **Client ID** dan **Client Secret**

### 2. Update File .env

Tambahkan konfigurasi berikut ke file `.env`:

```env
GOOGLE_CLIENT_ID=your-google-client-id-here
GOOGLE_CLIENT_SECRET=your-google-client-secret-here
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### 3. Clear Cache

Jalankan perintah berikut:

```bash
php artisan config:clear
php artisan cache:clear
```

## Fitur Login:

1. **Login dengan Email/Password** - Untuk admin dan user biasa
2. **Login dengan Google** - Untuk semua user (akan otomatis membuat akun jika belum ada)
3. **Auto Redirect**:
   - Admin → `/admin/dashboard`
   - User biasa → `/` (homepage)

## Catatan:

- User yang login via Google akan otomatis dibuat dengan role `user`
- Admin harus login dengan email/password (tidak bisa via Google untuk keamanan)
- Pastikan redirect URI di Google Console sesuai dengan URL aplikasi Anda

