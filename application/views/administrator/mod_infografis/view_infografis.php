<div class="col-xs-12">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Infografis</h3>
            <a class='pull-right btn btn-primary btn-sm' href='<?php echo base_url(); ?>administrator/tambah_infografis'>Tambahkan Data</a>
        </div>
        <div class="box-body">
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style='width:20px'>No</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aktif</th>
                        <th style='width:70px'>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($infografis as $row) {
                        $judul = isset($row['judul']) ? $row['judul'] : 'Tidak tersedia';
                        $deskripsi = isset($row['deskripsi']) ? substr($row['deskripsi'], 0, 50) . '...' : 'Tidak tersedia';
                        $gambar = isset($row['gambar']) ? base_url('uploads/infografis/' . $row['gambar']) : base_url('uploads/default.jpg');
                        $aktif = isset($row['aktif']) ? $row['aktif'] : 'N';

                        echo "<tr>
                                <td>$no</td>
                                <td>$judul</td>
                                <td>$deskripsi</td>
                                <td><img src='$gambar' width='100'></td>
                                <td>$aktif</td>
                                <td><center>
                                    <a class='btn btn-success btn-xs' title='Edit Data' href='" . base_url() . "administrator/edit_infografis/$row[id]'><span class='glyphicon glyphicon-edit'></span></a>
                                    <a class='btn btn-danger btn-xs' title='Delete Data' href='" . base_url() . "administrator/delete_infografis/$row[id]' onclick=\"return confirm('Apakah Anda yakin?')\"><span class='glyphicon glyphicon-remove'></span></a>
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
