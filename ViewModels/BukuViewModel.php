<?php
class BukuViewModel extends BaseViewModel
{
    private BukuModel $model;
    private KategoriModel $kategori;

    public function __construct()
    {
        $this->model    = new BukuModel();
        $this->kategori = new KategoriModel();
    }

    public function index(): void
    {
        $rows = '';
        foreach ($this->model->allWithKategori() as $r) {
            $rows .= $this->template('buku_row', $r);
        }
        $this->page('Data Buku', 'buku', $this->template('buku_list', ['rows' => $rows], ['rows']));
    }

    public function form(?int $id = null): void
    {
        $d = ['id' => '', 'kategori_id' => '', 'judul' => '', 'penulis' => '', 'tahun_terbit' => '', 'stok' => 1];
        if ($id) {
            $d = $this->model->find($id);
            if (!$d) {
                $this->flash('error', 'Data tidak ditemukan.');
                $this->redirect('buku');
            }
        }
        $opts = [];
        foreach ($this->kategori->all() as $k) {
            $opts[$k['id']] = $k['nama_kategori'];
        }
        if (!$opts) {
            $this->flash('error', 'Tambahkan kategori terlebih dahulu.');
            $this->redirect('kategori');
        }
        $d['judul_form']       = $id ? 'Edit' : 'Tambah';
        $d['options_kategori'] = $this->options($opts, $d['kategori_id']);
        $this->page('Form Buku', 'buku', $this->template('buku_form', $d, ['options_kategori']));
    }

    public function save(): void
    {
        $id     = (int) ($_POST['id'] ?? 0);
        $kat    = (int) ($_POST['kategori_id'] ?? 0);
        $judul  = trim($_POST['judul'] ?? '');
        $penulis = trim($_POST['penulis'] ?? '');
        $tahun  = ($_POST['tahun_terbit'] ?? '') !== '' ? (int) $_POST['tahun_terbit'] : null;
        $stok   = max(0, (int) ($_POST['stok'] ?? 0));

        if (!$kat || $judul === '' || $penulis === '') {
            $this->flash('error', 'Kategori, judul, dan penulis wajib diisi.');
            $this->redirect('buku', $id ? "&action=edit&id=$id" : '&action=create');
        }
        if ($id) {
            $this->model->update($id, $kat, $judul, $penulis, $tahun, $stok);
            $this->flash('success', 'Buku berhasil diperbarui.');
        } else {
            $this->model->create($kat, $judul, $penulis, $tahun, $stok);
            $this->flash('success', 'Buku berhasil ditambahkan.');
        }
        $this->redirect('buku');
    }

    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            $this->flash('success', 'Buku berhasil dihapus.');
        } catch (PDOException $e) {
            $this->flash('error', 'Buku tidak bisa dihapus karena masih ada riwayat peminjaman.');
        }
        $this->redirect('buku');
    }
}
