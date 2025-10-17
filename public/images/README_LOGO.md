# 🏥 Cara Mengganti Logo RS Puri Asih

## 📁 Lokasi File Logo

Letakkan file logo Anda di folder ini:
```
public/images/logo-rs.png
```

---

## 🎨 Format Logo yang Disarankan

### **Ukuran File:**
- **Format:** PNG (dengan transparent background)
- **Ukuran:** 200x200 px sampai 512x512 px
- **File size:** < 100KB (untuk loading cepat)

### **Aspect Ratio:**
- **Square (1:1)** - Paling direkomendasikan
- Contoh: 200x200, 300x300, 512x512

### **Background:**
- **Transparent PNG** - Terbaik!
- Atau: White background juga OK

---

## 📱 Ukuran Responsive Logo

Logo akan otomatis resize di berbagai device:

### **Mobile (< 640px):**
```
Ukuran: 40x40 px (h-10 w-10)
Display: Compact & clear
```

### **Tablet (640px - 1024px):**
```
Ukuran: 48x48 px (h-12 w-12)
Display: Medium size
```

### **Desktop (1024px+):**
```
Ukuran: 56x56 px (h-14 w-14)
Display: Full size
```

**Logo akan otomatis scale sesuai device!** ✅

---

## 🚀 Cara Mengganti Logo

### **Step 1: Siapkan File Logo**
- Format: PNG
- Ukuran: 512x512 px (atau 200x200 minimum)
- Nama file: `logo-rs.png`

### **Step 2: Upload Logo**
Copy file logo ke folder:
```bash
public/images/logo-rs.png
```

### **Step 3: Refresh Browser**
```
Cmd+Shift+R (Mac) atau Ctrl+Shift+R (Windows)
```

**✅ Logo baru langsung muncul!**

---

## 📂 Struktur Folder

```
public/
├── images/
│   ├── logo-rs.png          ← Logo utama (wajib)
│   ├── logo-rs-white.png    ← Logo white version (opsional)
│   ├── logo-rs-small.png    ← Logo small untuk mobile (opsional)
│   └── README_LOGO.md       ← File ini
├── favicon.ico
└── index.php
```

---

## 🎨 Contoh Logo Format

### **Format PNG (Recommended):**
```
✅ logo-rs.png (dengan transparent background)
   - Ukuran: 512x512 px
   - Background: Transparent
   - Format: PNG-24
   - File size: 50-100KB
```

### **Format SVG (Alternative):**
```
✅ logo-rs.svg (vector, always crisp)
   - Scalable ke semua ukuran
   - File size: < 20KB
   - Perfect untuk responsive

Note: Jika pakai SVG, ganti di code:
<img src="{{ asset('images/logo-rs.svg') }}" ...>
```

---

## 🔧 Jika Logo Tidak Muncul

### **Check 1: Path Benar?**
```bash
# Verify file ada:
ls -la public/images/logo-rs.png

# Harus return:
# -rw-r--r--  1 user  staff  xxxxx  logo-rs.png
```

### **Check 2: Permission OK?**
```bash
# Set permission jika perlu:
chmod 644 public/images/logo-rs.png
```

### **Check 3: Cache Cleared?**
```bash
php artisan view:clear
```

### **Check 4: Browser Cache?**
```
Hard refresh: Cmd+Shift+R
```

---

## 🎨 Customize Logo Style

Jika ingin customize tampilan logo:

### **Ubah Ukuran:**
```html
<!-- Di file: resources/views/dashboard/index.blade.php -->
<!-- Cari line dengan class: -->
class="h-10 w-10 sm:h-12 sm:w-12 lg:h-14 lg:w-14"

<!-- Ubah menjadi (contoh lebih besar): -->
class="h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16"
```

### **Tambah Border/Shadow:**
```html
<img src="{{ asset('images/logo-rs.png') }}" 
     class="h-10 w-10 sm:h-12 sm:w-12 rounded-lg shadow-md border-2 border-sky-200">
```

### **Tambah Background:**
```html
<div class="bg-white p-2 rounded-xl shadow-lg">
    <img src="{{ asset('images/logo-rs.png') }}" class="h-8 w-8 sm:h-10 sm:w-10">
</div>
```

---

## 📊 Multiple Logo Variants

### **Logo untuk Light/Dark Mode:**

```html
<!-- Light mode -->
<img src="{{ asset('images/logo-rs.png') }}" class="dark:hidden">

<!-- Dark mode -->
<img src="{{ asset('images/logo-rs-white.png') }}" class="hidden dark:block">
```

### **Logo untuk Mobile/Desktop:**

```html
<!-- Mobile (small logo) -->
<img src="{{ asset('images/logo-rs-small.png') }}" class="h-8 w-8 sm:hidden">

<!-- Desktop (full logo) -->
<img src="{{ asset('images/logo-rs.png') }}" class="hidden sm:block h-12 w-12">
```

---

## 🎯 Best Practices

### **DO's ✅**
- Gunakan PNG dengan transparent background
- Ukuran square (1:1 ratio)
- Optimize file size (<100KB)
- Nama file lowercase (logo-rs.png)
- Test di mobile & desktop

### **DON'Ts ❌**
- Jangan gunakan JPEG (no transparency)
- Jangan terlalu besar (>500KB)
- Jangan aspect ratio aneh (2:1, 3:1)
- Jangan nama file dengan spasi

---

## 🖼️ Template Logo Sizes

Jika Anda punya designer, berikan spec ini:

### **Primary Logo:**
```
Filename: logo-rs.png
Size: 512x512 px
Format: PNG-24 with alpha
Background: Transparent
Color: Full color logo
Usage: Main navigation
```

### **Favicon:**
```
Filename: favicon.ico
Size: 32x32 px (or 16x16)
Format: ICO
Location: public/favicon.ico
Usage: Browser tab icon
```

### **Mobile Icon:**
```
Filename: logo-rs-192.png
Size: 192x192 px
Format: PNG
Usage: Mobile home screen
```

---

## 🔄 Fallback System

Dashboard sudah dilengkapi **fallback system**:

```
1. Try load: logo-rs.png
   ↓ (jika gagal)
2. Show: Icon hospital (gradient blue box)
```

**Jadi tetap ada icon meski logo belum di-upload!** ✅

---

## 📝 Contoh Implementasi

### **File yang Sudah Diupdate:**
1. ✅ `resources/views/dashboard/index.blade.php`
2. ✅ `resources/views/dashboard/laporan-bulanan.blade.php`

### **Code yang Ditambahkan:**
```html
<img src="{{ asset('images/logo-rs.png') }}" 
     alt="Logo RS Puri Asih" 
     class="h-10 w-10 sm:h-12 sm:w-12 lg:h-14 lg:w-14 object-contain"
     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
```

**Features:**
- ✅ Responsive (3 breakpoints)
- ✅ Auto fallback jika logo tidak ada
- ✅ Object-contain (maintain aspect ratio)
- ✅ Alt text untuk SEO

---

## ✅ Ready to Use!

Tinggal:
1. Upload file `logo-rs.png` ke folder `public/images/`
2. Refresh browser
3. Logo muncul!

**Saat ini:** Akan tampil icon hospital (fallback) ✅  
**Setelah upload logo:** Akan tampil logo custom Anda ✅

---

## 📞 Support

Jika ada pertanyaan tentang logo:
- Format logo apa yang bagus?
- Ukuran berapa yang optimal?
- Cara customize style?

Silakan tanyakan!

---

**Status:** ✅ Logo System Ready  
**Fallback:** ✅ Icon Hospital Active  
**Responsive:** ✅ 3 Breakpoints  
**Ready:** 🚀 Upload Logo Anda!



