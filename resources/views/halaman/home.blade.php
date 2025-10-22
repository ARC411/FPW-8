@extends('halaman.app')

@section('content')
<h1>Selamat Datang!</h1>

<div class="home-intro">
    <p>Halo, Selamat datang! Ini adalah aplikasi sederhana untuk membantu Anda mengelola data Buku dan Mahasiswa.
    Silakan pilih menu di bawah untuk mulai menggunakan fitur-fiturnya.</p>
</div>

<div class="home-actions">
    <a href="/buku"><button>Lihat Daftar Buku</button></a>
    <a href="/mahasiswa"><button>Lihat Daftar Mahasiswa</button></a>
</div>
@endsection
