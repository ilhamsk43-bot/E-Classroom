
// ======================================
// 1. MEMBUAT KELAS MELALUI DATABASE
// ======================================

async function buatKelas() {
    const inputNama = document.getElementById("namaKelas");
    const inputMapel = document.getElementById("mapel");

    if (!inputNama || !inputMapel) return;

    const namaKelas = inputNama.value.trim();
    const mapel = inputMapel.value.trim();

    if (!namaKelas || !mapel) {
        alert("Nama kelas dan mata pelajaran harus diisi!");
        return;
    }

    const formData = new FormData();
    formData.append("namaKelas", namaKelas);
    formData.append("mapel", mapel);

    try {
        const response = await fetch("auth/buat_kelas.php", {
            method: "POST",
            body: formData
        });

        const hasil = await response.json();

        if (hasil.success) {
            alert(hasil.message + "\nKode Kelas: " + hasil.kodeKelas);

            inputNama.value = "";
            inputMapel.value = "";

            await tampilkanKelas();
            await tampilkanPilihanKelas();
            await tampilkanPilihanKelasTugas();
            await tampilkanPilihanTugasPengumpulan();
            await isiPilihanKelasRekap();
            await tampilkanRingkasanDashboard();
        } else {
            alert(hasil.message);
        }

    } catch (error) {
        alert("Terjadi kesalahan saat membuat kelas.");
        console.error(error);
    }
}


// ======================================
// 2. MENAMPILKAN KELAS GURU
// ======================================

async function tampilkanKelas() {
    const tempatKelas = document.getElementById("daftarKelas");

    if (!tempatKelas) return;

    tempatKelas.textContent = "Memuat daftar kelas...";

    try {
        const response = await fetch("auth/daftar_kelas.php");
        const hasil = await response.json();

        if (!hasil.success) {
            tempatKelas.textContent = hasil.message;
            return;
        }

        const daftarKelas = hasil.data || [];

        if (daftarKelas.length === 0) {
            tempatKelas.textContent = "Belum ada kelas.";
            return;
        }

        tempatKelas.innerHTML = "";

        daftarKelas.forEach(function(kelas) {
            const kartu = document.createElement("div");
            kartu.className = "class-card";

            const judul = document.createElement("h3");
            judul.textContent = kelas.nama_kelas;

            const mapel = document.createElement("p");
            mapel.textContent = "Mata Pelajaran: " + kelas.mapel;

            const guru = document.createElement("p");
            guru.textContent = "Guru: " + kelas.nama_guru;

            const kode = document.createElement("p");
            kode.textContent = "Kode Kelas: " + kelas.kode_kelas;

            kartu.append(judul, mapel, guru, kode);
            tempatKelas.appendChild(kartu);
        });

    } catch (error) {
        tempatKelas.textContent = "Gagal memuat daftar kelas.";
        console.error(error);
    }
}


// ======================================
// 3. SISWA BERGABUNG KE KELAS
// ======================================

async function gabungKelas() {
    const inputKode = document.getElementById("kodeGabung");

    if (!inputKode) {
        alert("Kolom kode kelas tidak ditemukan.");
        return;
    }

    const kode = inputKode.value.trim().toUpperCase();

    if (!kode) {
        alert("Masukkan kode kelas terlebih dahulu!");
        return;
    }

    const formData = new FormData();
    formData.append("kodeKelas", kode);

    try {
        const response = await fetch("auth/gabung_kelas.php", {
            method: "POST",
            body: formData
        });

        const hasil = await response.json();

        alert(hasil.message);

        if (hasil.success) {
            inputKode.value = "";

            await tampilkanKelasSiswa();
            await tampilkanMateriSiswa();
            await tampilkanTugasSiswa();
        }

    } catch (error) {
        alert("Terjadi kesalahan saat bergabung ke kelas.");
        console.error(error);
    }
}


// ======================================
// 4. MENAMPILKAN KELAS SISWA
// ======================================

async function tampilkanKelasSiswa() {
    const tempatKelas = document.getElementById("kelasSiswa");

    if (!tempatKelas) return;

    tempatKelas.textContent = "Memuat daftar kelas...";

    try {
        const response = await fetch("auth/daftar_kelas_siswa.php");
        const hasil = await response.json();

        if (!hasil.success) {
            tempatKelas.textContent = hasil.message;
            return;
        }

        const daftarKelas = hasil.data || [];

        if (daftarKelas.length === 0) {
            tempatKelas.textContent = "Belum bergabung ke kelas.";
            return;
        }

        tempatKelas.innerHTML = "";

        daftarKelas.forEach(function(kelas) {
            const kartu = document.createElement("div");
            kartu.className = "class-card";

            const judul = document.createElement("h3");
            judul.textContent = kelas.nama_kelas;

            const mapel = document.createElement("p");
            mapel.textContent = "Mata Pelajaran: " + kelas.mapel;

            const guru = document.createElement("p");
            guru.textContent = "Guru: " + kelas.nama_guru;

            const kode = document.createElement("p");
            kode.textContent = "Kode Kelas: " + kelas.kode_kelas;

            kartu.append(judul, mapel, guru, kode);
            tempatKelas.appendChild(kartu);
        });

    } catch (error) {
        tempatKelas.textContent = "Gagal memuat daftar kelas siswa.";
        console.error(error);
    }
}


// ======================================
// 5. PILIHAN KELAS MATERI
// ======================================

async function tampilkanPilihanKelas() {
    const pilihan = document.getElementById("kelasMateri");

    if (!pilihan) return;

    pilihan.innerHTML = '<option value="">Memuat kelas...</option>';

    try {
        const response = await fetch("auth/daftar_kelas.php");
        const hasil = await response.json();

        if (!hasil.success) {
            pilihan.innerHTML = '<option value="">Gagal memuat kelas</option>';
            return;
        }

        pilihan.innerHTML = '<option value="">Pilih kelas</option>';

        (hasil.data || []).forEach(function(kelas) {
            const opsi = document.createElement("option");

            opsi.value = kelas.id;
            opsi.textContent = kelas.nama_kelas + " - " + kelas.mapel;

            pilihan.appendChild(opsi);
        });

    } catch (error) {
        pilihan.innerHTML = '<option value="">Gagal memuat kelas</option>';
        console.error(error);
    }
}


// ======================================
// 6. UPLOAD MATERI
// ======================================

async function uploadMateri(event) {
    event.preventDefault();

    const form = document.getElementById("formMateri");

    if (!form) return;

    const tombol = form.querySelector('button[type="submit"]');

    if (!tombol) return;

    const formData = new FormData(form);

    if (
        !formData.get("kelas_id") ||
        !(formData.get("judul") || "").trim()
    ) {
        alert("Pilih kelas dan isi judul materi terlebih dahulu!");
        return;
    }

    tombol.disabled = true;
    tombol.textContent = "Mengunggah...";

    try {
        const response = await fetch("auth/upload_materi.php", {
            method: "POST",
            body: formData
        });

        const hasil = await response.json();

        alert(hasil.message);

        if (hasil.success) {
            form.reset();
            await tampilkanPilihanKelas();
            await tampilkanMateriGuru();
            await tampilkanRingkasanDashboard();
        }

    } catch (error) {
        alert("Terjadi kesalahan saat mengunggah materi.");
        console.error(error);

    } finally {
        tombol.disabled = false;
        tombol.textContent = "Upload Materi";
    }
}


// ======================================
// 7. MENAMPILKAN MATERI GURU
// ======================================

async function tampilkanMateriGuru() {
    const tempatMateri = document.getElementById("daftarMateri");

    if (!tempatMateri) return;

    tempatMateri.textContent = "Memuat daftar materi...";

    try {
        const response = await fetch("auth/daftar_materi.php");
        const hasil = await response.json();

        if (!hasil.success) {
            tempatMateri.textContent = hasil.message;
            return;
        }

        const daftarMateri = hasil.data || [];

        if (daftarMateri.length === 0) {
            tempatMateri.textContent = "Belum ada materi pembelajaran.";
            return;
        }

        tempatMateri.innerHTML = "";

        daftarMateri.forEach(function(materi) {
            const kartu = document.createElement("div");
            kartu.className = "class-card";

            const judul = document.createElement("h3");
            judul.textContent = "📖 " + materi.judul;

            const kelas = document.createElement("p");
            kelas.textContent = "Kelas: " + materi.nama_kelas;

            const mapel = document.createElement("p");
            mapel.textContent = "Mata Pelajaran: " + materi.mapel;

            const deskripsi = document.createElement("p");
            deskripsi.textContent = materi.deskripsi || "Tidak ada deskripsi.";

            const tanggal = document.createElement("small");
            tanggal.textContent = "Tanggal: " + materi.created_at;

            kartu.append(judul, kelas, mapel, deskripsi, tanggal);

            if (materi.file_materi) {
                const link = document.createElement("a");

                link.href = "uploads/materi/" + encodeURIComponent(materi.file_materi);
                link.textContent = "📎 Lihat / Unduh Materi";
                link.target = "_blank";
                link.rel = "noopener";

                kartu.appendChild(link);
            }

            tempatMateri.appendChild(kartu);
        });

    } catch (error) {
        tempatMateri.textContent = "Gagal memuat daftar materi.";
        console.error(error);
    }
}


// ======================================
// 8. MENAMPILKAN MATERI SISWA
// ======================================

async function tampilkanMateriSiswa() {
    const tempatMateri = document.getElementById("materiSiswa");

    if (!tempatMateri) return;

    tempatMateri.textContent = "Memuat materi pembelajaran...";

    try {
        const response = await fetch("auth/daftar_materi_siswa.php");
        const hasil = await response.json();

        if (!hasil.success) {
            tempatMateri.textContent = hasil.message;
            return;
        }

        const daftarMateri = hasil.data || [];

        if (daftarMateri.length === 0) {
            tempatMateri.textContent = "Belum ada materi dari kelas yang Anda ikuti.";
            return;
        }

        tempatMateri.innerHTML = "";

        daftarMateri.forEach(function(materi) {
            const kartu = document.createElement("div");
            kartu.className = "class-card";

            const judul = document.createElement("h3");
            judul.textContent = "📖 " + materi.judul;

            const kelas = document.createElement("p");
            kelas.textContent = "Kelas: " + materi.nama_kelas;

            const mapel = document.createElement("p");
            mapel.textContent = "Mata Pelajaran: " + materi.mapel;

            const guru = document.createElement("p");
            guru.textContent = "Guru: " + materi.nama_guru;

            const deskripsi = document.createElement("p");
            deskripsi.textContent = materi.deskripsi || "Tidak ada deskripsi.";

            const tanggal = document.createElement("small");
            tanggal.textContent = "Tanggal: " + materi.created_at;

            kartu.append(judul, kelas, mapel, guru, deskripsi, tanggal);

            if (materi.file_materi) {
                const link = document.createElement("a");

                link.href = "uploads/materi/" + encodeURIComponent(materi.file_materi);
                link.textContent = "📎 Lihat / Unduh Materi";
                link.target = "_blank";
                link.rel = "noopener";

                kartu.appendChild(link);
            }

            tempatMateri.appendChild(kartu);
        });

    } catch (error) {
        tempatMateri.textContent = "Gagal memuat materi pembelajaran.";
        console.error(error);
    }
}


// ======================================
// 9. LOGOUT
// ======================================

async function logout() {
    try {
        const response = await fetch("auth/logout.php", {
            method: "POST"
        });

        const hasil = await response.json();

        if (hasil.success) {
            window.location.href = "login.html";
        } else {
            alert(hasil.message || "Logout gagal.");
        }

    } catch (error) {
        alert("Gagal menghubungi server saat logout.");
        console.error(error);
    }
}


// ======================================
// 10. MEMBUAT TUGAS GURU
// ======================================

async function buatTugas(event) {
    event.preventDefault();

    const form = document.getElementById("formTugas");

    if (!form) return;

    const tombol = form.querySelector('button[type="submit"]');

    if (!tombol) return;

    const formData = new FormData(form);

    if (
        !formData.get("kelas_id") ||
        !(formData.get("judul") || "").trim()
    ) {
        alert("Pilih kelas dan isi judul tugas terlebih dahulu!");
        return;
    }

    const file = formData.get("file_lampiran");

    if (file && file.size > 10 * 1024 * 1024) {
        alert("Ukuran lampiran maksimal 10 MB.");
        return;
    }

    if (file && file.size > 0) {
        const ekstensi = file.name.split(".").pop().toLowerCase();

        if (!["pdf", "doc", "docx"].includes(ekstensi)) {
            alert("Lampiran hanya boleh PDF, DOC, atau DOCX.");
            return;
        }
    }

    tombol.disabled = true;
    tombol.textContent = "Menyimpan...";

    try {
        const response = await fetch("auth/buat_tugas.php", {
            method: "POST",
            body: formData
        });

        const hasil = await response.json();

        alert(hasil.message);

        if (hasil.success) {
            form.reset();

            await tampilkanTugasGuru();
            await tampilkanPilihanTugasPengumpulan();
            await tampilkanRingkasanDashboard();
        }

    } catch (error) {
        alert("Terjadi kesalahan saat membuat tugas.");
        console.error(error);

    } finally {
        tombol.disabled = false;
        tombol.textContent = "Buat Tugas";
    }
}


// ======================================
// 11. PILIHAN KELAS UNTUK TUGAS
// ======================================

async function tampilkanPilihanKelasTugas() {
    const pilihan = document.getElementById("kelasTugas");

    if (!pilihan) return;

    pilihan.innerHTML = '<option value="">Memuat kelas...</option>';

    try {
        const response = await fetch("auth/daftar_kelas.php");
        const hasil = await response.json();

        if (!hasil.success) {
            pilihan.innerHTML = '<option value="">Gagal memuat kelas</option>';
            return;
        }

        pilihan.innerHTML = '<option value="">Pilih kelas</option>';

        (hasil.data || []).forEach(function(kelas) {
            const opsi = document.createElement("option");

            opsi.value = kelas.id;
            opsi.textContent = kelas.nama_kelas + " - " + kelas.mapel;

            pilihan.appendChild(opsi);
        });

    } catch (error) {
        pilihan.innerHTML = '<option value="">Gagal memuat kelas</option>';
        console.error(error);
    }
}


// ======================================
// 12. MENAMPILKAN TUGAS GURU
// ======================================

async function tampilkanTugasGuru() {
    const tempatTugas = document.getElementById("daftarTugas");

    if (!tempatTugas) return;

    tempatTugas.textContent = "Memuat daftar tugas...";

    try {
        const response = await fetch("auth/daftar_tugas.php");
        const hasil = await response.json();

        if (!hasil.success) {
            tempatTugas.textContent = hasil.message;
            return;
        }

        const daftarTugas = hasil.data || [];

        if (daftarTugas.length === 0) {
            tempatTugas.textContent = "Belum ada tugas yang dibuat.";
            return;
        }

        tempatTugas.innerHTML = "";

        daftarTugas.forEach(function(tugas) {
            const kartu = document.createElement("div");
            kartu.className = "class-card";

            const judul = document.createElement("h3");
            judul.textContent = "📝 " + tugas.judul;

            const kelas = document.createElement("p");
            kelas.textContent = "Kelas: " + tugas.nama_kelas;

            const mapel = document.createElement("p");
            mapel.textContent = "Mata Pelajaran: " + tugas.mapel;

            const deskripsi = document.createElement("p");
            deskripsi.textContent = tugas.deskripsi || "Tidak ada deskripsi.";

            const batas = document.createElement("p");
            batas.textContent = tugas.batas_waktu
                ? "Batas pengumpulan: " + tugas.batas_waktu
                : "Tidak ada batas pengumpulan.";

            kartu.append(judul, kelas, mapel, deskripsi, batas);

            if (tugas.file_lampiran) {
                const lampiran = document.createElement("a");

                lampiran.href =
                    "uploads/tugas/" +
                    encodeURIComponent(tugas.file_lampiran);

                lampiran.textContent = "📎 Buka Lampiran Tugas";
                lampiran.target = "_blank";
                lampiran.rel = "noopener";
                lampiran.style.display = "inline-block";
                lampiran.style.marginTop = "12px";

                kartu.appendChild(lampiran);
            }

            tempatTugas.appendChild(kartu);
        });

    } catch (error) {
        tempatTugas.textContent = "Gagal memuat daftar tugas.";
        console.error(error);
    }
}


// ======================================
// 13. MENAMPILKAN TUGAS DAN NILAI SISWA
// ======================================

async function tampilkanTugasSiswa() {
    const tempatTugas = document.getElementById("daftarTugasSiswa");

    if (!tempatTugas) return;

    tempatTugas.textContent = "Memuat daftar tugas...";

    try {
        const response = await fetch("auth/daftar_tugas_siswa.php");
        const hasil = await response.json();

        if (!hasil.success) {
            tempatTugas.textContent = hasil.message;
            return;
        }

        const daftarTugas = hasil.data || [];

        if (daftarTugas.length === 0) {
            tempatTugas.textContent = "Belum ada tugas dari kelas yang Anda ikuti.";
            return;
        }

        tempatTugas.innerHTML = "";

        daftarTugas.forEach(function(tugas) {
            const kartu = document.createElement("div");
            kartu.className = "class-card";

            const judul = document.createElement("h3");
            judul.textContent = "📝 " + tugas.judul;

            const kelas = document.createElement("p");
            kelas.textContent = "Kelas: " + tugas.nama_kelas;

            const guru = document.createElement("p");
            guru.textContent = "Guru: " + tugas.nama_guru;

            const deskripsi = document.createElement("p");
            deskripsi.textContent = tugas.deskripsi || "Tidak ada deskripsi.";

            const batas = document.createElement("p");
            batas.textContent = tugas.batas_waktu
                ? "Batas pengumpulan: " + tugas.batas_waktu
                : "Tidak ada batas pengumpulan.";

            kartu.append(judul, kelas, guru, deskripsi, batas);

            if (tugas.file_lampiran) {
                const lampiran = document.createElement("a");

                lampiran.href =
                    "uploads/tugas/" +
                    encodeURIComponent(tugas.file_lampiran);

                lampiran.textContent = "📎 Buka / Unduh Lampiran Tugas";
                lampiran.target = "_blank";
                lampiran.rel = "noopener";
                lampiran.style.display = "inline-block";
                lampiran.style.marginTop = "12px";
                lampiran.style.marginBottom = "12px";

                kartu.appendChild(lampiran);
            }

            if (Number(tugas.sudah_dikumpulkan) === 1) {

                const status = document.createElement("p");
                status.textContent = "✅ Sudah Dikumpulkan";
                status.style.color = "green";
                status.style.fontWeight = "bold";
                status.style.marginTop = "15px";

                const tanggal = document.createElement("p");

                if (tugas.tanggal_pengumpulan) {
                    const waktu = new Date(
                        tugas.tanggal_pengumpulan.replace(" ", "T")
                    );

                    tanggal.textContent =
                        "Tanggal pengumpulan: " +
                        (isNaN(waktu.getTime())
                            ? tugas.tanggal_pengumpulan
                            : waktu.toLocaleString("id-ID"));
                } else {
                    tanggal.textContent = "Tanggal pengumpulan tidak tersedia.";
                }

                kartu.append(status, tanggal);

                if (
                    tugas.nilai !== null &&
                    tugas.nilai !== ""
                ) {
                    const nilai = document.createElement("h3");

                    nilai.textContent = "🏆 Nilai: " + tugas.nilai;
                    nilai.style.color = "green";

                    kartu.appendChild(nilai);
                } else {
                    const belumDinilai = document.createElement("p");

                    belumDinilai.textContent = "⏳ Belum dinilai oleh guru.";

                    kartu.appendChild(belumDinilai);
                }

                if (
                    tugas.komentar_guru &&
                    tugas.komentar_guru.trim() !== ""
                ) {
                    const komentarJudul = document.createElement("h4");

                    komentarJudul.textContent = "💬 Komentar Guru:";

                    const komentar = document.createElement("p");

                    komentar.textContent = tugas.komentar_guru;

                    kartu.append(komentarJudul, komentar);
                }

            } else {

                const form = document.createElement("form");
                form.style.marginTop = "15px";

                const labelJawaban = document.createElement("label");
                labelJawaban.textContent = "Jawaban Tugas:";

                const textarea = document.createElement("textarea");
                textarea.name = "jawaban";
                textarea.rows = 5;
                textarea.placeholder = "Tuliskan jawaban tugas di sini...";
                textarea.style.width = "100%";
                textarea.style.marginTop = "8px";

                const labelFile = document.createElement("label");
                labelFile.textContent = "Lampiran File:";

                const inputFile = document.createElement("input");
                inputFile.type = "file";
                inputFile.name = "file_tugas";
                inputFile.accept = ".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt";
                inputFile.style.display = "block";
                inputFile.style.margin = "10px 0";

                const tombol = document.createElement("button");
                tombol.type = "submit";
                tombol.className = "btn";
                tombol.textContent = "Kumpulkan Tugas";

                form.append(
                    labelJawaban,
                    textarea,
                    labelFile,
                    inputFile,
                    tombol
                );

                form.addEventListener("submit", async function(event) {
                    event.preventDefault();

                    const jawaban = textarea.value.trim();
                    const file = inputFile.files[0];

                    if (!jawaban && !file) {
                        alert("Tuliskan jawaban atau pilih file terlebih dahulu!");
                        return;
                    }

                    if (file && file.size > 5 * 1024 * 1024) {
                        alert("Ukuran file maksimal 5 MB.");
                        return;
                    }

                    const formData = new FormData();

                    formData.append("tugas_id", tugas.id);
                    formData.append("jawaban", jawaban);

                    if (file) {
                        formData.append("file_tugas", file);
                    }

                    tombol.disabled = true;
                    tombol.textContent = "Mengumpulkan...";

                    try {
                        const kirim = await fetch("auth/kumpulkan_tugas.php", {
                            method: "POST",
                            body: formData
                        });

                        const hasilKirim = await kirim.json();

                        alert(hasilKirim.message);

                        if (hasilKirim.success) {
                            await tampilkanTugasSiswa();
                        }

                    } catch (error) {
                        alert("Terjadi kesalahan saat mengumpulkan tugas.");
                        console.error(error);

                    } finally {
                        tombol.disabled = false;
                        tombol.textContent = "Kumpulkan Tugas";
                    }
                });

                kartu.appendChild(form);
            }

            tempatTugas.appendChild(kartu);
        });

    } catch (error) {
        tempatTugas.textContent = "Gagal memuat tugas.";
        console.error(error);
    }
}


// ======================================
// 14. PILIHAN TUGAS PENGUMPULAN
// ======================================

async function tampilkanPilihanTugasPengumpulan() {
    const pilihan = document.getElementById("pilihTugasPengumpulan");

    if (!pilihan) return;

    pilihan.innerHTML = '<option value="">Memuat daftar tugas...</option>';

    try {
        const response = await fetch("auth/daftar_tugas.php");
        const hasil = await response.json();

        if (!hasil.success) {
            pilihan.innerHTML = '<option value="">Gagal memuat tugas</option>';
            return;
        }

        pilihan.innerHTML = '<option value="">Pilih tugas</option>';

        (hasil.data || []).forEach(function(tugas) {
            const opsi = document.createElement("option");

            opsi.value = tugas.id;
            opsi.textContent = tugas.judul + " - " + tugas.nama_kelas;

            pilihan.appendChild(opsi);
        });

    } catch (error) {
        pilihan.innerHTML = '<option value="">Gagal memuat tugas</option>';
        console.error(error);
    }
}


// ======================================
// 15. MENAMPILKAN PENGUMPULAN DAN
// MEMBERIKAN NILAI OLEH GURU
// ======================================

async function tampilkanPengumpulan(tugasId) {
    const tempat = document.getElementById("daftarPengumpulan");

    if (!tempat) return;

    if (!tugasId) {
        tempat.textContent = "Silakan pilih tugas terlebih dahulu.";
        return;
    }

    tempat.textContent = "Memuat pengumpulan siswa...";

    try {
        const response = await fetch(
            "auth/daftar_pengumpulan.php?tugas_id=" +
            encodeURIComponent(tugasId)
        );

        const hasil = await response.json();

        if (!hasil.success) {
            tempat.textContent = hasil.message;
            return;
        }

        const daftar = hasil.data || [];

        tempat.innerHTML = "";

        const judul = document.createElement("h3");
        judul.textContent = "Pengumpulan: " + hasil.judul_tugas;

        tempat.appendChild(judul);

        if (daftar.length === 0) {
            const pesan = document.createElement("p");

            pesan.textContent = "Belum ada siswa yang mengumpulkan tugas.";

            tempat.appendChild(pesan);
            return;
        }

        daftar.forEach(function(data) {
            const kartu = document.createElement("div");

            kartu.className = "class-card";
            kartu.style.marginTop = "15px";

            const nama = document.createElement("h3");
            nama.textContent = "👤 " + data.nama_siswa;

            const username = document.createElement("p");
            username.textContent = "Username: " + data.username;

            const jawaban = document.createElement("p");
            jawaban.textContent =
                "Jawaban: " +
                (data.jawaban || "Tidak ada jawaban tertulis.");

            const tanggal = document.createElement("p");
            tanggal.textContent = "Dikumpulkan: " + data.dikumpulkan_pada;

            kartu.append(nama, username, jawaban, tanggal);

            if (data.file_tugas) {
                const link = document.createElement("a");

                link.href = "uploads/tugas/" +
                    encodeURIComponent(data.file_tugas);

                link.textContent = "📎 Lihat / Unduh File Siswa";
                link.target = "_blank";
                link.rel = "noopener";

                link.style.display = "block";
                link.style.margin = "10px 0";

                kartu.appendChild(link);
            }

            const garis = document.createElement("hr");
            kartu.appendChild(garis);

            const labelNilai = document.createElement("label");
            labelNilai.textContent = "Nilai Siswa (0–100):";
            labelNilai.style.display = "block";

            const inputNilai = document.createElement("input");

            inputNilai.type = "number";
            inputNilai.min = "0";
            inputNilai.max = "100";
            inputNilai.step = "0.01";
            inputNilai.placeholder = "Masukkan nilai";

            inputNilai.value =
                data.nilai !== null && data.nilai !== ""
                    ? data.nilai
                    : "";

            inputNilai.style.width = "100%";
            inputNilai.style.padding = "10px";
            inputNilai.style.margin = "8px 0 15px";

            const labelKomentar = document.createElement("label");
            labelKomentar.textContent = "Komentar Guru:";
            labelKomentar.style.display = "block";

            const inputKomentar = document.createElement("textarea");

            inputKomentar.rows = 4;
            inputKomentar.placeholder = "Tuliskan komentar untuk siswa...";
            inputKomentar.value = data.komentar_guru || "";

            inputKomentar.style.width = "100%";
            inputKomentar.style.padding = "10px";
            inputKomentar.style.margin = "8px 0 15px";

            const tombol = document.createElement("button");

            tombol.type = "button";
            tombol.className = "btn";
            tombol.textContent = "Simpan Nilai";

            tombol.addEventListener("click", async function() {
                const nilai = inputNilai.value.trim();
                const komentar = inputKomentar.value.trim();

                if (nilai === "") {
                    alert("Masukkan nilai siswa terlebih dahulu!");
                    inputNilai.focus();
                    return;
                }

                const angkaNilai = Number(nilai);

                if (
                    !Number.isFinite(angkaNilai) ||
                    angkaNilai < 0 ||
                    angkaNilai > 100
                ) {
                    alert("Nilai harus antara 0 sampai 100!");
                    inputNilai.focus();
                    return;
                }

                const formData = new FormData();

                formData.append("pengumpulan_id", data.id);
                formData.append("nilai", angkaNilai);
                formData.append("komentar_guru", komentar);

                tombol.disabled = true;
                tombol.textContent = "Menyimpan...";

                try {
                    const kirim = await fetch("auth/beri_nilai.php", {
                        method: "POST",
                        body: formData
                    });

                    const hasilSimpan = await kirim.json();

                    alert(hasilSimpan.message);

                    if (hasilSimpan.success) {
                        await tampilkanPengumpulan(tugasId);
                    }

                } catch (error) {
                    alert("Gagal menyimpan nilai.");
                    console.error(error);

                } finally {
                    tombol.disabled = false;
                    tombol.textContent = "Simpan Nilai";
                }
            });

            kartu.append(
                labelNilai,
                inputNilai,
                labelKomentar,
                inputKomentar,
                tombol
            );

            tempat.appendChild(kartu);
        });

    } catch (error) {
        tempat.textContent = "Gagal memuat pengumpulan siswa.";
        console.error(error);
    }
}


// ======================================
// 16. PILIHAN KELAS UNTUK REKAP NILAI
// ======================================

async function isiPilihanKelasRekap() {
    const pilihan = document.getElementById("pilihKelasRekap");

    if (!pilihan) return;

    pilihan.innerHTML = '<option value="">Memuat kelas...</option>';

    try {
        const response = await fetch("auth/daftar_kelas.php");
        const hasil = await response.json();

        if (!hasil.success) {
            pilihan.innerHTML =
                '<option value="">Gagal memuat kelas</option>';
            return;
        }

        pilihan.innerHTML =
            '<option value="">Pilih kelas terlebih dahulu</option>';

        (hasil.data || []).forEach(function(kelas) {
            const opsi = document.createElement("option");

            opsi.value = kelas.id;
            opsi.textContent = kelas.nama_kelas + " - " + kelas.mapel;

            pilihan.appendChild(opsi);
        });

    } catch (error) {
        pilihan.innerHTML =
            '<option value="">Gagal memuat kelas</option>';

        console.error(error);
    }
}


// ======================================
// 17. MENAMPILKAN REKAP NILAI SISWA
// ======================================

async function tampilkanRekapNilai() {
    const pilihan = document.getElementById("pilihKelasRekap");
    const tempat = document.getElementById("hasilRekapNilai");

    if (!pilihan || !tempat) return;

    const kelasId = pilihan.value;

    if (!kelasId) {
        alert("Silakan pilih kelas terlebih dahulu!");
        return;
    }

    tempat.textContent = "Memuat rekap nilai siswa...";

    try {
        const response = await fetch(
            "auth/rekap_nilai.php?kelas_id=" +
            encodeURIComponent(kelasId)
        );

        const hasil = await response.json();

        if (!hasil.success) {
            tempat.textContent =
                hasil.message || "Gagal mengambil rekap nilai.";
            return;
        }

        const daftar = hasil.data || [];

        if (daftar.length === 0) {
            tempat.textContent =
                "Belum ada siswa atau tugas di kelas ini.";
            return;
        }

        tempat.innerHTML = "";

        const judul = document.createElement("h3");
        judul.textContent =
            "Rekap Nilai Kelas: " + hasil.nama_kelas;

        const pembungkus = document.createElement("div");
        pembungkus.style.overflowX = "auto";
        pembungkus.style.marginTop = "15px";

        const tabel = document.createElement("table");

        tabel.style.width = "100%";
        tabel.style.borderCollapse = "collapse";
        tabel.style.background = "#ffffff";

        const thead = document.createElement("thead");
        const barisHeader = document.createElement("tr");

        const kolom = [
            "No",
            "Nama Siswa",
            "Username",
            "Tugas",
            "Status",
            "Nilai",
            "Komentar Guru",
            "Tanggal Pengumpulan"
        ];

        kolom.forEach(function(teks) {
            const th = document.createElement("th");

            th.textContent = teks;
            th.style.padding = "12px";
            th.style.border = "1px solid #ddd";
            th.style.background = "#f1f5f9";
            th.style.textAlign = "left";

            barisHeader.appendChild(th);
        });

        thead.appendChild(barisHeader);
        tabel.appendChild(thead);

        const tbody = document.createElement("tbody");

        daftar.forEach(function(data, index) {
            const baris = document.createElement("tr");

            let status;
            let nilai;

            if (!data.pengumpulan_id) {
                status = "Belum Mengumpulkan";
                nilai = "-";
            } else if (
                data.nilai === null ||
                data.nilai === ""
            ) {
                status = "Sudah Mengumpulkan";
                nilai = "Belum Dinilai";
            } else {
                status = "Sudah Dinilai";
                nilai = data.nilai;
            }

            const isi = [
                index + 1,
                data.nama_siswa,
                data.username,
                data.judul_tugas,
                status,
                nilai,
                data.komentar_guru || "-",
                data.dikumpulkan_pada || "-"
            ];

            isi.forEach(function(teks) {
                const td = document.createElement("td");

                td.textContent = teks;
                td.style.padding = "12px";
                td.style.border = "1px solid #ddd";

                baris.appendChild(td);
            });

            tbody.appendChild(baris);
        });

        tabel.appendChild(tbody);
        pembungkus.appendChild(tabel);

        tempat.append(judul, pembungkus);

    } catch (error) {
        tempat.textContent =
            "Terjadi kesalahan saat memuat rekap nilai.";

        console.error(error);
    }
}


// ======================================
// 18. RINGKASAN DASHBOARD GURU
// ======================================

async function tampilkanRingkasanDashboard() {
    const elemenKelas = document.getElementById("totalKelas");
    const elemenMateri = document.getElementById("totalMateri");
    const elemenTugas = document.getElementById("totalTugas");
    const elemenPengumpulan = document.getElementById("totalPengumpulan");

    if (
        !elemenKelas ||
        !elemenMateri ||
        !elemenTugas ||
        !elemenPengumpulan
    ) {
        return;
    }

    try {
        const [resKelas, resMateri, resTugas] = await Promise.all([
            fetch("auth/daftar_kelas.php"),
            fetch("auth/daftar_materi.php"),
            fetch("auth/daftar_tugas.php")
        ]);

        if (!resKelas.ok || !resMateri.ok || !resTugas.ok) {
            throw new Error("Gagal menghubungi server.");
        }

        const [hasilKelas, hasilMateri, hasilTugas] = await Promise.all([
            resKelas.json(),
            resMateri.json(),
            resTugas.json()
        ]);

        if (
            !hasilKelas.success ||
            !hasilMateri.success ||
            !hasilTugas.success
        ) {
            throw new Error("Gagal mengambil data ringkasan.");
        }

        const daftarKelas = hasilKelas.data || [];
        const daftarMateri = hasilMateri.data || [];
        const daftarTugas = hasilTugas.data || [];

        elemenKelas.textContent = daftarKelas.length;
        elemenMateri.textContent = daftarMateri.length;
        elemenTugas.textContent = daftarTugas.length;

        const hasilPengumpulan = await Promise.all(
            daftarTugas.map(async function(tugas) {
                const response = await fetch(
                    "auth/daftar_pengumpulan.php?tugas_id=" +
                    encodeURIComponent(tugas.id)
                );

                if (!response.ok) {
                    throw new Error("Gagal mengambil pengumpulan.");
                }

                const hasil = await response.json();

                if (!hasil.success) {
                    throw new Error("Data pengumpulan tidak tersedia.");
                }

                return (hasil.data || []).length;
            })
        );

        const totalPengumpulan = hasilPengumpulan.reduce(
            function(total, jumlah) {
                return total + jumlah;
            },
            0
        );

        elemenPengumpulan.textContent = totalPengumpulan;

    } catch (error) {
        console.error("Ringkasan Dashboard:", error);
    }
}


// ======================================
// 19. MENJALANKAN FUNGSI SAAT HALAMAN DIBUKA
// ======================================

document.addEventListener("DOMContentLoaded", function() {

    // Fungsi Guru
    tampilkanKelas();
    tampilkanPilihanKelas();
    tampilkanMateriGuru();
    tampilkanPilihanKelasTugas();
    tampilkanTugasGuru();

    // Ringkasan Dashboard
    tampilkanRingkasanDashboard();

    // Pilihan kelas untuk rekap nilai
    isiPilihanKelasRekap();

    // Fungsi Siswa
    tampilkanKelasSiswa();
    tampilkanMateriSiswa();
    tampilkanTugasSiswa();

    // Pilihan tugas untuk guru
    tampilkanPilihanTugasPengumpulan();

    const pilihanPengumpulan =
        document.getElementById("pilihTugasPengumpulan");

    if (pilihanPengumpulan) {
        pilihanPengumpulan.addEventListener("change", function() {
            tampilkanPengumpulan(this.value);
        });
    }

    // Form upload materi
    const formMateri = document.getElementById("formMateri");

    if (formMateri) {
        formMateri.addEventListener("submit", uploadMateri);
    }

    // Form buat tugas
    const formTugas = document.getElementById("formTugas");

    if (formTugas) {
        formTugas.addEventListener("submit", buatTugas);
    }

});
