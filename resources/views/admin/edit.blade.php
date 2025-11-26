<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-5">

    <div class="container">
        <div class="card shadow-sm col-md-8 mx-auto rounded-4">
            <div class="card-header bg-white rounded-top-4 py-3 border-0">
                <h4 class="mb-0 fw-semibold">Edit Pesanan #{{ $order->id }}</h4>
            </div>
            <div class="card-body p-4">

                <form action="{{ route('orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control shadow-sm"
                            value="{{ $order->nama_pemesan }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nomor WA</label>
                            <input type="text" name="nomor_wa" class="form-control shadow-sm"
                                value="{{ $order->nomor_wa }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control shadow-sm"
                                value="{{ $order->email }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control shadow-sm"
                                value="{{ $order->nama_produk }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control shadow-sm"
                                value="{{ $order->jumlah }}" required>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-4">
                        <label class="form-label fw-bold">Status Pesanan</label>
                        <select name="status" class="form-select border-primary shadow-sm">
                            <option value="baru" {{ $order->status == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses
                            </option>
                            <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Simpan Perubahan</button>
                        <a href="/" class="btn btn-secondary px-4 py-2 fw-semibold">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>

</html>
