<?=$this->extend('/layout/template'); ?>

<?=$this->section('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tentang Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Q6E6o+oR05C5mWJ0rA7yNwx64AMCMFRqv6I1vR+oEIRYOqNIr5iQ9mVPzS9UUGQjI" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Memastikan body mengisi seluruh tinggi layar */
        }
        .card {
            border-radius: 15px;
            overflow: hidden;
        }
        .card img {
            object-fit: cover;
            height: 100%;
        }
        footer {
            background-color: #343a40;
            margin-top: auto; /* Memastikan footer berada di bawah */
        }
        footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <!-- Card yang dipusatkan -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0">
                    <div class="row g-0">
                        <!-- Gambar card -->
                        <div class="col-md-4">
                            <img src="https://png.pngtree.com/png-vector/20190816/ourmid/pngtree-film-logo-design-template-vector-isolated-illustration-png-image_1693431.jpg" class="img-fluid" alt="Gambar Card">
                        </div>
                        <!-- Isi card -->
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Tentang Kami</h5>
                                <p class="card-text">Kami adalah platform film yang bertujuan untuk memberikan informasi menarik dan inspiratif mengenai dunia perfilman kepada Anda. Dengan desain modern dan konten berkualitas, kami berkomitmen untuk memenuhi kebutuhan Anda dengan pengalaman menonton yang memuaskan.</p>
                                <p class="card-text text-muted"><small>Terakhir diperbarui 3 menit yang lalu</small></p>
                                <a href="#" class="btn btn-primary">Pelajari Lebih Lanjut</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-white text-center py-3">
        <p>&copy; 2024 Halaman Tentang Kami. All Rights Reserved.</p>
        <p>Dibuat dengan <span class="text-danger">&hearts;</span> oleh Tim Kami</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>
<?=$this->Endsection(); ?>
