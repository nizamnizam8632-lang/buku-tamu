<?php
include_once('templates/header.php');
require_once('function.php');

// jika ada id_tamu di URL
if (isset($_GET['id'])) {
    $id_tamu = $_GET['id'];
    $data = query("SELECT * FROM buku_tamu WHERE id_tamu = '$id_tamu'")[0];
} else {
    $data = []; // biar tidak undefined
}

?>


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

    <?php
    // jika ada tombol simpan
    if (isset($_POST['simpan'])) {
        if (ubah_tamu($_POST) > 0) {
    ?>
            <div class="alert alert-success" role="alert">
                Data berhasil diubah!
            </div>
    <?php
        } else {
    ?>
            <div class="alert alert-danger" role="alert">
                Data gagal diubah!
            </div>
    <?php
        }
    }
    ?>

    <!-- Konten Edit Data Tamu -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6>Data Tamu</h6>
        </div>
        <div class="card-body">
            <form method="post" action="" enctype="multipart/form-data">

  <!-- Hidden ID -->
  <input type="hidden" name="id_tamu" id="id_tamu" value="<?= $id_tamu ?>">
  <input type="hidden" name="gambarLama" id="gambarLama" value="<?= $data['gambar']; ?>">
  <!-- Nama Tamu -->
  <div class="form-group row">
    <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" value="<?= $data['nama_tamu'] ?>">
    </div>
  </div>

  <!-- Alamat -->
  <div class="form-group row">
    <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
    <div class="col-sm-8">
      <textarea class="form-control" id="alamat" name="alamat"><?= $data['alamat'] ?></textarea>
    </div>
  </div>

  <!-- No. Telepon -->
  <div class="form-group row">
    <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= $data['no_hp'] ?>">
    </div>
  </div>

  <!-- Bertemu Dengan -->
  <div class="form-group row">
    <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg.</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="bertemu" name="bertemu" value="<?= $data['bertemu'] ?>">
    </div>
  </div>

  <!-- Kepentingan -->
  <div class="form-group row">
    <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="kepentingan" name="kepentingan" value="<?= $data['kepentingan'] ?>">
    </div>
  </div>

  <!-- Gambar Foto -->
  <div class="form-group row">
    <label for="gambar" class="col-sm-3 col-form-label">Gambar Foto</label>
    <div class="col-sm-8">
        <img src="assets/upload_gambar/<?= $data['gambar']; ?>" alt="" width="30%">
        <input type="file" class="form-control-file" id="gambar" name="gambar">
    </div>
</div>

  <!-- Tombol -->
  <div class="form-group row">
    <div class="col-sm-8 offset-sm-3">
      <a href="buku-tamu.php" class="btn btn-secondary">Kembali</a>
      <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </div>
  </div>
</form>

        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>
