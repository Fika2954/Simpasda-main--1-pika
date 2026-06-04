@extends('layouts.admin')

@section('content')

<div class="container-fluid px-3 py-3">

```
<div class="card shadow-sm border-0 p-4">

    <h3 class="mb-4">
        Tambah Nasabah Baru
    </h3>

    <form method="POST" action="{{ route('admin.nasabah.store') }}">

        @csrf

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="name"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input
                type="text"
                name="no_hp"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea
                name="alamat"
                class="form-control"
                rows="3"
                required></textarea>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                required>
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('admin.nasabah.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
```

</div>

@endsection
