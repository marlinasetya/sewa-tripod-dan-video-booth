# Login Credentials

Gunakan salah satu akun di bawah untuk login ke aplikasi:

## Test Accounts

### Admin Account
- **Email:** `admin@gmail.com`
- **Password:** `admin123`
- **Role:** Admin (Akses penuh ke semua fitur)

### Petugas Account
- **Email:** `petugas@gmail.com`
- **Password:** `petugas123`
- **Role:** Petugas (Akses dashboard petugas)

### User Account
- **Email:** `user@gmail.com`
- **Password:** `user123`
- **Role:** User (Akses dashboard user)

## Login URL

- **Login Page:** http://127.0.0.1:8000/login
- **Register Page:** http://127.0.0.1:8000/register

## Important Notes

- ✅ Email sudah ter-verify
- ✅ Form Login sudah dibenahi dengan styling dan UX yang lebih baik
- ✅ Text input sudah diperbaiki dengan border dan focus styling
- ✅ Redirect ke dashboard sesuai role sudah diimplementasikan
- ✅ Remember me checkbox tersedia

## Troubleshooting

Jika login tidak berhasil:
1. Pastikan database sudah di-seed: `php artisan migrate:refresh --seed`
2. Cek database: `laravelsewatripot`
3. Pastikan server running: `php artisan serve`
4. Cek Vite dev server: `npm run dev`
