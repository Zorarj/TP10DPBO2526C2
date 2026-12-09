<?php
class AnggotaViewModel extends BaseViewModel
{
    private AnggotaModel $model;

    public function __construct()
    {
        $this->model = new AnggotaModel();
    }

    public function index(): void
    {
        $rows = '';
        foreach ($this->model->all() as $r) {
            $rows .= $this->template('anggota_row', $r);
        }
        $this->page('Data Anggota', 'anggota', $this->template('anggota_list', ['rows' => $rows], ['rows']));
    }

    public function form(?int $id = null): void
    {
        $d = ['id' => '', 'nama' => '', 'email' => '', 'telepon' => '', 'alamat' => ''];
        if ($id) {
            $d = $this->model->find($id);
            if (!$d) {
                $this->flash('error', 'Data tidak ditemukan.');
                $this->redirect('anggota');
            }
        }
        $d['judul_form'] = $id ? 'Edit' : 'Tambah';
        $this->page('Form Anggota', 'anggota', $this->template('anggota_form', $d));
    }

    public function save(): void
    {
        $id      = (int) ($_POST['id'] ?? 0);
        $nama    = trim($_POST['nama'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $alamat  = trim($_POST['alamat'] ?? '');

        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Nama wajib diisi dan email harus valid.');
            $this->redirect('anggota', $id ? "&action=edit&id=$id" : '&action=create');
        }
        if ($id) {
            $this->model->update($id, $nama, $email, $telepon, $alamat);
            $this->flash('success', 'Anggota berhasil diperbarui.');
        } else {
            $this->model->create($nama, $email, $telepon, $alamat);
            $this->flash('success', 'Anggota berhasil ditambahkan.');
        }
        $this->redirect('anggota');
    }

    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            $this->flash('success', 'Anggota berhasil dihapus.');
        } catch (PDOException $e) {
            $this->flash('error', 'Anggota tidak bisa dihapus karena masih memiliki riwayat peminjaman.');
        }
        $this->redirect('anggota');
    }
}
