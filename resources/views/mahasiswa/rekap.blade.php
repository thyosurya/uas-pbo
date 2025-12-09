<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Rekap Prestasi - Presma</title>
	<style> 
		/* --- Pengaturan Global & Latar Belakang (Sama seperti dashboard mhs) --- */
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

/* --- Header Aplikasi (Sama seperti dashboard mhs) --- */
.app-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 24px 20px 16px 20px;
	color: #333;
}
.header-title h1 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #007bff; }
.header-title p { margin: 0; font-size: 0.9rem; color: #4a5563; }
.menu-icon span { font-size: 1.8rem; font-weight: bold; cursor: pointer; }

/* --- Konten Utama (Area Putih) --- */
.main-content {
	background: #ffffff;
	border-radius: 24px 24px 0 0;
	padding: 20px;
	box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
}

/* --- Navigasi Bawah (3 Item) (Sama seperti dashboard mhs) --- */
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

/* --- Kartu Umum --- */
.card {
	background: #ffffff;
	border-radius: 12px;
	padding: 16px;
	box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
	margin-bottom: 16px;
}

/* --- Judul Halaman --- */
.main-content h2 {
	margin-top: 0;
	font-size: 1.75rem;
	color: #1a2533;
	margin-bottom: 4px;
}
.sub-header {
	font-size: 1rem;
	color: #777;
	margin-top: 0;
	margin-bottom: 24px;
}

/* ============================================= */
/* ---         GAYA BARU: HALAMAN INI          --- */
/* ============================================= */

/* --- Grid Statistik 2x2 --- */
.stats-grid-4 {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 12px;
}
.stat-card {
	padding: 12px;
	text-align: center;
}
.stat-card .icon-wrapper {
	font-size: 1.5rem;
	margin-bottom: 8px;
}
.icon-blue { color: #007bff; }
.icon-purple { color: #7b2cbf; }
.icon-green { color: #2a9d8f; }
.icon-orange { color: #f4a261; }

.stat-card h3 {
	margin: 0;
	font-size: 1.75rem;
	color: #1a2533;
}
.stat-card p {
	margin: 4px 0 0 0;
	font-size: 0.8rem;
	color: #777;
}

/* --- Kartu Bagan (Umum) --- */
.chart-card h4 {
	margin: 0 0 4px 0;
	font-size: 1.1rem;
	color: #333;
}
.chart-card .chart-sub {
	margin: 0 0 20px 0;
	font-size: 0.9rem;
	color: #777;
}

/* --- Bagan Batang (Bar Chart) --- */
.bar-chart-container {
	display: flex;
	gap: 10px;
}
.bar-y-axis {
	display: flex;
	flex-direction: column-reverse;
	justify-content: space-between;
	font-size: 0.7rem;
	color: #999;
	text-align: right;
	padding-bottom: 18px; /* Menyelaraskan dengan label di bawah */
}
.bar-chart {
	flex: 1;
	display: flex;
	justify-content: space-around;
	align-items: flex-end;
	gap: 15px;
	border-bottom: 1px solid #eee;
}
.bar-item {
	display: flex;
	flex: 1;
	flex-direction: column;
	align-items: center;
}
.bar {
	width: 80%;
	background: #007bff;
	border-radius: 4px 4px 0 0;
}
.bar.bar-purple {
	background: #9d80f2;
}
.bar-item span {
	margin-top: 6px;
	font-size: 0.75rem;
	color: #555;
	white-space: nowrap;
}

/* --- Bagan Lingkaran (Pie Chart) --- */
.pie-chart-container {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 20px;
}
.pie-chart {
	width: 130px;
	height: 130px;
	border-radius: 50%;
}
.pie-legend {
	list-style: none;
	padding: 0;
	margin: 0;
	display: flex;
	gap: 16px;
	justify-content: center;
	flex-wrap: wrap;
}
.pie-legend li {
	display: flex;
	align-items: center;
	font-size: 0.85rem;
	color: #555;
}
.dot {
	width: 10px;
	height: 10px;
	border-radius: 50%;
	margin-right: 6px;
}
.dot-green { background: #2a9d8f; }
.dot-blue { background: #007bff; }

/* --- Kartu Pencapaian --- */
.achievement-list {
	list-style: none;
	padding: 0;
	margin: 0;
	display: grid;
	gap: 16px;
}
.achievement-list li {
	display: flex;
	align-items: center;
	gap: 12px;
}
.achievement-list .icon-wrapper {
	flex-shrink: 0;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 1.4rem;
}
.icon-bg-purple { background-color: #f4e8ff; color: #7b2cbf; }
.icon-bg-blue { background-color: #e6f2ff; color: #007bff; }
.icon-bg-green { background-color: #e6f8f0; color: #2a9d8f; }

.achievement-list .label {
	flex: 1;
	font-size: 0.9rem;
	color: #333;
	font-weight: 500;
}
.achievement-list .count {
	font-size: 1rem;
	color: #1a2533;
	font-weight: 700;
}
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
        
		<h2>Rekap Prestasi</h2>
		<p class="sub-header">Statistik dan visualisasi prestasi Anda</p>

		@php
			$abbr = '-';
			if (!empty($tingkatTertinggi)) {
				$abbr = $tingkatTertinggi === 'Internasional' ? 'Inter' : ($tingkatTertinggi === 'Nasional' ? 'Nas' : 'Univ');
			}
			$cInternasional = ($countsByTingkat['Internasional'] ?? 0);
			$cNasional = ($countsByTingkat['Nasional'] ?? 0);
			$cUniversitas = ($countsByTingkat['Universitas'] ?? 0);
			$maxTingkat = max(1, $cInternasional, $cNasional, $cUniversitas);
		@endphp

		<div class="stats-grid-4">
			<div class="card stat-card">
				<div class="icon-wrapper icon-blue">🏆</div>
				<h3>{{ $totalPrestasi }}</h3>
				<p>Prestasi diraih</p>
			</div>
			<div class="card stat-card">
				<div class="icon-wrapper icon-purple">🏅</div>
				<h3>{{ $abbr }}</h3>
				<p>{{ $tingkatTertinggi ?? '-' }}</p>
			</div>
			<div class="card stat-card">
				<div class="icon-wrapper icon-green">📅</div>
				<h3>{{ $prestasiTahunIni }}</h3>
				<p>Prestasi {{ now()->year }}</p>
			</div>
			<div class="card stat-card">
				<div class="icon-wrapper icon-orange">📊</div>
				<h3>{{ $distinctKategori }}</h3>
				<p>Kategori berbeda</p>
			</div>
		</div>

		<div class="card chart-card">
			<h4>Prestasi per Tingkat</h4>
			<p class="chart-sub">Distribusi berdasarkan tingkat kompetisi</p>
			<div class="bar-chart-container" style="height: 120px;">
				<div class="bar-y-axis">
					<span>1</span>
					<span>0.75</span>
					<span>0.5</span>
					<span>0.25</span>
					<span>0</span>
				</div>
				<div class="bar-chart">
					<div class="bar-item">
						<div class="bar" style="height: {{ round($cInternasional / $maxTingkat * 100) }}%;"></div>
						<span>Internasional</span>
					</div>
					<div class="bar-item">
						<div class="bar" style="height: {{ round($cNasional / $maxTingkat * 100) }}%;"></div>
						<span>Nasional</span>
					</div>
					<div class="bar-item">
						<div class="bar" style="height: {{ round($cUniversitas / $maxTingkat * 100) }}%;"></div>
						<span>Universitas</span>
					</div>
				</div>
			</div>
		</div>

		<div class="card chart-card">
			<h4>Prestasi per Kategori</h4>
			<p class="chart-sub">Distribusi berdasarkan kategori</p>
			<div class="pie-chart-container">
				<div class="pie-chart" style="background: {{ $pieGradient }};"></div>
				<ul class="pie-legend">
					@foreach($kategoriLegend as $item)
						<li><span class="dot {{ $item['class'] }}"></span>{{ $item['label'] }} {{ $item['percent'] }}%</li>
					@endforeach
				</ul>
			</div>
		</div>

		<div class="card chart-card">
			<h4>Tren Prestasi per Tahun</h4>
			<p class="chart-sub">Perkembangan prestasi dari tahun ke tahun</p>
			<div class="bar-chart-container" style="height: 120px;">
				<div class="bar-y-axis">
					<span>1</span>
					<span>0.75</span>
					<span>0.5</span>
					<span>0.25</span>
					<span>0</span>
				</div>
				<div class="bar-chart">
					@forelse($seriesYear as $pt)
						<div class="bar-item">
							<div class="bar bar-purple" style="height: {{ $pt['height'] }}%;"></div>
							<span>{{ $pt['tahun'] }}</span>
						</div>
					@empty
						<div class="bar-item"><span>Tidak ada data</span></div>
					@endforelse
				</div>
			</div>
		</div>
        
		<div class="card achievement-card">
			<h4>Pencapaian</h4>
			<p class="chart-sub">Prestasi yang telah diraih</p>
			<ul class="achievement-list">
				<li>
					<div class="icon-wrapper icon-bg-purple">🏅</div>
					<span class="label">Prestasi Internasional</span>
					<span class="count">{{ $cInternasional }}</span>
				</li>
				<li>
					<div class="icon-wrapper icon-bg-blue">🏆</div>
					<span class="label">Prestasi Nasional</span>
					<span class="count">{{ $cNasional }}</span>
				</li>
				<li>
					<div class="icon-wrapper icon-bg-green">📈</div>
					<span class="label">Kategori berbeda</span>
					<span class="count">{{ $distinctKategori }}</span>
				</li>
			</ul>
		</div>

	</main>

	<nav class="bottom-nav">
		<a href="{{ route('mahasiswa.dashboard') }}" class="nav-item">
			<div class="icon">🏠</div>
			<span>Dashboard</span>
		</a>
		<a href="{{ route('mahasiswa.prestasi') }}" class="nav-item"> 
			<div class="icon">🏆</div>
			<span>Data Prestasi</span>
		</a>
		<a href="{{ route('mahasiswa.rekap') }}" class="nav-item active"> <div class="icon">📄</div>
			<span>Rekap</span>
		</a>
	</nav>

</body>
</html>
