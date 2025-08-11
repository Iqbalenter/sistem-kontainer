# 🚀 Sistem Manajemen Kontainer PELINDO

## 📋 **DESKRIPSI PROJECT**

Sistem manajemen kontainer pelabuhan untuk PELINDO yang mengelola:
- ✅ **Pengiriman kontainer** (delivery)
- ✅ **Pengambilan kontainer** (retrieval)  
- ✅ **Laporan PDF** dengan filter bulan
- ✅ **Tiket digital** dengan logo PELINDO
- ✅ **Role-based access** (Admin & User)

---

## 🛠️ **TECH STACK**

- **Backend**: Laravel 11 (PHP)
- **Frontend**: Blade Templates, Tailwind CSS
- **Database**: MySQL
- **PDF**: DomPDF
- **Server**: Laragon (Development)

---

## 🚀 **INSTALASI SETELAH CLONE**

### **1. Install Dependencies**
```bash
composer install
npm install
```

### **2. Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

### **3. Database Setup**
```bash
# Edit .env file:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_kontainer
DB_USERNAME=root
DB_PASSWORD=

# Buat database 'sistem_kontainer' di MySQL
# Lalu jalankan:
php artisan migrate
php artisan db:seed
```

### **4. Storage & Cache**
```bash
php artisan storage:link
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear
```

### **5. Run Development Server**
```bash
php artisan serve
```

Akses: `http://localhost:8000`

---

## 👥 **DEFAULT USERS**

### **Admin:**
- **Email**: admin@pelindo.com
- **Password**: password

### **User:**
- **Email**: user@pelindo.com  
- **Password**: password

---

## 📂 **STRUKTUR PROJECT**

```
sistem_kontainer/
├── app/
│   ├── Http/Controllers/     # Logic controllers
│   ├── Models/              # Database models
│   ├── Services/            # Business logic
│   └── Traits/              # Reusable code
├── resources/
│   ├── views/               # HTML templates
│   │   ├── admin/           # Admin pages
│   │   ├── user/            # User pages
│   │   └── components/      # Reusable components
│   ├── css/                 # Styling
│   └── js/                  # JavaScript
├── routes/
│   └── web.php             # URL routing
├── database/
│   ├── migrations/         # Database schema
│   └── seeders/            # Sample data
└── public/
    ├── css/                # Compiled CSS
    └── storage/            # Uploaded files
```

---

## 🔧 **FITUR UTAMA**

### **1. Authentication & Authorization**
- Role-based access (Admin/User)
- Protected routes dengan middleware
- Session management

### **2. Container Delivery**
- Form input pengiriman
- Auto-assignment block
- Status tracking (pending/confirmed/rejected)
- Tiket konfirmasi

### **3. Container Retrieval**
- Form request pengambilan
- Approval workflow
- Tiket pengambilan
- Container name field

### **4. Admin Dashboard**
- Manajemen delivery & retrieval
- User management
- Block management (A, B, C, D, E)
- Activity logs

### **5. PDF Reports**
- Monthly delivery reports
- Monthly retrieval reports
- Modal-based month selection
- Professional formatting

### **6. Ticket System**
- Horizontal layout design
- PELINDO logo integration
- White header with shadow
- Print-friendly styling

---

## 🐛 **TROUBLESHOOTING**

### **Route not defined error:**
```bash
php artisan route:clear
php artisan config:clear
git pull origin main
```

### **Permission denied:**
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### **Database connection error:**
```bash
# Check .env database settings
# Make sure MySQL is running
# Create database manually if needed
```

### **Class not found:**
```bash
composer dump-autoload
```

---

## 📊 **DATABASE TABLES**

### **users** - Sistem user
- id, name, email, password, role, timestamps

### **deliveries** - Data pengiriman
- id, container_number, license_plate, luggage, liquid_status, block, status, timestamps

### **retrievals** - Data pengambilan  
- id, container_number, container_name, license_plate, luggage, block, status, timestamps

### **blocks** - Data blok
- id, name, capacity, current_count, timestamps

### **activity_logs** - Log aktivitas
- id, user_id, action, description, created_at

---

## 🎨 **STYLING INFO**

### **Tailwind CSS Classes:**
- **Container**: `max-w-4xl mx-auto px-4`
- **Cards**: `bg-white rounded-2xl shadow-2xl`
- **Buttons**: `bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded`
- **Grid**: `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4`

### **Colors:**
- **Primary**: Blue (#2563eb)
- **Success**: Green (#10b981)
- **Warning**: Amber (#f59e0b)
- **Error**: Red (#ef4444)

---

## 📱 **RESPONSIVE DESIGN**

- **Mobile First**: Desain dimulai dari mobile
- **Breakpoints**: sm (640px), md (768px), lg (1024px), xl (1280px)
- **Grid System**: Responsive grid dengan Tailwind CSS
- **Print Friendly**: Optimized untuk print tiket

---

## 🔄 **DEVELOPMENT WORKFLOW**

### **Git Workflow:**
```bash
git pull origin main          # Update dari remote
git add .                     # Stage changes
git commit -m "description"   # Commit changes
git push origin main          # Push ke remote
```

### **Laravel Commands:**
```bash
# Development
php artisan serve            # Run server
php artisan migrate         # Database migration
php artisan db:seed         # Seed sample data

# Production
php artisan config:cache    # Cache config
php artisan route:cache     # Cache routes
php artisan view:cache      # Cache views
```

---

## 📚 **LEARNING RESOURCES**

### **Documentation:**
- [Laravel Docs](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com/docs)
- [DomPDF](https://github.com/barryvdh/laravel-dompdf)

### **Tutorials:**
- [Laravel Bootcamp](https://bootcamp.laravel.com)
- [Laracasts](https://laracasts.com)
- [Laravel Daily](https://laraveldaily.com)

---

## 🤝 **CONTRIBUTING**

1. Fork repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

---

## 📞 **SUPPORT**

Jika ada masalah atau pertanyaan:
1. Check dokumentasi lengkap di `DOKUMENTASI_PROJECT.md`
2. Lihat logs di `storage/logs/laravel.log`
3. Check GitHub issues
4. Contact developer

---

## 📄 **LICENSE**

Project ini dibuat untuk keperluan internal PELINDO.

---

**Happy Coding! 🚀**

*Last updated: 2024* 