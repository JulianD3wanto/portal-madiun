<?php 
echo "<div class='col-md-12'>
        <div class='box box-info'>
            <div class='box-header with-border'>
                <h3 class='box-title'>Tambah Infografis</h3>
            </div>
        <div class='box-body'>";
        $attributes = array('class'=>'form-horizontal','role'=>'form');
        echo form_open_multipart('administrator/tambah_infografis', $attributes);
 
    echo "<div class='col-md-12'>
            <table class='table table-condensed table-bordered'>
                <tbody>
                    <input type='hidden' name='id' value=''>
                    <tr><th scope='row' width='120px'>Judul</th> <td><input type='text' class='form-control' name='judul' required></td></tr>
                    <tr><th scope='row'>Deskripsi</th> <td><textarea class='form-control' name='deskripsi' rows='5' required></textarea></td></tr>
                    <tr><th scope='row'>Gambar</th> <td><input type='file' class='form-control' name='gambar' required></td></tr>
                    <tr><th scope='row'>Aktif</th> <td><input type='radio' name='aktif' value='Y' checked> Ya &nbsp; <input type='radio' name='aktif' value='N'> Tidak</td></tr>
                </tbody>
            </table>
        </div>
        <div class='box-footer'>
            <button type='submit' name='submit' class='btn btn-info'>Tambahkan</button>
            <a href='<?php echo base_url('administrator/infografis'); ?>'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
        </div>
    </div></div></div>";
echo form_close();
?>
