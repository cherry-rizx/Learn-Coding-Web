# Flow project — Dokumen UML Misi Koding

| Kendali dokumen | Nilai |
| --- | --- |
| ID dokumen | MK-FLOW-001 |
| Versi | 2.1 |
| Tanggal | 5 Desember 2026 |
| Status | Siap ditinjau pemilik proyek |
| Cakupan | Misi Koding — autentikasi & mode tamu, peta belajar, kartu materi, kuis, level boss (sandbox kode), petunjuk AI, hearts, bintang, peringkat, portofolio, profil, sertifikat, panel admin, dan hosting melalui ngrok |
| Sumber kebenaran | Kode pada repository ini (CodeIgniter 4.7 + Shield) |

Paket ini berisi 14 jenis diagram UML 2.x yang menggambarkan implementasi repository per tanggal di atas.

- **File `.xml`** adalah diagram **diagrams.net / draw.io** yang bisa dibuka dan diedit di [app.diagrams.net](https://app.diagrams.net) (`File → Open from → Device`) atau aplikasi draw.io desktop. XML ini menyimpan diagram presentasi, bukan ekspor XMI.
- **Folder `png/`** berisi gambar siap tempel (resolusi 2×, latar putih) untuk laporan atau slide.
- Setiap diagram punya kop berisi judul, jenis diagram, kode `MK-UML-xx`, versi, tanggal, dan logo maskot (di-embed, jadi file tetap lengkap saat dipindahkan).

## Daftar diagram

| Kode | File XML | PNG | Isi |
| --- | --- | --- | --- |
| MK-UML-01 | `01-use-case.xml` | `png/01-use-case.png` | Batas sistem, aktor Pengunjung / Tamu / Siswa Terdaftar / Admin / Layanan AI, generalisasi aktor, «include» dan «extend». |
| MK-UML-02 | `02-class.xml` (2 halaman) | `png/02-class-hal1-domain.png`, `png/02-class-hal2-layanan.png` | Hal. 1: 14 entitas beserta atribut, tipe, multiplisitas, komposisi, dan enumerasi. Hal. 2: controller, service (dengan operasi), paket Models, dan `Config\Game`. |
| MK-UML-03 | `03-sequence-quiz.xml` | `png/03-sequence-quiz.png` | Lifeline, activation bar, pesan balasan, serta fragmen `alt` / `loop` / `opt` saat menjawab kuis. |
| MK-UML-04 | `04-activity-kuis.xml` | `png/04-activity-kuis.png` | Swimlane Siswa / Browser / Server: cek hearts, loop 10 soal, fase first-retry-reveal, perhitungan bintang. |
| MK-UML-05 | `05-state-attempt.xml` | `png/05-state-attempt.png` | Dua state machine: fase soal (First → Retry → Reveal) dan `LevelAttempt.status` (Active → Passed / Failed). |
| MK-UML-06 | `06-component.xml` | `png/06-component.png` | Subsistem Klien, Server, dan Eksternal; antarmuka yang disediakan (bola) dan dependency. |
| MK-UML-07 | `07-deployment.xml` | `png/07-deployment.png` | Hosting nyata: perangkat pengguna → ngrok Edge → laptop server (ngrok agent, PHP 8.4 built-in server, MariaDB 10.11, 9Router opsional). |
| MK-UML-08 | `08-package.xml` | `png/08-package.png` | Paket bertingkat `App\…`, `public/`, vendor Composer, `tests/`, dan arah dependency. |
| MK-UML-09 | `09-object.xml` | `png/09-object.png` | Snapshot objek setelah submit pertama mini boss gagal (hearts 5 − 2 = 3, petunjuk manual). |
| MK-UML-10 | `10-communication.xml` | `png/10-communication.png` | Pesan bernomor saat meminta petunjuk AI: AiThrottle, BossService, AiTutorService, 9Router, cache `ai_hints`. |
| MK-UML-11 | `11-timing-hearts.xml` | `png/11-timing-hearts.png` | Sumbu waktu 0–12 menit: hearts 5 → 4 → 3 → 4 → 5 dan status timer, tanpa cron. |
| MK-UML-12 | `12-interaction-overview.xml` | `png/12-interaction-overview.png` | Alur dari masuk sampai menyelesaikan level memakai frame `ref` yang merujuk diagram lain. |
| MK-UML-13 | `13-composite-structure.xml` | `png/13-composite-structure.png` | Struktur internal halaman boss: part, nested part runner, port, dan konektor ke `Api\Boss`. |
| MK-UML-14 | `14-profile.xml` | `png/14-profile.png` | «profile» MisiKodingProfile: stereotipe entity / service / controller / boundary / external yang memperluas «metaclass» Class, beserta «apply». |

## Legenda notasi

| Notasi | Arti |
| --- | --- |
| Garis tanpa panah | Asosiasi (use case, class, object), link (communication), atau konektor (composite structure). |
| Panah putus-putus terbuka | Dependency, «use», «include», «extend», «import», «apply». |
| Segitiga kosong | Generalisasi (pewarisan aktor atau kelas). |
| Segitiga hitam penuh | Extension: stereotipe memperluas metaclass (profile). |
| Belah ketupat hitam | Komposisi: data anak ikut terhapus (ON DELETE CASCADE). |
| Bola kecil | Antarmuka yang disediakan komponen. |
| Kotak kecil di tepi kelas | Port. |
| `[kondisi]` | Guard pada transisi atau alur. |
| `{nilai}` | Constraint atau tagged value. |
| Nama bergaris bawah | Instance (object / communication diagram). |

## Riwayat revisi

| Versi | Tanggal | Perubahan |
| --- | --- | --- |
| 1.0 | 17 November 2026 | Draft awal 14 diagram (dibuat otomatis, tata letak grid seragam). |
| 2.0 | 5 Desember 2026 | **Semua diagram dibuat ulang** dengan notasi khas tiap jenis diagram dan tata letak manual: batas sistem dan «include»/«extend» (01); atribut bertipe, operasi, multiplisitas, dan enumerasi (02); lifeline dan fragmen (03); swimlane, decision, dan merge (04); pseudostate dan dua mesin terpisah (05); antarmuka komponen (06); hosting ngrok (07); paket bertingkat (08); instance bergaris bawah (09); pesan bernomor di sepanjang link (10); sumbu waktu (11); frame `ref` (12); part, port, dan konektor (13); metaclass dan extension (14). Isi disesuaikan dengan kode terbaru: halaman Profil, panel admin, verifikasi sertifikat publik, filter `csrf` / `group:admin` / `aithrottle`, Dompdf, perintah `guest:cleanup`. Transisi yang salah di diagram state ("jawaban benar → Passed") diperbaiki. Teks stereotipe yang rusak di diagram profile diperbaiki. Logo diperkecil sehingga setiap file turun dari ±650 KB menjadi ±60–190 KB. Ekspor PNG ditambahkan. |
| 2.1 | 5 Desember 2026 | Disesuaikan dengan konten baru: level 6–9 bab JavaScript, SQL, dan PHP kini berisi materi dan soal, sehingga kelima bab lengkap 10 level (465 soal, 38 tantangan boss). Diperbarui: catatan sertifikat 150 bintang = 3 bintang × 50 level (01, 12), ukuran bank soal 10–13 per level dengan 10 soal acak per percobaan (03, 04), dan isi paket Content (08). Alur dan struktur aplikasi tidak berubah. Versi di kop semua diagram dinaikkan ke 2.1 dan PNG diekspor ulang. |

## SOP dokumentasi

- Gunakan nama dan tanggung jawab yang benar-benar ada pada `app/Controllers`, `app/Services`, `app/Models`, `app/Config/Routes.php`, `app/Config/Game.php`, serta `public/assets/js`.
- Aturan permainan di diagram mengikuti `app/Config/Game.php`:
  - hearts maksimum 5, pulih 1 setiap 300 detik;
  - biaya kesalahan: kuis 1, mini boss 2, final boss 3;
  - bintang kuis: ≥ 9 benar → 3, 7–8 → 2, < 7 → 1; lulus bila bintang ≥ 2;
  - boss gagal maksimum 4 kali per siklus;
  - sertifikat setelah 150 bintang (3 bintang × 50 level);
  - bank soal tiap level kuis berisi 10–13 soal, dan 10 diambil acak per percobaan;
  - petunjuk AI dibatasi 5 per menit.
- Panah menunjukkan arah kontrol atau data; label menunjukkan pemicu, kondisi, atau tujuan.
- Tampilkan kondisi keputusan dan jalur gagal/ulang ketika berdampak pada progres pengguna.
- Catat perilaku yang dibatasi di browser: test case boss dievaluasi di browser, sedangkan server hanya menerima kode dan status lulus.
- Saat kode berubah, tinjau diagram terdampak, naikkan versi dokumen, perbarui tanggal di kop diagram dan di tabel ini, lalu ekspor ulang PNG.
- Jangan menandai dokumen sebagai disahkan sebelum peninjauan pemilik proyek.

## Batas interpretasi

Diagram merekam perilaku yang sudah diterapkan, bukan rancangan fitur yang belum tersedia. Fitur yang tampil di desain UI tetapi belum ada di kode (XP, streak, membeli hearts dengan bintang, filter peringkat mingguan) sengaja tidak digambarkan.

Diagram deployment menggambarkan hosting sementara melalui ngrok. Alternatif produksi (shared hosting Apache + PHP 8.2+ + MySQL 8 / MariaDB 10.6+) dicatat sebagai catatan di diagram tersebut.
