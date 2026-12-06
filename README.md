# Ensiklopedia Ular Indonesia

Versi Indonesia | [English version](#indonesian-snake-encyclopedia)

Ensiklopedia ini masih berfokus pada spesies ular Indonesia dan terus dikembangkan. Data yang tersedia belum lengkap; koreksi, sumber tepercaya, dokumentasi, dan perbaikan kode sangat terbuka.

Repositori ini bersifat publik dan kontribusi bersama dipersilakan melalui issue atau pull request. Dengan mengirimkan kontribusi, Anda menyatakan berhak membagikannya dan menyetujui kontribusi yang diterima tersedia di bawah lisensi proyek yang sama.

## Status penggunaan

- Proyek ini ditujukan untuk edukasi dan penggunaan non-komersial.
- Penggunaan komersial tidak diizinkan tanpa izin terpisah dari pemegang hak cipta.
- Pemberitahuan non-komersial ditampilkan di antarmuka sebagai watermark; ketentuan penggunaan yang berlaku terdapat pada [LICENSE](./LICENSE).
- Lisensi proyek adalah [PolyForm Noncommercial 1.0.0](https://polyformproject.org/licenses/noncommercial/1.0.0). Lisensi ini bukan lisensi open-source yang disetujui OSI.
- Aset pihak ketiga dan dependensi dapat memiliki lisensi masing-masing.

## Menjalankan aplikasi

Persyaratan: PHP 8.3+, Composer, Node.js, dan database yang didukung Laravel.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Atur koneksi database pada `.env`. Bahasa dapat dipilih melalui tombol **ID / EN** di antarmuka.

## Berkontribusi

Silakan buka issue untuk koreksi identifikasi, sumber referensi, bug, atau usulan fitur sebelum mengirim pull request. Sertakan sumber yang dapat dipercaya untuk perubahan informasi spesies. Kontribusi harus menghormati lisensi non-komersial dan hak cipta pihak lain.

---

# Indonesian Snake Encyclopedia

This encyclopedia currently focuses on snake species found in Indonesia and is an ongoing work in progress. Its records are incomplete; corrections, reliable references, documentation, and code improvements are welcome.

The repository is public and collaborative contributions are welcome through issues and pull requests. By submitting a contribution, you confirm that you have the right to share it and agree that accepted contributions may be distributed under the same project license.

## Usage terms

- This project is intended for educational and noncommercial use.
- Commercial use is not permitted without separate permission from the copyright holder.
- A noncommercial notice appears in the application as a watermark; the applicable terms are in [LICENSE](./LICENSE).
- The project uses the [PolyForm Noncommercial License 1.0.0](https://polyformproject.org/licenses/noncommercial/1.0.0), which is not an OSI-approved open-source license.
- Third-party assets and dependencies may have their own licenses.

## Running the application

Requirements: PHP 8.3+, Composer, Node.js, and a database supported by Laravel.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Configure the database connection in `.env`. Choose the interface language with the **ID / EN** switch.

## Contributing

Please open an issue for identification corrections, references, bugs, or feature ideas before submitting a pull request. Include reliable sources for species information. Contributions must respect the noncommercial license and third-party copyrights.
