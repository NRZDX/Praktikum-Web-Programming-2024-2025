<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <title>Layouting</title>
</head>
<body>
    <div class="navbar">

    <div class="navbar-brand">
        <span class="name-small">Naufal</span>
    </div>

    <button class="navbar-toggler" id="navbarToggler">
        <i class="fas fa-bars"></i>
    </button>

        <div class="navbar-menu" id="navbarMenu">
            <div class="navbar-page">
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Portfolio</a></li>
                    <li><a href="#">Contact</a></li>
                    <li class="dropdown">
                        <a href="#" id="toggleSosmed">Contact</a>
                   
                        <div class="navbar-sosmed" id="sosmedDropdown">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-linkedin fa-lg"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram fa-lg"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-facebook fa-lg"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-square-whatsapp fa-lg"></i></a></li>
                            </ul>
                         </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="banner">
        <span class="name">Naufal Fairuzaj</span>
        <br>
        <span class="description">
            Mahasiswa Fakultas Teknologi Industri, Jurusan Teknik Informatika
        </span>
    </div>

    <?= $this->renderSection('content'); ?>
</body>
</html>
    <script>
        const toggler =document.getElementById('navbarToggler');
        const navbarMenu = document.getElementById('navbarMenu');
        const sosmedToggle = document.getElementById('toggleSosmed');
        const sosmedDropdown = document.getElementById('sosmedDropdown');

        toggler.addEventListener('click',() =>{
            navbarMenu.classList.toggle('active');
        });

        sosmedToggle.addEventListener('click', function(e) {
            e.preventDefault();
            sosmedDropdown.classList.toggle('show');
        });
    </script>