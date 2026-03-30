<?php
require_once 'config.php';
requireLogin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keindahan Bunga - Lily of the Valley, Gerbera, Peony, dan Lilies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Keindahan Bunga</h1>
        <p>Menjelajahi Pesona Lily of the Valley, Gerbera, Peony, dan Lilies</p>
        <div class="user-info">
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#jenis">Jenis Bunga</a></li>
            <li><a href="#perawatan">Tips Perawatan</a></li>
            <li><a href="#formulir">Formulir</a></li>
            <li><a href="#favorit">Daftar Favorit</a></li>
        </ul>
    </nav>

    <main>
        <section id="beranda">
            <h2>Selamat Datang di Dunia Bunga</h2>
            <article>
                <p>Website ini akan membawa Anda menjelajahi keindahan tiga bunga istimewa: Lily of the Valley yang elegan, Gerbera yang ceria, dan Lilies yang mempesona. Temukan informasi menarik tentang karakteristik, makna, dan cara merawat bunga-bunga cantik ini.</p>
            </article>
        </section>

        <section id="jenis">
            <h2>Jenis-Jenis Bunga Istimewa</h2>
            
            <div class="flowers-grid">
                <div class="flower-container fade-in">
                    <figure class="image-container">
                        <img src="gambar/valley.jpg" alt="Lily of the Valley">
                        <figcaption>Lily of the Valley - Bunga berbentuk lonceng</figcaption>
                    </figure>
                    <article>
                        <h3>Lily of the Valley</h3>
                        <p>Lily of the Valley (Convallaria majalis) adalah bunga musim semi yang elegan dengan bentuk lonceng kecil berwarna putih. Bunga ini dikenal dengan aroma harumnya yang khas dan sering dikaitkan dengan kesucian, kerendahan hati, dan kebahagiaan.</p>
                        <details>
                            <summary>Fakta Menarik tentang Lily of the Valley</summary>
                            <p>Lily of the Valley adalah bunga nasional Finlandia dan bunga tradisional yang diberikan pada perayaan May Day. Meskipun cantik, seluruh bagian tanaman ini beracun jika tertelan.</p>
                        </details>
                        <button class="add-favorite" data-flower="Lily of the Valley">Tambahkan ke Favorit</button>
                    </article>
                </div>
                
                <div class="flower-container fade-in">
                    <figure class="image-container">
                        <img src="gambar/gerbera.jpg" alt="Gerbera">
                        <figcaption>Gerbera - Bunga cerah dan berwarna-warni</figcaption>
                    </figure>
                    <article>
                        <h3>Gerbera</h3>
                        <p>Gerbera adalah bunga yang ceria dan berwarna-warni, dikenal dengan kelopaknya yang besar dan mencolok. Bunga ini tersedia dalam berbagai warna cerah seperti merah, kuning, oranye, pink, dan putih, menjadikannya pilihan populer untuk karangan bunga.</p>
                        <details>
                            <summary>Fakta Menarik tentang Gerbera</summary>
                            <p>Gerbera adalah bunga kelima paling populer di dunia setelah mawar, anyelir, krisan, dan tulip. Bunga ini dinamai berdasarkan nama ahli botani Jerman, Traugott Gerber.</p>
                        </details>
                        <button class="add-favorite" data-flower="Gerbera">Tambahkan ke Favorit</button>
                    </article>
                </div>
                
                <div class="flower-container fade-in">
                    <figure class="image-container">
                        <img src="gambar/lilies.jpg" alt="Lilies">
                        <figcaption>Lilies - Bunga elegan dengan kelopak besar</figcaption>
                    </figure>
                    <article>
                        <h3>Lilies</h3>
                        <p>Lilies adalah bunga yang elegan dan mempesona dengan kelopak besar yang sering memiliki bintik-bintik. Bunga ini melambangkan kemurnian, pembaruan, dan transisi. Lilies tersedia dalam berbagai warna termasuk putih, pink, oranye, dan kuning.</p>
                        <details>
                            <summary>Fakta Menarik tentang Lilies</summary>
                            <p>Lilies adalah salah satu bunga tertua yang dibudidayakan, dengan bukti penanaman sejak 3.000 tahun yang lalu. Beberapa jenis lilies dapat tumbuh hingga setinggi 2 meter dan memiliki aroma yang sangat harum.</p>
                        </details>
                        <button class="add-favorite" data-flower="Lilies">Tambahkan ke Favorit</button>
                    </article>
                </div>
            </div>
        </section>

        <section id="perawatan">
            <h2>Tips Perawatan Bunga</h2>
            <div class="care-tips">
                <article>
                    <h3>Cara Memotong Bunga</h3>
                    <p>Untuk menjaga kesegaran bunga potong, pastikan untuk memotong batang secara diagonal, mengganti air secara teratur, dan menjauhkannya dari sinar matahari langsung serta buah-buahan yang menghasilkan gas etilen.</p>
                </article>
                
                <article>
                    <h3>Pemupukan yang Tepat</h3>
                    <p>Gunakan pupuk yang sesuai dengan jenis bunga Anda. Umumnya, bunga membutuhkan pupuk dengan kandungan fosfor tinggi untuk mendukung pembungaan. Berikan pupuk secara teratur selama musim tanam.</p>
                </article>

                <article>
                    <h3>Perawatan Khusus Lilies</h3>
                    <p>Lilies membutuhkan tanah yang dikeringkan dengan baik dan sinar matahari penuh hingga parsial. Singkirkan benang sari untuk mencegah serbuk sari menodai kelopak bunga. Setelah berbunga, biarkan daun mati secara alami untuk menyimpan energi.</p>
                </article>
            </div>
        </section>

        <section id="formulir">
            <h2>Formulir Pertanyaan tentang Bunga</h2>
            <div class="form-section">
                <form id="flower-form">
                    <div class="form-group">
                        <label for="name">Nama Lengkap:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="flower-type">Jenis Bunga yang Ditanyakan:</label>
                        <select id="flower-type" name="flower-type" required>
                            <option value="">-- Pilih Jenis Bunga --</option>
                            <option value="lily-of-the-valley">Lily of the Valley</option>
                            <option value="gerbera">Gerbera</option>
                            <option value="lilies">Lilies</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="question">Pertanyaan Anda:</label>
                        <textarea id="question" name="question" required></textarea>
                    </div>
                    
                    <button type="submit">Kirim Pertanyaan</button>
                </form>
            </div>
        </section>

        <section id="favorit" class="favorites-section">
            <h2>Daftar Bunga Favorit Saya</h2>
            <p>Berikut adalah daftar bunga favorit yang telah Anda pilih:</p>
            <ul class="favorites-list" id="favorites-list">
                <?php
                // Load favorites from database
                $user_id = getUserId();
                $favorites_sql = "SELECT flower_name FROM favorites WHERE user_id = ? ORDER BY created_at DESC";
                $favorites_stmt = $conn->prepare($favorites_sql);
                $favorites_stmt->bind_param("i", $user_id);
                $favorites_stmt->execute();
                $favorites_result = $favorites_stmt->get_result();
                
                if ($favorites_result->num_rows === 0) {
                    echo '<li>Belum ada bunga favorit. Tambahkan beberapa bunga!</li>';
                } else {
                    while ($row = $favorites_result->fetch_assoc()) {
                        echo '<li>' . htmlspecialchars($row['flower_name']) . 
                             ' <button class="remove-favorite" data-flower="' . htmlspecialchars($row['flower_name']) . '">Hapus</button></li>';
                    }
                }
                ?>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Keindahan Bunga. Semua Hak Dilindungi.</p>
        <p>Website dibuat dengan penuh cinta untuk para pecinta bunga.</p>
    </footer>

    <div id="notification" class="notification"></div>

    <script src="script.js"></script>
</body>
</html>