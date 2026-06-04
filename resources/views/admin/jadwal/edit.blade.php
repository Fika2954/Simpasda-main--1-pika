@extends('layouts.admin')

@section('content')

<div class="card p-4 shadow-sm">

```
<h3>
    Edit Jadwal Penjemputan
</h3>

<form
    method="POST"
    action="{{ route('jadwal.update', $jadwal->id) }}"
>

    @csrf
    @method('PUT')

    <label>Nasabah</label>
    <select
        class="form-control mb-3"
        name="nasabah_id"
    >
        @foreach($nasabahs as $nasabah)
            <option
                value="{{ $nasabah->id }}"
                {{ $jadwal->nasabah_id == $nasabah->id ? 'selected' : '' }}
            >
                {{ $nasabah->name }}
            </option>
        @endforeach
    </select>

    <label>Kurir</label>
    <select
        class="form-control mb-3"
        name="kurir_id"
    >
        @foreach($kurirs as $kurir)
            <option
                value="{{ $kurir->id }}"
                {{ $jadwal->kurir_id == $kurir->id ? 'selected' : '' }}
            >
                {{ $kurir->name }}
            </option>
        @endforeach
    </select>

    <label>Alamat</label>
    <textarea
        class="form-control mb-3"
        name="alamat"
    >{{ $jadwal->alamat }}</textarea>

    <label>Tanggal Penjemputan</label>
    <input
        type="datetime-local"
        class="form-control mb-3"
        name="tanggal_penjemputan"
        value="{{ \Carbon\Carbon::parse($jadwal->tanggal_penjemputan)->format('Y-m-d\TH:i') }}"
    >

    <label>Status</label>
    <select
        class="form-control mb-3"
        name="status"
    >
        <option value="terjadwal" {{ $jadwal->status == 'terjadwal' ? 'selected' : '' }}>
            Terjadwal
        </option>

        <option value="proses" {{ $jadwal->status == 'proses' ? 'selected' : '' }}>
            Proses
        </option>

        <option value="selesai" {{ $jadwal->status == 'selesai' ? 'selected' : '' }}>
            Selesai
        </option>

        <option value="batal" {{ $jadwal->status == 'batal' ? 'selected' : '' }}>
            Batal
        </option>
    </select>

    <label>Catatan</label>
    <textarea
        class="form-control mb-3"
        name="catatan"
    >{{ $jadwal->catatan }}</textarea>

    <button
        class="btn btn-success"
    >
        Update
    </button>

</form>
```

</div>

@endsection
