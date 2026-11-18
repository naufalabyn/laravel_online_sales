@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<h1>Dashboard Administrator</h1>

<p>Selamat datang, {{ auth()->user()->name }}!</p>

<p>
    Selamat datang di halaman pengelolaan
    Ruang Belanja Online.
</p>

<div class="row">

    <div class="card" style="flex:1">
        <h3>Master Kategori</h3>
        <p>Kelola kategori produk toko.</p>

        <a class="btn"
           href="{{ route('admin.categories.index') }}">
            Kelola Kategori
        </a>
    </div>

    <div class="card" style="flex:1">
        <h3>Master Produk</h3>
        <p>Kelola data dan informasi produk.</p>

        <a class="btn"
           href="{{ route('admin.products.index') }}">
            Kelola Produk
        </a>
    </div>

</div>

<div class="card">

    <h3>Informasi Administrator</h3>

    <p>
        Nama:
        {{ auth()->user()->name }}
    </p>

    <p>
        Email:
        {{ auth()->user()->email }}
    </p>

    <p>
        Role:
        {{ auth()->user()->role }}
    </p>

</div>

@endsection