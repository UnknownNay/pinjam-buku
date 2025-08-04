<?php
// ====================================================================
// Bagian 1: KONEKSI DAN PENGAMBILAN DATA DARI DATABASE
// ====================================================================

// Sertakan file koneksi database.
require_once 'koneksi.php';

// Variabel untuk menyimpan data buku dan review
$data_buku = null;
$reviews = [];
$average_rating = 0;
$total_ratings = 0;

// Cek apakah parameter 'id' ada di URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_buku = $_GET['id'];

    // --- Menggunakan Prepared Statements untuk mencegah SQL Injection ---
    
    // Query untuk mengambil data detail buku
    $query_buku = "SELECT * FROM buku WHERE id_buku = ?";
    $stmt_buku = $conn->prepare($query_buku);
    $stmt_buku->bind_param("i", $id_buku);
    $stmt_buku->execute();
    $result_buku = $stmt_buku->get_result();

    // Cek apakah buku ditemukan
    if ($result_buku && $result_buku->num_rows > 0) {
        $data_buku = $result_buku->fetch_assoc();

        // Query untuk mengambil semua review dan rating
        $query_review = "SELECT user_name, rating, komentar FROM review WHERE id_buku = ? ORDER BY tanggal_review DESC";
        $stmt_review = $conn->prepare($query_review);
        $stmt_review->bind_param("i", $id_buku);
        $stmt_review->execute();
        $result_review = $stmt_review->get_result();

        // Ambil data review dan hitung rata-rata rating
        if ($result_review && $result_review->num_rows > 0) {
            $total_ratings = $result_review->num_rows;
            $sum_ratings = 0;

            while ($row = $result_review->fetch_assoc()) {
                $reviews[] = $row;
                $sum_ratings += $row['rating'];
            }
            // Hitung rata-rata
            $average_rating = round($sum_ratings / $total_ratings, 1);
        }
        
        $stmt_review->close();
    }
    
    $stmt_buku->close();
    $conn->close();

} else {
    // Jika tidak ada ID buku di URL atau tidak valid
    echo "<p style='text-align:center; padding:2rem;'>ID buku tidak ditemukan. Silakan kembali ke halaman utama.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($data_buku['judul_buku'] ?? 'Buku Tidak Ditemukan'); ?> | Web Peminjaman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS untuk styling halaman */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 2rem 0;
            background-color: #f4f7f9;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .book-header {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            background-color: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            align-items: flex-start;
        }
        
        .book-cover {
            flex-shrink: 0;
            width: 250px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            max-width: 100%;
            height: auto;
        }

        .book-info {
            flex-grow: 1;
        }

        .book-info h1 {
            margin-top: 0;
            font-size: 2.5rem;
            color: #2c3e50;
        }
        
        .rating-availability {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 1rem;
        }

        .rating {
            display: flex;
            align-items: center;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .rating .stars {
            color: #f39c12;
            margin-right: 0.5rem;
        }
        
        .availability {
            font-weight: bold;
        }

        .availability.available {
            color: #27ae60;
        }

        .availability.unavailable {
            color: #e74c3c;
        }
        
        .read-button {
            display: inline-block;
            background-color: #3498db;
            color: #fff;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.2s ease-in-out;
            margin-top: 1rem;
        }

        .read-button:hover {
            background-color: #2980b9;
        }
        
        /* Tambahan styling untuk tombol yang nonaktif */
        .read-button.disabled {
            background-color: #bdc3c7;
            cursor: not-allowed;
        }
        
        /* Styling bagian data buku */
        .book-details {
            margin-top: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            background-color: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .detail-item strong {
            display: block;
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        
        /* Styling deskripsi singkat */
        .book-description {
            margin-top: 2rem;
            background-color: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .book-description h2 {
            margin-top: 0;
            color: #2c3e50;
            font-size: 1.8rem;
        }
        
        /* Styling bagian review */
        .book-reviews {
            margin-top: 2rem;
        }

        .book-reviews h2 {
            color: #2c3e50;
            font-size: 1.8rem;
        }

        .review-card {
            background-color: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 1rem;
        }

        .review-card .user-info {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .review-card .review-rating {
            color: #f39c12;
            margin-bottom: 0.5rem;
        }
        
        /* Media Queries untuk responsivitas */
        @media (max-width: 768px) {
            .book-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            
            .book-info h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- ==================================================================== -->
        <!-- Bagian 2: TAMPILAN HTML DENGAN DATA DINAMIS DARI PHP -->
        <!-- ==================================================================== -->

        <?php if ($data_buku) : ?>

        <!-- Bagian header buku (Cover, Judul, Rating, Ketersediaan, dan tombol Baca Sekarang) -->
        <section class="book-header">
            <!-- Asumsi folder covers berada di 'assets/covers/' -->
            <img class="book-cover" src="assets/covers/<?php echo htmlspecialchars($data_buku['cover_file']); ?>" alt="Cover Buku">
            
            <div class="book-info">
                <h1><?php echo htmlspecialchars($data_buku['judul_buku']); ?></h1>
                
                <div class="rating-availability">
                    <div class="rating">
                        <span class="stars">
                            <?php 
                                for ($i = 0; $i < floor($average_rating); $i++) echo '&#9733;';
                                for ($i = 0; $i < (5 - floor($average_rating)); $i++) echo '&#9734;';
                            ?>
                        </span>
                        <?php echo $average_rating; ?>/5
                        (<?php echo $total_ratings; ?> ratings)
                    </div>
                    <?php if ($data_buku['stok_tersedia'] > 0) : ?>
                        <div class="availability available">Tersedia</div>
                    <?php else : ?>
                        <div class="availability unavailable">Tidak Tersedia</div>
                    <?php endif; ?>
                </div>
                
                <!-- Tombol "Baca Sekarang" -->
                <!-- Tombol ini sekarang memeriksa stok dan keberadaan file_pdf -->
                <?php 
                    $can_read = ($data_buku['stok_tersedia'] > 0 && !empty($data_buku['file_pdf']));
                    $button_class = "read-button " . ($can_read ? "" : "disabled");
                    $button_href = $can_read ? "baca_pdf.php?id=" . htmlspecialchars($data_buku['id_buku']) : "#";
                ?>
                <a href="<?php echo $button_href; ?>" class="<?php echo $button_class; ?>" <?php if (!$can_read) echo 'onclick="return false;"'; ?> target="_blank">Baca Sekarang</a>

            </div>
        </section>

        <!-- Bagian Data Buku -->
        <section class="book-details">
            <div class="detail-item">
                <strong>Penerbit</strong>
                <span><?php echo htmlspecialchars($data_buku['penerbit']); ?></span>
            </div>
            <div class="detail-item">
                <strong>Tanggal Terbit</strong>
                <span><?php echo htmlspecialchars($data_buku['tanggal_terbit']); ?></span>
            </div>
            <div class="detail-item">
                <strong>ISBN</strong>
                <span><?php echo htmlspecialchars($data_buku['isbn']); ?></span>
            </div>
            <div class="detail-item">
                <strong>Bahasa</strong>
                <span><?php echo htmlspecialchars($data_buku['bahasa']); ?></span>
            </div>
        </section>

        <!-- Bagian Deskripsi Singkat -->
        <section class="book-description">
            <h2>Deskripsi Singkat</h2>
            <p><?php echo nl2br(htmlspecialchars($data_buku['deskripsi_singkat'])); ?></p>
        </section>

        <!-- Bagian Review Buku -->
        <section class="book-reviews">
            <h2>Review (<?php echo $total_ratings; ?>)</h2>
            <?php if (!empty($reviews)) : ?>
                <?php foreach ($reviews as $review) : ?>
                    <div class="review-card">
                        <div class="user-info"><?php echo htmlspecialchars($review['user_name']); ?></div>
                        <div class="review-rating">
                            <?php 
                                for ($i = 0; $i < $review['rating']; $i++) echo '&#9733;';
                                for ($i = 0; $i < (5 - $review['rating']); $i++) echo '&#9734;';
                            ?>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($review['komentar'])); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>Belum ada review untuk buku ini.</p>
            <?php endif; ?>
        </section>

        <?php else : ?>
            <p>Buku dengan ID ini tidak ditemukan.</p>
        <?php endif; ?>
        
    </div>

</body>
</html>
