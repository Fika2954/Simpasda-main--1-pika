@extends('layouts.admin')

@section('content')

<div class="card p-4 shadow-sm">

    <h3>Edit Nasabah</h3>

    <form method="POST"
          action="{{ route('admin.nasabah.update', $nasabah->id) }}">

        @csrf
        @method('PUT')

        <input
            type="text"
            name="name"
            class="form-control mb-3"
            value="{{ $nasabah->name }}"
            placeholder="Nama Lengkap">

        <input
            type="email"
            name="email"
            class="form-control mb-3"
            value="{{ $nasabah->email }}"
            placeholder="Email">

        <input
            type="text"
            name="no_hp"
            class="form-control mb-3"
            value="{{ $nasabah->no_hp }}"
            placeholder="Nomor HP">

        <textarea
            name="alamat"
            class="form-control mb-3"
            rows="3">{{ $nasabah->alamat }}</textarea>

        <button class="btn btn-success">
            Update
        </button>

        <a href="/admin/nasabah"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection