
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f5f7;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #d9b8c8;
        }

        .navbar-brand {
            color: #493b45;
            font-weight: bold;
        }

        .main-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .stat-card {
            background: #e2eee3;
            border: none;
            border-radius: 15px;
        }

        .btn-pink {
            background: #c58fa9;
            color: white;
        }

        .btn-pink:hover {
            background: #ae7892;
            color: white;
        }

        .table thead {
            background: #e2eee3;
        }

        .form-control {
            border-radius: 9px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">Mahasiswa Management</a>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard Mahasiswa</h3>
        <p class="text-muted">Kelola data mahasiswa dengan mudah.</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card p-4">
                <p class="text-muted mb-1">Total Mahasiswa</p>
                <h2 class="fw-bold" id="totalMahasiswa">0</h2>
            </div>
        </div>
    </div>

    <div class="card main-card p-4">

        <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">
            <div>
                <h5 class="fw-bold">Data Mahasiswa</h5>
                <p class="text-muted mb-0">Daftar seluruh mahasiswa</p>
            </div>

            <button class="btn btn-pink" onclick="tampilForm()">
                + Tambah Mahasiswa
            </button>
        </div>

        <input type="text" id="search" class="form-control mb-3"
               placeholder="Cari nama, NIM, atau program studi...">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelMahasiswa">
                    <tr>
                        <td colspan="6" class="text-center">
                            Memuat data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalMahasiswa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="formMahasiswa">
                    <input type="hidden" id="mahasiswaId">

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" id="nim" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" id="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Program Studi</label>
                        <input type="text" id="prodi" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-pink w-100">
                        Simpan Data
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<div class="position-fixed top-0 end-0 p-3" style="z-index: 1100">
    <div id="toastPesan" class="toast">
        <div class="toast-body" id="isiPesan"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const API = '/api/mahasiswa';

    let daftarMahasiswa = [];

    const modal = new bootstrap.Modal(
        document.getElementById('modalMahasiswa')
    );

    // Mengambil data mahasiswa
    async function ambilData() {
        try {
            const response = await fetch(API);
            const hasil = await response.json();

            if (!response.ok) {
                throw new Error('Gagal mengambil data');
            }

            daftarMahasiswa = hasil.data || [];
            tampilData(daftarMahasiswa);

            document.getElementById('totalMahasiswa').textContent =
                daftarMahasiswa.length;

        } catch (error) {
            pesan('Gagal mengambil data mahasiswa');
        }
    }

    // Menampilkan data ke tabel
    function tampilData(data) {
        const tabel = document.getElementById('tabelMahasiswa');

        if (data.length === 0) {
            tabel.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada data mahasiswa
                    </td>
                </tr>`;
            return;
        }

        tabel.innerHTML = data.map((m, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${aman(m.nim)}</td>
                <td>${aman(m.nama)}</td>
                <td>${aman(m.prodi)}</td>
                <td>${aman(m.email)}</td>
                <td>
                    <button class="btn btn-sm btn-success"
                        onclick="editData(${m.id})">Edit</button>

                    <button class="btn btn-sm btn-danger"
                        onclick="hapusData(${m.id})">Hapus</button>
                </td>
            </tr>
        `).join('');
    }

    // Mencegah teks dari API dibaca sebagai HTML
    function aman(teks) {
        const div = document.createElement('div');
        div.textContent = teks ?? '';
        return div.innerHTML;
    }

    // Membuka form tambah
    function tampilForm() {
        document.getElementById('formMahasiswa').reset();
        document.getElementById('mahasiswaId').value = '';
        document.getElementById('judulModal').textContent =
            'Tambah Mahasiswa';

        modal.show();
    }

    // Menyimpan dan mengubah data
    document.getElementById('formMahasiswa')
        .addEventListener('submit', async function(e) {
            e.preventDefault();

            const id = document.getElementById('mahasiswaId').value;

            const data = {
                nim: document.getElementById('nim').value,
                nama: document.getElementById('nama').value,
                prodi: document.getElementById('prodi').value,
                email: document.getElementById('email').value
            };

            const url = id ? `${API}/${id}` : API;
            const method = id ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const hasil = await response.json();

                if (!response.ok) {
                    throw new Error(
                        hasil.message || 'Gagal menyimpan data'
                    );
                }

                modal.hide();
                pesan(hasil.message || 'Data berhasil disimpan');
                ambilData();

            } catch (error) {
                pesan(error.message);
            }
        });

    // Mengisi form edit
    function editData(id) {
        const m = daftarMahasiswa.find(item => item.id === id);

        if (!m) return;

        document.getElementById('mahasiswaId').value = m.id;
        document.getElementById('nim').value = m.nim;
        document.getElementById('nama').value = m.nama;
        document.getElementById('prodi').value = m.prodi;
        document.getElementById('email').value = m.email;

        document.getElementById('judulModal').textContent =
            'Edit Mahasiswa';

        modal.show();
    }

    // Menghapus data
    async function hapusData(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            return;
        }

        try {
            const response = await fetch(`${API}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(hasil.message || 'Gagal menghapus data');
            }

            pesan(hasil.message);
            ambilData();

        } catch (error) {
            pesan(error.message);
        }
    }

    // Pencarian data
    document.getElementById('search')
        .addEventListener('input', function() {
            const kata = this.value.toLowerCase();

            const hasil = daftarMahasiswa.filter(m =>
                [m.nim, m.nama, m.prodi, m.email]
                    .some(nilai => String(nilai ?? '')
                        .toLowerCase().includes(kata))
            );

            tampilData(hasil);
        });

    // Notifikasi
    function pesan(teks) {
        document.getElementById('isiPesan').textContent = teks;

        const toastElement = document.getElementById('toastPesan');
        const toast = bootstrap.Toast.getOrCreateInstance(toastElement);

        toast.show();
    }

    // Jalankan saat halaman dibuka
    ambilData();
</script>

</body>
</html>
