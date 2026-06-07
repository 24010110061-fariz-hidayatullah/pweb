<div class="card">
    <div class="card-header">
        <h4><?= $button ?> Fakultas</h4>
    </div>

    <div class="card-body">

        <form action="<?= $action ?>" method="post">

            <?php if($button == 'Simpan'): ?>
            <div class="mb-3">
                <label>ID Fakultas</label>

                <input
                    type="number"
                    name="fakultas_id"
                    class="form-control"
                    value="<?= set_value('fakultas_id') ?>"
                    required>
            </div>
            <?php endif; ?>

            <div class="mb-3">

                <label>Nama Fakultas</label>

                <input
                    type="text"
                    name="fakultas_name"
                    class="form-control <?= form_error('fakultas_name') ? 'is-invalid' : '' ?>"
                    value="<?= set_value('fakultas_name', isset($fakultas['fakultas_name']) ? $fakultas['fakultas_name'] : '') ?>">

                <div class="invalid-feedback">
                    <?= form_error('fakultas_name') ?>
                </div>

            </div>

            <button class="btn btn-success">
                <?= $button ?>
            </button>

            <a href="<?= base_url('fakultas') ?>" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>