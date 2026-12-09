<?php
class PeminjamanViewModel extends BaseViewModel
{
    private PeminjamanModel $model;
    private AnggotaModel $anggota;
    private BukuModel $buku;

    public function __construct()
    {
        $this->model   = new PeminjamanModel();
        $this->anggota = new AnggotaModel();
        $this->buku    = new BukuModel();
    }

    public function index(): void
    {
        $rows = '';
        foreach ($this->model->allWithRelasi() as $r) {
            $r['tanggal_kembali'] = $r['tanggal_kembali'] ?? '-';
            $rows .= $this->template('peminjaman_row', $r);
        }
        $this->page('Data Peminjaman', 'peminjaman', $this->template('peminjaman_list', ['rows' => $rows], ['rows']));
    }

    public function form(?int $id = null): void
    {
        $d = [
            'id' => '', 'anggota_id' => '', 'buku_id' => '',
            'tanggal_pinjam' => date('Y-m-d'), 'tanggal_kembali' => '', 'status' => 'Dipinjam',
        ];
        if ($id) {
            $d = $this->model->find($id);
            if (!$d) {
                $this->flash('error', 'Data tidak ditemukan.');
                $this->redirect('peminjaman');
            }
        }
        $optA = [];
        foreach ($this->anggota->all() as $a) { $optA[$a['id']] = $a['nama']; }
        $optB = [];
        foreach ($this->buku->all() as $b) { $optB[$b['id']] = $b['judul']; }
        if (!$optA || !$optB) {
            $this->flash('error', 'Data anggota dan buku harus tersedia terlebih dahulu.');
            $this->redirect('peminjaman');
        }
        $d['judul_form']      = $id ? 'Edit' : 'Tambah';
        $d['options_anggota'] = $this->options($optA, $d['anggota_id']);
        $d['options_buku']    = $this->options($optB, $d['buku_id']);
        $d['options_status']  = $this->options(['Dipinjam' => 'Dipinjam', 'Dikembalikan' => 'Dikembalikan'], $d['status']);
        $d['tanggal_kembali'] = $d['tanggal_kembali'] ?? '';
        $this->page('Form Peminjaman', 'peminjaman',
            $this->template('peminjaman_form', $d, ['options_anggota', 'options_buku', 'options_status']));
    }

    public function save(): void
    {
        $id      = (int) ($_POST['id'] ?? 0);
        $anggota = (int) ($_POST['anggota_id'] ?? 0);
        $buku    = (int) ($_POST['buku_id'] ?? 0);
        $pinjam  = trim($_POST['tanggal_pinjam'] ?? '');
        $kembali = trim($_POST['tanggal_kembali'] ?? '') ?: null;
        $status  = in_array($_POST['status'] ?? '', ['Dipinjam', 'Dikembalikan'], true) ? $_POST['status'] : 'Dipinjam';

        if (!$anggota || !$buku || $pinjam === '') {
            $this->flash('error', 'Anggota, buku, dan tanggal pinjam wajib diisi.');
            $this->redirect('peminjaman', $id ? "&action=edit&id=$id" : '&action=create');
        }
        if ($id) {
            $this->model->update($id, $anggota, $buku, $pinjam, $kembali, $status);
            $this->flash('success', 'Peminjaman berhasil diperbarui.');
        } else {
            $this->model->create($anggota, $buku, $pinjam, $kembali, $status);
            $this->flash('success', 'Peminjaman berhasil ditambahkan.');
        }
        $this->redirect('peminjaman');
    }

    public function delete(int $id): void
    {
        $this->model->delete($id);
        $this->flash('success', 'Peminjaman berhasil dihapus.');
        $this->redirect('peminjaman');
    }
}
