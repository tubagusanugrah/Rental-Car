@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4">📑 Laporan Denda Rental</h2>

        <div class="card shadow-lg rounded">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Mobil</th>
                            <th>Terlambat (jam)</th>
                            <th>Denda</th>
                            <th>Status Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fines as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->transaction->invoice_number }}</td>
                                <td>{{ $item->transaction->user->name }}</td>
                                <td>{{ $item->car->name }}</td>
                                <td>{{ $item->late_hours }} jam</td>
                                <td class="text-danger fw-bold">
                                    Rp{{ number_format($item->fine_amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if ($item->fine_paid)
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Tidak ada data denda 🚀</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
