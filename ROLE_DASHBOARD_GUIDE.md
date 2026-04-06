# Panduan Login Role-Based Dashboard

## 📋 Perubahan yang Dilakukan:

### 1. Update User Model
- Tambahkan `'role'` ke `$fillable` agar role dapat diisi saat membuat user

### 2. Update Routes dengan Middleware Role
- Admin routes: `Route::middleware(['auth', 'role:admin'])`
- Petugas routes: `Route::middleware(['auth', 'role:petugas'])` 
- User routes: `Route::middleware(['auth', 'role:user'])`

### 3. Middleware RoleMiddleware
Sudah ada di `app/Http/Middleware/RoleMiddleware.php`:
```php
public function handle(Request $request, Closure $next, $role)
{
    if (auth()->check() && auth()->user()->role === $role) {
        return $next($request);
    }
    abort(403);
}
```

### 4. RedirectIfAuthenticated Middleware
Baru dibuat untuk redirect authenticated users ke dashboard mereka berdasarkan role

### 5. Database & Seeding
- Migration urutan telah diperbaiki
- DatabaseSeeder membuat 3 test users

---

## 🔑 Test Credentials:

### Admin Dashboard
- **Email**: `admin@gmail.com`
- **Password**: `admin123`
- **URL**: `http://localhost/laravel12/admin/dashboard`
- **Role**: `admin`

### Petugas Dashboard
- **Email**: `petugas@gmail.com`
- **Password**: `petugas123`
- **URL**: `http://localhost/laravel12/petugas/dashboard`
- **Role**: `petugas`

### User Dashboard
- **Email**: `user@gmail.com`
- **Password**: `user123`
- **URL**: `http://localhost/laravel12/user/dashboard`
- **Role**: `user`

---

## ✅ Cara Testing:

1. Login dengan akun admin → akan redirect ke `/admin/dashboard`
2. Login dengan akun petugas → akan redirect ke `/petugas/dashboard`
3. Login dengan akun user → akan redirect ke `/user/dashboard`
4. Jika coba akses dashboard role lain → akan error 403 (Forbidden)

---

## 📂 File yang Diubah:

1. `app/Models/User.php` - Tambah 'role' ke fillable
2. `routes/web.php` - Update middleware di setiap route group
3. `routes/auth.php` - Update guest middleware 
4. `app/Http/Middleware/RedirectIfAuthenticated.php` - Baru dibuat
5. `database/migrations/*.php` - Perbaiki urutan timestamp
6. Sistem sudah ter-seed dengan 3 test users

---

## 🔍 Database Users:

```
ID | Name    | Email              | Role    | Password
---|---------|-------------------|---------|----------
1  | User    | user@gmail.com    | user    | user123
2  | Admin   | admin@gmail.com   | admin   | admin123
3  | Petugas | petugas@gmail.com | petugas | petugas123
```

---

## 🚀 Cara Menjalankan:

```bash
# Fresh migrate & seed (sudah selesai)
php artisan migrate:fresh --seed

# Jalankan server
php artisan serve

# Akses di browser
http://localhost:8000/login
```

---

## ✨ Fitur Role-Based Access Control:

✅ Admin dapat akses semua inventory (tripod, videobooth, peminjaman)
✅ Petugas hanya bisa akses dashboard petugas
✅ User hanya bisa akses dashboard user dan list tripod untuk sewa
✅ Automatic redirect ke dashboard sesuai role setelah login
✅ Protected routes dengan middleware role validation
✅ 403 Error jika user coba akses role yang bukan mereka

