<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        /* Style untuk offcanvas sidebar */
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
        /* Style untuk header section - background putih */
        .header-section {
            background-color: #ffffff;
            padding: 20px 0;
        }
        /* Warna tabel disesuaikan dengan gambar */
        .table-header {
            background-color: #b8d4f1 !important;
        }
        .table-header th {
            background-color: #b8d4f1 !important;
        }
        .table-row {
            background-color: #d6e9f8 !important;
        }
        .table-row td {
            background-color: #d6e9f8 !important;
        }
        tbody tr {
            background-color: #d6e9f8 !important;
        }
        .table-bordered {
            border: 1px solid #a0c4e8;
        }
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #a0c4e8;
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

    <!-- Header Section (Di luar navbar) -->
    <div class="header-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Halaman Produk</h1>
                <a href="/produk/tambah" class="btn btn-primary">Tambah Produk</a>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container mt-4">
        <!-- Tabel Produk -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-header">
                    <tr>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Jenis Produk</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class='table-row'>
                        <td>BRG001</td>
                        <td>Pena</td>
                        <td>Alat tulis</td>
                        <td>20.000</td>
                    </tr>
                    <tr class='table-row'>
                        <td>BRG002</td>
                        <td>Buku</td>
                        <td>Alat tulis</td>
                        <td>15.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>