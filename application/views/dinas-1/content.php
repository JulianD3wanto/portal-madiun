<div style="margin-bottom:80px">
	<?php include "slide.php"; ?>
</div><!-- /.container -->

<div class="container">
<div class="row">
<div class="col-md-12 center">
<div class="heading heading-border heading-middle-border heading-middle-border-center">
<h2 class="mb-lg"><strong>MENU UTAMA</strong></h2>
</div>
<iframe src="sliderlogo/" width="100%" frameBorder="0"></iframe>

</div>
</div>
</div>


<section class="layanan-pemerintah" style="background: url('asset/images/batik putih3.png') no-repeat center center; background-size: cover; border-radius: 55px; padding: 10px 0;">
<div class="container">
    <div class="row flex-column">
        <div class="col-12 welcome padding-left-none padding-bottom-40 scroll_effect fadeInUp">
            <header class="text-center">
                <h1 class="entry-title td-page-title">
                    <span class="kategori-title">
                        <span class="text-black">Layanan</span> <span class="text-color">Pemerintah Kota Surakarta</span>
                    </span>
                </h1>
            </header>

            <!-- Grid untuk Konten -->
            <div class="layanan-grid d-flex align-items-start mt-4 gap-3" style="overflow-x: auto; white-space: nowrap; padding-bottom: 20px;">
                <div class="layanan-card text-center" style="width: 300px; min-height: 400px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; display: inline-block; position: relative;">
                    <div class="layanan-icon mt-3">
					<img src="asset/images/persuratan.png" alt="Layanan Administrasi Persuratan" style="width:150px; height: 150px; margin: 50px auto;">
                    </div>
                    <h5 class="fw-bold">Layanan Administrasi Persuratan</h5>
                    <a class="btn btn-primary btn-sm mt-4" href="<?php echo base_url();?>download/" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);">Selengkapnya</a>
                </div>

                <div class="layanan-card text-center" style="width: 300px; min-height: 400px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; display: inline-block; position: relative;">
				<div class="layanan-icon mt-3">
					<img src="asset/images/kependudukan_(1).png" alt="Layanan Administrasi Persuratan" style="width:150px; height: 150px; margin: 50px auto;">
                    </div>
                    <h5 class="fw-bold">Layanan Kependudukan</h5>
                    <a class="btn btn-primary btn-sm mt-4" href="#" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);">Selengkapnya</a>
                </div>

                <div class="layanan-card text-center" style="width: 300px; min-height: 400px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; display: inline-block; position: relative;">
                    <div class="layanan-icon mt-3">
                        <img src="asset/images/kesehatan.png" alt="Layanan Kesehatan" style="width:150px; height: 150px; margin: 50px auto;">
                    </div>
                    <h5 class="fw-bold">Layanan Kesehatan</h5>
                    <a class="btn btn-primary btn-sm mt-4" href="#" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);">Selengkapnya</a>
                </div>
				

            <div class="text-center mt-7">
                <a href="<?php echo base_url();?>download/" class="btn btn-primary">Lihat Semua</a>
            </div>
        </div>
    </div>
</div>
</section>




<section class="section section-no-background m-none">
    <div class="container">
        <div class="row flex-column">
            <div class="col-12 welcome padding-left-none padding-bottom-40 scroll_effect fadeInUp">
                <h2 class="section-title">Berita Surakarta</h2>
                <div class="news-grid-horizontal">
                    <?php foreach ($terbaru->result_array() as $ban2) { 
                        // Mengolah isi berita menjadi potongan teks
                        $isi_berita = strip_tags($ban2['isi_berita']); 
                        $isi = substr($isi_berita, 0, 120); 
                        $isi = substr($isi, 0, strrpos($isi, " "));
                    ?>
                        <div class="news-card">
                            <a href="<?php echo base_url() . 'berita/detail/' . $ban2['judul_seo']; ?>" target="_blank">
                                <img src="asset/foto_berita/<?php echo $ban2['gambar']; ?>" alt="<?php echo $ban2['judul']; ?>" class="news-image" />
                            </a>
                            <div class="news-content">
                                <h3 class="news-title"><?php echo $ban2['judul']; ?></h3>
                                <!-- Menampilkan potongan isi berita -->
                                <p class="news-description"><?php echo $isi; ?>...</p>
                                <a href="<?php echo base_url() . 'berita/detail/' . $ban2['judul_seo']; ?>" class="read-more-btn">Baca Selengkapnya</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <a href="berita" class="see-all-button">Lihat Semua</a>
            </div>
        </div>
    </div>
</section>

            <!-- Pengumuman -->
			
			<div class="pengumuman-container">
    <div class="pengumuman-wrapper">
        <div class="pengumuman-slider">
            <?php foreach ($pengumuman->result_array() as $h) { ?>
                <div class="pengumuman-item">
                    <div class="pengumuman-icon">
                        <img src="asset/images/megaphone.png" alt="Pengumuman">
                    </div>
                    <div class="pengumuman-content">
                        <h3>Pengumuman</h3>
                        <p><?php echo $h['info']; ?></p>
                        <span class="pengumuman-date">Pengumuman &bull; <?php echo $h['tgl_posting']; ?></span>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>



<div class="col-12" data-wow-delay=".4s">
    <div class="agenda-header">
        <span class="icon"></span>
        <span class="title">Agenda Kegiatan</span>
    </div>
    <?php foreach ($agenda->result_array() as $h) { ?>
        <div class="agenda-item">
            <div class="agenda-date">
                <span class="agenda-month"><?php echo strtoupper(date('M', strtotime($h['tgl_mulai']))); ?></span>
                <span class="agenda-day"><?php echo date('d', strtotime($h['tgl_mulai'])); ?></span>
            </div>
            <div class="agenda-content">
                <h5>
                    <a href="<?php echo base_url() . "agenda/detail/" . $h['tema_seo']; ?>">
                        <?php echo $h['tema']; ?>
                    </a>
                </h5>
                <p>Agenda Kegiatan · <?php echo date('l, d M Y', strtotime($h['tgl_mulai'])); ?></p>
            </div>
        </div>
    <?php } ?>
</div>


<!-- Start Penghargaan -->
<link rel="stylesheet" href="<?php echo base_url('template/dinas-1/css/skins/prestasi.css'); ?>">

<section class="section section-no-background m-none py-5">
    <div class="container">
        <div class="row text-center mb-4">
            <div class="col-lg-12">
                <h2 class="fw-bold text-uppercase text-warning">Penghargaan</h2>
            </div>
        </div>
        <div class="row">
            <!-- Penghargaan 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="prestasi-item shadow-lg rounded-3 overflow-hidden">
                    <img src="<?php echo base_url('asset/foto_agenda/trophy.png'); ?>" alt="Juara 1 BKR Melati IX 2023" class="prestasi-img img-fluid">
                    <div class="prestasi-title text-center text-white">
                        <h4 class="fw-bold">Juara 1 BKR Melati IX 2023</h4>
                    </div>
                </div>
            </div>
            <!-- Penghargaan 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="prestasi-item shadow-lg rounded-3 overflow-hidden">
                    <img src="<?php echo base_url('asset/foto_agenda/trophy.png'); ?>" alt="Juara 1 Literasi TP PKK 2024" class="prestasi-img img-fluid">
                    <div class="prestasi-title text-center text-white">
                        <h4 class="fw-bold">Juara 1 Literasi TP PKK 2024</h4>
                    </div>
                </div>
            </div>
            <!-- Penghargaan 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="prestasi-item shadow-lg rounded-3 overflow-hidden">
                    <img src="<?php echo base_url('asset/foto_agenda/trophy.png'); ?>" alt="Juara 1 Bangga Kencana 2023" class="prestasi-img img-fluid">
                    <div class="prestasi-title text-center text-white">
                        <h4 class="fw-bold">Juara 1 Bangga Kencana 2023</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- <section class="section section-no-background m-none">
	<div class="container">
		<div class="row">
	
		<div class="col-md-4" data-wow-delay=".4s">
			<h2 class="mb-lg">BERITA <strong>OPD</strong></h2>
			<?php
			 foreach ($berita1->result_array() as $h) {
			?>
					<div class="recent-posts">
					<div class="col-md-4">
					<a href="berita/detail/<?php echo $h['judul_seo']; ?>"><img  style="width:100%; min-height:70px;" src="<?php echo base_url() . "asset/foto_berita/" . $h['gambar'] ?>" alt="" data-rjs="2"></a>
					</div>
					<div class="col-md-8">
						<article class="post">
							<div class="post-meta">
								<span><i class="fa fa-calendar"></i> <?php echo $h['tanggal'] . " " . $h['jam']; ?> </span>
							</div>
							<p><span><i class="fa fa-volume-up"></i></span> &nbsp;<a style="color:#777;" href="berita/detail/<?php echo $h['judul_seo']; ?>"><?php echo $h['judul']; ?></a></p>
						</article>
					</div>
					</div>
			<?php
			 }
			?>
		</div>
		
		<div class="col-md-4" data-wow-delay=".4s">
			<h2 class="mb-lg">BERITA <strong>DAERAH</strong></h2>
			<?php
			 foreach ($berita2->result_array() as $h) {
			?>
					<div class="recent-posts">
					<div class="col-md-4">
					<a href="berita/detail/<?php echo $h['judul_seo']; ?>"><img  style="width:100%; min-height:70px;" src="<?php echo base_url() . "asset/foto_berita/" . $h['gambar'] ?>" alt="" data-rjs="2"></a>
					</div>
					<div class="col-md-8">
						<article class="post">
							<div class="post-meta">
								<span><i class="fa fa-calendar"></i> <?php echo $h['tanggal'] . " " . $h['jam']; ?> </span>
							</div>
							<p><span><i class="fa fa-volume-up"></i></span> &nbsp;<a style="color:#777;" href="berita/detail/<?php echo $h['judul_seo']; ?>"><?php echo $h['judul']; ?></a></p>
						</article>
					</div>
					</div>
			<?php
			 }
			?>
		</div>
		
		<div class="col-md-4" data-wow-delay=".4s">
			<h2 class="mb-lg">BERITA <strong>UMUM</strong></h2>
			<?php
			 foreach ($berita3->result_array() as $h) {
			?>
					<div class="recent-posts">
					<div class="col-md-4">
					<a href="berita/detail/<?php echo $h['judul_seo']; ?>"><img  style="width:100%; min-height:70px;" src="<?php echo base_url() . "asset/foto_berita/" . $h['gambar'] ?>" alt="" data-rjs="2"></a>
					</div>
					<div class="col-md-8">
						<article class="post">
							<div class="post-meta">
								<span><i class="fa fa-calendar"></i> <?php echo $h['tanggal'] . " " . $h['jam']; ?> </span>
							</div>
							<p><span><i class="fa fa-volume-up"></i></span> &nbsp;<a style="color:#777;" href="berita/detail/<?php echo $h['judul_seo']; ?>"><?php echo $h['judul']; ?></a></p>
						</article>
					</div>
					</div>
			<?php
			 }
			?>
		</div>
		</div>
	</div>
</section>
<div class="clearfix"></div> -->

<section class="section section-no-background m-none">
    <div class="container">
            <!-- Galeri Video -->
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2 class="text-center mb-4" style="font-weight: bold; color:rgb(22, 24, 26);">
                    Video Informasi <i class="fas fa-video"></i>
                </h2>
                <div class="text-center mb-3">
                    <?php foreach ($video1->result_array() as $vid1) { ?>
                        <iframe width="100%" height="350" src="<?php echo str_replace('watch?v=', 'embed/', $vid1['youtube']); ?>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        
                        <a href="playlist" class="btn btn-primary btn-lg mt-3 d-inline-flex align-items-center justify-content-center" style="border-radius: 50px; background: linear-gradient(45deg,rgb(88, 184, 155),rgb(41, 125, 72)); color: #fff; text-transform: uppercase;">
    <i class="fas fa-play-circle me-2"></i> Lihat Video Lainnya
</a>
                    <?php } ?>
                </div>
            </div>

            <!-- Infografis -->
            <div class="col-lg-6 col-md-6 col-sm-12">
                <h2 class="text-center mb-4" style="font-weight: bold; color:rgb(15, 18, 23);">
                    Infografis <i class="fas fa-image"></i>
                </h2>
                <div id="infografisCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                        $infografis = $this->model_utama->get_infografis(['aktif' => 'Y']);
                        $i = 0;
                        if (!empty($infografis)) {
                            foreach (array_chunk($infografis, 2) as $chunk) {
                                $active = ($i === 0) ? 'active' : '';
                                echo "<div class='carousel-item $active'>";
                                echo "<div class='row justify-content-center'>";
                                foreach ($chunk as $info) {
                                    $id = isset($info['id']) ? $info['id'] : '';
                                    $judul = isset($info['judul']) ? $info['judul'] : 'Judul tidak tersedia';
                                    $gambar = isset($info['gambar']) ? $info['gambar'] : 'default.jpg';

                                    echo "
                                    <div class='col-md-6'>
                                        <div class='card shadow-sm border-0 mb-3' style='border-radius: 10px;'>
                                            <img src='" . base_url("uploads/infografis/" . $gambar) . "' alt='" . $judul . "' class='card-img-top' style='border-radius: 10px 10px 0 0; object-fit: cover; height: 250px;'>
                                            <div class='card-body text-center'>
                                                <h5 class='card-title mb-2' style='font-weight: extra bold; font-size: 15px; color:rgb(12, 21, 20); margin-top: 20px;'>" . $judul . "</h5>
                                            </div>
                                        </div>
                                    </div>
                                    ";
                                }
                                echo "</div>";
                                echo "</div>";
                                $i++;
                            }
                        } else {
                            echo "<p class='text-center'>Belum ada data infografis.</p>";
                        }
                        ?>
                    </div>
                    <!-- Carousel Controls -->
                    <div class="text-center mt-4">
                        <button class="btn btn-primary btn-lg me-2" type="button" data-bs-target="#infografisCarousel" data-bs-slide="prev">
                            <i class="fas fa-arrow-left"></i> Sebelumnya
                        </button>
                        <button class="btn btn-primary btn-lg" type="button" data-bs-target="#infografisCarousel" data-bs-slide="next">
                            Berikutnya <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                    <div class="text-center mt-4">
                        <a href="<?= base_url('infografis'); ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-image"></i> Infografis Lainnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


</div>
</div>

		</div>
	</div>
</section>
