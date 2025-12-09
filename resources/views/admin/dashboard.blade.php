<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Presma Admin</title>
	<style>
		/* --- Pengaturan Global & Latar Belakang --- */
body {
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
	margin: 0;
	padding: 0;
    
	/* Sesuai permintaan Anda */
	background: linear-gradient(180deg, #89d8ff, #f2f8ff);
    
	background-repeat: no-repeat;
	background-attachment: fixed; /* Membuat gradient tetap saat di-scroll */
	min-height: 100vh;
    
	/* Memberi ruang di bawah untuk bottom-nav */
	padding-bottom: 80px; 
}

/* --- Header Aplikasi --- */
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

/* --- Konten Utama --- */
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

/* --- Tata Letak Kartu (Grid) --- */
.card-grid {
	display: grid;
	grid-template-columns: 1fr; /* 1 kolom untuk mobile */
	gap: 16px;
    
	/* Untuk tampilan 2 kolom di layar lebih besar */
	/* @media (min-width: 600px) {
		grid-template-columns: 1fr 1fr;
	} */
}

/* --- Gaya Kartu --- */
.card {
	background: #ffffff;
	border-radius: 12px;
	padding: 16px;
	box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
	margin-bottom: 16px;
}

/* Kartu Statistik */
.stat-card h3 {
	margin: 0;
	font-size: 1rem;
	font-weight: 600;
	color: #555;
}

.stat-card p {
	margin: 4px 0;
	font-size: 0.9rem;
	color: #777;
}

.stat-number {
	font-size: 2.75rem;
	font-weight: 700;
	color: #1a2533;
	margin: 8px 0;
}

.stat-meta {
	font-size: 0.85rem;
	color: #888;
	margin: 0 !important;
}

/* Kartu Ringkasan */
.summary-card {
	margin-top: 8px; /* Sedikit jarak dari grid di atas */
}

.summary-card h3 {
	margin: 0;
	font-size: 1.1rem;
	font-weight: 600;
	color: #333;
}

.summary-card p {
	font-size: 0.9rem;
	color: #777;
	margin: 4px 0 16px 0;
}

.summary-card ul {
	list-style: none;
	padding: 0;
	margin: 0;
}

.summary-card li {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 14px 0;
	border-bottom: 1px solid #f0f0f0;
	font-size: 0.95rem;
}

.summary-card li:last-child {
	border-bottom: none;
}

.summary-card li span:first-child {
	color: #444;
}

.summary-card li span:last-child {
	font-weight: 600;
	color: #1a2533;
	background-color: #f4f4f4;
	padding: 2px 8px;
	border-radius: 6px;
	font-size: 0.9rem;
}


/* --- Navigasi Bawah --- */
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
	color: #888; /* Warna ikon tidak aktif */
	font-size: 0.75rem;
	font-weight: 500;
	flex: 1; /* Agar setiap item sama lebar */
	padding: 4px 0;
}

.nav-item .icon {
	font-size: 1.4rem;
	margin-bottom: 4px;
}

/* Status Aktif */
.nav-item.active {
	color: #007bff; /* Warna biru untuk item aktif */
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
		<h2>Dashboard</h2>
		<p class="welcome-message">Selamat datang di Presma Admin</p>

		<div class="card-grid">
			<div class="card stat-card">
				<h3>Total Mahasiswa</h3>
				<p>Mahasiswa terdaftar</p>
				<div class="stat-number">{{ number_format($totalMahasiswa ?? 0) }}</div>
				<p class="stat-meta">Aktif di sistem</p>
			</div>

			<div class="card stat-card">
				<h3>Total Prestasi</h3>
				<p>Prestasi tercatat</p>
				<div class="stat-number">{{ number_format($totalPrestasi ?? 0) }}</div>
				<p class="stat-meta">Tersimpan di database</p>
			</div>

			<div class="card stat-card">
				<h3>Mahasiswa Berprestasi</h3>
				<p>Penerima penghargaan</p>
				<div class="stat-number">{{ number_format($mahasiswaBerprestasi ?? 0) }}</div>
				<p class="stat-meta">{{ $presentaseBerprestasi ?? 0 }}% dari total mahasiswa</p>
			</div>
		</div>

		<div class="card summary-card">
			<h3>Ringkasan Sistem</h3>
			<p>Informasi umum tentang sistem Presma</p>
			<ul>
				<li>
					<span>Prestasi Internasional</span>
					<span>{{ $countsByTingkat['Internasional'] ?? 0 }}</span>
				</li>
				<li>
					<span>Prestasi Nasional</span>
					<span>{{ $countsByTingkat['Nasional'] ?? 0 }}</span>
				</li>
				<li>
					<span>Prestasi Universitas</span>
					<span>{{ $countsByTingkat['Universitas'] ?? 0 }}</span>
				</li>
			</ul>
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

</body>
</html>
<p>admin</p>