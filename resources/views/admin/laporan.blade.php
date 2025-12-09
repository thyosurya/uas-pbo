<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Presma Admin</title>
    <style>
        /* --- Pengaturan Global & Latar Belakang (Sama seperti sebelumnya) --- */
body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(180deg, #89d8ff, #f2f8ff);
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100vh;
    padding-bottom: 80px; 
}

/* --- Header Aplikasi (Sama seperti sebelumnya) --- */
.app-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 20px 16px 20px;
    color: #333;
}
.header-title h1 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #1a2533; }
.header-title p { margin: 0; font-size: 0.9rem; color: #4a5563; }
.menu-icon span { font-size: 1.8rem; font-weight: bold; cursor: pointer; }

/* --- Konten Utama (Sama seperti sebelumnya) --- */
.main-content {
    background: #ffffff;
    border-radius: 24px 24px 0 0;
    padding: 24px 20px;
    box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
}

/* --- Navigasi Bawah (Sama seperti sebelumnya) --- */
.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    display: flex;
    justify-content: space-around;
    align-items: center;
    background: #ffffff;
    padding: 8px 0;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.08);
    border-top: 1px solid #f0f0f0;
}
.nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: #888;
    font-size: 0.75rem;
    font-weight: 500;
    flex: 1;
    padding: 4px 0;
}
.nav-item .icon { font-size: 1.4rem; margin-bottom: 4px; }
.nav-item.active { color: #007bff; }

/* --- Tombol (Sama seperti sebelumnya) --- */
.btn {
    padding: 12px 16px;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
}
.btn-primary { background-color: #007bff; color: white; }
.btn-block {
    display: flex;
    width: 100%;
    justify-content: center;
    align-items: center;
    gap: 8px;
    box-sizing: border-box;
}

/* --- Gaya Form (Sama seperti sebelumnya) --- */
.form-group { margin-bottom: 12px; }
.form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    color: #444;
}
.form-control {
    width: 100%;
    padding: 12px;
    background: #f4f7f9;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 1rem;
    color: #333;
}
select.form-control {
    appearance: none;
    background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23666%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E');
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 8px 8px;
}
select.form-control:invalid {
    color: #777; /* Warna placeholder "Pilih..." */
}

/* ============================================= */
/* ---         GAYA BARU: HALAMAN LAPORAN      --- */
/* ============================================= */
.section-header {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 16px;
}
.section-header .icon {
    font-size: 1.75rem; /* Ukuran ikon filter/dokumen */
    color: #333;
    margin-top: 2px;
}
.section-header .title-group h2 {
    margin: 0;
    font-size: 1.25rem;
    color: #1a2533;
}
.section-header .title-group p {
    margin: 4px 0 0 0;
    font-size: 0.9rem;
    color: #777;
}

/* --- Bagian Filter --- */
.filter-section {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid #f0f0f0;
}
.filter-form {
    margin-top: 20px;
}

/* --- Bagian Preview --- */
.preview-list {
    list-style: none;
    padding: 0;
    margin: 16px 0 0 0;
}
.preview-list li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 4px;
    border-bottom: 1px dashed #e0e0e0;
    font-size: 0.95rem;
}
.preview-list li:last-child {
    border-bottom: none;
}
.preview-list li span:first-child {
    color: #666;
}
.preview-list li span:last-child {
    color: #333;
    font-weight: 500;
}
.preview-list li .total-data {
    font-weight: 700;
    font-size: 1rem;
    color: #1a2533;
}

/* --- Tombol & Teks Bantuan --- */
.btn-download {
    margin-top: 16px;
}
.helper-text {
    font-size: 0.8rem;
    color: #888;
    text-align: center;
    margin-top: 12px;
    line-height: 1.4;
}
    </style>
</head>
<body>

    <header class="app-header">
        <div class="header-title">
            <h1>Presma Admin</h1>
            <p>Panel Administrator</p>
        </div>
        <div class="menu-icon">
            <span>&#9776;</span>
        </div>
    </header>

    <main class="main-content">
        
        <div class="filter-section">
            <div class="section-header">
                <span class="icon">&#128296;</span> <div class="title-group">
                    <h2>Filter Laporan</h2>
                    <p>Pilih kriteria untuk laporan yang akan dicetak</p>
                </div>
            </div>

            <form class="filter-form" method="GET" action="{{ route('admin.laporan') }}">
                <div class="form-group">
                    <label for="periode">Periode Tahun</label>
                    <select id="periode" name="tahun" class="form-control">
                        <option value="" {{ empty($filters['tahun'] ?? null) ? 'selected' : '' }}>Semua Periode</option>
                        @foreach(($tahunOptions ?? []) as $th)
                            <option value="{{ $th }}" {{ ($filters['tahun'] ?? null) == $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="tingkat">Tingkat Prestasi</label>
                    <select id="tingkat" name="tingkat" class="form-control">
                        <option value="" {{ empty($filters['tingkat'] ?? null) ? 'selected' : '' }}>Semua Tingkat</option>
                        @foreach(($tingkatOptions ?? []) as $tg)
                            <option value="{{ $tg }}" {{ ($filters['tingkat'] ?? null) == $tg ? 'selected' : '' }}>{{ $tg }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="prodi">Program Studi</label>
                    <select id="prodi" name="prodi" class="form-control">
                        <option value="" {{ empty($filters['prodi'] ?? null) ? 'selected' : '' }}>Semua Program Studi</option>
                        @foreach(($prodiOptions ?? []) as $pd)
                            <option value="{{ $pd }}" {{ ($filters['prodi'] ?? null) == $pd ? 'selected' : '' }}>{{ $pd }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        <div class="preview-section">
            <div class="section-header">
                <span class="icon">&#128196;</span> <div class="title-group">
                    <h2>Preview Laporan</h2>
                    <p>Ringkasan data yang akan dicetak</p>
                </div>
            </div>

            <ul class="preview-list" id="preview-list">
                <li>
                    <span>Periode:</span>
                    <span id="preview-periode">{{ $filters['tahun'] ?? 'Semua' }}</span>
                </li>
                <li>
                    <span>Tingkat:</span>
                    <span id="preview-tingkat">{{ $filters['tingkat'] ?? 'Semua' }}</span>
                </li>
                <li>
                    <span>Program Studi:</span>
                    <span id="preview-prodi">{{ $filters['prodi'] ?? 'Semua' }}</span>
                </li>
                <li>
                    <span>Total Data:</span>
                    <span class="total-data" id="preview-total">{{ $total ?? 0 }} prestasi</span>
                </li>
            </ul>
        </div>

        <button class="btn btn-primary btn-block btn-download" id="btn-print">
            <span>&#11015;</span> Cetak / Download PDF
        </button>
        <p class="helper-text">
            Klik tombol di atas untuk membuka dialog cetak.
            Pilih "Save as PDF" untuk menyimpan sebagai file PDF.
        </p>

    </main>

    <nav class="bottom-nav">
        <a href="{{ route('admin.dashboard') }}" class="nav-item">
			<div class="icon">🏠</div>
			<span>Dashboard</span>
		</a>
		<a href="{{ route('admin.mahasiswa') }}" class="nav-item">
			<div class="icon">🧑‍🎓</div>
			<span>Mahasiswa</span>
		</a>
		<a href="{{ route('admin.prestasi') }}" class="nav-item">
			<div class="icon">🏆</div>
			<span>Prestasi</span>
		</a>
        <a href="{{ route('admin.laporan') }}" class="nav-item active">
			<div class="icon">📄</div>
			<span>Cetak Laporan</span>
		</a>
	</nav>

    <script>
        // Interaksi sederhana: update preview dan enable cetak
    const periode = document.getElementById('periode');
    const tingkat = document.getElementById('tingkat');
    const prodi = document.getElementById('prodi');
        const previewPeriode = document.getElementById('preview-periode');
        const previewTingkat = document.getElementById('preview-tingkat');
        const previewProdi = document.getElementById('preview-prodi');
        const previewTotal = document.getElementById('preview-total');
        const btnPrint = document.getElementById('btn-print');
    const form = document.querySelector('.filter-form');

        function labelize(select, fallback) {
            const opt = select.options[select.selectedIndex];
            return opt && opt.value ? opt.text : fallback;
        }

        function updatePreview() {
            previewPeriode.textContent = labelize(periode, 'Semua');
            previewTingkat.textContent = labelize(tingkat, 'Semua');
            previewProdi.textContent = labelize(prodi, 'Semua');
            // Total ditentukan server setelah submit GET; biarkan nilai dari server
        }

        [periode, tingkat, prodi].forEach(el => el.addEventListener('change', () => {
            updatePreview();
            form.submit();
        }));
        updatePreview();

        btnPrint.addEventListener('click', () => {
            window.print();
        });
    </script>

</body>
</html>
