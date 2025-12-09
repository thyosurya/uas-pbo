<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kelola Mahasiswa - Presma Admin</title>
	<style>
		/* --- Pengaturan Global & Latar Belakang (Sama seperti style.css) --- */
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

/* --- Header Aplikasi (Sama seperti style.css) --- */
.app-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 24px 20px 16px 20px;
	color: #333;
}
.header-title h1 {
	margin: 0;
	font-size: 1.5rem;
	font-weight: 700;
	color: #1a2533;
}
.header-title p {
	margin: 0;
	font-size: 0.9rem;
	color: #4a5563;
}
.menu-icon span {
	font-size: 1.8rem;
	font-weight: bold;
	cursor: pointer;
}

/* --- Konten Utama (Sama seperti style.css) --- */
.main-content {
	background: #ffffff;
	border-radius: 24px 24px 0 0;
	padding: 20px;
	box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
}
.main-content h2 {
	margin-top: 0;
	font-size: 1.75rem;
	color: #1a2533;
	margin-bottom: 4px;
}
.welcome-message {
	font-size: 1rem;
	color: #777;
	margin-top: 0;
	margin-bottom: 24px;
}

/* --- Navigasi Bawah (Sama seperti style.css) --- */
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
.nav-item .icon {
	font-size: 1.4rem;
	margin-bottom: 4px;
}
.nav-item.active {
	color: #007bff;
}

/* ============================================= */
/* ---         GAYA BARU UNTUK HALAMAN INI     --- */
/* ============================================= */

/* --- Tombol --- */
.btn {
	padding: 12px 16px;
	font-size: 1rem;
	font-weight: 600;
	border: none;
	border-radius: 8px;
	cursor: pointer;
	text-decoration: none;
}
.btn-primary {
	background-color: #007bff;
	color: white;
}
.btn-secondary {
	background-color: #ffffff;
	color: #333;
	border: 1px solid #ccc;
}
.btn-block {
	display: flex;
	width: 100%;
	justify-content: center;
	align-items: center;
	gap: 8px;
	box-sizing: border-box; /* Mencegah padding merusak width 100% */
}

/* --- Form Pencarian --- */
.search-bar {
	position: relative;
	margin-bottom: 16px;
}
.search-bar .icon {
	position: absolute;
	left: 14px;
	top: 50%;
	transform: translateY(-50%);
	color: #999;
	font-size: 0.9rem;
}
.search-bar input {
	width: 100%;
	padding: 12px 12px 12px 40px; /* Ruang untuk ikon */
	border: 1px solid #e0e0e0;
	border-radius: 8px;
	background: #fdfdfd;
	box-sizing: border-box; 
	font-size: 0.95rem;
}
.search-bar input:focus {
	outline: 1px solid #007bff;
}


/* --- Daftar Kartu Mahasiswa --- */
.student-list {
	margin-top: 24px;
	display: grid;
	gap: 16px;
}
.student-card {
	background: #ffffff;
	border-radius: 12px;
	padding: 16px;
	box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
}
.card-header {
	display: flex;
	justify-content: space-between;
	align-items: flex-start;
	border-bottom: 1px solid #f0f0f0;
	padding-bottom: 8px;
	margin-bottom: 8px;
}
.card-header h3 {
	margin: 0;
	font-size: 1.15rem;
	color: #222;
}
.student-actions {
	display: flex;
	gap: 8px;
}
.btn-icon {
	background: #f0f0f0;
	border: none;
	border-radius: 6px;
	padding: 6px 8px;
	cursor: pointer;
	font-size: 0.9rem;
}
.btn-icon.btn-delete {
	color: #e63946;
	background: #fde8e9;
}
.nim {
	color: #777;
	font-size: 0.9rem;
	margin: 4px 0 12px 0;
	font-weight: 500;
}
.student-details {
	font-size: 0.9rem;
}
.detail-row {
	display: flex;
	justify-content: space-between;
	margin-bottom: 8px;
}
.detail-row:last-child {
	margin-bottom: 0;
}
.detail-row .label {
	color: #666;
}
.detail-row .value {
	color: #333;
	font-weight: 500;
	text-align: right;
	max-width: 60%; /* Mencegah teks panjang bertabrakan */
}


/* --- Gaya Modal (Popup) --- */
.modal-overlay {
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	background: rgba(0, 0, 0, 0.5); /* Latar belakang gelap transparan */
	display: flex;
	align-items: center; /* Vertikal tengah */
	justify-content: center; /* Horizontal tengah */
	padding: 16px;
	box-sizing: border-box;
    
	/* MODAL DISIMPAN SECARA DEFAULT */
	/* Ganti ke 'display: flex;' untuk menampilkan modal */
	display: none; 
}
/* Tampilkan modal saat diberi class is-visible */
.modal-overlay.is-visible {
	display: flex;
}
/* --- PENTING ---
   Untuk menampilkan modal, ganti 'display: none' di atas
   menjadi 'display: flex;' pada modal yang diinginkan.
   Contoh:
   #modal-tambah {
	   display: flex;
   }
*/
.modal-content {
	background: white;
	border-radius: 12px;
	padding: 20px;
	width: 100%;
	max-width: 400px;
	box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}
.modal-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	border-bottom: 1px solid #f0f0f0;
	padding-bottom: 12px;
	margin-bottom: 16px;
}
.modal-header h2 {
	margin: 0;
	font-size: 1.25rem;
}
.close-icon {
	font-size: 1.5rem;
	color: #888;
	cursor: pointer;
	font-weight: bold;
}
.modal-body {
	/* (kosong untuk saat ini) */
}

/* --- Gaya Form di dalam Modal --- */
.form-group {
	margin-bottom: 12px;
}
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
}
.form-control:focus {
	outline: 1px solid #007bff;
	background: #fff;
}
.modal-footer {
	display: flex;
	gap: 10px;
	margin-top: 20px;
}
.modal-footer .btn {
	flex: 1; /* Membuat kedua tombol sama lebar */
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
		<h2>Kelola Mahasiswa</h2>
		<p class="welcome-message">Tambah, edit, atau hapus data mahasiswa</p>

		<div class="search-bar">
			<span class="icon">🔍</span>
			<input type="text" placeholder="Cari mahasiswa...">
		</div>

		<button class="btn btn-primary btn-block" type="button" id="btn-open-add">
			<span>+</span> Tambah Mahasiswa
		</button>

		@if(session('status'))
			<p style="background:#e6ffed;color:#03543f;border:1px solid #84e1bc;padding:10px;border-radius:8px;margin-top:12px;">{{ session('status') }}</p>
		@endif

		<div class="student-list">
			@forelse(($mahasiswas ?? []) as $m)
				<div class="student-card" data-nim="{{ $m->nim }}" data-nama="{{ $m->nama }}" data-prodi="{{ $m->prodi }}" data-angkatan="{{ $m->angkatan }}" data-email="{{ $m->email }}">
					<div class="card-header">
						<h3>{{ $m->nama }}</h3>
						<div class="student-actions">
							<button class="btn-icon btn-edit" type="button" data-update-url="{{ route('admin.mahasiswa.update', $m->nim) }}">✏️</button>
							<button class="btn-icon btn-delete" type="button" data-delete-url="{{ route('admin.mahasiswa.destroy', $m->nim) }}">🗑️</button>
						</div>
					</div>
					<p class="nim">{{ $m->nim }}</p>
					<div class="student-details">
						<div class="detail-row">
							<span class="label">Prodi:</span>
							<span class="value">{{ $m->prodi }}</span>
						</div>
						<div class="detail-row">
							<span class="label">Angkatan:</span>
							<span class="value">{{ $m->angkatan }}</span>
						</div>
						<div class="detail-row">
							<span class="label">Email:</span>
							<span class="value">{{ $m->email }}</span>
						</div>
					</div>
				</div>
			@empty
				<p>Tidak ada data mahasiswa.</p>
			@endforelse
		</div>
	</main>

	<nav class="bottom-nav">
		<a href="{{ route('admin.dashboard') }}" class="nav-item active">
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
		<a href="{{ route('admin.laporan') }}" class="nav-item">
			<div class="icon">📄</div>
			<span>Cetak Laporan</span>
		</a>
	</nav>


	<div class="modal-overlay" id="modal-tambah" aria-hidden="true">
		<div class="modal-content">
			<div class="modal-header">
				<h2>Tambah Mahasiswa</h2>
				<button class="close-icon" type="button" aria-label="Tutup">&times;</button>
			</div>
			<div class="modal-body">
				<form id="form-tambah" action="{{ route('admin.mahasiswa.store') }}" method="post">
					@csrf
					<div class="form-group">
						<label for="nim-tambah">NIM</label>
						<input type="text" id="nim-tambah" name="nim" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="nama-tambah">Nama Lengkap</label>
						<input type="text" id="nama-tambah" name="nama" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="password-tambah">Password</label>
						<input type="password" id="password-tambah" name="password" class="form-control" minlength="6" required>
					</div>
					<div class="form-group">
						<label for="prodi-tambah">Program Studi</label>
						<input type="text" id="prodi-tambah" name="prodi" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="angkatan-tambah">Angkatan</label>
						<input type="number" id="angkatan-tambah" name="angkatan" class="form-control" min="2000" max="2100" required>
					</div>
					<div class="form-group">
						<label for="email-tambah">Email</label>
						<input type="email" id="email-tambah" name="email" class="form-control" required>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button class="btn btn-secondary" type="button" data-close="#modal-tambah">Batal</button>
				<button class="btn btn-primary" type="submit" form="form-tambah">Tambah</button>
			</div>
		</div>
	</div>

	<form id="form-delete-mahasiswa" action="#" method="post" style="display:none;">
		@csrf
		<input type="hidden" name="_method" value="DELETE" />
	</form>

	<div class="modal-overlay" id="modal-edit" aria-hidden="true">
		<div class="modal-content">
			<div class="modal-header">
				<h2>Edit Mahasiswa</h2>
				<button class="close-icon" type="button" aria-label="Tutup">&times;</button>
			</div>
			<div class="modal-body">
				<form id="form-edit" action="#" method="post">
					@csrf
					<input type="hidden" name="_method" value="PUT">
					<div class="form-group">
						<label for="nim-edit">NIM</label>
						<input type="text" id="nim-edit" name="nim" class="form-control" value="" readonly>
					</div>
					<div class="form-group">
						<label for="nama-edit">Nama Lengkap</label>
						<input type="text" id="nama-edit" name="nama" class="form-control" value="" required>
					</div>
					<div class="form-group">
						<label for="prodi-edit">Program Studi</label>
						<input type="text" id="prodi-edit" name="prodi" class="form-control" value="" required>
					</div>
					<div class="form-group">
						<label for="angkatan-edit">Angkatan</label>
						<input type="number" id="angkatan-edit" name="angkatan" class="form-control" value="" min="2000" max="2100" required>
					</div>
					<div class="form-group">
						<label for="email-edit">Email</label>
						<input type="email" id="email-edit" name="email" class="form-control" value="" required>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button class="btn btn-secondary" type="button" data-close="#modal-edit">Batal</button>
				<button class="btn btn-primary" type="submit" form="form-edit">Simpan</button>
			</div>
		</div>
	</div>

	<script>
	// Util: buka/tutup modal
	function openModal(selector) {
		const el = document.querySelector(selector);
		if (!el) return;
		el.classList.add('is-visible');
		el.setAttribute('aria-hidden', 'false');
	}
	function closeModal(selector) {
		const el = document.querySelector(selector);
		if (!el) return;
		el.classList.remove('is-visible');
		el.setAttribute('aria-hidden', 'true');
	}

	// Tombol buka modal tambah
	document.getElementById('btn-open-add')?.addEventListener('click', () => {
		openModal('#modal-tambah');
	});

	// Tombol edit per kartu: prefill dan buka modal edit
	document.querySelectorAll('.btn-edit').forEach(btn => {
		btn.addEventListener('click', (e) => {
			const card = e.currentTarget.closest('.student-card');
			if (!card) return;
			const nim = card.dataset.nim || card.querySelector('.nim')?.textContent?.trim();
			const nama = card.dataset.nama || card.querySelector('.card-header h3')?.textContent?.trim();
			const prodi = card.dataset.prodi || card.querySelector('.detail-row .value')?.textContent?.trim();
			const angkatanEl = Array.from(card.querySelectorAll('.detail-row .value'))[1];
			const emailEl = Array.from(card.querySelectorAll('.detail-row .value'))[2];

			document.getElementById('nim-edit').value = nim || '';
			document.getElementById('nama-edit').value = nama || '';
			document.getElementById('prodi-edit').value = (card.dataset.prodi || (prodi || ''));
			document.getElementById('angkatan-edit').value = (card.dataset.angkatan || (angkatanEl?.textContent?.trim() || ''));
			document.getElementById('email-edit').value = (card.dataset.email || (emailEl?.textContent?.trim() || ''));

			openModal('#modal-edit');
		});
	});

	// Tombol delete: kirim ke route destroy dengan form tersembunyi
	document.querySelectorAll('.btn-delete').forEach(btn => {
		btn.addEventListener('click', (e) => {
			const url = e.currentTarget.getAttribute('data-delete-url');
			const card = e.currentTarget.closest('.student-card');
			const nama = card?.dataset.nama || card?.querySelector('.card-header h3')?.textContent?.trim();
			if (url && confirm(`Hapus data mahasiswa ${nama || ''}?`)) {
				const f = document.getElementById('form-delete-mahasiswa');
				f.action = url;
				f.submit();
			}
		});
	});

	// Close handlers (icon X dan tombol Batal)
	document.querySelectorAll('.close-icon').forEach(btn => {
		btn.addEventListener('click', (e) => {
			const overlay = e.currentTarget.closest('.modal-overlay');
			if (overlay?.id) closeModal(`#${overlay.id}`);
		});
	});
	document.querySelectorAll('[data-close]').forEach(btn => {
		btn.addEventListener('click', (e) => {
			const target = e.currentTarget.getAttribute('data-close');
			if (target) closeModal(target);
		});
	});

	// Klik di luar konten menutup modal
	document.querySelectorAll('.modal-overlay').forEach(overlay => {
		overlay.addEventListener('click', (e) => {
			if (e.target === overlay) {
				closeModal(`#${overlay.id}`);
			}
		});
	});

	// Escape untuk menutup modal apapun yang terlihat
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			document.querySelectorAll('.modal-overlay.is-visible').forEach(ov => {
				closeModal(`#${ov.id}`);
			});
		}
	});

	// Submit: biarkan default submit ke server; demo fallback jika action '#'
	const formTambah = document.getElementById('form-tambah');
	formTambah?.addEventListener('submit', (e) => {
		if (!formTambah.action || formTambah.action.endsWith('#')) {
			e.preventDefault();
			alert('Data mahasiswa ditambahkan (demo).');
			closeModal('#modal-tambah');
		}
	});
	const formEdit = document.getElementById('form-edit');
	formEdit?.addEventListener('submit', (e) => {
		if (!formEdit.action || formEdit.action.endsWith('#')) {
			e.preventDefault();
			alert('Data mahasiswa disimpan (demo).');
			closeModal('#modal-edit');
		}
	});

	// Set action form edit saat membuka modal
	document.querySelectorAll('.btn-edit').forEach(btn => {
		btn.addEventListener('click', (e) => {
			const url = e.currentTarget.getAttribute('data-update-url');
			const f = document.getElementById('form-edit');
			if (url) f.action = url;
		});
	});
	</script>

</body>
</html>
