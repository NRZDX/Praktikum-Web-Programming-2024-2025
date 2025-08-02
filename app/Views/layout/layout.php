<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naufal Fairuzaj - Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark container">
            <a class="navbar-brand logo" href="#">Naufal Fairuzaj</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section id="home" class="content-section">
            <div class="container">
                <h2>Home</h2>
                <p>Selamat datang di website portofolio saya. Silakan lihat-lihat!</p>
                <?= $this->renderSection('content') ?>
            </div>
        </section>

        <section id="about" class="content-section">
            <div class="container">
                <h2>About Me</h2>
                <p>Mahasiswa Fakultas Teknologi Industri Jurusan Informatika yang berasal dari kota Jepara. Memulai debut pendidikannya di Taman Kanak-kanak, melanjutkannya Madrasah Ibtidaiyah dan Madrasah Tsanawiyah yang ada di asal desanya, Blingoh. ia melanjutkan pendidikannya dari desanya ke desa Kajen di kota Pati untuk mendalami ilmu keagamaan. di desa Kajen ia belajar di Perguruan Islam Mathaliul Falah selama 5 tahun.</p>
            </div>
        </section>

        <section id="portfolio" class="content-section">
            <div class="container">
                <h2>Portfolio</h2>
                <p>Berikut adalah beberapa proyek yang pernah saya kerjakan.</p>
            </div>
        </section>

        <section id="contact" class="content-section">
            <div class="container">
                <h2>Contact</h2>
                <p>Anda bisa menghubungi saya melalui email gamertinggi@gmail.com</p>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> Naufal Fairuzaj. All rights reserved.</p>
        </div>
    </footer>

    <button id="backToTopBtn" title="Go to top">^</button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Back to top button script
        let mybutton = document.getElementById("backToTopBtn");
        window.onscroll = function() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                mybutton.style.display = "block";
            } else {
                mybutton.style.display = "none";
            }
        };
        mybutton.onclick = function() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>

</body>
</html>