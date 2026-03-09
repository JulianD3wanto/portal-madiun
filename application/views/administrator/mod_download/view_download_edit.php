<?php 
echo "<div class='col-md-12'>
          <div class='box box-info'>
            <div class='box-header with-border'>
              <h3 class='box-title'>Edit File Download</h3>
            </div>
          <div class='box-body'>";

          $attributes = array('class'=>'form-horizontal', 'role'=>'form');
          echo form_open_multipart('administrator/edit_download', $attributes);

      echo "<div class='col-md-12'>
              <table class='table table-condensed table-bordered'>
              <tbody>
                <input type='hidden' name='id' value='{$rows['id_download']}'>
                <tr>
                    <th width='120px' scope='row'>Judul</th>    
                    <td><input type='text' class='form-control' name='a' value='{$rows['judul']}' required></td>
                </tr>
                <tr>
                    <th width='120px' scope='row'>Tipe Input</th>
                    <td>
                        <input type='radio' id='edit_upload_file' name='input_type' value='file' " . ($rows['nama_file'] ? 'checked' : '') . ">
                        <label for='edit_upload_file'>Upload File</label><br>
                        <input type='radio' id='edit_add_link' name='input_type' value='link' " . ($rows['link'] ? 'checked' : '') . ">
                        <label for='edit_add_link'>Input Link</label>
                    </td>
                </tr>
                <tr id='edit_file_input_row' style='" . ($rows['link'] ? 'display: none;' : '') . "'>
                    <th width='120px' scope='row'>Ganti File</th>    
                    <td>
                        <input type='file' class='form-control' name='b'>
                        ";
                        if ($rows['nama_file'] != '') {
                            echo "File: <a target='_BLANK' href='" . base_url() . "download/file/{$rows['nama_file']}'>{$rows['nama_file']}</a>";
                        }
                        echo "
                    </td>
                </tr>
                <tr id='edit_link_input_row' style='" . (!$rows['link'] ? 'display: none;' : '') . "'>
                    <th width='120px' scope='row'>Edit Link</th>    
                    <td>
                        <input type='url' class='form-control' name='link' value='{$rows['link']}' placeholder='https://contoh.com'>
                    </td>
                </tr>
                <tr>
                    <th width='120px' scope='row'>Ganti Gambar</th>    
                    <td>
                        <input type='file' class='form-control' name='gambar'>
                        ";
                        if (!empty($rows['gambar'])) {
                            echo "<br>Gambar Saat Ini: <img src='" . base_url("asset/images/{$rows['gambar']}") . "' alt='Gambar' style='width:100px; height:auto;'>";
                        }
                        echo "
                    </td>
                </tr>
              </tbody>
              </table>
            </div>
          
          <div class='box-footer'>
                <button type='submit' name='submit' class='btn btn-info'>Update</button>
                <a href='" . base_url('administrator/download') . "'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
          </div>
        </div></div></div>";

echo form_close();
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editUploadFileRadio = document.getElementById('edit_upload_file');
    const editAddLinkRadio = document.getElementById('edit_add_link');
    const editFileInputRow = document.getElementById('edit_file_input_row');
    const editLinkInputRow = document.getElementById('edit_link_input_row');

    editUploadFileRadio.addEventListener('change', function () {
        if (editUploadFileRadio.checked) {
            editFileInputRow.style.display = '';
            editLinkInputRow.style.display = 'none';
        }
    });

    editAddLinkRadio.addEventListener('change', function () {
        if (editAddLinkRadio.checked) {
            editFileInputRow.style.display = 'none';
            editLinkInputRow.style.display = '';
        }
    });
});
</script>
