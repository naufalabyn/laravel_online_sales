@extends('layouts.app')

@section('title', $order->code)

@section('content')
    <h1>Detail Pesanan {{ $order->code }}</h1>

    {{-- Informasi Utama & Validasi Jika Pending --}}
    <div class="card">
        <p>Status: <strong>{{ strtoupper($order->status) }}</strong></p>
        <p>Penerima: {{ $order->recipient_name }} | {{ $order->phone }}</p>
        <p>Alamat: {{ $order->address }}</p>
        <p>
            Pengiriman:
            {{ $order->shipping_courier }}
            {{ $order->shipping_service }} -
            {{ $order->shipping_eta }}
        </p>

        @if ($order->status === 'pending')
            <hr>
            <form
                method="POST"
                action="{{ route('admin.orders.confirm', $order) }}"
                onsubmit="return confirm('Apakah Anda yakin ingin memvalidasi pesanan ini?')"
            >
                @csrf
                @method('PATCH')
                <button type="submit" class="btn">
                    Validasi Pesanan
                </button>
            </form>
        @endif
    </div>

    {{-- Tabel Item Pesanan --}}
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp{{ number_format($item->price, 2, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp{{ number_format($item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Ringkasan Harga --}}
    <div class="card" style="margin-top: 16px">
        <p>Subtotal: Rp{{ number_format($order->subtotal, 2, ',', '.') }}</p>
        <p>Ongkir: Rp{{ number_format($order->shipping_cost, 2, ',', '.') }}</p>
        <h3>Total: Rp{{ number_format($order->grand_total, 2, ',', '.') }}</h3>
    </div>

    {{-- Blok Aksi Admin --}}
    <div class="card">
        <h3>Aksi Admin</h3>

        {{-- Validasi pesanan (jika status pending) --}}
        @if ($order->status === 'pending')
            <form method="POST"
                  action="{{ route('admin.orders.confirm', $order) }}"
                  style="display:inline"
                  onsubmit="return confirm('Validasi pesanan ini?')">
                @csrf
                @method('PATCH')
                <button class="btn" type="submit">
                    Validasi Pesanan
                </button>
            </form>
        @endif

        {{-- Batalkan pesanan dan kembalikan stok (Hanya untuk pending & confirmed) --}}
        @if (in_array($order->status, ['pending', 'confirmed']))
            <form method="POST"
                  action="{{ route('admin.orders.cancel', $order) }}"
                  style="display:inline"
                  onsubmit="return confirm('Batalkan pesanan dan kembalikan stok?')">
                @csrf
                @method('PATCH')
                <button class="btn btn-danger" type="submit">
                    Batalkan & Kembalikan Stok
                </button>
            </form>
        @endif

        {{-- Tombol khusus untuk menguji penolakan pembatalan --}}
@if ($order->status === 'completed')
    <form method="POST"
          action="{{ route('admin.orders.cancel', $order) }}"
          style="margin-top: 10px;"
          onsubmit="return confirm('Uji pembatalan order completed?')">
        @csrf
        @method('PATCH')

        <button class="btn btn-danger" type="submit">
            Uji Penolakan Pembatalan
        </button>
    </form>
@endif
        {{-- Perubahan status bertahap --}}
        @if (in_array($order->status, ['confirmed', 'processed', 'shipped']))
            <form method="POST"
                  action="{{ route('admin.orders.status', $order) }}"
                  class="row"
                  style="margin-top: 10px;">
                @csrf
                @method('PATCH')

                <select name="status">
                    @if ($order->status === 'confirmed')
                        <option value="processed">Processed</option>
                    @elseif ($order->status === 'processed')
                        <option value="shipped">Shipped</option>
                    @elseif ($order->status === 'shipped')
                        <option value="completed">Completed</option>
                    @endif
                </select>

                <button class="btn" type="submit">
                    Update Status
                </button>
            </form>
        @endif
    </div>
@endsection