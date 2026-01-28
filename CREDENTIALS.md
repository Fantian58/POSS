# Kredensial Login Aplikasi POS

**Semua user menggunakan password yang sama: `password`**

## Admin Users

### Owner
- **Email:** owner@pos.com
- **Password:** password
- **Role:** Admin

### Administrator
- **Email:** admin@pos.com
- **Password:** password
- **Role:** Admin

### Super Admin
- **Email:** superadmin@pos.com
- **Password:** password
- **Role:** Admin

### Admin Baru
- **Email:** admin_baru@pos.com
- **Password:** admin123
- **Role:** Admin

## Cashier Users

### Kasir 1
- **Email:** kasir@pos.com
- **Password:** password
- **Role:** Kasir

### Kasir 2
- **Email:** kasir2@pos.com
- **Password:** password
- **Role:** Kasir

### Budi Santoso
- **Email:** budi@pos.com
- **Password:** password
- **Role:** Kasir

### Siti Nurhaliza
- **Email:** siti@pos.com
- **Password:** password
- **Role:** Kasir

### User Baru
- **Email:** user@pos.com
- **Password:** password123
- **Role:** Kasir

### Kasir Baru
- **Email:** cashier_baru@pos.com
- **Password:** cashier123
- **Role:** Kasir

---

## Cara Menggunakan

1. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```

2. Akses aplikasi di browser:
   ```
   http://localhost:8000/login
   ```

3. Login menggunakan salah satu kredensial di atas

---

**Catatan:** File ini hanya untuk development. Jangan commit file ini ke production!
