<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard Mahasiswa - Presma</title>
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
	padding-bottom: 80px; /* Ruang untuk nav bawah */
}

/* --- Header Aplikasi (Sedikit modifikasi) --- */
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
	color: #007bff; /* Warna biru "Presma" */
}
.header-title p {
	margin: 0;
	font-size: 0.9rem;
	color: #4a5563; /* "Mahasiswa" */
}
.menu-icon span {
	font-size: 1.8rem;
	font-weight: bold;
	cursor: pointer;
}

/* --- Konten Utama (Area Putih) --- */
.main-content {
	background: #ffffff;
	border-radius: 24px 24px 0 0;
	padding: 20px;
	box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
}

/* --- Navigasi Bawah (3 Item) --- */
.bottom-nav {
	position: fixed;
	bottom: 0;
	left: 0;
	right: 0;
	display: flex;
	justify-content: space-around; /* space-around atau space-evenly cocok untuk 3 item */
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
	flex: 1; /* Membuat setiap item mengambil ruang yang sama */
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
/* ---         GAYA BARU: HALAMAN INI          --- */
/* ============================================= */

/* --- Kartu Umum --- */
.card {
	background: #ffffff;
	border-radius: 12px;
	padding: 16px;
	box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
	margin-bottom: 16px;
}

/* --- Kartu Selamat Datang (Biru) --- */
.welcome-card {
	background: #007bff;
	color: white;
	display: flex;
	justify-content: space-between;
	align-items: center;
}
.welcome-text p {
	margin: 0 0 4px 0;
	font-size: 0.9rem;
	opacity: 0.9;
}
.welcome-text h3 {
	margin: 0 0 8px 0;
	font-size: 1.5rem;
}
.welcome-text span {
	display: block;
	font-size: 0.9rem;
	opacity: 0.9;
	line-height: 1.4;
}
.welcome-icon {
	font-size: 2.5rem;
	background: rgba(255, 255, 255, 0.2);
	border-radius: 50%;
	width: 60px;
	height: 60px;
	display: flex;
	align-items: center;
	justify-content: center;
}

/* --- Grid Statistik --- */
.stats-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 16px;
}
.stat-card {
	padding: 12px;
}
.stat-card p {
	margin: 0 0 4px 0;
	font-size: 0.9rem;
	color: #555;
	font-weight: 500;
}
.stat-card h3 {
	margin: 0 0 8px 0;
	font-size: 2rem;
	color: #1a2533;
}
.stat-card span {
	font-size: 0.85rem;
	color: #888;
}

/* --- Kartu Prestasi Terbaru --- */
.recent-prestasi-card h2 {
	font-size: 1.25rem;
	margin: 0 0 4px 0;
	color: #1a2533;
}
.recent-prestasi-card > p {
	font-size: 0.9rem;
	color: #777;
	margin: 0 0 20px 0;
}
.prestasi-list {
	list-style: none;
	padding: 0;
	margin: 0;
}
.prestasi-list li {
	display: flex;
	align-items: center;
	gap: 12px;
	padding: 12px 0;
	border-bottom: 1px solid #f0f0f0;
}
.prestasi-list li:last-child {
	border-bottom: none;
	padding-bottom: 0;
}
.prestasi-icon {
	font-size: 1.5rem;
	width: 44px;
	height: 44px;
	display: flex;
	align-items: center;
	justify-content: center;
	border-radius: 50%;
	flex-shrink: 0;
}
/* Warna Ikon */
.icon-bg-blue {
	background-color: #e6f2ff;
	color: #007bff;
}
.icon-bg-purple {
	background-color: #f4e8ff;
	color: #7b2cbf;
}
.prestasi-info {
	display: flex;
	flex-direction: column;
}
.prestasi-info strong {
	font-size: 0.95rem;
	color: #333;
	margin-bottom: 2px;
}
.prestasi-info span {
	font-size: 0.85rem;
	color: #777;
}

/* --- Kartu Distribusi Prestasi --- */
.distribusi-card h2 {
	font-size: 1.25rem;
	margin: 0 0 4px 0;
	color: #1a2533;
}
.distribusi-card > p {
	font-size: 0.9rem;
	color: #777;
	margin: 0 0 20px 0;
}
.distribusi-list {
	list-style: none;
	padding: 0;
	margin: 0;
	display: grid;
	gap: 14px;
}
.distribusi-list li {
	display: grid;
	grid-template-columns: 80px 1fr 20px; /* Label | Bar | Count */
	gap: 10px;
	align-items: center;
}
.distribusi-list .label {
	font-size: 0.9rem;
	color: #555;
	font-weight: 500;
}
.distribusi-list .count {
	font-size: 0.9rem;
	color: #333;
	font-weight: 600;
	text-align: right;
}
.progress-bar {
	width: 100%;
	height: 8px;
	background: #f0f0f0;
	border-radius: 4px;
	overflow: hidden;
}
.progress-fill {
	height: 100%;
	border-radius: 4px;
}
/* Warna Bar */
.bar-purple { background-color: #7b2cbf; }
.bar-blue { background-color: #007bff; }
.bar-gray { background-color: #6c757d; }
	</style>
</head>
<body>

	<header class="app-header">
		<div class="header-title">
			<h1>Presma</h1>
			<p>Mahasiswa</p>
		</div>
		<div class="menu-icon">
			<form method="POST" action="{{ route('mahasiswa.logout') }}" style="display:inline;">
				@csrf
				<button type="submit" title="Logout" style="background:none;border:none;font-size:1rem;color:#e63946;cursor:pointer;">Logout</button>
			</form>
		</div>
	</header>

	<main class="main-content">
        
		<div class="card welcome-card">
			<div class="welcome-text">
				<p>Selamat Datang</p>
				<h3>{{ $mahasiswa->nama ?? '-' }}</h3>
				<span>NIM: {{ $mahasiswa->nim ?? '-' }}</span>
				<span>{{ $mahasiswa->prodi ?? '-' }}</span>
			</div>
			<div class="welcome-icon">
				<span>🧑‍🎓</span>
			</div>
		</div>

		<div class="stats-grid">
			<div class="card stat-card">
				<p>Total Prestasi</p>
				<h3>{{ $totalPrestasi ?? 0 }}</h3>
				<span>Prestasi diraih</span>
			</div>
			<div class="card stat-card">
				<p>Tingkat Tertinggi</p>
				@php
					$abbr = '-'; $label = '-';
					if (!empty($tingkatTertinggi)) {
						$label = $tingkatTertinggi;
						$abbr = $tingkatTertinggi === 'Internasional' ? 'Inter' : ($tingkatTertinggi === 'Nasional' ? 'Nas' : 'Univ');
					}
				@endphp
				<h3>{{ $abbr }}</h3>
				<span>{{ $label }}</span>
			</div>
		</div>

		<div class="card recent-prestasi-card">
			<h2>Prestasi Terbaru</h2>
			<p>Pencapaian terkini Anda</p>
			<ul class="prestasi-list">
				@forelse(($recentPrestasi ?? []) as $p)
					@php
						$iconClass = $p->tingkat === 'Internasional' ? 'icon-bg-purple' : 'icon-bg-blue';
						$icon = $p->tingkat === 'Internasional' ? '🏅' : '🏆';
					@endphp
					<li>
						<div class="prestasi-icon {{ $iconClass }}">{{ $icon }}</div>
						<div class="prestasi-info">
							<strong>{{ $p->nama_lomba }}</strong>
							<span>Tingkat {{ $p->tingkat }} - {{ $p->tahun }}</span>
						</div>
					</li>
				@empty
					<li>
						<div class="prestasi-info"><span>Belum ada prestasi.</span></div>
					</li>
				@endforelse
			</ul>
		</div>

		@php
			$total = max(1, array_sum($countsByTingkat ?? []));
			$cInternasional = ($countsByTingkat['Internasional'] ?? 0);
			$cNasional = ($countsByTingkat['Nasional'] ?? 0);
			$cUniversitas = ($countsByTingkat['Universitas'] ?? 0);
		@endphp
		<div class="card distribusi-card">
			<h2>Distribusi Prestasi</h2>
			<p>Berdasarkan tingkat kompetisi</p>
			<ul class="distribusi-list">
				<li>
					<span class="label">Internasional</span>
					<div class="progress-bar">
						<div class="progress-fill bar-purple" style="width: {{ round($cInternasional / $total * 100) }}%;"></div>
					</div>
					<span class="count">{{ $cInternasional }}</span>
				</li>
				<li>
					<span class="label">Nasional</span>
					<div class="progress-bar">
						<div class="progress-fill bar-blue" style="width: {{ round($cNasional / $total * 100) }}%;"></div>
					</div>
					<span class="count">{{ $cNasional }}</span>
				</li>
				<li>
					<span class="label">Universitas</span>
					<div class="progress-bar">
						<div class="progress-fill bar-gray" style="width: {{ round($cUniversitas / $total * 100) }}%;"></div>
					</div>
					<span class="count">{{ $cUniversitas }}</span>
				</li>
			</ul>
		</div>
	</main>

	<nav class="bottom-nav">
		<a href="{{ route('mahasiswa.dashboard') }}" class="nav-item active">
			<div class="icon">🏠</div>
			<span>Dashboard</span>
		</a>
		<a href="{{route('mahasiswa.prestasi')}}" class="nav-item">
			<div class="icon">🏆</div>
			<span>Data Prestasi</span>
		</a>
		<a href="{{route('mahasiswa.rekap')}}" class="nav-item">
			<div class="icon">📄</div>
			<span>Rekap</span>
		</a>
	</nav>

</body>
</html>