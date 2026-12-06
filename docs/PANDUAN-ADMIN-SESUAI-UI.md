Ringkasan kebutuhan input admin untuk portal DKPP

1. Publikasi › Dokumen (dibagi Perencanaan dan Kinerja)

-Dokumen dibagi dua grup, masing-masing dengan jenis dokumennya sendiri: - Perencanaan: Renstra, Renja - Kinerja: Perjanjian Kinerja, Indikator Kinerja, LAKIP, LPPD
-Saat mengunggah dokumen, admin memilih jenisnya (misalnya "Kinerja › LAKIP"), bukan hanya grupnya.
-Form kategori dokumen perlu kolom Grup (parent_id), supaya jenis baru bisa dimasukkan ke Perencanaan atau Kinerja.
-Status: database, model, dan data contoh sudah siap. Yang perlu dibuat hanya form admin-nya. 2. Maklumat pelayanan (foto atau PDF)

-Admin mengunggah maklumat dalam bentuk foto (JPG/PNG) atau PDF.
-Status: belum siap. Saat ini halaman maklumat masih membaca teks dari menu Pages, belum bisa menampilkan file unggahan. Tempat penyimpanan file dan tampilannya di halaman publik perlu dibuat dulu. 3. Flyer beranda (foto)

-Admin hanya mengunggah foto; judul, tautan, dan urutan opsional.
-Aturan landscape/portrait: admin cukup mengunggah, tidak perlu memilih orientasi. Portal membaca ukuran gambar dan menentukan landscape atau portrait sendiri, lalu menampilkannya utuh tanpa dipotong.
-Status: database, model, logika orientasi, tampilan, dan data contoh sudah siap. Yang perlu dibuat hanya form admin-nya (koleksi media flyer-image). 4. Foto Wali Kota dan Wakil Wali Kota di banner

-Foto, nama, dan jabatan keduanya harus bisa diganti dari admin.
-Status: belum siap. Saat ini datanya masih tertulis di file konfigurasi (config/portal.php). Tempat penyimpanannya perlu dibuat dulu, lalu banner diubah agar membaca dari situ. 5. Regulasi (sesuai jenis di navbar)

-Saat mengunggah, admin wajib memilih jenis dari daftar yang sama persis dengan menu Regulasi: Undang-Undang, Peraturan Pemerintah, Peraturan Presiden, Peraturan Menteri, Peraturan Daerah, Peraturan Wali Kota, Surat Keputusan, Surat Edaran, Instruksi, dan Lampiran-Lampiran.
-Pilihan ini harus berupa dropdown dari Regulation::CATEGORIES, bukan ketikan bebas, supaya dokumen muncul di halaman jenis yang benar.
-Isian lainnya: nomor, tahun, judul, file PDF, dan tanggal terbit.
-Status: database, model, halaman publik, dan data contoh sudah siap. Yang perlu dibuat hanya form admin-nya (koleksi media regulation-files).
