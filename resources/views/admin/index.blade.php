<!DOCTYPE html>
<html>

<head>
    <title>Halaman Admin - Kelola Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container p-5 d-flex justify-content-center align-items-center flex-column">
        <h1 class="my-5">Daftar Pesanan Masuk</h1>
        <a href="/order" class="btn btn-success mb-4">Tambah Pesanan Baru</a>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Nama Pemesan</th>
                    <th>Nomor WA</th>
                    <th>Email</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $order->nama_pemesan }}</td>
                        <td>{{ $order->nomor_wa }}</td>
                        <td>{{ $order->email }}</td>
                        <td>{{ $order->nama_produk }}</td>
                        <td>{{ $order->jumlah }}</td>
                        <td>
                            <span
                                class="badge bg-{{ $order->status == 'baru' ? 'primary' : ($order->status == 'diproses' ? 'warning' : 'success') }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td>{{ $order->created_at }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('orders.edit', $order->id) }}"
                                    class="btn btn-warning btn-sm text-white">
                                    Edit
                                </a>

                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
