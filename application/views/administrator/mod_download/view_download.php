<div class="col-xs-12">  
  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Download File</h3>
      <a class='pull-right btn btn-primary btn-sm' href='<?php echo base_url(); ?>administrator/tambah_download'>Tambahkan Data</a>
    </div><!-- /.box-header -->
    <div class="box-body">
      <table id="example1" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th style='width:20px'>No</th>
            <th>Judul</th>
            <th>Link/File</th>
            <th>Gambar</th>
            <th>Hits</th>
            <th>Tanggal</th>
            <th style='width:70px'>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1;
        foreach ($record as $row) {
            // Format tanggal
            $tgl_Posting = tgl_indo($row['tgl_posting']);

            // Judul
            $judul = !empty($row['judul']) ? htmlspecialchars($row['judul']) : '<em>(Tidak ada judul)</em>';

            // Link/File: Tampilkan file jika ada, atau link jika tersedia
            $file_or_link = '';
            if (!empty($row['nama_file'])) {
                $file_or_link = "<a title='{$row['nama_file']}' target='_BLANK' href='".base_url()."download/file/{$row['nama_file']}'>Download File</a>";
            } elseif (!empty($row['link'])) {
                $file_or_link = "<a title='{$row['link']}' target='_BLANK' href='{$row['link']}'>Buka Link</a>";
            } else {
                $file_or_link = '<em>(Tidak ada file atau link)</em>';
            }

            // Gambar
            $image_path = file_exists(FCPATH . 'asset/images/' . $row['gambar']) && !empty($row['gambar']) 
                ? base_url('asset/images/' . $row['gambar']) 
                : base_url('asset/images/default.png');

            // Tampilkan baris tabel
            echo "<tr>
                    <td>$no</td>
                    <td>$judul</td>
                    <td>$file_or_link</td>
                    <td><img src='$image_path' alt='Gambar' style='width:80px; height:auto;'></td>
                    <td>{$row['hits']} Kali</td>
                    <td>$tgl_Posting</td>
                    <td><center>
                      <a class='btn btn-success btn-xs' title='Edit Data' href='".base_url()."administrator/edit_download/{$row['id_download']}'><span class='glyphicon glyphicon-edit'></span></a>
                      <a class='btn btn-danger btn-xs' title='Delete Data' href='".base_url()."administrator/delete_download/{$row['id_download']}' onclick=\"return confirm('Apa anda yakin untuk hapus Data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                    </center></td>
                  </tr>";
            $no++;
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
