<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>
<div class="container py-3">
  <h4 class="w-100 text-center">Data Mahasiswa</h1>
    <a class="btn btn-primary mt-3" href="/tambah">Tambah Data</a>
    <table class="table mt-3">
      <thead>
        <tr class="text-center">
          <th>ID</th>
          <th>NIM</th>
          <th>NAMA</th>
          <th>JENIS KELAMIN</th>
          <th>TANGGAL LAHIR</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($datas as $data): ?>
          <tr class="text-center">
            <td><?= $data['id'] ?></td>
            <td><?= $data['nim'] ?></td>
            <td><?= $data['nama'] ?></td>
            <td><?= $data['jenis_kelamin'] ?></td>
            <td><?= date("d F Y", strtotime($data['tgl_lahir'])) ?></td>
            <td>
              <a class="btn btn-warning text-white" href="/edit/<?= $data['id'] ?>">Edit</a>
              <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete<?= $data['id'] ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
</div>

<!-- modal delete -->
<?php
foreach ($datas as $data):
?>
  <div class="modal fade" id="modalDelete<?= $data['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="staticBackdropLabel">Apakah Anda Ingin Menghapus Data <?= $data['nama'] ?>?</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <form action="/delete/<?= $data['id'] ?>" method="POST">
            <?= csrf_field(); ?>
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
            <button type="submit" class="btn btn-danger">Hapus</button>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?= $this->endSection('content') ?>