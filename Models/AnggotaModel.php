<?php
class AnggotaModel extends BaseModel
{
    protected string $table = 'anggota';

    public function all(): array
    {
        return $this->db->query("SELECT * FROM anggota ORDER BY id DESC")->fetchAll();
    }

    public function create(string $nama, string $email, string $telepon, string $alamat): void
    {
        $s = $this->db->prepare("INSERT INTO anggota (nama, email, telepon, alamat) VALUES (?, ?, ?, ?)");
        $s->execute([$nama, $email, $telepon, $alamat]);
    }

    public function update(int $id, string $nama, string $email, string $telepon, string $alamat): void
    {
        $s = $this->db->prepare("UPDATE anggota SET nama = ?, email = ?, telepon = ?, alamat = ? WHERE id = ?");
        $s->execute([$nama, $email, $telepon, $alamat, $id]);
    }
}
