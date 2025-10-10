# 🚀 Panduan Push Dashboard ke GitHub

## 📚 Step-by-Step untuk Pemula

---

## ✅ Prerequisites

- [x] Git sudah terinstall ✅
- [ ] Punya akun GitHub (buat di: https://github.com/signup)
- [ ] Git config sudah di-set (nama & email)

---

## 🎯 Langkah 1: Setup Git Config (Sekali Saja)

Jalankan command ini (ganti dengan data Anda):

```bash
# Set nama Anda
git config --global user.name "Muhammad Nur Fadillah"

# Set email Anda (email GitHub)
git config --global user.email "your-email@example.com"

# Cek konfigurasi
git config --list | grep user
```

⚠️ **Ganti email dengan email GitHub Anda!**

---

## 🎯 Langkah 2: Cek .gitignore (Sudah OK ✅)

File `.gitignore` sudah ada dan sudah benar. File ini akan mengabaikan:
- `/vendor/` (dependencies Composer)
- `/node_modules/` (dependencies NPM)
- `.env` (file konfigurasi sensitif)
- Database SQLite
- File cache & logs

**Tidak perlu edit apapun!** ✅

---

## 🎯 Langkah 3: Initialize Git Repository

```bash
# Masuk ke project directory (jika belum)
cd /Users/macbook/Dashboard-Laravel

# Initialize Git
git init

# Cek status
git status
```

Output akan menampilkan banyak file "Untracked files".

---

## 🎯 Langkah 4: Add Files ke Git

```bash
# Add semua file (kecuali yang di .gitignore)
git add .

# Cek status lagi
git status
```

Sekarang file berubah jadi "Changes to be committed" (hijau).

---

## 🎯 Langkah 5: Commit Pertama

```bash
git commit -m "Initial commit: Dashboard RS Puri Asih dengan monitoring pasien harian"
```

Output:
```
[main (root-commit) abc1234] Initial commit: Dashboard RS Puri Asih...
 XX files changed, XXXX insertions(+)
```

---

## 🎯 Langkah 6: Buat Repository di GitHub

### Via Web Browser:

1. **Buka GitHub**: https://github.com
2. **Login** dengan akun Anda
3. **Klik tombol "+"** di kanan atas → **"New repository"**
4. **Isi form:**
   - **Repository name**: `Dashboard-RS-Puri-Asih`
   - **Description**: `Dashboard monitoring kunjungan pasien harian untuk RS Puri Asih`
   - **Public** atau **Private** (pilih sesuai keinginan)
   - **JANGAN centang** "Add a README file"
   - **JANGAN centang** "Add .gitignore"
   - **JANGAN centang** "Choose a license"
5. **Klik "Create repository"**

GitHub akan menampilkan halaman dengan instruksi. **Salin URL repository**, contoh:
```
https://github.com/username/Dashboard-RS-Puri-Asih.git
```

---

## 🎯 Langkah 7: Connect ke GitHub Remote

```bash
# Add remote (ganti URL dengan URL repository Anda)
git remote add origin https://github.com/username/Dashboard-RS-Puri-Asih.git

# Cek remote
git remote -v
```

Output:
```
origin  https://github.com/username/Dashboard-RS-Puri-Asih.git (fetch)
origin  https://github.com/username/Dashboard-RS-Puri-Asih.git (push)
```

---

## 🎯 Langkah 8: Push ke GitHub

```bash
# Push branch main ke GitHub
git push -u origin main
```

### Jika Diminta Login:

**Opsi 1: HTTPS (Mudah)**
- Username: `username-github-anda`
- Password: **JANGAN pakai password GitHub!** Pakai **Personal Access Token**

**Cara Buat Personal Access Token:**
1. GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)
2. Generate new token → Centang `repo`
3. Copy token (simpan di tempat aman!)
4. Paste sebagai password saat git push

**Opsi 2: SSH (Advanced)**
- Setup SSH key (lebih kompleks, tapi tidak perlu token)

---

## 🎯 Langkah 9: Verifikasi di GitHub

1. Buka repository di browser: `https://github.com/username/Dashboard-RS-Puri-Asih`
2. Anda akan melihat semua file project!
3. ✅ **Selesai!** Project sudah di GitHub!

---

## 🔄 Cara Update/Push Perubahan Nanti

Setiap kali Anda ubah code, jalankan:

```bash
# Cek file yang berubah
git status

# Add file yang berubah
git add .

# Commit dengan pesan yang jelas
git commit -m "Tambah fitur card pasien menunggu"

# Push ke GitHub
git push
```

---

## 📝 Best Practices Commit Message

### ✅ Good:
```bash
git commit -m "Tambah 3 card baru untuk statistik tambahan"
git commit -m "Fix bug chart tidak muncul di mobile"
git commit -m "Update database migration untuk tabel dokter"
git commit -m "Improve UI card dengan gradient warna baru"
```

### ❌ Bad:
```bash
git commit -m "update"
git commit -m "fix"
git commit -m "changes"
```

**Commit message harus jelas & deskriptif!**

---

## 🎨 Tambahkan README.md yang Menarik

Buat file `README.md` di root project:

```markdown
# 🏥 Dashboard RS Puri Asih

Dashboard monitoring kunjungan pasien harian dengan perbandingan data real-time.

## ✨ Features

- 📊 Statistik kunjungan pasien hari ini vs kemarin
- 📈 Visualisasi chart interaktif (Chart.js)
- 📋 Tabel detail per poli
- 🔄 Auto-refresh setiap 5 menit
- 📱 Responsive design (mobile-friendly)
- 📥 Export CSV & Print

## 🚀 Tech Stack

- Laravel 12.x
- SQLite
- Tailwind CSS
- Chart.js
- Font Awesome

## 📸 Screenshot

![Dashboard](screenshot.png)

## 🛠️ Installation

\`\`\`bash
git clone https://github.com/username/Dashboard-RS-Puri-Asih.git
cd Dashboard-RS-Puri-Asih
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
\`\`\`

## 📖 Documentation

- [Panduan Lengkap](README_DASHBOARD.md)
- [Panduan Cepat](PANDUAN_CEPAT.md)
- [Panduan Tambah Card](PANDUAN_TAMBAH_CARD.md)

## 👨‍💻 Developer

Muhammad Nur Fadillah

## 📄 License

MIT License

---

© 2025 RS Puri Asih
```

Commit & push:
```bash
git add README.md
git commit -m "Add README.md dengan dokumentasi lengkap"
git push
```

---

## 📸 Tambahkan Screenshot (Opsional)

1. Buka dashboard di browser
2. Screenshot halaman dashboard
3. Save sebagai `screenshot.png` di root project
4. Commit & push:

```bash
git add screenshot.png
git commit -m "Add dashboard screenshot"
git push
```

---

## 🔒 File Sensitif yang TIDAK Di-push

File ini **otomatis diabaikan** oleh `.gitignore`:

✅ `.env` - Konfigurasi database & app key (JANGAN di-push!)
✅ `/vendor/` - Dependencies (akan di-install via composer)
✅ `/node_modules/` - Dependencies NPM
✅ `database/database.sqlite` - Database file (data lokal)
✅ `/storage/logs/` - Log files
✅ `/storage/framework/cache/` - Cache files

**Jadi aman!** Data sensitif tidak akan ke-upload ke GitHub.

---

## 🌿 Workflow Git (Branching)

### Simple (Untuk Solo Developer):

```bash
# Semua di branch main
git add .
git commit -m "Message"
git push
```

### Advanced (Untuk Team):

```bash
# Buat branch baru untuk fitur
git checkout -b feature/tambah-form-pasien

# Develop di branch tersebut
git add .
git commit -m "Tambah form input pasien baru"

# Push branch
git push -u origin feature/tambah-form-pasien

# Merge via Pull Request di GitHub
# Atau merge manual:
git checkout main
git merge feature/tambah-form-pasien
git push
```

---

## 🐛 Troubleshooting

### 1. Error: "failed to push some refs"

```bash
# Pull dulu untuk sync
git pull origin main --rebase

# Lalu push lagi
git push
```

### 2. Error: "Permission denied"

Cek authentication:
- HTTPS: Pakai Personal Access Token
- SSH: Setup SSH key terlebih dahulu

### 3. Error: "large files"

GitHub limit file 100MB. Jika ada file besar:
```bash
# Hapus dari staging
git rm --cached namafile-besar

# Tambahkan ke .gitignore
echo "namafile-besar" >> .gitignore
```

### 4. Salah commit file

```bash
# Undo commit terakhir (keep changes)
git reset --soft HEAD~1

# Edit files
git add .
git commit -m "Commit message yang benar"
```

### 5. Mau hapus file dari GitHub tapi keep lokal

```bash
# Hapus dari Git tracking
git rm --cached namafile

# Tambahkan ke .gitignore
echo "namafile" >> .gitignore

# Commit
git add .gitignore
git commit -m "Remove namafile from tracking"
git push
```

---

## 📚 Command Git Berguna

```bash
# Status
git status

# Log commits
git log --oneline

# Cek remote
git remote -v

# Undo changes (before commit)
git checkout -- namafile

# Lihat perubahan
git diff

# Branch list
git branch

# Delete branch
git branch -d nama-branch

# Rename branch
git branch -m old-name new-name
```

---

## 🎓 Tips untuk Pemula

### 1. Commit Sering

Jangan tunggu banyak perubahan. Commit setiap kali selesai 1 fitur kecil.

### 2. Commit Message Jelas

Biar nanti mudah tracking perubahan.

### 3. Pull Sebelum Push

Jika kerja team, selalu pull dulu sebelum push:
```bash
git pull
git push
```

### 4. Backup Sebelum Eksperimen

```bash
git checkout -b experiment
# Coba-coba di branch ini
# Jika gagal, balik ke main
git checkout main
```

### 5. .gitignore adalah Teman

Pastikan file sensitif masuk `.gitignore`!

---

## 🚀 Next Steps

Setelah push ke GitHub:

1. ✅ **Tambahkan README.md yang menarik**
2. ✅ **Tambahkan screenshot dashboard**
3. ✅ **Star repository Anda sendiri!** 😄
4. ✅ **Share link ke teman/portfolio**
5. ✅ **Continue development & commit regularly**

---

## 🎉 Selamat!

Project Dashboard RS Puri Asih Anda sekarang sudah di GitHub!

URL repository: `https://github.com/username/Dashboard-RS-Puri-Asih`

**Happy Coding & Git-ing!** 🚀

---

© 2025 Muhammad Nur Fadillah

