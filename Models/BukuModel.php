<?php
class BukuModel extends BaseModel
{
    protected string $table = 'buku';

    // JOIN dengan tabel kategori (relasi PK-FK)
    public function allWithKategori(): array
    {
        $sql = "SELECT b.*, k.nama_kategori
                FROM buku b JOIN kategori k ON k.id = b.kategori_id
                ORDER BY b.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query("SELECT * FROM buku ORDER BY judul")->fetchAll();
    }

    public function create(int $kategoriId, string $judul, string $penulis, ?int $tahun, int $stok): void
    {
        $s = $this->db->prepare("INSERT INTO buku (kategori_id, judul, penulis, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?)");
        $s->execute([$kategoriId, $judul, $penulis, $tahun, $stok]);
    }

    public function update(int $id, int $kategoriId, string $judul, string $penulis, ?int $tahun, int $stok): void
    {
        $s = $this->db->prepare("UPDATE buku SET kategori_id = ?, judul = ?, penulis = ?, tahun_terbit = ?, stok = ? WHERE id = ?");
        $s->execute([$kategoriId, $judul, $penulis, $tahun, $stok, $id]);
    }
}
