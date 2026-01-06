<html>
    <head>
        <litle>Portofolio</litle>
        <link rel="stylesheet" href="style.css" />
        <meta charset="UTF-8">
        <Meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <header>
            <h1>Ayu Safitri</h1>
            <p>Mahasiswa Universitas Muhammadiyah Bone | Prodi Teknologi Pendidikan | Semester 5</p>
        </header>
        <nav>
            <ul>
                <li><a href="#">Tentang Saya</a></li>
                <li><a href="#">Artikel</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>
        </nav>

        <div class="interaksi">
            <button id="themeBtn">Ubah Warna Tema</button>
            <button id="greetBtn">Sapa Saya</button>
            <p id="greeting"></p>
        </div>

        <main>
            <article>
                <header>
                    <h2>Tentang Saya</h2>
                    <p>Oleh Ayu Safitri - 24 oktober 2025</p>
                </header>

                <p>Halo! Saya Ayu Safitri, mahasiswa Universitas Muhammadiyah Bone 
                dari Program Studi Teknologi Pendidikan semester 5.
                Saya memiliki ketertarikan pada dunia desain pembelajaran, fotografi, serta pengembangan media digital yang interaktif dan edukatif.</p>

                <figure>
                    <img src="fotoAyu.jpg" alt="Ilustrasi Web semantik" width="150" >
                    <figcaption>Ayu Safitri | Nim :23690101072</figcaption>
                </figure>
                <footer>
                    <p>Tags: <a href="#">My Portofolio</a></p>
                </footer>
            </article>

            <article>
                <header>
                    <h2>Fakta Singkat</h2>
                    <p>Oleh Ayu Safitri - 14 November 2025</p>
                </header>
                <p><ul>
                    <li>Suka mendesain menggunakan Canva </li>
                    <li>Gemar foto-foto dan dokumentasi kegiatan 📸</li>
                </ul></p>
            </article>

            <section id="keahlian">

            <article> <h2>Keahlian</h2>
                <li>Desain Grafis</li> 
                    <p> Mampu membuat desain visual yang menarik menggunakan Canva dan CorelDraw.</p>
          
                <li>Media Pembelajaran</li>
                    <p>
                    Bisa merancang dan mengembangkan media pembelajaran berbasis digital,
                    seperti video edukasi, presentasi interaktif, dan modul pembelajaran berbasis proyek.
                    </p>
            </article>

            </section>

            <aside>
                <h3>Artikel Lain</h3>
                <ul>
                    <li><a href="#">Cara pakai flexbox</a></li>
                    <li><a href="#">Mengenal CSS Grid</a></li>
                    
                </ul>
                
            </aside>
        </main>
        <section>
            <h2>Galeri proyek</h2>
            <div class="Grid-container">
                <div class="item">Gambar 1</div>
                <div class="item">Gambar 2</div>
                <div class="item">Gambar 3</div>
                <div class="item">Gambar 4</div>
            </div>
        </section>

        <section id="kontak-form">
            <h2>Hubungi Saya</h2>

            <form action="process.php" method="POST">
                <label>Nama</label><br>
                <input type="text" name="name" required><br><br>

                <label>Pesan</label><br>
                <textarea name="message" required></textarea><br><br>

                <button type="submit">Kirim Pesan</button>
            </form>
        </section>
      
        <footer id="kontak">
            <p>2025 Ayu Safitri | Mahasiswa Universitas Muhammadiyah Bone</p>
            <p>Email: <a href="safitriyuu444@gmail.com">safitriyuu444@gmail.com</a></p>
            <p>Media Sosial:
                <a href="https://www.instagram.com/_4yusafitri15?igsh=d3pzMjRiMGI3ZWp0">Instagram</a> |
                <a href="https://www.tiktok.com/@4youu_07?_r=1&_t=ZS=91ilaqj6t2T">TikTok</a>
            </p>
            <p>&copy; 2025 Belajar Web</p>
        </footer>
        <script src="script.js"></script>
    </body>
</html>