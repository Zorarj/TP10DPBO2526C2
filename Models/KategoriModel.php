<?php
class KategoriModel extends BaseModel
{
    protected string $table = 'kategori';

    public function all(): array
    {
        return $this->db->query("SELECT * FROM kategori ORDER BY id DESC")->fetchAll();
    }

    public function create(string $nama, string $deskripsi): void
    {
        $s = $this->db->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
        $s->execute([$nama, $deskripsi]);
    }

    public function update(int $id, string $nama, string $deskripsi): void
    {
        $s = $this->db->prepare("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
        $s->execute([$nama, $deskripsi, $id]);
    }
}
