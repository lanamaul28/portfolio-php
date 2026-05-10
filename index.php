<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Maulana</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">

    <nav class="navbar">

        <div class="logo">
            Maulana.
        </div>

        <div class="menu">
            <a href="#">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
        </div>

    </nav>

    <section class="hero">

        <div class="hero-text">

            <h1>
                Halo, Saya <span>Maulana</span>
            </h1>

            <p>
                Saya sedang belajar membuat website modern menggunakan
                PHP, HTML, dan CSS.
            </p>

            <a href="#" class="btn">
                Portfolio Saya
            </a>

        </div>

        <div class="hero-image">

            <img src="foto.jpg">

        </div>

    </section>

    <section class="section" id="about">

        <h2 class="title">
            Tentang Saya
        </h2>

        <div class="card">

            <p>
                Website ini dibuat untuk tugas portfolio PHP
                dan sudah online menggunakan Railway.
            </p>

            <br>

            <?php

                date_default_timezone_set("Asia/Jakarta");

                echo "Waktu sekarang : ";
                echo date("d-m-Y H:i:s");

            ?>

        </div>

    </section>

    <section class="section" id="skills">

        <h2 class="title">
            Skills
        </h2>

        <div class="skills">

            <div class="skill-card">

                <h3>PHP</h3>

                <p>
                    Membuat website dinamis menggunakan PHP Native.
                </p>

            </div>

            <div class="skill-card">

                <h3>HTML & CSS</h3>

                <p>
                    Membuat tampilan website modern dan responsive.
                </p>

            </div>

            <div class="skill-card">

                <h3>JavaScript</h3>

                <p>
                    Membuat interaksi dan animasi website.
                </p>

            </div>

        </div>

    </section>

    <footer>

        © <?php echo date("Y"); ?> Maulana Portfolio

    </footer>

</div>

</body>
</html>