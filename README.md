# 🏪 Toko Queen - Sistem Manajemen Toko Modern

<div align="center">
  <img src="public/images/tokoqueen2.png" alt="Toko Queen Logo" width="200">
  
  **Sistem Manajemen Toko Terpadu dengan Interface Modern dan Responsive**
  
  [![Laravel](https://img.shields.io/badge/Laravel-10.x-red.svg)](https://laravel.com)
  [![PHP](https://img.shields.io/badge/PHP-8.1+-blue.svg)](https://php.net)
  [![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com)
  [![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange.svg)](https://mysql.com)
</div>

---

## 📋 Deskripsi

**Toko Queen** adalah sistem manajemen toko terpadu yang dirancang untuk memudahkan pengelolaan operasional bisnis retail. Aplikasi ini menawarkan interface modern dengan desain yang elegan dan responsive, dilengkapi dengan fitur-fitur lengkap untuk manajemen produk, stok, transaksi, dan laporan.

### 🎯 Tujuan
- Memudahkan pengelolaan inventori dan stok
- Meningkatkan efisiensi operasional toko
- Memberikan laporan real-time yang akurat
- Menyediakan interface yang user-friendly

---

## ✨ Fitur Utama

### 🛍️ **Manajemen Produk**
- ✅ Katalog produk dengan kategori
- ✅ Manajemen stok real-time
- ✅ Informasi detail produk
- ✅ Upload gambar produk

### 📦 **Sistem Stok**
- ✅ Stok Opname (Stock Taking)
- ✅ Stok Masuk (Stock In)
- ✅ Stok Keluar (Stock Out)
- ✅ Adjustment Stock
- ✅ Live Stock Monitoring

### 🏪 **Manajemen Gudang**
- ✅ Multi-gudang support
- ✅ Transfer antar gudang
- ✅ Monitoring stok per gudang

### 📊 **Laporan & Analytics**
- ✅ Laporan transaksi
- ✅ Laporan stok
- ✅ Dashboard analytics
- ✅ Export data ke Excel

### 👥 **Manajemen User**
- ✅ Role-based access control
- ✅ Admin & Customer roles
- ✅ User management
- ✅ Profile management

### ⚙️ **Pengaturan Sistem**
- ✅ Konfigurasi aplikasi
- ✅ Pengaturan website
- ✅ Backup & restore

---

## 🛠️ Teknologi yang Digunakan

### **Backend**
- **Laravel 10.x** - PHP Framework
- **PHP 8.1+** - Programming Language
- **MySQL 8.0+** - Database
- **Spatie Laravel Permission** - Role & Permission Management

### **Frontend**
- **Bootstrap 5.3** - CSS Framework
- **Font Awesome 6** - Icon Library
- **jQuery** - JavaScript Library
- **DataTables** - Table Enhancement
- **Select2** - Enhanced Select Boxes
- **SweetAlert2** - Beautiful Alerts

### **Development Tools**
- **Composer** - Dependency Management
- **Artisan CLI** - Laravel Command Line
- **Git** - Version Control

---

## 🚀 Instalasi

### **Prerequisites**
- PHP >= 8.1
- Composer
- MySQL >= 8.0
- Web Server (Apache/Nginx)

### **Langkah Instalasi**

1. **Clone Repository**
   ```bash
   git clone https://github.com/your-username/toko-queen.git
   cd toko-queen
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   Edit file `.env` dan sesuaikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=toko_queen
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Migrasi Database**
   ```bash
   php artisan migrate
   ```

6. **Seed Database (Opsional)**
   ```bash
   php artisan db:seed
   ```

7. **Setup Storage**
   ```bash
   php artisan storage:link
   ```

8. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```

Aplikasi akan berjalan di `http://localhost:8000`

---

## 👤 Default Login

Setelah instalasi, Anda dapat login dengan kredensial default:

- **Email:** admin@tokoqueen.com
- **Password:** password

> ⚠️ **Penting:** Ganti password default setelah login pertama kali!

---

## 📱 Fitur Responsive

Toko Queen dirancang dengan responsive design yang optimal untuk berbagai ukuran layar:

### **Desktop (1024px+)**
- Sidebar selalu terbuka
- Layout full-width
- Semua fitur tersedia

### **Tablet (768px - 1023px)**
- Sidebar dapat di-toggle
- Layout yang disesuaikan
- Touch-friendly interface

### **Mobile (≤767px)**
- Sidebar hamburger menu
- Compact layout
- Optimized for touch

---

## 🎨 Design System

### **Color Palette**
- **Primary:** `#6366f1` (Indigo)
- **Secondary:** `#f59e0b` (Amber)
- **Accent:** `#8b5cf6` (Purple)
- **Success:** `#10b981` (Emerald)
- **Warning:** `#f59e0b` (Amber)
- **Danger:** `#ef4444` (Red)

### **Typography**
- **Font Family:** Nunito (Google Fonts)
- **Font Weights:** 300, 400, 500, 600, 700, 800
- **Responsive:** Font size menyesuaikan layar

### **Components**
- Modern card design dengan glassmorphism
- Smooth transitions dan animations
- Consistent spacing dan border radius
- Professional button styling

---

## 📁 Struktur Proyek

```
toko-queen/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Admin controllers
│   │   ├── Auth/            # Authentication
│   │   └── Api/             # API endpoints
│   ├── Models/              # Eloquent models
│   ├── Services/            # Business logic
│   └── Exports/             # Excel exports
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── resources/
│   ├── views/
│   │   ├── admin/           # Admin views
│   │   ├── auth/            # Authentication views
│   │   └── layouts/         # Layout templates
│   ├── css/                 # Custom CSS
│   └── js/                  # Custom JavaScript
├── public/
│   ├── images/              # Static images
│   ├── css/                 # Compiled CSS
│   └── js/                  # Compiled JavaScript
└── routes/
    ├── web.php              # Web routes
    └── api.php              # API routes
```

---

## 🔧 Konfigurasi

### **Environment Variables**
```env
APP_NAME="Toko Queen"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_queen
DB_USERNAME=your_username
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@tokoqueen.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### **Cache Configuration**
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🚀 Deployment

### **Production Setup**
1. Set `APP_ENV=production` di `.env`
2. Set `APP_DEBUG=false` di `.env`
3. Run optimization commands:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer install --optimize-autoloader --no-dev
   ```

### **Web Server Configuration**
#### **Apache (.htaccess)**
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

#### **Nginx**
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/toko-queen/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 🤝 Contributing

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 📞 Support

Jika Anda memerlukan bantuan atau memiliki pertanyaan:

- **Email:** support@tokoqueen.com
- **Documentation:** [docs.tokoqueen.com](https://docs.tokoqueen.com)
- **Issues:** [GitHub Issues](https://github.com/your-username/toko-queen/issues)

---

<div align="center">
  <p>Made with ❤️ by <strong>Toko Queen Team</strong></p>
  <p>© 2024 Toko Queen. All rights reserved.</p>
</div>
