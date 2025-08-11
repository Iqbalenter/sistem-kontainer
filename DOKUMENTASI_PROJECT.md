# 📋 Dokumentasi Project: Sistem Manajemen Kontainer PELINDO

## 🏗️ **GAMBARAN UMUM PROJECT**

### **Apa itu project ini?**
Project ini adalah **sistem manajemen kontainer pelabuhan** yang membantu petugas PELINDO mengelola:
- **Pengiriman** kontainer (delivery)
- **Pengambilan** kontainer (retrieval)  
- **Laporan** aktivitas dalam bentuk PDF
- **Tiket** untuk akses kontainer dengan logo PELINDO

---

## 🛠️ **TEKNOLOGI YANG DIGUNAKAN**

### **1. Framework Utama: Laravel (PHP)**
```php
// Contoh sederhana
Route::get('/delivery', [DeliveryController::class, 'index']);
// Artinya: Ketika user ke halaman /delivery, jalankan fungsi index
```

**Mengapa Laravel?**
- 🚀 Framework PHP yang populer dan mudah dipelajari
- 📦 Sudah ada banyak fitur built-in (database, authentication, dll)
- 🔧 Struktur yang rapi dan terorganisir

### **2. Database: MySQL**
```sql
-- Contoh tabel deliveries
CREATE TABLE deliveries (
    id INT PRIMARY KEY,
    container_number VARCHAR(50),
    license_plate VARCHAR(20),
    created_at TIMESTAMP
);
```

### **3. Frontend: HTML + CSS + JavaScript**
```html
<!-- Contoh form input -->
<form>
    <input type="text" name="container_number" placeholder="Nomor Kontainer">
    <button type="submit">Kirim</button>
</form>
```

### **4. Styling: Tailwind CSS**
```html
<!-- Menggunakan Tailwind CSS -->
<div class="bg-blue-500 text-white p-4 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold">Delivery Confirmation</h1>
</div>
```

---

## 📂 **STRUKTUR PROJECT**

Bayangkan project ini seperti rumah dengan berbagai ruangan:

### **1. ROUTES (Peta Jalan)**
📍 **File:** `routes/web.php`
```php
Route::get('/delivery', [DeliveryController::class, 'index']);
Route::post('/delivery', [DeliveryController::class, 'store']);
Route::get('/admin/delivery/print', [DeliveryController::class, 'printPDF'])->name('admin.delivery.print');
```
**Fungsi:** Menentukan halaman mana yang diakses user

### **2. CONTROLLERS (Pengontrol/Manager)**
📍 **File:** `app/Http/Controllers/DeliveryController.php`
```php
class DeliveryController extends Controller
{
    public function index()
    {
        // Ambil semua data delivery dari database
        $deliveries = Delivery::all();
        return view('admin.delivery', compact('deliveries'));
    }
    
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'container_number' => 'required',
            'license_plate' => 'required'
        ]);
        
        // Simpan data delivery baru
        Delivery::create($request->all());
        return redirect()->back();
    }
    
    public function printPDF(Request $request)
    {
        // Generate PDF laporan berdasarkan bulan
        $month = $request->get('month', now()->format('m'));
        $year = $request->get('year', now()->format('Y'));
        
        $deliveries = Delivery::whereMonth('created_at', $month)
                            ->whereYear('created_at', $year)
                            ->get();
        
        $pdf = PDF::loadView('admin.pdf.delivery', compact('deliveries'));
        return $pdf->download('laporan-delivery.pdf');
    }
}
```
**Fungsi:** Mengatur logika bisnis (apa yang terjadi ketika user klik tombol)

### **3. MODELS (Perwakilan Data)**
📍 **File:** `app/Models/Delivery.php`
```php
class Delivery extends Model
{
    use LogsActivity; // Trait untuk logging aktivitas
    
    protected $fillable = [
        'container_number', 'license_plate', 'luggage', 'liquid_status', 'block'
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}
```
**Fungsi:** Menghubungkan kode dengan database

### **4. VIEWS (Tampilan)**
📍 **File:** `resources/views/admin/delivery.blade.php`
```html
<div class="container">
    <h1>Daftar Pengiriman</h1>
    
    <!-- Button untuk cetak PDF -->
    <button onclick="openPrintModal()" class="bg-blue-500 text-white px-4 py-2 rounded">
        Cetak PDF
    </button>
    
    <!-- Tabel data -->
    <table class="table">
        <thead>
            <tr>
                <th>Container</th>
                <th>Plat Nomor</th>
                <th>Block</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deliveries as $delivery)
            <tr>
                <td>{{ $delivery->container_number }}</td>
                <td>{{ $delivery->license_plate }}</td>
                <td>{{ $delivery->block }}</td>
                <td>{{ $delivery->status }}</td>
                <td>
                    <button onclick="confirmDelivery({{ $delivery->id }})">
                        Konfirmasi
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
```
**Fungsi:** Apa yang dilihat user di browser

---

## 🔄 **CARA KERJA SISTEM**

### **Alur Sederhana:**
1. **User** klik link/button di browser
2. **Routes** menentukan controller mana yang dipanggil
3. **Controller** memproses request:
   - Ambil data dari **Model**
   - Jalankan logika bisnis
   - Kirim data ke **View**
4. **View** menampilkan halaman ke user

### **Contoh Konkret - Proses Delivery:**
```php
// 1. User mengisi form pengiriman
// 2. Route mengarahkan ke DeliveryController
// 3. Controller memvalidasi data
$request->validate([
    'container_number' => 'required|unique:deliveries',
    'license_plate' => 'required|min:3|max:10'
]);

// 4. Controller simpan ke database via Model
Delivery::create([
    'container_number' => $request->container_number,
    'license_plate' => $request->license_plate,
    'block' => $this->assignBlock(), // Otomatis assign block
    'status' => 'pending'
]);

// 5. Log aktivitas
ActivityLog::create([
    'user_id' => Auth::id(),
    'action' => 'delivery_created',
    'description' => 'Delivery baru dibuat untuk container ' . $request->container_number
]);

// 6. Controller redirect ke halaman sukses
return redirect()->route('delivery.success');
```

---

## 🗃️ **DATABASE STRUKTUR**

### **Tabel Utama:**
```sql
-- Tabel pengguna
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel pengiriman
CREATE TABLE deliveries (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    container_number VARCHAR(50) NOT NULL,
    license_plate VARCHAR(20) NOT NULL,
    luggage TEXT,
    liquid_status ENUM('liquid', 'solid') DEFAULT 'solid',
    block VARCHAR(10),
    status ENUM('pending', 'confirmed', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel pengambilan  
CREATE TABLE retrievals (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    container_number VARCHAR(50) NOT NULL,
    container_name VARCHAR(100),
    license_plate VARCHAR(20) NOT NULL,
    luggage TEXT,
    block VARCHAR(10),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel blok
CREATE TABLE blocks (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(10) NOT NULL,
    capacity INT DEFAULT 100,
    current_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel log aktivitas
CREATE TABLE activity_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## 🚀 **FITUR-FITUR UTAMA**

### **1. Sistem Login & Authentication**
```php
// Check apakah user sudah login
if (Auth::check()) {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.index');
    }
    return redirect()->route('index');
} else {
    return redirect()->route('login');
}
```

### **2. Role-Based Access Control**
```php
// Middleware untuk cek role
public function handle($request, Closure $next, $role)
{
    if (Auth::user()->role !== $role) {
        return redirect()->route('unauthorized');
    }
    return $next($request);
}

// Penggunaan di routes
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/delivery', [DeliveryController::class, 'index']);
});
```

### **3. PDF Generation dengan Modal**
```php
// Generate PDF laporan
public function printPDF(Request $request)
{
    $month = $request->get('month', now()->format('m'));
    $year = $request->get('year', now()->format('Y'));
    
    $deliveries = Delivery::whereMonth('created_at', $month)
                        ->whereYear('created_at', $year)
                        ->get();
    
    if ($deliveries->isEmpty()) {
        return back()->with('error', 'Tidak ada data untuk bulan yang dipilih');
    }
    
    $pdf = PDF::loadView('admin.pdf.delivery', compact('deliveries', 'month', 'year'));
    return $pdf->download('laporan-delivery-' . $month . '-' . $year . '.pdf');
}
```

### **4. Container Block Assignment**
```php
// Service untuk menentukan block otomatis
class ContainerPlacementService
{
    public function assignBlock($liquidStatus = 'solid')
    {
        $blocks = Block::where('current_count', '<', 'capacity')
                      ->orderBy('current_count', 'asc')
                      ->get();
        
        foreach ($blocks as $block) {
            if ($block->current_count < $block->capacity) {
                $block->increment('current_count');
                return $block->name;
            }
        }
        
        return 'A'; // Default block
    }
}
```

### **5. Form Validation**
```php
// Validasi input user
$request->validate([
    'container_number' => 'required|unique:deliveries|min:3|max:50',
    'license_plate' => 'required|min:3|max:10',
    'luggage' => 'required|min:5',
    'liquid_status' => 'required|in:liquid,solid'
]);
```

### **6. Activity Logging**
```php
// Trait untuk log aktivitas otomatis
trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'created',
                'description' => class_basename($model) . ' baru dibuat'
            ]);
        });
    }
}
```

---

## 🎨 **STYLING & UI/UX**

### **1. Tailwind CSS Classes:**
```html
<!-- Card styling -->
<div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-4xl mx-4">
    <!-- Header dengan gradient -->
    <div class="bg-white px-8 py-6 text-gray-900 relative overflow-hidden shadow-lg">
        <!-- Logo dan title -->
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <img src="logo.png" alt="PELINDO Logo" class="h-16 w-auto mr-6">
                <h1 class="text-2xl font-bold text-gray-900">DELIVERY CONFIRMATION</h1>
            </div>
            <!-- Status badge -->
            <div class="flex items-center">
                <div class="h-10 w-10 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="text-white h-6 w-6">...</svg>
                </div>
                <span class="text-green-600 font-medium text-lg">BERHASIL DIKONFIRMASI</span>
            </div>
        </div>
    </div>
</div>
```

### **2. Responsive Grid Layout:**
```html
<!-- Grid 3 kolom untuk informasi -->
<div class="grid grid-cols-3 gap-6 mb-6">
    <div class="bg-gray-50 p-4 rounded-lg">
        <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-2">Container</p>
        <p class="font-bold text-gray-900 text-lg">{{ $container_number }}</p>
    </div>
    <div class="bg-gray-50 p-4 rounded-lg">
        <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-2">Block</p>
        <p class="font-bold text-blue-600 text-lg">{{ $block }}</p>
    </div>
    <div class="bg-gray-50 p-4 rounded-lg">
        <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-2">Kendaraan</p>
        <p class="font-bold text-gray-900 text-lg">{{ $license_plate }}</p>
    </div>
</div>
```

---

## 🔧 **DEVELOPMENT TOOLS & WORKFLOW**

### **1. Development Environment:**
- **Laragon**: Local server (seperti XAMPP) untuk Windows
- **VS Code**: Text editor untuk coding
- **Git**: Version control untuk backup kode
- **Composer**: Package manager untuk PHP
- **NPM**: Package manager untuk JavaScript

### **2. Commands Yang Sering Digunakan:**
```bash
# Menjalankan project
php artisan serve

# Database migrations
php artisan migrate
php artisan migrate:fresh --seed

# Membuat file baru
php artisan make:controller DeliveryController
php artisan make:model Delivery
php artisan make:migration create_deliveries_table

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### **3. Debugging Tools:**
```bash
# Lihat semua routes
php artisan route:list

# Lihat database struktur
php artisan migrate:status

# Lihat logs
tail -f storage/logs/laravel.log
```

---

## 🛡️ **KEAMANAN**

### **1. Fitur Keamanan:**
```php
// 1. CSRF Protection (otomatis di Laravel)
<form method="POST">
    @csrf
    <!-- form fields -->
</form>

// 2. Input Sanitization
$cleanInput = htmlspecialchars($request->input('data'));

// 3. SQL Injection Protection (otomatis dengan Eloquent)
User::where('email', $email)->first(); // Aman
// Hindari: DB::select("SELECT * FROM users WHERE email = '$email'"); // Berbahaya

// 4. Authentication & Authorization
if (Auth::check() && Auth::user()->role === 'admin') {
    // User adalah admin
}

// 5. Rate Limiting
Route::middleware(['throttle:60,1'])->group(function () {
    // Max 60 requests per minute
});
```

### **2. Best Practices:**
- Selalu validasi input user
- Gunakan Eloquent ORM untuk query database
- Implement proper authentication
- Log semua aktivitas penting
- Regular backup database

---

## 📱 **RESPONSIVE DESIGN**

### **Mobile-First Approach:**
```html
<!-- Responsive classes -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Cards akan 1 kolom di mobile, 2 di tablet, 3 di desktop -->
    </div>
</div>

<!-- Responsive tiket -->
<div class="max-w-md mx-4 sm:max-w-lg md:max-w-2xl lg:max-w-4xl">
    <!-- Tiket akan menyesuaikan ukuran layar -->
</div>
```

---

## 🚀 **DEPLOYMENT & PRODUCTION**

### **1. Preparation for Production:**
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev

# Set proper permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### **2. Environment Variables:**
```env
# Production .env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
```

---

## 📊 **MONITORING & MAINTENANCE**

### **1. Log Monitoring:**
```php
// Custom logging
Log::info('User login', ['user_id' => Auth::id()]);
Log::warning('Failed login attempt', ['email' => $request->email]);
Log::error('Database error', ['error' => $e->getMessage()]);
```

### **2. Database Maintenance:**
```bash
# Backup database
mysqldump -u username -p database_name > backup.sql

# Restore database
mysql -u username -p database_name < backup.sql

# Check database size
SELECT table_name, round(((data_length + index_length) / 1024 / 1024), 2) as 'DB Size in MB'
FROM information_schema.tables
WHERE table_schema = 'sistem_kontainer';
```

---

## 🎯 **KESIMPULAN**

### **Project Architecture:**
```
sistem_kontainer/
├── app/
│   ├── Http/Controllers/     # Logic untuk handle request
│   ├── Models/              # Database models
│   ├── Services/            # Business logic
│   └── Traits/              # Reusable code
├── resources/
│   ├── views/               # HTML templates
│   ├── css/                 # Styling
│   └── js/                  # JavaScript
├── routes/
│   └── web.php             # URL routing
├── database/
│   ├── migrations/         # Database schema
│   └── seeders/            # Sample data
└── public/
    ├── css/                # Compiled CSS
    └── js/                 # Compiled JS
```

### **Key Features:**
- ✅ **Role-based authentication** (Admin & User)
- ✅ **Container delivery management** dengan auto-assignment block
- ✅ **Container retrieval system** dengan approval workflow
- ✅ **PDF report generation** dengan filter bulan
- ✅ **Professional ticket design** dengan logo PELINDO
- ✅ **Activity logging** untuk audit trail
- ✅ **Responsive design** untuk mobile dan desktop

### **Technology Stack:**
- **Backend**: Laravel 11 (PHP)
- **Frontend**: Blade Templates, Tailwind CSS, JavaScript
- **Database**: MySQL
- **PDF Generation**: DomPDF
- **Authentication**: Laravel built-in Auth
- **Development**: Laragon, VS Code, Git

### **Next Steps for Learning:**
1. 📚 Pelajari dasar-dasar PHP dan Laravel
2. 🗄️ Pahami konsep database dan SQL
3. 🎨 Kuasai HTML, CSS, dan JavaScript
4. 🔧 Praktik dengan project kecil
5. 📱 Pelajari responsive design
6. 🚀 Deploy project ke hosting

---

## 📞 **SUPPORT & RESOURCES**

### **Laravel Documentation:**
- [Laravel Official Docs](https://laravel.com/docs)
- [Laravel Bootcamp](https://bootcamp.laravel.com)

### **Learning Resources:**
- [Laracasts](https://laracasts.com) - Video tutorials
- [Laravel Daily](https://laraveldaily.com) - Tips & tricks
- [PHP.net](https://php.net) - PHP documentation

### **Community:**
- [Laravel Community](https://laravel.com/community)
- [Stack Overflow](https://stackoverflow.com/questions/tagged/laravel)
- [GitHub](https://github.com/laravel/laravel)

---

**Happy Coding! 🚀**

*Dokumentasi ini dibuat untuk membantu pemahaman project Sistem Manajemen Kontainer PELINDO dari sisi kode programming.* 