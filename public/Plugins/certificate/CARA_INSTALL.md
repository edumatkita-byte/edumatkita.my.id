# 🎓 CARA MENGGUNAKAN CERTIFICATE PLUGIN - STEP BY STEP

## 📌 PENTING: Ikuti Langkah-Langkah Berikut Dengan URUTAN Yang TEPAT

---

## 🔧 STEP 1: PERSIAPAN DATABASE

**Waktu: 2-3 menit**

### Langkah 1.1: Jalankan Migration

Buka terminal dan jalankan:

```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migrating: 2026_05_27_create_certificates_table
Migrated:  2026_05_27_create_certificates_table
```

### Langkah 1.2: Verifikasi Database

```bash
php artisan tinker
>>> DB::table('certificates')->count()
=> 0
>>> exit
```

✅ **Jika berhasil:** Table sudah ada di database

---

## 💻 STEP 2: UPDATE SOURCE CODE

**Waktu: 10-15 menit**

### Langkah 2.1: Update User Model

**File:** `app/User.php`

Cari method `enrolls()` (sekitar line 143), dan tambahkan setelah method tersebut:

```php
/**
 * Get all certificates for this user
 */
public function certificates()
{
    return $this->hasMany(Certificate::class);
}
```

**Contoh:**
```php
public function enrolls(){
    return $this->belongsToMany(Course::class, 'enrolls')->wherePivot('status', '=', 'success');
}

// TAMBAHKAN KODE INI:
public function certificates()
{
    return $this->hasMany(Certificate::class);
}

public function isEnrolled($course_id = 0){
    // ... existing code
}
```

### Langkah 2.2: Register Routes

Tidak perlu menambahkan route certificate secara manual di `routes/web.php`.
Plugin ini sudah otomatis mendaftarkan semua route `certificate` ketika plugin diaktifkan.

Pastikan plugin sudah diaktifkan di tabel `active_plugins` dan `composer dump-autoload` sudah dijalankan.

Jika ingin memeriksa route yang terdaftar, jalankan:

```bash
php artisan route:list --name=certificate
```

### Langkah 2.3: Update CourseController

**File:** `app/Http/Controllers/CourseController.php`

**2.3a. Tambahkan use statement di atas:**

Cari baris `namespace App\Http\Controllers;` dan setelah itu, tambahkan:

```php
use CertificatePlugin\CertificateService;
```

**2.3b. Modifikasi method `complete()`:**

Cari method `complete()` dan cari bagian yang mark course sebagai complete. Modifikasi seperti ini:

```php
public function complete($id)
{
    $user = auth()->user();
    $course = Course::find($id);
    
    if(!$course){
        return redirect()->back()->with('error','Course not found');
    }

    // ... existing code untuk check enrollment, etc ...

    // Mark course as complete
    $user->complete_course($id);

    // ===== TAMBAHKAN KODE INI =====
    // Generate certificate if 100% complete
    $certificateService = new CertificateService();
    $canReceive = $certificateService->canIssueCertificate($user, $course);
    
    if ($canReceive['can_receive']) {
        // Issue certificate
        $certificate = $certificateService->issueCertificate($user, $course);
        
        // Generate PDF
        $certificateService->generatePDF($certificate);
        
        // Return success with certificate link
        return redirect()->back()->with('success', 
            'Selamat! Kursus selesai. <a href="' . route('certificate.show', $course->id) . '" class="alert-link">Lihat Sertifikat Anda</a>'
        );
    }
    // =============================

    return redirect()->back()->with('success', 'Course completed successfully');
}
```

✅ **Jika berhasil:** Kode sudah terupdate

---

## 📁 STEP 3: SETUP DIREKTORI

**Waktu: 3-5 menit**

Jalankan perintah berikut di terminal:

```bash
# 1. Create certificates storage directory
mkdir -p storage/app/public/certificates

# 2. Create symbolic link (agar PDF bisa diakses)
php artisan storage:link

# 3. Set permissions (biar folder bisa ditulis)
chmod -R 755 storage/app/public/certificates
```

✅ **Jika berhasil:** Folder sudah dibuat dan dapat ditulis

---

## 🎨 STEP 4: UPDATE VIEWS

**Waktu: 5-10 menit**

### Langkah 4.1: Add Link ke Dashboard Siswa

**File:** `resources/views/dashboard/student.blade.php` (atau halaman dashboard siswa Anda)

Tambahkan di tempat yang sesuai (misalnya di main menu atau di bagian atas):

```blade
<!-- Certificate Link -->
<div class="mb-3">
    <a href="{{ route('certificate.index') }}" class="btn btn-primary btn-lg btn-block">
        <i class="fas fa-certificate"></i> Lihat Sertifikat Saya
    </a>
</div>
```

### Langkah 4.2: Add Certificate Widget ke Course Page

**File:** `resources/views/course/show.blade.php` (atau halaman detail kursus Anda)

Tambahkan di sidebar atau sebelah kanan (misalnya setelah bagian course description):

```blade
<!-- Certificate Status Widget -->
@auth
    <div class="mb-3">
        @include('certificate.widget', ['course' => $course])
    </div>
@endauth
```

✅ **Jika berhasil:** View sudah terupdate

---

## 🔄 STEP 5: CLEAR CACHE & RESTART

**Waktu: 2-3 menit**

Jalankan perintah berikut secara berurutan:

```bash
# 1. Dump autoload (untuk load class CertificatePlugin)
composer dump-autoload

# 2. Clear all caches
php artisan cache:clear

# 3. Clear config cache
php artisan config:clear

# 4. Clear route cache
php artisan route:clear

# 5. Clear view cache
php artisan view:clear
```

Kemudian **stop development server** (Ctrl+C) dan **restart**:

```bash
php artisan serve
```

✅ **Jika berhasil:** Semua cache sudah di-clear

---

## 🧪 STEP 6: TESTING

**Waktu: 5-10 menit**

### Test 1: Akses Certificate Page

1. Login sebagai siswa
2. Buka: `http://localhost:8000/certificate`
3. Harusnya muncul halaman "Sertifikat Saya" (kosong karena belum ada sertifikat)

### Test 2: Akses Verification Page

1. **Tidak perlu login**
2. Buka: `http://localhost:8000/certificate/verify`
3. Harusnya muncul halaman verifikasi sertifikat

### Test 3: Cek Database

```bash
php artisan tinker
>>> Certificate::count()
=> 0  # Masih 0 karena belum ada sertifikat
>>> exit
```

### Test 4: Verifikasi Routes

```bash
php artisan route:list | grep certificate
```

**Output yang diharapkan:**
```
GET|HEAD  certificate                  certificate.index
GET|HEAD  certificate/api/{certificateNumber}  certificate.api
GET|HEAD  certificate/course/{courseId}       certificate.show
GET|HEAD  certificate/download/{certificateId} certificate.download
GET|HEAD  certificate/status/{courseId}       certificate.status
GET|HEAD  certificate/verify                  certificate.verify
```

✅ **Jika semua test berhasil:** Plugin sudah siap digunakan!

---

## 🎯 STEP 7: TEST CERTIFICATE GENERATION

**Waktu: 10-15 menit**

Sekarang kita test certificate generation:

### Langkah 7.1: Create Test Data (Optional)

```bash
php artisan tinker
>>> $user = User::first();
>>> $course = Course::first();
>>> exit
```

### Langkah 7.2: Manual Test Certificate

```bash
php artisan tinker
>>> $service = new \CertificatePlugin\CertificateService();
>>> $user = User::find(1);
>>> $course = Course::find(1);
>>> $canReceive = $service->canIssueCertificate($user, $course);
>>> $canReceive
# Harusnya return: ['can_receive' => false/true, 'percentage' => X, 'message' => '...']
>>> exit
```

### Langkah 7.3: Actual Test

Untuk test yang lebih real:

1. Login sebagai siswa
2. Ke halaman course
3. Complete all content 100%
4. System harusnya auto generate certificate
5. Klik "Lihat Sertifikat"
6. Klik "Download PDF"

✅ **Jika berhasil:** Certificate sudah bisa di-download!

---

## ✅ VERIFICATION CHECKLIST

Pastikan semua item ini sudah selesai:

```
DATABASE:
☐ Migration sudah berjalan
☐ Table certificates exist

CODE:
☐ User.php sudah update dengan certificates()
☐ Plugin certificate sudah aktif dan route auto-registered
☐ CourseController sudah update di method complete()

STORAGE:
☐ Direktori storage/app/public/certificates sudah dibuat
☐ Symbolic link sudah dibuat dengan php artisan storage:link
☐ Permissions sudah set dengan chmod

VIEWS:
☐ Certificate link sudah ditambah ke dashboard
☐ Certificate widget sudah ditambah ke course page

CACHE:
☐ Cache sudah di-clear dengan php artisan cache:clear
☐ Route sudah di-clear dengan php artisan route:clear
☐ Composer dump-autoload sudah dijalankan
☐ Development server sudah di-restart

TESTING:
☐ Bisa akses /certificate (untuk siswa)
☐ Bisa akses /certificate/verify (publik)
☐ Routes muncul di php artisan route:list | grep certificate
☐ Database dapat diakses
```

---

## 🚨 JIKA ADA ERROR

### Error: Class not found "CertificatePlugin\CertificateController"

**Solusi:**
```bash
composer dump-autoload
php artisan route:clear
php artisan cache:clear
```

Restart server.

### Error: Table certificates doesn't exist

**Solusi:**
```bash
php artisan migrate
```

### Error: View not found

**Solusi:**
```bash
php artisan view:clear
```

### Error: Storage directory not writable

**Solusi:**
```bash
chmod -R 755 storage/app/public/certificates
```

Untuk lebih banyak troubleshooting, baca file: `DOKUMENTASI_LENGKAP.md`

---

## 📞 NEXT STEPS

Setelah setup selesai:

1. ✅ Siswa bisa download sertifikat setelah 100% kursus
2. ✅ Publik bisa verifikasi sertifikat di `/certificate/verify`
3. ✅ PDF sertifikat siap cetak
4. ✅ Sertifikat terekam di database

---

## 🎓 SELAMAT!

Certificate Plugin sudah ready digunakan! 🎉

Untuk bantuan lebih lanjut, baca:
- `README.md` - Dokumentasi lengkap
- `DOKUMENTASI_LENGKAP.md` - Detailed Indonesian docs
- `FAQ.md` - Jawaban untuk pertanyaan umum

Enjoy! 🚀

