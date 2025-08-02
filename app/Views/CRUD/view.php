<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<main>
    <div class="title">
        <h1>Data Mahasiswa</h1>
        <a href="<?= site_url('crud/new'); ?>"><button class="btn-add">Tambah Data</button></a>
    </div>

    <div class="table">
        <table border="1" cellspacing="0" cellpadding="10">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Universitas</th>
                <th>No. HP</th>
                <th>Action</th>
            </tr>

            <?php
            if (empty($mahasiswa)) {
            ?>
                <tr>
                    <td colspan="7">Tidak ada data</td>
                </tr>
            <?php
            } else {
                $i = 1;
                foreach ($mahasiswa as $m) {
            ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $m['nim']; ?></td>
                        <td><?= $m['nama']; ?></td>
                        <td><?= $m['prodi']; ?></td>
                        <td><?= $m['universitas']; ?></td>
                        <td><?= $m['nomor_handphone'];?></td>
                        <td class="action">
                            <form action="<?= site_url('crud/' . $m['nim']); ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')" style="display:inline;">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                            <a href="<?= site_url('crud/' . $m['nim'] . '/edit'); ?>"><button class="btn-update">Update</button></a>
                        </td>
                    </tr>
            <?php
                }
            }
            ?>
        </table>
    </div>
</main>

<?= $this->endSection(); ?>