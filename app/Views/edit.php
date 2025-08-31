<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>
<div class="container py-3">
    <h4 class="text-center">Ubah Data</h4>
    <form method="POST" action="/edit/<?= $datas['id'] ?>" class="mt-3">
      <?= csrf_field(); ?>
      <input type="hidden" name="id" value="<?= $datas['id'] ?>">
      <div class="mb-3">
        <label for="NIM" class="form-label">NIM</label>
        <input type="text" class="form-control" id="NIM" name="nim" value="<?= $datas['nim'] ?>">
      </div>
      <div class="mb-3">
        <label for="NAMA" class="form-label">NAMA</label>
        <input type="text" class="form-control" id="NAMA" name="nama" value="<?= $datas['nama'] ?>">
      </div>
      <div class="mb-3">
        <p>Jenis Kelamin</p>
        <div class="d-flex gap-3">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="jk" value="L" id="lakilaki" <?= ($datas['jenis_kelamin'] == "L") ? 'checked' : ''; ?>>
            <label class="form-check-label" for="lakilaki">
              Laki - Laki
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="jk" value="P" id="perempuan" <?= ($datas['jenis_kelamin'] == "P") ? 'checked' : ''; ?>>
            <label class="form-check-label" for="perempuan">
              Perempuan
            </label>
          </div>
        </div>
      </div>
      <div class="mb-3">
        <label for="tgl" class="form-label">Tanggal Lahir</label>
        <input type="date" class="form-control" id="tgl" name="tgl_lahir" value="<?= $datas['tgl_lahir'] ?>">
      </div>
      <div class="mt-4 d-flex gap-2">
        <a class="btn btn-secondary" href="/">Kembali</a>
        <button type="submit" class="btn btn-success" name="submit">Submit</button>
      </div>
    </form>
  </div>
<?= $this->endSection('content') ?>