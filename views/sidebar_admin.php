<style>
    /* Menggunakan font yang sama dengan Login/Register */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    .list-group {
        font-family: 'Poppins', sans-serif;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-radius: 10px;
        overflow: hidden;
    }

    .list-group-item {
        border: none;
        border-bottom: 1px solid #f0f0f0; /* Garis pemisah halus */
        border-left: 4px solid transparent;
        color: #555;
        padding: 15px 20px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    /* Efek Hover: Bergeser sedikit ke kanan + Warna Ungu Muda */
    .list-group-item:hover {
        background-color: #f8f9fe; /* Background sangat muda */
        border-left-color: #667eea; /* Warna aksen Ungu-Biru */
        color: #667eea;
        padding-left: 25px; /* Efek geser */
    }

    /* State Active: Warna Ungu Tua + Background Tint */
    .list-group-item.active {
        background-color: rgba(118, 75, 162, 0.1); /* Ungu transparan */
        border-left-color: #764ba2; /* Ungu tua */
        color: #764ba2;
        font-weight: 600;
        border-color: rgba(118, 75, 162, 0.1); /* Hilangkan border default bootstrap */
    }
</style>

<div class="list-group">
    <a href="/" class="list-group-item list-group-item-action">Dashboard</a>
    <a href="/anggota/index.php" class="list-group-item list-group-item-action">Kelola Anggota</a>
    <a href="/barang/index.php" class="list-group-item list-group-item-action">Kelola Barang</a>
    <a href="/transaksi/jual.php" class="list-group-item list-group-item-action">Transaksi Jual</a>
    <a href="/transaksi/beli.php" class="list-group-item list-group-item-action">Transaksi Beli</a>
    <a href="/transaksi/riwayat.php" class="list-group-item list-group-item-action">Riwayat Transaksi</a>
</div>