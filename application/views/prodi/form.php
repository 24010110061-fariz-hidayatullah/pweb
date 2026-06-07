<div class="card">
    <div class="card-header">
        <h4><?= $button ?> prodi</h4>
    </div>

    <div class="card-body">

        <form action="<?= $action ?>" method="post">

            <?php if($button == 'Simpan'): ?>
            <div class="mb-3">
                <label>ID prodi</label>

                <input
                    type="number"
                    name="prodi_id"
                    class="form-control"
                    value="<?= set_value('prodi_id') ?>"
                    required>
            </div>
            <?php endif; ?>

            <div class="mb-3">

                <label>Nama prodi</label>

                <input
                    type="text"
                    name="prodi_name"
                    class="form-control <?= form_error('prodi_name') ? 'is-invalid' : '' ?>"
                    value="<?= set_value('prodi_name', isset($prodi['prodi_name']) ? $prodi['prodi_name'] : '') ?>">

                <div class="invalid-feedback">
                    <?= form_error('prodi_name') ?>
                </div>

            </div>

            <button class="btn btn-success">
                <?= $button ?>
            </button>

            <a href="<?= base_url('prodi') ?>" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>