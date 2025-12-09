<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Presma</title>
	<style>
		/* Pengaturan Dasar Halaman */
		body, html {
			height: 100%;
			margin: 0;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
			background: linear-gradient(180deg, #89d8ff, #f2f8ff);
			background-repeat: no-repeat;
			display: flex;
			justify-content: center;
			align-items: center;
			background-color: #cffafe; /* Warna biru muda di luar kotak */
		}

		/* Kontainer Utama (Kotak Login) */
		.login-container {
			background-color: #f0f9ff; /* Warna latar belakang kotak login */
			padding: 2.5rem 2rem;
			border-radius: 24px; /* Sudut yang sangat tumpul */
			box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
			width: 100%;
			max-width: 360px;
			box-sizing: border-box;
			text-align: center;
		}

		/* Logo */
		.logo {
			width: 100px;
			height: auto;
			margin-bottom: 1rem;
		}

		/* Judul "Presma" */
		h1 {
			font-size: 2rem;
			color: #1e293b; /* Warna teks gelap */
			margin: 0 0 0.5rem 0;
		}

		/* Subjudul */
		.subtitle {
			font-size: 0.9rem;
			color: #64748b; /* Warna teks abu-abu */
			margin-bottom: 2rem;
		}

		/* Form */
		.login-form {
			text-align: left;
		}

		/* Label (Username & Password) */
		.login-form label {
			display: block;
			font-size: 0.875rem;
			font-weight: 600;
			color: #334155;
			margin-bottom: 0.5rem;
		}

		/* Kotak Input */
		.login-form input[type="text"],
		.login-form input[type="password"] {
			width: 100%;
			padding: 0.75rem 1rem;
			font-size: 1rem;
			border: 1px solid #e2e8f0;
			background-color: #fffafb; /* Warna krem/pink sangat muda */
			border-radius: 8px; /* Sudut tumpul untuk input */
			box-sizing: border-box; /* Agar padding tidak merusak lebar */
			margin-bottom: 0.5rem;
		}

		/* Mengubah warna placeholder */
		.login-form input::placeholder {
			color: #cbd5e1;
		}

		/* Pesan error */
		.error-text {
			color: #dc2626;
			font-size: 0.8rem;
			margin-bottom: 0.75rem;
		}

		/* Tombol Login */
		.login-button {
			width: 100%;
			padding: 0.75rem;
			font-size: 1rem;
			font-weight: 600;
			color: #ffffff;
			background-color: #3b82f6; /* Warna biru */
			border: none;
			border-radius: 8px;
			cursor: pointer;
			transition: background-color 0.3s ease;
			margin-top: 0.5rem;
		}

		/* Efek saat kursor di atas tombol */
		.login-button:hover {
			background-color: #2563eb;
		}

		.remember-row {
			display: flex;
			align-items: center;
			gap: 0.5rem;
			margin: 0.5rem 0 0.25rem 0;
		}
	</style>
	
	
	<!-- atau biarkan saja, tidak akan mengganggu jika asset belum ada -->
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
	<meta name="robots" content="noindex, nofollow">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="color-scheme" content="light only">
	<meta name="description" content="Login Admin Presma">
	<meta name="application-name" content="Presma">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="Presma">
	<meta name="theme-color" content="#3b82f6">
	<meta name="format-detection" content="telephone=no">
	<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<meta name="referrer" content="same-origin">
	<meta name="msapplication-TileColor" content="#3b82f6">
	<meta name="msapplication-tap-highlight" content="no">
	<meta name="handheldfriendly" content="true">
	<meta name="mobileoptimized" content="320">
</head>
<body>

	<div class="login-container">
		<img src="{{ asset('images/logo.png') }}" alt="Logo UNG" class="logo">
        
		<h1>Presma</h1>
		<p class="subtitle">Catat dan kelola prestasi mahasiswa dengan mudah</p>
        
		<form class="login-form" method="POST" action="{{ route('admin.login') }}" novalidate>
			@csrf

			<div>
				<label for="username">Username</label>
				<input
					type="text"
					id="username"
					name="username"
					placeholder="Masukkan Username"
					value="{{ old('username') }}"
					autocomplete="username"
					required
				>
				@error('username')
					<div class="error-text">{{ $message }}</div>
				@enderror
			</div>

			<div>
				<label for="password">Password</label>
				<input
					type="password"
					id="password"
					name="password"
					placeholder="Masukkan Password"
					autocomplete="current-password"
					required
				>
				@error('password')
					<div class="error-text">{{ $message }}</div>
				@enderror
			</div>

			<div class="remember-row">
				<input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
				<label for="remember" style="margin: 0; font-weight: 500; color: #334155;">Ingat saya</label>
			</div>

			<button type="submit" class="login-button">Login</button>
		</form>
	</div>

</body>
</html>
