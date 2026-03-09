<?php 
    $iden = $this->model_utama->view_where('identitas', array('id_identitas' => 1))->row_array();
    $alamat = $this->model_utama->view_where('mod_alamat', array('id_alamat' => 1))->row_array();
?>
<div class="footer" 
     style="background: url('<?php echo base_url('asset/images/bg-footer.jpeg'); ?>') no-repeat center center; 
            background-size: cover; 
            color: white; 
            padding: 20px 0; 
            min-height: 300px; 
            position: relative;">
    <!-- Logo Surakarta -->
    <img src="<?php echo base_url('asset/images/surakarta.png'); ?>" 
     alt="Logo Surakarta" 
     style="position: absolute; top: 20px; left: 20px; height: 100px; z-index: 10;">

    <div class="container">
        <div class="row">
            <!-- Lokasi -->
            <div class="col-md-4">
                <h5><i class="  fa fa-map-marker"></i> LOKASI</h5>
                <iframe 
                    width="100%" 
                    height="300" 
                    frameborder="0" 
                    scrolling="no" 
                    marginheight="0" 
                    marginwidth="0" 
                    src="https://www.google.com/maps/embed?pb=!4v1736677759653!6m8!1m7!1sJPs9vK_GbCWLiHtclzpZ7w!2m2!1d-7.568799918070356!2d110.8285320229874!3f14.140920631131442!4f33.169348182481315!5f0.4000000000000002">
                </iframe>
            </div>

            <!-- Pengunjung -->
            <div class="col-md-4" style="text-align: center;">
                <h5><i class="fa fa-users"></i> PENGUNJUNG</h5>
                <ul style="list-style: none; padding: 0;">
                    <li><i class="fa fa-calendar-day"></i> Hari Ini : 8</li>
                    <li><i class="fa fa-calendar-check"></i> Kemarin : 7</li>
                    <li><i class="fa fa-calendar-alt"></i> Bulan Ini : 39</li>
                    <li><i class="fa fa-chart-bar"></i> Total : 82</li>
                </ul>
            </div>

            <!-- Contact Us -->
            <div class="col-md-4">
                <h5><i class="fa fa-phone"></i> CONTACT US</h5>
                <span class="phone"><?php echo $iden['no_telp']; ?></span>
                <p><?php echo $alamat['alamat']; ?></p>
                <ul class="social-icons mt-xl" style="display: flex; gap: 10px; list-style: none; padding: 0;">
                    <li>
                        <a class="sc-1" href="#" target="_blank"><i class="fa fa-facebook"></i></a>
                    </li>
                    <li>
                        <a class="sc-2" href="#" target="_blank"><i class="fa fa-twitter"></i></a>
                    </li>
                    <li>
                        <a class="sc-11" href="#" target="_blank"><i class="fa fa-instagram"></i></a>
                    </li>
                    <li>
                        <a class="sc-3" href="#" target="_blank"><i class="fa fa-youtube"></i></a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="row mt-3">
            <div class="col-md-12 text-center">
                <p>© <?php echo date('Y'); ?> Powered by Universitas Sebelas Maret</p>
            </div>
        </div>
    </div>
</div>