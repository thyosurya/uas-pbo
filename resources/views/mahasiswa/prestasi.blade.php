<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Data Prestasi - Presma</title>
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

/* ============================================= */
/* ---         GAYA BARU: HALAMAN INI          --- */
/* ============================================= */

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

/* --- Kartu Umum --- */
.card {
	background: #ffffff;
	border-radius: 12px;
	padding: 16px;
	box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
	margin-bottom: 16px;
}

/* --- Kartu Informasi Mahasiswa --- */
.info-card h3 {
	margin: 0 0 16px 0;
	font-size: 1.1rem;
	color: #333;
	border-bottom: 1px solid #f0f0f0;
	padding-bottom: 12px;
}
.info-list {
	list-style: none;
	padding: 0;
	margin: 0;
	font-size: 0.95rem;
}
.info-list li {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 10px;
}
.info-list li:last-child {
	margin-bottom: 0;
}
.info-list li span:first-child {
	color: #666; /* Label: Nama, NIM, dll */
}
.info-list li span:last-child {
	color: #333;
	font-weight: 600;
	text-align: right;
}
.info-list li .total {
	font-weight: 700;
	color: #007bff;
}

/* --- Kontainer Daftar Prestasi --- */
.prestasi-list-container {
	margin-top: 24px;
	display: grid;
	gap: 16px;
}
.prestasi-card h3 {
	margin: 0 0 8px 0;
	font-size: 1.1rem;
	color: #222;
}
.date-info {
	display: inline-block;
	font-size: 0.85rem;
	color: #777;
	margin-bottom: 12px;
}
.tags-container {
	display: flex;
	flex-wrap: wrap;
	gap: 6px;
	margin-bottom: 12px;
}
.tag {
	padding: 3px 10px;
	border-radius: 12px;
	font-size: 0.75rem;
	font-weight: 600;
}
/* Warna Tag */
.tag-default { background-color: #f0f0f0; color: #555; }
.tag-nasional { background-color: #e6f2ff; color: #007bff; }
.tag-internasional { background-color: #f4e8ff; color: #7b2cbf; }

.prestasi-card .description {
	font-size: 0.9rem;
	color: #666;
	margin: 12px 0 0 0;
	line-height: 1.4;
	border-top: 1px solid #f0f0f0;
	padding-top: 12px;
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
        
		<h2>Data Prestasi Saya</h2>
		<p class="sub-header">Daftar prestasi yang telah dicapai</p>

		<div class="card info-card">
			<h3>Informasi Mahasiswa</h3>
			<ul class="info-list">
				<li>
					<span>Nama:</span>
					<span>{{ $mahasiswa->nama ?? '-' }}</span>
				</li>
				<li>
					<span>NIM:</span>
					<span>{{ $mahasiswa->nim ?? '-' }}</span>
				</li>
				<li>
					<span>Program Studi:</span>
					<span>{{ $mahasiswa->prodi ?? '-' }}</span>
				</li>
				<li>
					<span>Total Prestasi:</span>
					<span class="total">{{ $totalPrestasi ?? 0 }} prestasi</span>
				</li>
			</ul>
		</div>

		<button class="btn btn-primary btn-block" type="button" onclick="window.print()">
			<span>&#11015;</span> Cetak / Download PDF
		</button>

		<div class="prestasi-list-container">
			@forelse(($prestasi ?? []) as $p)
				@php
					$tagTingkatClass = strtolower($p->tingkat) === 'internasional' ? 'tag-internasional' : (strtolower($p->tingkat) === 'nasional' ? 'tag-nasional' : 'tag-default');
					$kategori = $p->kategori ?? null;
				@endphp
				<div class="card prestasi-card">
					<h3>{{ $p->nama_lomba }}</h3>
					<span class="date-info">
						📅 {{ optional($p->created_at)->format('d M Y') ?? $p->tahun }}
					</span>
					<div class="tags-container">
						<span class="tag {{ $tagTingkatClass }}">{{ $p->tingkat }}</span>
						@if($kategori)
							<span class="tag tag-default">{{ $kategori }}</span>
						@endif
						<span class="tag tag-default">{{ $p->tahun }}</span>
					</div>
					@if(!empty($p->keterangan))
						<p class="description">{{ $p->keterangan }}</p>
					@endif
				</div>
			@empty
				<div class="card prestasi-card">
					<p class="description">Belum ada prestasi yang tercatat.</p>
				</div>
			@endforelse
		</div>

	</main>

	<nav class="bottom-nav">
		<a href="{{ route('mahasiswa.dashboard') }}" class="nav-item">
			<div class="icon">🏠</div>
			<span>Dashboard</span>
		</a>
		<a href="{{ route('mahasiswa.prestasi') }}" class="nav-item active"> <div class="icon">🏆</div>
			<span>Data Prestasi</span>
		</a>
		<a href="{{route('mahasiswa.rekap')}}" class="nav-item">
			<div class="icon">📄</div>
			<span>Rekap</span>
		</a>
	</nav>

</body>
</html>
