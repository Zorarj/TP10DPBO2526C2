<?php
class HomeViewModel extends BaseViewModel
{
    public function index(): void
    {
        $content = $this->template('home', [
            'total_kategori'   => (new KategoriModel())->count(),
            'total_buku'       => (new BukuModel())->count(),
            'total_anggota'    => (new AnggotaModel())->count(),
            'total_peminjaman' => (new PeminjamanModel())->count(),
        ]);
        $this->page('Beranda', 'home', $content);
    }
}
