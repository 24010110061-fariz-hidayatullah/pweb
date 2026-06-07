<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4>Data prodi</h4>

        <a href="<?= base_url('prodi/tambah') ?>" class="btn btn-primary">
            Tambah
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered" id="datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; foreach($prodi as $f): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $f['prodi_name'] ?></td>

                    <td>
                        <a href="<?= base_url('prodi/ubah/'.$f['prodi_id']) ?>"
                           class="btn btn-warning btn-sm">
                           Edit
                        </a>

                        <a href="<?= base_url('prodi/hapus/'.$f['prodi_id']) ?>"
                           class="btn btn-danger btn-sm btn-hapus">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>