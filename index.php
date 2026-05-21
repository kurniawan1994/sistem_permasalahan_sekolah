<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pencatatan Masalah Siswa</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
        }

        /* Utility Classes */
        .hidden { display: none !important; }
        .btn {
            background-color: #3498db;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            margin-right: 5px;
        }
        .btn:hover { background-color: #2980b9; }
        .btn-warning { background-color: #f1c40f; color: #333; }
        .btn-warning:hover { background-color: #d4ac0d; }
        .btn-danger { background-color: #e74c3c; }
        .btn-danger:hover { background-color: #c0392b; }
        .btn-success { background-color: #2ecc71; }
        .btn-success:hover { background-color: #27ae60; }
        .btn-purple { background-color: #9b59b6; }
        .btn-purple:hover { background-color: #8e44ad; }

        /* Badge Status */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            color: white;
            display: inline-block;
        }
        .badge-proses { background-color: #e67e22; }
        .badge-selesai { background-color: #2ecc71; }

        /* Login Layout */
        #login-page {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #3498db, #2c3e50);
        }
        .login-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .login-card h2 { text-align: center; margin-bottom: 20px; color: #2c3e50; }

        /* Dashboard Layout */
        #main-app { display: flex; min-height: 100vh; }
        sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 20px;
        }
        sidebar h3 { margin-bottom: 30px; text-align: center; }
        sidebar ul { list-style: none; }
        sidebar ul li {
            padding: 12px 15px;
            margin-bottom: 10px;
            background-color: #34495e;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s;
        }
        sidebar ul li:hover, sidebar ul li.active { background-color: #3498db; }
        
        main { flex: 1; padding: 30px; }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ddd;
        }

        /* Form & Cards */
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        textarea.form-control { resize: vertical; height: 100px; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }

        /* Grid untuk Beranda */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }
        .stat-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .stat-box h2 { font-size: 36px; color: #2c3e50; }
        .border-blue { border-left: 5px solid #3498db; }
        .border-orange { border-left: 5px solid #e67e22; }
        .border-green { border-left: 5px solid #2ecc71; }

        .print-header { display: none; }

        /* ================= MEDIA PRINT (CSS Khusus Cetak) ================= */
        @media print {
            body { background: white; color: black; }
            sidebar, header, .card:nth-of-type(1), .print-filter-area, .btn, .badge {
                display: none !important; /* Sembunyikan elemen dashboard saat cetak */
            }
            main { padding: 0; width: 100%; }
            .card { box-shadow: none; padding: 0; }
            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 3px double #000;
                padding-bottom: 10px;
            }
            table { width: 100%; border: 1px solid #000; }
            th, td { border: 1px solid #000; padding: 8px; font-size: 14px; }
            th { background-color: #eaeded !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div id="login-page">
        <div class="login-card">
            <h2>Sistem BK SMK Negeri 1 Setia Janji</h2>
            <div id="login-error" style="color: red; margin-bottom: 10px; text-align: center;"></div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="username" class="form-control" placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" class="form-control" placeholder="Masukkan password">
            </div>
            <button class="btn" style="width: 100%;" onclick="handleLogin()">Masuk</button>
        </div>
    </div>

    <div id="main-app" class="hidden">
        <sidebar>
            <h3>BK Dashboard</h3>
            <ul>
                <li id="menu-beranda" class="active" onclick="switchPage('beranda')">Beranda</li>
                <li id="menu-masalah" onclick="switchPage('masalah')">Permasalahan Siswa</li>
                <li style="background-color: #e74c3c; margin-top: 50px;" onclick="handleLogout()">Keluar</li>
            </ul>
        </sidebar>

        <main>
            <header>
                <h1 id="page-title">Beranda</h1>
                <div>Halo, <strong id="user-display">Admin</strong></div>
            </header>

            <div class="print-header">
                <h2>LAPORAN DATA PERMASALAHAN SISWA SMK Negeri 1 Setia Janji</h2>
                <h3 id="print-info-kelas">Kelas: Semua Kelas</h3>
                <p style="font-size: 12px; margin-top: 5px; color: #555;">Dicetak otomatis oleh Sistem Informasi BK Sekolah pada: <span id="print-date"></span></p>
            </div>

            <div id="page-beranda">
                <div class="card">
                    <h2>Selamat Datang di Sistem Informasi BK SMKN1 Setia Janji</h2>
                    <p style="margin-top: 10px; color: #666;">Sistem ini digunakan untuk memantau perkembangan kasus/permasalahan siswa secara berkala.</p>
                </div>
                <div class="stats-grid">
                    <div class="stat-box border-blue">
                        <p>Total Kasus</p>
                        <h2 id="total-kasus">0</h2>
                    </div>
                    <div class="stat-box border-orange">
                        <p>Dalam Proses</p>
                        <h2 id="total-proses">0</h2>
                    </div>
                    <div class="stat-box border-green">
                        <p>Selesai</p>
                        <h2 id="total-selesai">0</h2>
                    </div>
                </div>
            </div>

            <div id="page-masalah" class="hidden">
                
                <div class="card">
                    <h3 id="form-title">Form Input Masalah Siswa & Wali Kelas</h3>
                    <br>
                    <form id="form-masalah" onsubmit="simpanMasalah(event)">
                        <input type="hidden" id="edit-index" value="-1">

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div>
                                <h4>Data Siswa:</h4>
                                <hr style="margin: 10px 0;"><br>
                                <div class="form-group">
                                    <label>Nama Siswa</label>
                                    <input type="text" id="nama-siswa" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Kelas</label>
                                    <input type="text" id="kelas-siswa" class="form-control" placeholder="Contoh: XI-RPL 1" required>
                                </div>
                                <div class="form-group">
                                    <label>Detail Permasalahan</label>
                                    <textarea id="detail-masalah" class="form-control" required></textarea>
                                </div>
                            </div>
                            
                            <div>
                                <h4>Data Wali Kelas & Status:</h4>
                                <hr style="margin: 10px 0;"><br>
                                <div class="form-group">
                                    <label>Nama Wali Kelas</label>
                                    <input type="text" id="nama-walikelas" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>NIP Wali Kelas</label>
                                    <input type="text" id="nip-walikelas" class="form-control" placeholder="Masukkan NIP" required>
                                </div>
                                <div class="form-group">
                                    <label>Status Permasalahan</label>
                                    <select id="status-masalah" class="form-control">
                                        <option value="Proses">Proses (Sedang Ditangani)</option>
                                        <option value="Selesai">Selesai (Kasus Ditutup)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top: 10px;">
                            <button type="submit" id="btn-submit" class="btn">Simpan Data</button>
                            <button type="button" id="btn-batal" class="btn btn-danger hidden" onclick="resetForm()">Batal Edit</button>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;" class="print-filter-area">
                        <h3>Daftar Permasalahan Terkini</h3>
                        
                        <div style="display: flex; align-items: center; gap: 10px; background: #eef2f3; padding: 10px; border-radius: 6px;">
                            <label style="font-weight: bold; font-size: 14px;">Pilih Kelas Cetak:</label>
                            <select id="filter-kelas" class="form-control" style="width: 150px; padding: 5px;" onchange="updateDashboard()">
                                <option value="Semua">-- Semua Kelas --</option>
                            </select>
                            <button class="btn btn-purple" onclick="cetakLaporan()">🖨️ Print Kelas</button>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Siswa / Kelas</th>
                                    <th>Kasus / Masalah</th>
                                    <th>Wali Kelas (NIP)</th>
                                    <th>Status</th>
                                    <th class="btn">Aksi</th> </tr>
                            </thead>
                            <tbody id="tabel-kasus-body">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Data Dummy Awal
        let dataMasalah = [
            { siswa: "Budi Santoso", kelas: "X-TKJ 2", masalah: "Sering terlambat masuk sekolah.", wali: "Ahmad Subarjo, S.Pd", nip: "19850311XXXXXX", status: "Proses" },
            { siswa: "Siti Aminah", kelas: "XII-RPL 1", masalah: "Ketahuan bolos upacara.", wali: "Dewi Lestari, M.Pd", nip: "19910412XXXXXX", status: "Selesai" },
            { siswa: "Rian Hidayat", kelas: "XI-RPL 1", masalah: "Tidak mengumpulkan tugas 3 minggu berturut-turut.", wali: "Dewi Lestari, M.Pd", nip: "19910412XXXXXX", status: "Proses" }
        ];

        function handleLogin() {
            const user = document.getElementById('username').value;
            const pass = document.getElementById('password').value;
            if (user === 'admin' && pass === '123') {
                document.getElementById('login-page').classList.add('hidden');
                document.getElementById('main-app').classList.remove('hidden');
                updateDropdownKelas();
                updateDashboard();
            } else {
                document.getElementById('login-error').innerText = "Username atau password salah!";
            }
        }

        function handleLogout() {
            document.getElementById('login-page').classList.remove('hidden');
            document.getElementById('main-app').classList.add('hidden');
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
        }

        function switchPage(pageId) {
            document.getElementById('page-beranda').classList.add('hidden');
            document.getElementById('page-masalah').classList.add('hidden');
            document.getElementById('menu-beranda').classList.remove('active');
            document.getElementById('menu-masalah').classList.remove('active');

            document.getElementById('page-' + pageId).classList.remove('hidden');
            document.getElementById('menu-' + pageId).classList.add('active');
            document.getElementById('page-title').innerText = pageId === 'beranda' ? 'Beranda' : 'Permasalahan Siswa';
            
            resetForm();
            updateDropdownKelas();
            updateDashboard();
        }

        // Memperbarui list kelas unik secara otomatis di dropdown print
        function updateDropdownKelas() {
            const selectFilter = document.getElementById('filter-kelas');
            const nilaiSekarang = selectFilter.value; // simpan pilihan user saat ini
            
            // Dapatkan list kelas unik dari data
            let daftarKelas = [...new Set(dataMasalah.map(item => item.kelas.toUpperCase()))];
            daftarKelas.sort();

            // Set ulang isi dropdown
            selectFilter.innerHTML = '<option value="Semua">-- Semua Kelas --</option>';
            daftarKelas.forEach(kelas => {
                selectFilter.innerHTML += `<option value="${kelas}">${kelas}</option>`;
            });

            // Kembalikan pilihan ke sebelumnya jika kelasnya masih ada
            selectFilter.value = nilaiSekarang;
        }

        function simpanMasalah(e) {
            e.preventDefault();
            const index = document.getElementById('edit-index').value;
            const siswa = document.getElementById('nama-siswa').value;
            const kelas = document.getElementById('kelas-siswa').value;
            const masalah = document.getElementById('detail-masalah').value;
            const wali = document.getElementById('nama-walikelas').value;
            const nip = document.getElementById('nip-walikelas').value;
            const status = document.getElementById('status-masalah').value;

            if (index === "-1") {
                dataMasalah.push({ siswa, kelas, masalah, wali, nip, status });
                alert('Data berhasil ditambahkan!');
            } else {
                dataMasalah[index] = { siswa, kelas, masalah, wali, nip, status };
                alert('Data berhasil diperbarui!');
            }

            resetForm();
            updateDropdownKelas();
            updateDashboard();
        }

        function persiapkanEdit(index) {
            const item = dataMasalah[index];
            document.getElementById('edit-index').value = index;
            document.getElementById('nama-siswa').value = item.siswa;
            document.getElementById('kelas-siswa').value = item.kelas;
            document.getElementById('detail-masalah').value = item.masalah;
            document.getElementById('nama-walikelas').value = item.wali;
            document.getElementById('nip-walikelas').value = item.nip;
            document.getElementById('status-masalah').value = item.status;

            document.getElementById('form-title').innerText = "Form Edit Data Permasalahan";
            document.getElementById('btn-submit').innerText = "Perbarui Data";
            document.getElementById('btn-submit').classList.add('btn-success');
            document.getElementById('btn-batal').classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetForm() {
            document.getElementById('form-masalah').reset();
            document.getElementById('edit-index').value = "-1";
            document.getElementById('form-title').innerText = "Form Input Masalah Siswa & Wali Kelas";
            document.getElementById('btn-submit').innerText = "Simpan Data";
            document.getElementById('btn-submit').classList.remove('btn-success');
            document.getElementById('btn-batal').classList.add('hidden');
        }

        function hapusData(index) {
            if(confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                dataMasalah.splice(index, 1);
                resetForm();
                updateDropdownKelas();
                updateDashboard();
            }
        }

        // Fungsi memicu Jendela Print/Cetak browser
        function cetakLaporan() {
            const kelasPilihan = document.getElementById('filter-kelas').value;
            
            // Set judul kelas di kop surat cetak
            document.getElementById('print-info-kelas').innerText = kelasPilihan === "Semua" ? "Kelas: Semua Kelas" : "Kelas: " + kelasPilihan;
            
            // Set tanggal cetak hari ini
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('print-date').innerText = new Date().toLocaleDateString('id-ID', options);
            
            // Jalankan fungsi cetak bawaan browser
            window.print();
        }

        function updateDashboard() {
            // Hitung statistik total (Berdasarkan semua data asli)
            document.getElementById('total-kasus').innerText = dataMasalah.length;
            document.getElementById('total-proses').innerText = dataMasalah.filter(item => item.status === 'Proses').length;
            document.getElementById('total-selesai').innerText = dataMasalah.filter(item => item.status === 'Selesai').length;

            // Filter data yang akan ditampilkan di tabel berdasarkan pilihan dropdown kelas
            const filterKelas = document.getElementById('filter-kelas').value;
            let dataTerfilter = dataMasalah;
            
            if (filterKelas !== "Semua") {
                dataTerfilter = dataMasalah.filter(item => item.kelas.toUpperCase() === filterKelas.toUpperCase());
            }

            // Render ke tabel
            const tbody = document.getElementById('tabel-kasus-body');
            tbody.innerHTML = '';

            if (dataTerfilter.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;">Tidak ada data kasus untuk kelas ini.</td></tr>`;
                return;
            }

            dataTerfilter.forEach((item, index) => {
                // Temukan index asli dataMasalah agar tombol edit/hapus tidak salah sasaran setelah difilter
                const indexAsli = dataMasalah.findIndex(d => d === item);
                const badgeClass = item.status === 'Selesai' ? 'badge-selesai' : 'badge-proses';

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td><strong>${item.siswa}</strong><br><small style="color:#666">${item.kelas}</small></td>
                    <td>${item.masalah}</td>
                    <td>${item.wali} <br><small style="color:#777">NIP. ${item.nip}</small></td>
                    <td><span class="badge ${badgeClass}">${item.status}</span></td>
                    <td class="btn">
                        <button class="btn btn-warning" onclick="persiapkanEdit(${indexAsli})">Edit</button>
                        <button class="btn btn-danger" onclick="hapusData(${indexAsli})">Hapus</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Inisialisasi awal saat halaman dibuka
        updateDropdownKelas();
    </script>
</body>
</html>