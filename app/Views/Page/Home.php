<?=$this->extend('layout/template'); ?>

<?=$this->section('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Hafizh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Q6E6o+oR05C5mWJ0rA7yNwx64AMCMFRqv6I1vR+oEIRYOqNIr5iQ9mVPzS9UUGQjI" crossorigin="anonymous">
    <style>
        /* Menjaga ukuran gambar agar tidak gepeng */
        .card-img-top {
            height: 400px; /* Atur tinggi sesuai kebutuhan */
            object-fit: cover; /* Pastikan gambar proporsional */
        }
        .card {
            height: 100%; /* Pastikan card menyesuaikan tinggi isi */
        }
    </style>
</head>
<body>
    <header class="bg-primary text-white text-center py-4">
        <h1>Selamat Datang Di Website Film Hafizh</h1>
        <p class="lead">Menampilkan film-film terpopuler</p>
    </header>

    <main class="container my-5">
        <!-- Film terlaris -->
        <h2 class="text-center text-primary mb-4">Film Pilihan</h2>
        <div class="row mb-5">
            <!-- Film 1: Agak Laen -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="https://upload.wikimedia.org/wikipedia/id/0/01/Poster_Agak_Laen_%282024%29.jpg" class="card-img-top img-fluid" alt="Agak Laen">
                    <div class="card-body">
                        <h5 class="card-title">Agak Laen</h5>
                        <p class="card-text">Film komedi yang menghadirkan situasi absurd namun penuh makna. Cocok untuk hiburan keluarga!</p>
                        <a href="#" class="btn btn-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- Film 2: KKN di Desa Penari -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="https://upload.wikimedia.org/wikipedia/id/b/b7/KKN_di_Desa_Penari.jpg" class="card-img-top img-fluid" alt="KKN di Desa Penari">
                    <div class="card-body">
                        <h5 class="card-title">KKN di Desa Penari</h5>
                        <p class="card-text">Film horor fenomenal berdasarkan kisah nyata yang mengungkap misteri di sebuah desa terpencil.</p>
                        <a href="#" class="btn btn-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- Film 3: Tarot -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcRJq280l8AhyKCqTBX9svQm46oJvfuXd6Tfvpf3uNiYmOBMzDaO" class="card-img-top img-fluid" alt="Tarot">
                    <div class="card-body">
                        <h5 class="card-title">Tarot</h5>
                        <p class="card-text">Kisah misterius seputar kartu tarot yang membawa pesan gelap dan menegangkan.</p>
                        <a href="#" class="btn btn-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Film populer lainnya -->
        <h2 class="text-center text-primary mb-4">Film Terpopuler</h2>
        <div id="filmCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            <!-- Carousel content -->
            <div class="carousel-inner">
                <!-- Card 1 -->
                <div class="carousel-item active">
                    <div class="d-flex justify-content-center">
                        <div class="card" style="width: 18rem;">
                            <img src="https://upload.wikimedia.org/wikipedia/id/thumb/e/e1/Pengabdi_Setan_poster.jpg/220px-Pengabdi_Setan_poster.jpg" class="card-img-top img-fluid" alt="Pengabdi Setan">
                            <div class="card-body">
                                <h5 class="card-title">Pengabdi Setan</h5>
                                <p class="card-text">Film horor Indonesia yang menghadirkan kisah menegangkan dan penuh misteri.</p>
                                <a href="#" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="carousel-item">
                    <div class="d-flex justify-content-center">
                        <div class="card" style="width: 18rem;">
                            <img src="https://upload.wikimedia.org/wikipedia/id/e/e3/Yowis_Ben_2.jpg" class="card-img-top img-fluid" alt="Yowis Ben">
                            <div class="card-body">
                                <h5 class="card-title">Yowis Ben</h5>
                                <p class="card-text">Kisah komedi dan drama anak muda dalam mengejar cita-cita dan cinta.</p>
                                <a href="#" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="carousel-item">
                    <div class="d-flex justify-content-center">
                        <div class="card" style="width: 18rem;">
                            <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcTrV27_aI1f2xj7b3_orUITYukDmnhr6IRpKy6YRBw0zoz9ZGylb6-OUge199S10nBwCb-_ag" class="card-img-top img-fluid" alt="Dilan 1991">
                            <div class="card-body">
                                <h5 class="card-title">Dilan 1991</h5>
                                <p class="card-text">Melanjutkan kisah cinta remaja Dilan dan Milea yang penuh emosi dan nostalgia.</p>
                                <a href="#" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#filmCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#filmCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2024 Website Film Hafizh. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>
<?=$this->Endsection(); ?>
