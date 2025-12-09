<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kelola Prestasi - Presma Admin</title>
	<style>
		/* --- Pengaturan Global & Latar Belakang (sesuai halaman lain) --- */
		body {
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
			margin: 0;
			padding: 0;
			background: linear-gradient(180deg, #89d8ff, #f2f8ff);
			background-repeat: no-repeat;
			background-attachment: fixed;
			min-height: 100vh;
			padding-bottom: 80px; /* ruang untuk bottom-nav */
		}

		/* --- Header Aplikasi --- */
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

		/* --- Konten Utama --- */
		.main-content {
			background: #ffffff;
			border-radius: 24px 24px 0 0;
			padding: 20px;
			box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
		}
		.main-content h2 { margin-top: 0; font-size: 1.75rem; color: #1a2533; margin-bottom: 4px; }
		.welcome-message { font-size: 1rem; color: #777; margin-top: 0; margin-bottom: 24px; }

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
		.nav-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: #888; font-size: 0.75rem; font-weight: 500; flex: 1; padding: 4px 0; }
		.nav-item .icon { font-size: 1.4rem; margin-bottom: 4px; }
		.nav-item.active { color: #007bff; }

		/* --- Tombol --- */
		.btn { padding: 12px 16px; font-size: 1rem; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; }
		.btn-primary { background-color: #007bff; color: white; }
		.btn-secondary { background-color: #ffffff; color: #333; border: 1px solid #ccc; }
		.btn-block { display: flex; width: 100%; justify-content: center; align-items: center; gap: 8px; box-sizing: border-box; }

		/* --- Form Pencarian --- */
		.search-bar { position: relative; margin-bottom: 16px; }
		.search-bar .icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #999; font-size: 0.9rem; }
		.search-bar input { width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #e0e0e0; border-radius: 8px; background: #fdfdfd; box-sizing: border-box; font-size: 0.95rem; }
		.search-bar input:focus { outline: 1px solid #007bff; }

		/* --- Modal --- */
		.modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); display: none; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box; overflow-y: auto; }
		.modal-overlay.is-visible { display: flex; }
		.modal-content { background: white; border-radius: 12px; padding: 20px; width: 100%; max-width: 400px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); margin: auto; max-height: 90vh; overflow-y: auto; }
		.modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f0f0; padding-bottom: 12px; margin-bottom: 16px; }
		.modal-header h2 { margin: 0; font-size: 1.25rem; }
		.close-icon { font-size: 1.5rem; color: #888; cursor: pointer; font-weight: bold; background: none; border: 0; }

		/* --- Form di Modal --- */
		.form-group { margin-bottom: 12px; }
		.form-group label { display: block; margin-bottom: 6px; font-size: 0.9rem; font-weight: 600; color: #444; }
		.form-control { width: 100%; padding: 12px; background: #f4f7f9; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box; font-size: 1rem; color: #333; }
		.form-control:focus { outline: 1px solid #007bff; background: #fff; }
		select.form-control { appearance: none; background-position: right 12px center; background-repeat: no-repeat; }
		textarea.form-control { resize: vertical; min-height: 60px; }
		.modal-footer { display: flex; gap: 10px; margin-top: 20px; }
		.modal-footer .btn { flex: 1; }

		/* --- Kartu Prestasi --- */
		.prestasi-list { margin-top: 24px; display: grid; gap: 16px; }
		.prestasi-card { background: #ffffff; border-radius: 12px; padding: 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07); }
		.card-header { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 8px; margin-bottom: 12px; }
		.prestasi-title h3 { margin: 0; font-size: 1.15rem; color: #222; }
		.prestasi-title p { margin: 4px 0 0 0; font-size: 0.95rem; color: #555; }
		.prestasi-foto { width: 100%; border-radius: 8px; margin-bottom: 12px; max-height: 200px; object-fit: cover; }
		.prestasi-foto-placeholder { width: 100%; height: 150px; background: linear-gradient(135deg, #f0f0f0 0%, #e0e0e0 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; color: #999; font-size: 2rem; }
		.prestasi-actions { display: flex; gap: 8px; }
		.btn-icon { background: #f0f0f0; border: none; border-radius: 6px; padding: 6px 8px; cursor: pointer; font-size: 0.9rem; }
		.btn-icon.btn-delete { color: #e63946; background: #fde8e9; }
		.tags-container { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
		.tag { padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
		.tag-default { background-color: #f0f0f0; color: #555; }
		.tag-lokal { background-color: #fff8e6; color: #d97706; }
		.tag-nasional { background-color: #e6f2ff; color: #007bff; }
		.tag-internasional { background-color: #f4e8ff; color: #7b2cbf; }
		.tag-universitas { background-color: #e8fff2; color: #0b8a49; }
		.prestasi-info { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f0f0f0; padding-top: 12px; }
		.prestasi-info .label { font-size: 0.9rem; color: #666; }
		.prestasi-info .value { font-size: 0.9rem; color: #333; font-weight: 600; }
		.prestasi-description { font-size: 0.9rem; color: #777; margin: 8px 0 0 0; line-height: 1.4; }
		.form-row { display: flex; gap: 12px; }
		.form-row .form-group { flex: 1; }
		.photo-preview { margin-top: 10px; max-width: 100%; border-radius: 8px; display: none; }
		.photo-preview img { max-width: 100%; height: auto; border-radius: 8px; border: 2px solid #e0e0e0; }
		.file-input-wrapper { position: relative; }
		.file-input-label { display: block; padding: 12px; background: #f4f7f9; border: 2px dashed #ccc; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s; }
		.file-input-label:hover { background: #e8f0f7; border-color: #007bff; }
		.file-input-label.has-file { border-color: #28a745; background: #e8f8ec; }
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
		<h2>Kelola Prestasi</h2>
		<p class="welcome-message">Tambah, edit, atau hapus data prestasi</p>

		<div class="search-bar">
			<span class="icon">🔍</span>
			<input type="text" placeholder="Cari prestasi...">
		</div>

		<button class="btn btn-primary btn-block" type="button" id="btn-open-add-prestasi">
			<span>+</span> Tambah Prestasi
		</button>

		@if(session('status'))
			<p style="background:#e6ffed;color:#03543f;border:1px solid #84e1bc;padding:10px;border-radius:8px;margin-top:12px;">{{ session('status') }}</p>
		@endif

		<div class="prestasi-list">
			@forelse(($prestasi ?? []) as $p)
				@php
					$tingkat = $p->tingkat ?? '';
					$tagClass = 'tag-default';
					if ($tingkat === 'Lokal') $tagClass = 'tag-lokal';
					elseif ($tingkat === 'Nasional') $tagClass = 'tag-nasional';
					elseif ($tingkat === 'Internasional') $tagClass = 'tag-internasional';
				elseif ($tingkat === 'Universitas') $tagClass = 'tag-universitas';
			@endphp

			<div class="prestasi-card">
				@if(!empty($p->foto))
					<img src="{{ asset($p->foto) }}" alt="{{ $p->nama_lomba }}" class="prestasi-foto">
				@else
					<div class="prestasi-foto-placeholder">📷</div>
				@endif
				<div class="card-header">
					<div class="prestasi-title">
						<h3>{{ $p->nama_lomba }}</h3>
						<p>{{ $p->mahasiswa->nama ?? '-' }}</p>
					</div>
						<div class="prestasi-actions">
							<button class="btn-icon btn-edit" type="button"
								data-id="{{ $p->id_prestasi }}"
								data-nama_mahasiswa="{{ $p->mahasiswa->nama ?? '' }}"
								data-nim="{{ $p->nim }}"
								data-nama_prestasi="{{ $p->nama_lomba }}"
								data-tingkat="{{ $p->tingkat }}"
								data-tahun="{{ $p->tahun }}"
								data-kategori="{{ $p->kategori }}"
								data-deskripsi="{{ $p->keterangan }}"
								data-update-url="{{ route('admin.prestasi.update', $p->id_prestasi) }}"
							>✏️</button>
							<button class="btn-icon btn-delete" type="button" data-delete-url="{{ route('admin.prestasi.destroy', $p->id_prestasi) }}">🗑️</button>
						</div>
					</div>
					<div class="tags-container">
						<span class="tag {{ $tagClass }}">{{ $p->tingkat }}</span>
						@if(!empty($p->kategori))
							<span class="tag tag-default">{{ $p->kategori }}</span>
						@endif
						@if(!empty($p->tahun))
							<span class="tag tag-default">{{ $p->tahun }}</span>
						@endif
					</div>
					<div class="prestasi-info">
						<span class="label">NIM:</span>
						<span class="value">{{ $p->nim }}</span>
					</div>
					@if(!empty($p->keterangan))
						<p class="prestasi-description">{{ $p->keterangan }}</p>
					@endif
				</div>
			@empty
				<p>Tidak ada data prestasi.</p>
			@endforelse
		</div>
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
		<a href="{{ route('admin.prestasi') }}" class="nav-item active"> <div class="icon">🏆</div>
			<span>Prestasi</span>
		</a>
		<a href="{{ route('admin.laporan') }}" class="nav-item">
			<div class="icon">📄</div>
			<span>Cetak Laporan</span>
		</a>
	</nav>


	<div class="modal-overlay" id="modal-tambah-prestasi" aria-hidden="true">
		<div class="modal-content">
			<div class="modal-header">
				<h2>Tambah Prestasi</h2>
				<button class="close-icon" type="button" aria-label="Tutup">&times;</button>
			</div>
			<div class="modal-body">
				<form id="form-tambah-prestasi" action="{{ route('admin.prestasi.store') }}" method="post" enctype="multipart/form-data">
					@csrf
					<div class="form-group">
						<label for="nama-mhs">Nama Mahasiswa</label>
						<input type="text" id="nama-mhs" name="nama_mahasiswa" class="form-control">
					</div>
					<div class="form-group">
						<label for="nim-prestasi">NIM</label>
						<input type="text" id="nim-prestasi" name="nim" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="nama-prestasi">Nama Prestasi</label>
						<input type="text" id="nama-prestasi" name="nama_lomba" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="tingkat-prestasi">Tingkat</label>
						<select id="tingkat-prestasi" name="tingkat" class="form-control" required>
							<option value="" disabled selected>Pilih tingkat</option>
							<option value="Lokal">Lokal</option>
							<option value="Universitas">Universitas</option>
							<option value="Nasional">Nasional</option>
							<option value="Internasional">Internasional</option>
						</select>
					</div>
					<div class="form-row">
						<div class="form-group">
							<label for="tahun-prestasi">Tahun</label>
							<input type="number" id="tahun-prestasi" name="tahun" class="form-control" min="2000" max="2100" required>
						</div>
						<div class="form-group">
							<label for="kategori-prestasi">Kategori</label>
							<input type="text" id="kategori-prestasi" name="kategori" class="form-control" placeholder="Opsional">
						</div>
					</div>
					<div class="form-group">
						<label for="foto-prestasi">Foto Prestasi</label>
						<div class="file-input-wrapper">
							<label for="foto-prestasi" class="file-input-label" id="foto-label">
								📷 Pilih Foto (Opsional)
							</label>
							<input type="file" id="foto-prestasi" name="foto" class="form-control" accept="image/*" style="display:none;">
						</div>
						<div class="photo-preview" id="photo-preview">
							<img src="" alt="Preview" id="preview-img">
						</div>
					</div>
					<div class="form-group">
						<label for="deskripsi-prestasi">Deskripsi</label>
						<textarea id="deskripsi-prestasi" name="keterangan" class="form-control" rows="3" placeholder="Opsional"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button class="btn btn-secondary" type="button" data-close="#modal-tambah-prestasi">Batal</button>
				<button class="btn btn-primary" type="submit" form="form-tambah-prestasi">Tambah</button>
			</div>
		</div>
	</div>

	<!-- Modal Edit Prestasi (moved outside cards) -->
	<div class="modal-overlay" id="modal-edit-prestasi" aria-hidden="true">
		<div class="modal-content">
			<div class="modal-header">
				<h2>Edit Prestasi</h2>
				<button class="close-icon" type="button" aria-label="Tutup">&times;</button>
			</div>
		<div class="modal-body">
			<form id="form-edit-prestasi" action="#" method="post" enctype="multipart/form-data">
				@csrf
				<input type="hidden" name="_method" value="PUT">
				<input type="hidden" id="id-prestasi-edit" name="id_prestasi">
					<div class="form-group">
						<label for="nama-mhs-edit">Nama Mahasiswa</label>
						<input type="text" id="nama-mhs-edit" name="nama_mahasiswa" class="form-control">
					</div>
					<div class="form-group">
						<label for="nim-prestasi-edit">NIM</label>
						<input type="text" id="nim-prestasi-edit" name="nim" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="nama-prestasi-edit">Nama Prestasi</label>
						<input type="text" id="nama-prestasi-edit" name="nama_lomba" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="tingkat-prestasi-edit">Tingkat</label>
						<select id="tingkat-prestasi-edit" name="tingkat" class="form-control" required>
							<option value="Lokal">Lokal</option>
							<option value="Universitas">Universitas</option>
							<option value="Nasional">Nasional</option>
							<option value="Internasional">Internasional</option>
						</select>
					</div>
					<div class="form-row">
						<div class="form-group">
							<label for="tahun-prestasi-edit">Tahun</label>
							<input type="number" id="tahun-prestasi-edit" name="tahun" class="form-control" min="2000" max="2100" required>
						</div>
						<div class="form-group">
							<label for="kategori-prestasi-edit">Kategori</label>
							<input type="text" id="kategori-prestasi-edit" name="kategori" class="form-control" placeholder="Opsional">
						</div>
					</div>
					<div class="form-group">
						<label for="foto-prestasi-edit">Foto Prestasi</label>
						<div class="file-input-wrapper">
							<label for="foto-prestasi-edit" class="file-input-label" id="foto-label-edit">
								📷 Pilih Foto (Opsional)
							</label>
							<input type="file" id="foto-prestasi-edit" name="foto" class="form-control" accept="image/*" style="display:none;">
						</div>
						<div class="photo-preview" id="photo-preview-edit">
							<img src="" alt="Preview" id="preview-img-edit">
						</div>
					</div>
					<div class="form-group">
						<label for="deskripsi-prestasi-edit">Deskripsi</label>
						<textarea id="deskripsi-prestasi-edit" name="keterangan" class="form-control" rows="3" placeholder="Opsional"></textarea>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button class="btn btn-secondary" type="button" data-close="#modal-edit-prestasi">Batal</button>
				<button class="btn btn-primary" type="submit" form="form-edit-prestasi">Simpan</button>
			</div>
		</div>
	</div>

	<form id="form-delete-prestasi" action="#" method="post" style="display:none;">
		@csrf
		<input type="hidden" name="_method" value="DELETE" />
	</form>

	<script>
	// Modal helpers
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

	// Photo preview handler for add form
	const fotoInput = document.getElementById('foto-prestasi');
	const photoPreview = document.getElementById('photo-preview');
	const previewImg = document.getElementById('preview-img');
	const fotoLabel = document.getElementById('foto-label');

	fotoInput?.addEventListener('change', (e) => {
		const file = e.target.files[0];
		if (file && file.type.startsWith('image/')) {
			const reader = new FileReader();
			reader.onload = (e) => {
				previewImg.src = e.target.result;
				photoPreview.style.display = 'block';
				fotoLabel.classList.add('has-file');
				fotoLabel.innerHTML = '✅ ' + file.name;
			};
			reader.readAsDataURL(file);
		} else {
			photoPreview.style.display = 'none';
			fotoLabel.classList.remove('has-file');
			fotoLabel.innerHTML = '📷 Pilih Foto (Opsional)';
		}
	});

	// Photo preview handler for edit form
	const fotoInputEdit = document.getElementById('foto-prestasi-edit');
	const photoPreviewEdit = document.getElementById('photo-preview-edit');
	const previewImgEdit = document.getElementById('preview-img-edit');
	const fotoLabelEdit = document.getElementById('foto-label-edit');

	fotoInputEdit?.addEventListener('change', (e) => {
		const file = e.target.files[0];
		if (file && file.type.startsWith('image/')) {
			const reader = new FileReader();
			reader.onload = (e) => {
				previewImgEdit.src = e.target.result;
				photoPreviewEdit.style.display = 'block';
				fotoLabelEdit.classList.add('has-file');
				fotoLabelEdit.innerHTML = '✅ ' + file.name;
			};
			reader.readAsDataURL(file);
		} else {
			photoPreviewEdit.style.display = 'none';
			fotoLabelEdit.classList.remove('has-file');
			fotoLabelEdit.innerHTML = '📷 Pilih Foto (Opsional)';
		}
	});

	// Open tambah prestasi modal
	document.getElementById('btn-open-add-prestasi')?.addEventListener('click', () => {
		// Reset form and photo preview
		document.getElementById('form-tambah-prestasi')?.reset();
		photoPreview.style.display = 'none';
		fotoLabel.classList.remove('has-file');
		fotoLabel.innerHTML = '📷 Pilih Foto (Opsional)';
		openModal('#modal-tambah-prestasi');
	});

	// Close buttons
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

	// Click outside to close
	document.querySelectorAll('.modal-overlay').forEach(overlay => {
		overlay.addEventListener('click', (e) => {
			if (e.target === overlay) {
				closeModal(`#${overlay.id}`);
			}
		});
	});

	// ESC to close
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			document.querySelectorAll('.modal-overlay.is-visible').forEach(ov => closeModal(`#${ov.id}`));
		}
	});

	// Submit add form: allow normal submit (demo only if no action)
	const addForm = document.getElementById('form-tambah-prestasi');
	addForm?.addEventListener('submit', (e) => {
		if (!addForm.action || addForm.action.endsWith('#')) {
			e.preventDefault();
			alert('Prestasi ditambahkan (demo).');
			closeModal('#modal-tambah-prestasi');
		}
	});

	// Open and prefill Edit Prestasi modal
	document.querySelectorAll('.btn-edit').forEach(btn => {
		btn.addEventListener('click', (e) => {
			const d = e.currentTarget.dataset;
			document.getElementById('id-prestasi-edit').value = d.id || '';
			document.getElementById('nama-mhs-edit').value = d.nama_mahasiswa || '';
			document.getElementById('nim-prestasi-edit').value = d.nim || '';
			document.getElementById('nama-prestasi-edit').value = d.nama_prestasi || '';
			document.getElementById('tingkat-prestasi-edit').value = d.tingkat || 'Universitas';
			document.getElementById('tahun-prestasi-edit').value = d.tahun || '';
			document.getElementById('kategori-prestasi-edit').value = d.kategori || '';
			document.getElementById('deskripsi-prestasi-edit').value = d.deskripsi || '';
			// Reset photo preview for edit
			photoPreviewEdit.style.display = 'none';
			fotoLabelEdit.classList.remove('has-file');
			fotoLabelEdit.innerHTML = '📷 Pilih Foto (Opsional)';
			fotoInputEdit.value = '';
			// set action from data-update-url
			document.getElementById('form-edit-prestasi').action = d.updateUrl || '#';

			openModal('#modal-edit-prestasi');
		});
	});

	// Submit edit form: allow normal submit (demo only if no action)
	const editForm = document.getElementById('form-edit-prestasi');
	editForm?.addEventListener('submit', (e) => {
		if (!editForm.action || editForm.action.endsWith('#')) {
			e.preventDefault();
			alert('Perubahan prestasi disimpan (demo).');
			closeModal('#modal-edit-prestasi');
		}
	});

	// Delete handler using a global hidden form
	document.querySelectorAll('.btn-delete').forEach(btn => {
		btn.addEventListener('click', (e) => {
			const url = e.currentTarget.getAttribute('data-delete-url');
			if (!url) return;
			if (confirm('Hapus prestasi ini?')) {
				const f = document.getElementById('form-delete-prestasi');
				f.action = url;
				f.submit();
			}
		});
	});
	</script>

</body>
</html>
