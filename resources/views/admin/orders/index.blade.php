
@extends('layouts.admin')

@section('title', 'Daftar Transaksi')

@section('content')
    <div class="container">
        <h1>Daftar Transaksi</h1>

        <form method="GET" action="{{ route('admin.orders.index') }}">
            <input
                type="text"
                name="q"
                placeholder="Cari kode pesanan atau pelanggan"
                value="{{ request('q') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                @foreach (['pending', 'confirmed', 'processed', 'shipped', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ strtoupper($status) }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Cari</button>
        </form>

        <br>

        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->code }}</td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>{{ $order->ordered_at?->format('d-m-Y H:i') ?? '-' }}</td>
                        <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td>{{ strtoupper($order->status) }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <br>

        {{ $orders->links() }}
    </div>
@endsection