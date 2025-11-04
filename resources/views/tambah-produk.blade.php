<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .offcanvas-body {
            padding: 0;
        }
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-nav li {
            border-bottom: 1px solid #e9ecef;
        }
        .sidebar-nav a {
            display: block;
            padding: 15px 20px;
            color: #6c757d;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .sidebar-nav a:hover {
            background-color: #f8f9fa;
            color: #212529;
        }
        .search-section {
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">UTS Laravel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <!-- Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasSidebarLabel">UTS Laravel</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="sidebar-nav">
                <li><a href="/">Home</a></li>
                <li><a href="/produk">Produk</a></li>
            </ul>
            <div class="search-section">
                <form class="d-flex">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mt-4">
        <h1 class="mb-4">Form Tambah Produk</h1>

        <div class="card">
            <div class="card-body">
                <form action="/produk/tambah" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="kode" class="form-label">Kode Produk</label>
                            <input type="text" class="form-control" id="kode" name="kode" placeholder="Input Kode Produk" required>
                        </div>
                        <div class="col-md-4">
                            <label for="nama" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Input Nama Produk" required>
                        </div>
                        <div class="col-md-4">
                            <label for="jenis" class="form-label">Jenis Produk</label>
                            <select class="form-select" id="jenis" name="jenis" required>
                                <option value="" selected disabled>Pilih Produk</option>
                                <?php
                                // Data jenis produk menggunakan array
                                $jenisProduk = ['Pilih Produk', 'Alat tulis', 'Elektronik', 'Sembako'];
                                
                                // Menampilkan option menggunakan perulangan FOR
                                for ($i = 1; $i < count($jenisProduk); $i++) {
                                    echo "<option value='" . $jenisProduk[$i] . "'>" . $jenisProduk[$i] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga" name="harga" placeholder="Input Harga" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>