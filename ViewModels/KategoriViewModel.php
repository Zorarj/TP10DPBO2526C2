<?php
class KategoriViewModel extends BaseViewModel
{
    private KategoriModel $model;

    public function __construct()
    {
        $this->model = new KategoriModel();
    }

    public function index(): void
    {
        $rows = '';
        foreach ($this->model->all() as $r) {
            $rows .= $this->template('kategori_row', $r);
        }
        $content = $this->template('kategori_list', ['rows' => $rows], ['rows']);
        $this->page('Data Kategori', 'kategori', $content);
    }

    public function form(?int $id = null): void
    {
        $d = ['id' => '', 'nama_kategori' => '', 'deskripsi' => ''];
        if ($id) {
            $d = $this->model->find($id);
            if (!$d) {
                $this->flash('error', 'Data tidak ditemukan.');
                $this->redirect('kategori');
            }
        }
        $d['judul_form'] = $id ? 'Edit' : 'Tambah';
        $this->page('Form Kategori', 'kategori', $this->template('kategori_form', $d));
    }

    public function save(): void
    {
        $id   = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama_kategori'] ?? '');
        $desk = trim($_POST['deskripsi'] ?? '');

        if ($nama === '') {
            $this->flash('error', 'Nama kategori wajib diisi.');
            $this->redirect('kategori', $id ? "&action=edit&id=$id" : '&action=create');
        }
        if ($id) {
            $this->model->update($id, $nama, $desk);
            $this->flash('success', 'Kategori berhasil diperbarui.');
        } else {
            $this->model->create($nama, $desk);
            $this->flash('success', 'Kategori berhasil ditambahkan.');
        }
        $this->redirect('kategori');
    }

    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            $this->flash('success', 'Kategori berhasil dihapus.');
        } catch (PDOException $e) {
            $this->flash('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh data buku.');
        }
        $this->redirect('kategori');
    }
}
