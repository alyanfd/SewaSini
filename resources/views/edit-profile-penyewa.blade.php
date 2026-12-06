
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - SewaSini</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sewasini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="tenant-page">

<div class="tenant-layout">

    <aside class="tenant-sidebar">

        <a href="{{ route('home.public') }}" class="tenant-brand">
            <i class="fas fa-house"></i>
            <span>SewaSini</span>
        </a>

        <div class="tenant-profile">
            <div class="tenant-avatar">
                <i class="fas fa-user"></i>
            </div>

            <div>
                <h6>{{ $user->name }}</h6>
                <span>Penyewa</span>
            </div>
        </div>

        <p class="tenant-menu-title">MENU UTAMA</p>

        <nav class="tenant-menu">

            <a href="{{ route('dashboard.penyewa') }}" class="tenant-menu-link">
                <i class="fas fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pengajuan.penyewa') }}" class="tenant-menu-link">
                <i class="fas fa-file-signature"></i>
                <span>Pengajuan Sewa</span>
            </a>

            <a href="{{ route('pembayaran.penyewa') }}" class="tenant-menu-link">
                <i class="fas fa-wallet"></i>
                <span>Pembayaran</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="tenant-menu-link active">
                <i class="fas fa-user-edit"></i>
                <span>Edit Profil</span>
            </a>

            <a href="#" class="tenant-menu-link">
                <i class="fas fa-gear"></i>
                <span>Pengaturan</span>
            </a>

        </nav>

        <div class="tenant-sidebar-bottom">

            <div class="tenant-help">
                <i class="fas fa-circle-question"></i>
                <h6>Butuh Bantuan?</h6>
                <p>Hubungi kami jika mengalami kendala saat menggunakan SewaSini.</p>
                <a href="{{ route('kontak') }}">Hubungi Kami</a>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <a href="{{ route('home.public') }}" class="tenant-logout-button">
                    <i class="fas fa-home"></i>
                    <span>Kembali ke Home</span>
                </a>
            </form>

        </div>

    </aside>

    <main class="tenant-main">

        <header class="tenant-topbar">
            <div>
                <h4>Edit Profil</h4>
                <p>Kelola informasi akun SewaSini kamu.</p>
            </div>

            <div class="tenant-topbar-user">
                <div class="tenant-topbar-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <span>{{ $user->name }}</span>
            </div>
        </header>

        <section class="tenant-content">

            <div class="tenant-page-heading">
                <div>
                    <h3>Pengaturan Profil</h3>
                    <p>Perbarui informasi pribadi agar tetap akurat.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="tenant-alert success">
                    <i class="fas fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="tenant-alert error">
                    <i class="fas fa-circle-exclamation"></i>
                    <div>
                        <strong>Periksa kembali data yang kamu masukkan.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="tenant-edit-profile-layout">

                <div class="tenant-edit-intro">
                    <div class="tenant-edit-avatar">
                        <i class="fas fa-user"></i>
                    </div>

                    <h5>{{ $user->name }}</h5>
                    <p>{{ $user->email }}</p>

                    <span class="tenant-edit-role">
                        <i class="fas fa-user-check"></i>
                        Akun Penyewa
                    </span>

                    <div class="tenant-edit-intro-divider"></div>

                    <div class="tenant-edit-info">
                        <i class="fas fa-shield-halved"></i>
                        <div>
                            <strong>Keamanan Akun</strong>
                            <p>Jaga kerahasiaan password dan informasi akun kamu.</p>
                        </div>
                    </div>
                </div>

                <div class="tenant-edit-form-card">

                    <div class="tenant-edit-form-heading">
                        <i class="fas fa-user-pen"></i>
                        <div>
                            <h5>Informasi Pribadi</h5>
                            <p>Pastikan informasi berikut sudah benar.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="tenant-edit-section-title">
                            <i class="fas fa-id-card"></i>
                            Data Diri
                        </div>

                        <div class="tenant-edit-field">
                            <label for="name">Nama Lengkap</label>
                            <div class="tenant-edit-input">
                                <i class="fas fa-user"></i>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    placeholder="Masukkan nama lengkap"
                                    required>
                            </div>
                            @error('name')
                                <small class="tenant-edit-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="tenant-edit-field">
                            <label for="email">Alamat Email</label>
                            <div class="tenant-edit-input">
                                <i class="fas fa-envelope"></i>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Masukkan alamat email"
                                    required>
                            </div>
                            @error('email')
                                <small class="tenant-edit-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="tenant-edit-field">
                            <label for="phone">Nomor Telepon</label>
                            <div class="tenant-edit-input">
                                <i class="fas fa-phone"></i>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $user->phone) }}"
                                    placeholder="Contoh: 081234567890"
                                    required>
                            </div>
                            @error('phone')
                                <small class="tenant-edit-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="tenant-edit-divider"></div>

                        <div class="tenant-edit-section-title">
                            <i class="fas fa-lock"></i>
                            Ubah Password
                        </div>

                        <p class="tenant-edit-password-note">
                            Kosongkan bagian password jika kamu tidak ingin mengubah password.
                        </p>

                        <div class="tenant-edit-field">
                            <label for="current_password">Password Lama</label>
                            <div class="tenant-edit-input">
                                <i class="fas fa-lock"></i>
                                <input
                                    type="password"
                                    id="current_password"
                                    name="current_password"
                                    placeholder="Masukkan password lama"
                                    autocomplete="current-password">
                            </div>
                            @error('current_password')
                                <small class="tenant-edit-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="tenant-edit-field">
                            <label for="password">Password Baru</label>
                            <div class="tenant-edit-input">
                                <i class="fas fa-key"></i>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    autocomplete="new-password">
                            </div>
                            @error('password')
                                <small class="tenant-edit-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="tenant-edit-field">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <div class="tenant-edit-input">
                                <i class="fas fa-key"></i>
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Ulangi password baru"
                                    autocomplete="new-password">
                            </div>
                        </div>

                        <div class="tenant-edit-form-actions">
                            <a href="{{ route('dashboard.penyewa') }}" class="tenant-edit-cancel">
                                Batal
                            </a>

                            <button type="submit" class="tenant-edit-save">
                                <i class="fas fa-save"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
