<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROG Ekspor Impor - Gaming Trade System</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect fill='%230a0e27' width='100' height='100'/><circle cx='50' cy='50' r='45' fill='%23ff0050' opacity='0.8'/><text x='50' y='60' font-size='60' fill='%23fff' text-anchor='middle' font-weight='bold'>⚡</text></svg>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #0d1117 100%);
            color: #fff;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background effect */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 0, 80, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 0, 80, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            z-index: 1;
        }

        /* Header Styling */
        .header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .header h1 {
            font-size: 3em;
            background: linear-gradient(45deg, #ff0050, #ff1744, #ff6e40);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(255, 0, 80, 0.5);
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 10px;
            animation: glow-pulse 3s ease-in-out infinite;
        }

        .header .subtitle {
            color: #ff1744;
            font-size: 0.9em;
            letter-spacing: 3px;
            text-transform: uppercase;
            opacity: 0.8;
        }

        @keyframes glow-pulse {
            0%, 100% { text-shadow: 0 0 20px rgba(255, 0, 80, 0.5); }
            50% { text-shadow: 0 0 40px rgba(255, 0, 80, 0.8); }
        }

        /* Form Section */
        .form-section {
            background: linear-gradient(135deg, rgba(20, 30, 60, 0.8), rgba(30, 40, 80, 0.8));
            border: 2px solid #ff0050;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 0 30px rgba(255, 0, 80, 0.3), inset 0 0 30px rgba(255, 0, 80, 0.1);
            backdrop-filter: blur(10px);
        }

        .form-section h2 {
            color: #ff1744;
            margin-bottom: 25px;
            font-size: 1.8em;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 15px;
        }

        .form-section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #ff0050, #ff1744);
            box-shadow: 0 0 20px #ff1744;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #ff1744;
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 1px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ff0050;
            border-radius: 5px;
            background: rgba(10, 20, 40, 0.6);
            color: #fff;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff1744;
            box-shadow: 0 0 20px rgba(255, 23, 68, 0.5), inset 0 0 10px rgba(255, 0, 80, 0.2);
            transform: translateY(-2px);
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        /* Button Styling */
        .btn {
            background: linear-gradient(135deg, #ff0050, #ff1744);
            color: white;
            padding: 14px 40px;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(255, 0, 80, 0.5);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            box-shadow: 0 0 40px rgba(255, 0, 80, 0.8);
            transform: translateY(-3px);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Table Section */
        .table-section {
            background: linear-gradient(135deg, rgba(20, 30, 60, 0.8), rgba(30, 40, 80, 0.8));
            border: 2px solid #ff0050;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 30px rgba(255, 0, 80, 0.3), inset 0 0 30px rgba(255, 0, 80, 0.1);
            backdrop-filter: blur(10px);
            overflow-x: auto;
        }

        .table-section h3 {
            color: #ff1744;
            margin-bottom: 20px;
            font-size: 1.8em;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 15px;
        }

        .table-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #ff0050, #ff1744);
            box-shadow: 0 0 20px #ff1744;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: linear-gradient(135deg, #ff0050, #ff1744);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            box-shadow: 0 0 15px rgba(255, 0, 80, 0.4);
        }

        td {
            padding: 15px;
            border-bottom: 2px solid rgba(255, 0, 80, 0.3);
            color: #e0e0e0;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: rgba(255, 0, 80, 0.15);
            box-shadow: inset 0 0 20px rgba(255, 0, 80, 0.2);
            transform: scale(1.01);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-impor {
            background: linear-gradient(135deg, #00ff88, #00cc66);
            color: #000;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.5);
            text-transform: uppercase;
            font-size: 0.85em;
        }

        .badge-ekspor {
            background: linear-gradient(135deg, #ff0050, #ff1744);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            box-shadow: 0 0 15px rgba(255, 0, 80, 0.5);
            text-transform: uppercase;
            font-size: 0.85em;
        }

        /* Success Message */
        .success-msg {
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.2), rgba(0, 200, 100, 0.2));
            border: 2px solid #00ff88;
            border-radius: 5px;
            padding: 15px 20px;
            margin-bottom: 20px;
            color: #00ff88;
            font-weight: 600;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
            animation: slideDown 0.5s ease;
        }

        .error-msg {
            background: linear-gradient(135deg, rgba(255, 0, 80, 0.2), rgba(255, 23, 68, 0.2));
            border: 2px solid #ff1744;
            border-radius: 5px;
            padding: 15px 20px;
            margin-bottom: 20px;
            color: #ff6e40;
            font-weight: 600;
            box-shadow: 0 0 20px rgba(255, 0, 80, 0.3);
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #ff1744;
        }

        .empty-state i {
            font-size: 3em;
            margin-bottom: 15px;
            opacity: 0.6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8em;
            }

            .form-section,
            .table-section {
                padding: 20px;
            }

            table {
                font-size: 0.9em;
            }

            td, th {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="subtitle">⚡ JUSTINE KHALID ⚡</div>
        <h1><i class="fas fa-gamepad"></i> J45T1N TRADE SYSTEM</h1>
        <div class="subtitle">ULTIMATE EXPORT & IMPORT COMMAND CENTER</div>
    </div>

    <div class="form-section">
        <h2><i class="fas fa-plus-circle"></i> Input Transaksi Baru</h2>

        <?php
        if (isset($_POST['simpan'])) {
            $nama = $_POST['nama_barang'];
            $jenis = $_POST['jenis_transaksi'];
            $jumlah = $_POST['jumlah'];
            $ket = $_POST['keterangan'];

            $sql = "INSERT INTO transaksi_barang (nama_barang, jenis_transaksi, jumlah, keterangan) 
                    VALUES ('$nama', '$jenis', '$jumlah', '$ket')";

            if (mysqli_query($conn, $sql)) {
                echo "<div class='success-msg'><i class='fas fa-check-circle'></i> Data Transaksi Berhasil Dieksekusi! 🎮</div>";
            } else {
                echo "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> Error: " . mysqli_error($conn) . "</div>";
            }
        }
        ?>

        <form action="" method="post">
            <div class="form-group">
                <label><i class="fas fa-box"></i> Nama Barang</label>
                <input type="text" name="nama_barang" placeholder="Masukkan nama barang..." required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-exchange-alt"></i> Jenis Transaksi</label>
                <select name="jenis_transaksi" required>
                    <option value="Impor">📥 IMPOR (Barang Masuk)</option>
                    <option value="Ekspor">📤 EKSPOR (Barang Keluar)</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-cubes"></i> Jumlah</label>
                <input type="number" name="jumlah" placeholder="Masukkan jumlah barang..." required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-clipboard"></i> Keterangan / Asal / Tujuan</label>
                <textarea name="keterangan" placeholder="Tambahkan detail transaksi..." style="resize: vertical; min-height: 80px;"></textarea>
            </div>

            <button type="submit" name="simpan" class="btn"><i class="fas fa-save"></i> SIMPAN TRANSAKSI</button>
        </form>
    </div>

    <div class="table-section">
        <h3><i class="fas fa-history"></i> Riwayat Transaksi</h3>
        
        <?php
        $tampil = mysqli_query($conn, "SELECT * FROM transaksi_barang ORDER BY tanggal DESC");
        $jumlah_data = mysqli_num_rows($tampil);

        if ($jumlah_data > 0) {
        ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><i class="fas fa-calendar"></i> Tanggal</th>
                    <th><i class="fas fa-tag"></i> Nama Barang</th>
                    <th><i class="fas fa-exchange-alt"></i> Jenis</th>
                    <th><i class="fas fa-weight"></i> Jumlah</th>
                    <th><i class="fas fa-info-circle"></i> Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($data = mysqli_fetch_array($tampil)) :
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($data['tanggal'])); ?></td>
                    <td><strong><?= $data['nama_barang']; ?></strong></td>
                    <td>
                        <?php if($data['jenis_transaksi'] == 'Impor'): ?>
                            <span class="badge-impor"><i class="fas fa-arrow-down"></i> Impor</span>
                        <?php else: ?>
                            <span class="badge-ekspor"><i class="fas fa-arrow-up"></i> Ekspor</span>
                        <?php endif; ?>
                    </td>
                    <td><?= number_format($data['jumlah'], 0, ',', '.'); ?> unit</td>
                    <td><?= $data['keterangan']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php
        } else {
        ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Belum ada transaksi. Mulai tambahkan data barang Anda sekarang! 🚀</p>
        </div>
        <?php
        }
        ?>
    </div>
</div>

</body>
</html>