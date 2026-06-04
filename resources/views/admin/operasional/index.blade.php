@extends('layouts.admin')

@section('content')
<div class="container-fluid px-3 py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Operasional Bank Sampah</h4>

        <a href="/admin/operasional/export-pdf" class="btn btn-danger btn-sm">
            Export PDF
        </a>
    </div>

    {{-- CARD SUMMARY --}}
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Pemasukan</h6>
                <h4 class="text-success">Rp {{ number_format($totalPemasukan) }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Pengeluaran</h6>
                <h4 class="text-danger">Rp {{ number_format($totalPengeluaran) }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Saldo</h6>
                <h4 class="text-primary">Rp {{ number_format($saldo) }}</h4>
            </div>
        </div>
    </div>

    {{-- FORM INPUT --}}
    <div class="card p-3 mb-3">
        <form method="POST" action="/admin/operasional">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <select name="tipe" class="form-control" required>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="text" name="keterangan" class="form-control" placeholder="Keterangan" required>
                </div>

                <div class="col-md-3">
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required>
                </div>

                <div class="col-md-2">
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="col-md-1">
                    <button class="btn btn-success w-100">+</button>
                </div>
            </div>
        </form>
    </div>

    {{-- GRAFIK --}}
    <div class="card p-3 mb-3">
        <canvas id="chartOperasional"></canvas>
    </div>

    {{-- TABLE --}}
    <div class="card p-3">
        <table class="table table-sm table-hover">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tipe</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->tanggal }}</td>
                    <td>
                        <span class="badge {{ $item->tipe == 'pemasukan' ? 'bg-success' : 'bg-danger' }}">
                            {{ $item->tipe }}
                        </span>
                    </td>
                    <td>{{ $item->keterangan }}</td>
                    <td>Rp {{ number_format($item->jumlah) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartOperasional');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Pemasukan', 'Pengeluaran'],
        datasets: [{
            data: [{{ $totalPemasukan }}, {{ $totalPengeluaran }}],
            backgroundColor: ['#16a34a', '#dc2626']
        }]
    }
});
</script>
@endsection