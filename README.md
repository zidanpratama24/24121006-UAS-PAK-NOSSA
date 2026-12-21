# CerdasAI — Smart Learning Assistant

CerdasAI adalah aplikasi asisten belajar berbasis Artificial Intelligence (AI) untuk membantu mahasiswa memahami materi kuliah, merangkum catatan, berlatih soal, dan menyusun rencana belajar.

## Ringkasan
Mahasiswa dapat memilih fitur, mengetik pertanyaan atau menempel materi, lalu aplikasi meneruskan permintaan ke model AI melalui backend PHP. Jawaban ditampilkan pada ruang percakapan. Profil dan riwayat disimpan sementara di browser dengan Local Storage.

## Fitur
- Konsultasi akademik dan penjelasan konsep.
- Ringkas materi menjadi poin penting dan kesimpulan.
- Buat latihan soal dengan kunci dan pembahasan.
- Susun rencana belajar berdasarkan target.
- Profil belajar: program studi, semester, target belajar.
- Riwayat percakapan sementara di browser.
- Mode Demo untuk menguji tampilan tanpa API Key (bukan jawaban AI sungguhan).
- Tampilan responsif untuk desktop dan ponsel.

## Teknologi
- HTML5 dan CSS3 — struktur dan tampilan responsif.
- JavaScript — interaksi dan komunikasi asynchronous.
- PHP — backend, validasi input, dan proxy API.
- OpenRouter API — integrasi model AI.
- XAMPP — server lokal Apache dan PHP.
- Local Storage — menyimpan profil dan riwayat tanpa database.

## Persyaratan
- XAMPP dengan PHP 8.0+ (disarankan PHP 8.1+).
- Apache aktif dan ekstensi PHP cURL.
- Koneksi internet dan API Key OpenRouter untuk AI sungguhan.

## Instalasi dan Menjalankan
1. Letakkan folder proyek `CerdasAI-PHP` di `C:\\xampp\\htdocs\\`.
2. Salin `config.contoh.php` menjadi `config.php`.
3. Isi API Key OpenRouter pada `config.php`:

   ```php
   <?php
   return [
     'api_key' => 'ISI_API_KEY_OPENROUTER_KAMU',
     'base_url' => 'https://openrouter.ai/api/v1',
     'model' => 'openrouter/free'
   ];
   ```

4. Pastikan ekstensi cURL aktif pada `php.ini` (hapus `;` di depan `extension=curl` jika ada), lalu restart Apache.
5. Jalankan Apache dari XAMPP Control Panel.
6. Buka `http://localhost/CerdasAI-PHP/` pada browser.
7. Coba Tanya AI, Ringkas Materi, Latihan Soal, dan Rencana Belajar.

Jika `config.php` belum dibuat atau API Key kosong, aplikasi masuk Mode Demo. Mode Demo hanya memeriksa alur aplikasi, bukan membuktikan integrasi AI sungguhan.

## Konfigurasi OpenRouter
1. Buka https://openrouter.ai/keys dan buat API Key.
2. Simpan key hanya di file lokal `config.php`.
3. Gunakan model yang tersedia pada akun OpenRouter. Nilai awal `openrouter/free` dapat diganti sesuai model yang tersedia.

**Keamanan:** jangan meletakkan API Key di `app.js`, HTML, README, screenshot, atau repository publik. File `config.php` dikecualikan melalui `.gitignore` dan diblokir dari akses web melalui `.htaccess`.

## Workflow / Alur Kerja
```text
Mahasiswa
   |
   v
Memilih fitur dan mengisi pertanyaan
   |
   v
Frontend (HTML, CSS, JavaScript)
   |
   v
index.php memvalidasi input
   |
   v
PHP mengirim permintaan ke OpenRouter API
   |
   v
Model AI memproses pertanyaan
   |
   v
Jawaban JSON dikirim ke browser
   |
   v
Jawaban tampil pada ruang percakapan
```

**Input:** pertanyaan/materi, mode fitur, dan profil belajar.  
**Proses:** JavaScript mengirim data ke PHP; PHP memvalidasi input dan meneruskan prompt ke API AI.  
**Output:** penjelasan, ringkasan, latihan soal, atau rencana belajar.

## Endpoint
| Endpoint | Metode | Fungsi |
|---|---|---|
| `index.php?api=health` | GET | Memeriksa server dan mode AI/Demo |
| `index.php?api=chat` | POST | Mengirim pesan ke model AI |

Contoh body JSON:
```json
{
  "message": "Jelaskan algoritma dengan contoh sederhana",
  "mode": "tanya",
  "profile": {
    "program": "Sistem Informasi",
    "semester": "3",
    "goal": "Memahami pemrograman dasar"
  }
}
```

## Struktur Repository
```text
CerdasAI-PHP/
├── index.php
├── app.js
├── style.css
├── config.contoh.php
├── .htaccess
├── .gitignore
└── README.md
```
`config.php` dibuat sendiri pada komputer lokal dan tidak disertakan ke repository.

## Dokumentasi Screenshot / Video
Ambil bukti asli setelah aplikasi dijalankan:
- Screenshot dashboard utama.
- Screenshot percakapan dengan AI sungguhan.
- Screenshot hasil ringkasan.
- Screenshot hasil latihan soal.
- Screenshot rencana belajar.
- Video demo singkat penggunaan aplikasi (jika diminta dosen).

Simpan bukti pada folder `docs/screenshots/` dan `docs/` sebelum upload. Jangan menggunakan screenshot palsu.

## Pengujian
1. Jalankan tanpa `config.php` dan pastikan Mode Demo tampil.
2. Masukkan API Key valid dan pastikan status berubah menjadi AI terhubung.
3. Uji pertanyaan pada Tanya AI.
4. Uji Ringkas Materi dengan teks perkuliahan.
5. Uji Latihan Soal dan Rencana Belajar.
6. Simpan profil, muat ulang halaman, dan periksa profil.
7. Kirim pesan, muat ulang halaman, dan periksa riwayat.
8. Pastikan `config.php` tidak terunggah ke GitHub.

## Keamanan dan Batasan
- API Key disimpan pada backend lokal, bukan frontend.
- File konfigurasi rahasia dikecualikan dari Git dan akses web.
- Pesan dibatasi maksimal 6.000 karakter.
- Tidak menggunakan database; data profil dan riwayat berada di Local Storage browser.
- Proyek ditujukan untuk demonstrasi lokal. Untuk deployment publik tambahkan autentikasi, rate limit, HTTPS, proteksi CSRF, dan pemantauan biaya.
- Jawaban AI dapat keliru; periksa informasi penting dari sumber tepercaya.

## Upload ke GitHub
1. Buat repository baru bernama `cerdasai-smart-learning`.
2. Upload file proyek kecuali `config.php`.
3. Pastikan file `README.md`, `index.php`, `app.js`, `style.css`, `config.contoh.php`, `.htaccess`, dan `.gitignore` masuk.
4. Jangan pernah commit API Key.
5. Salin URL repository untuk dikumpulkan ke Google Classroom.

Perintah Git:
```bash
git init
git add .
git commit -m "Initial commit - CerdasAI Smart Learning Assistant"
git branch -M main
git remote add origin https://github.com/USERNAME/cerdasai-smart-learning.git
git push -u origin main
```
Ganti `USERNAME` dengan username GitHub milik sendiri.

## Penutup
CerdasAI merupakan penerapan integrasi aplikasi web dengan Artificial Intelligence melalui antarmuka, backend PHP, dan layanan AI. Aplikasi menyediakan satu tempat bagi mahasiswa untuk belajar lebih terarah.

**CerdasAI — Belajar Lebih Terarah, Memahami Lebih Mudah.**


## Video Demonstrasi
Video demonstrasi visual aplikasi tersedia pada:
`CerdasAI-PHP/docs/Video_Demonstrasi_CerdasAI.mp4`

Catatan: video ini merupakan demonstrasi visual rancangan antarmuka dan alur fitur, bukan rekaman langsung aplikasi yang sedang berjalan. Untuk bukti implementasi AI sungguhan, jalankan aplikasi dengan API Key valid dan rekam pengujian langsung.
