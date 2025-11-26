<!DOCTYPE html>
<html>

<head>
    <title>Form Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>


<body>
    <div class="container p-5 d-flex justify-content-center align-items-center flex-column">
        <h1 class="my-5">Form Pemesanan Produk</h1>

        <div class="card w-50 mx-auto">
            <div class="card-body">
                <div id="alert-box" class="alert alert-success d-none"></div>
                <form id="orderForm">
                    <div class="mb-3">
                        <label>Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nomor WA</label>
                        <input type="text" name="nomor_wa" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Kirim Pesanan</button>
                    <a href="/" class="btn btn-secondary px-4 py-2 fw-semibold">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('orderForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            let response = await fetch('/api/orders', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            });

            let result = await response.json();

            if (response.ok) {
                let alertBox = document.getElementById('alert-box');
                alertBox.classList.remove('d-none');
                alertBox.innerText = "Sukses! " + result.message;
                this.reset();
            } else {
                alert('Gagal mengirim pesanan');
            }
        });
    </script>
</body>

</html>
