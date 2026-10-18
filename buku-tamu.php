                <?php
                include_once('templates/header.php');

                // pengecekan user role bukan operator maka tidak boleh mengakses halaman
                if(($_SESSION['role']) != 'operator') {
                    echo "<script>alert('anda tidak memiliki akses')</script>";
                    echo "<script>window.location.href='index.php'</script>";
                }
                ?>

                <?php
                require_once('function.php');
                include_once('templates/header.php');
                include_once('koneksi.php');
                ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Buku Tamu</h1>

                    <?php
                    // cek apakah tombol simpan ditekan
                    // jika ada tombol simpan
                    if (isset($_POST['simpan'])) {
                        if (tambah_tamu($_POST) > 0) {
                    ?>
                            <div class="alert alert-success" role="alert">
                                Data berhasil disimpan!
                            </div>
                    <?php
                        } else {
                    ?>
                            <div class="alert alert-danger" role="alert">
                                Data gagal disimpan!
                            </div>
                    <?php
                        }
                    }
                    ?>



                    <!-- DataTales Example -->
                    <div class="card-header py-3">
                        <button type="button" class="btn btn-primary btn-icon-split" 
                                data-toggle="modal" data-target="#tambahTamuModal">
                            <span class="icon text-white-50">
                                <i class="fas fa-plus"></i>
                            </span>
                            <span class="text">Data Tamu</span>
                        </button>
                    </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered datatable" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama Tamu</th>
                                            <th>Alamat</th>
                                            <th>No. Telp/HP</th>
                                            <th>Bertemu Dengan</th>
                                            <th>Kepentingan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $buku_tamu = query("SELECT * FROM buku_tamu");
                                        foreach ($buku_tamu as $tamu) :
                                        ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $tamu['tanggal'] ?></td>
                                            <td><?= $tamu['nama_tamu'] ?></td>
                                            <td><?= $tamu['alamat'] ?></td>
                                            <td><?= $tamu['no_hp'] ?></td>
                                            <td><?= $tamu['bertemu'] ?></td>
                                            <td><?= $tamu['kepentingan'] ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a class="btn btn-success btn-sm" href="edit-tamu.php?id=<?= $tamu['id_tamu'] ?>">Ubah</a>
                                                    <a class="btn btn-danger btn-sm" href="hapus-tamu.php?id=<?= $tamu['id_tamu'] ?>" 
                                                    onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</a>
                                                </div>
                                            </td>

                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
<?php

// ambil data tamu dengan kode terbesar dari tabel
$query = mysqli_query($koneksi, "SELECT max(id_tamu) as kodeTerbesar FROM buku_tamu");
$data = mysqli_fetch_array($query);
$kodeTamu = $data['kodeTerbesar'];

// ambil angka dari kode terbesar, pakai substr lalu ubah ke integer
$urutan = (int) substr($kodeTamu, 2, 3);

// tambahkan 1 untuk nomor urut berikutnya
$urutan++;

// bikin kode tamu baru
// sprintf("%03s", $urutan) bikin angka jadi 3 digit (misal 001, 002, dst)
$huruf = "zt";
$kodeTamu = $huruf . sprintf("%03s", $urutan);
?>

<!-- Modal -->
<div class="modal fade" id="tambahTamuModal" tabindex="-1" role="dialog" aria-labelledby="tambahTamuModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="tambahTamuModalLabel">Tambah Data Tamu</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form method="post" action="" enctype="multipart/form-data">
        <div class="modal-body">
          <!-- Hidden ID -->
          <input type="hidden" name="id_tamu" id="id_tamu" value="<?php echo $kodeTamu; ?>">

          <!-- Nama Tamu -->
          <div class="form-group row">
            <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" required>
            </div>
          </div>

          <!-- Alamat -->
          <div class="form-group row">
            <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-9">
              <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
            </div>
          </div>

          <!-- No. Telepon -->
          <div class="form-group row">
            <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="no_hp" name="no_hp" required>
            </div>
          </div>

          <!-- Bertemu Dengan -->
          <div class="form-group row">
            <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg.</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="bertemu" name="bertemu" required>
            </div>
          </div>

          <!-- Kepentingan -->
          <div class="form-group row">
            <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="kepentingan" name="kepentingan" required>
            </div>
          </div>
          <div class="form-group row">
            <label for="gambar" class="col-sm-3 col-form-label">Unggah Foto</label>
            <div class="custom-file col-sm-8">
              <input type="file" class="custom-file-input" id="gambar" name="gambar">
              <label class="custom-file-label" for="gambar">Choose file</label>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </form>

    </div>
  </div>
</div>

                <!-- Page level plugins -->
                <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
                <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

                <!-- Page level custom scripts -->
                <script src="assets/js/demo/datatables-demo.js"></script>
                <!-- /.container-fluid -->

                <?php
                
                include_once('templates/footer.php');
                ?>