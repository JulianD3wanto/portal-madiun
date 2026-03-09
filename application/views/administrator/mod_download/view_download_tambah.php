<?php 
echo "<div class='col-md-12'>
          <div class='box box-info'>
            <div class='box-header with-border'>
              <h3 class='box-title'>Tambah File Download</h3>
            </div>
          <div class='box-body'>";

          $attributes = array('class'=>'form-horizontal', 'role'=>'form', 'id'=>'form-upload');
          echo form_open_multipart('administrator/tambah_download', $attributes); 

      echo "<div class='col-md-12'>
              <table class='table table-condensed table-bordered'>
              <tbody>
                <input type='hidden' name='id' value=''>
                <tr>
                    <th width='120px' scope='row'>Judul</th>
                    <td><input type='text' class='form-control' name='judul' placeholder='Masukkan judul file' required></td>
                </tr>
                <tr>
                    <th width='120px' scope='row'>Tipe Input</th>
                    <td>
                        <input type='radio' id='upload_file' name='input_type' value='file' checked>
                        <label for='upload_file'>Upload File</label><br>
                        <input type='radio' id='add_link' name='input_type' value='link'>
                        <label for='add_link'>Input Link</label>
                    </td>
                </tr>
                <tr id='file_input_row'>
                    <th width='120px' scope='row'>Upload File</th>
                    <td><input type='file' class='form-control' name='file' accept='.pdf,.doc,.docx,.xls,.xlsx,.txt'></td>
                </tr>
                <tr id='link_input_row' style='display: none;'>
                    <th width='120px' scope='row'>Masukkan Link</th>
                    <td><input type='url' class='form-control' name='link' placeholder='https://contoh.com'></td>
                </tr>
                <tr>
                    <th width='120px' scope='row'>Upload Gambar</th>
                    <td><input type='file' class='form-control' name='gambar' accept='.jpg,.jpeg,.png,.gif'></td>
                </tr>
              </tbody>
              </table>
            </div>
          
          <div class='box-footer'>
                <button type='submit' name='submit' class='btn btn-info'>Tambahkan</button>
                <a href='index.php'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
          </div>
        </div></div></div>";

echo form_close();
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploadFileRadio = document.getElementById('upload_file');
    const addLinkRadio = document.getElementById('add_link');
    const fileInputRow = document.getElementById('file_input_row');
    const linkInputRow = document.getElementById('link_input_row');

    uploadFileRadio.addEventListener('change', function () {
        if (uploadFileRadio.checked) {
            fileInputRow.style.display = '';
            linkInputRow.style.display = 'none';
        }
    });

    addLinkRadio.addEventListener('change', function () {
        if (addLinkRadio.checked) {
            fileInputRow.style.display = 'none';
            linkInputRow.style.display = '';
        }
    });
});
</script>
