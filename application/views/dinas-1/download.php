<div class="layanan-container" style="margin-top: 20px;">
    <header>
        <h1 class="entry-title td-page-title">
            <span class="kategori-title">
                <span class="text-black">Layanan</span> <span class="text-color">Pemerintah Kota Surakarta</span>
            </span>
        </h1>
    </header>
</div>

<!-- Pencarian -->
<div class="search-container" style="margin: 20px auto; text-align: center;">
    <input type="text" id="searchInput" class="search-input" placeholder="Cari layanan" onkeyup="filterLayanan()">
    <button class="search-button"><i class="fa fa-search"></i></button>
</div>

<!-- Grid untuk Konten -->
<div class="layanan-grid" id="layananGrid">
    <?php if (!empty($download)) : ?>
        <?php foreach ($download->result_array() as $r) : ?>
            <?php
            // Tentukan sumber gambar
            $image_src = !empty($r['gambar']) && file_exists(FCPATH . 'asset/images/' . $r['gambar']) 
                ? base_url('asset/images/' . $r['gambar']) 
                : base_url('asset/images/default.png');

            // Tentukan link download atau link URL dan teks tombol
            $download_link = '';
            $button_text = '';
            if (!empty($r['nama_file'])) {
                $download_link = base_url('download/file/' . urlencode($r['nama_file']));
                $button_text = 'Unduh';
            } elseif (!empty($r['link'])) {
                $download_link = $r['link'];
                $button_text = 'Selengkapnya';
            }
            ?>
            <div class="layanan-card" data-judul="<?= htmlspecialchars(strtolower($r['judul']), ENT_QUOTES, 'UTF-8'); ?>">
                <div class="layanan-icon">
                    <img src="<?= $image_src; ?>" alt="<?= htmlspecialchars($r['judul'], ENT_QUOTES, 'UTF-8'); ?>" style="width: 100%; height: auto;">
                </div>
                <div class="layanan-content">
                    <h3><?= htmlspecialchars($r['judul'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <?php if (!empty($download_link)) : ?>
                        <a class="layanan-button" href="<?= $download_link; ?>" target="_blank" rel="noopener"><?= $button_text; ?></a>
                    <?php else : ?>
                        <p><em>Tidak ada file atau link yang tersedia.</em></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p>Tidak ada file yang tersedia untuk diunduh.</p>
    <?php endif; ?>
</div>

<!-- JavaScript untuk Filter -->
<script>
    function filterLayanan() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const layananCards = document.querySelectorAll('.layanan-card');

        layananCards.forEach(card => {
            const judul = card.getAttribute('data-judul');
            if (judul.includes(input)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    }
</script>
