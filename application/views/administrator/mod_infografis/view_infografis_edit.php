<?php 
echo "<div class='col-md-12'>
        <div class='box box-info'>
            <div class='box-header with-border'>
                <h3 class='box-title'>Edit Infografis</h3>
            </div>
        <div class='box-body'>";

// Pastikan form action sesuai dengan fungsi di controller
$attributes = array('class'=>'form-horizontal','role'=>'form');
echo form_open_multipart('administrator/edit_infografis/'.$rows['id'], $attributes); 
// bang hengker
echo "<div class='col-md-12'>
        <table class='table table-condensed table-bordered'>
            <tbody>
                <input type='hidden' name='id' value='$rows[id]'>
                <tr><th scope='row' width='120px'>Judul</th> <td><input type='text' class='form-control' name='judul' value='$rows[judul]' required></td></tr>
                <tr><th scope='row'>Deskripsi</th> <td><textarea class='form-control' name='deskripsi' rows='5' required>$rows[deskripsi]</textarea></td></tr>
                <tr><th scope='row'>Gambar</th> <td>
                    <img src='".base_url('uploads/infografis/'.$rows['gambar'])."' width='150'><br>
                    <input type='file' class='form-control' name='gambar'>
                    <input type='hidden' name='gambar_lama' value='$rows[gambar]'>
                </td></tr>
                <tr><th scope='row'>Aktif</th> <td>";
                if ($rows['aktif'] == 'Y') {
                    echo "<input type='radio' name='aktif' value='Y' checked> Ya &nbsp; <input type='radio' name='aktif' value='N'> Tidak";
                } else {
                    echo "<input type='radio' name='aktif' value='Y'> Ya &nbsp; <input type='radio' name='aktif' value='N' checked> Tidak";
                }
echo        "</td></tr>
            </tbody>
        </table>
    </div>
    <div class='box-footer'>
        <button type='submit' name='submit' class='btn btn-info'>Update</button>
        <a href='".base_url('administrator/infografis')."'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
    </div>
</div></div></div>";
echo form_close();
?>
