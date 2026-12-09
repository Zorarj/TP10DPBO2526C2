<?php
class PeminjamanModel extends BaseModel
{
    protected string $table = 'peminjaman';

    // JOIN dengan tabel anggota dan buku (relasi PK-FK)
    public function allWithRelasi(): array
    {
        $sql = "SELECT p.*, a.nama AS nama_anggota, b.judul AS judul_buku
                FROM peminjaman p
                JOIN anggota a ON a.id = p.anggota_id
                JOIN buku b ON b.id = p.buku_id
                ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function create(int $anggotaId, int $bukuId, string $pinjam, ?string $kembali, string $status): void
    {
        $s = $this->db->prepare("INSERT INTO peminjaman (anggota_id, buku_id, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, ?)");
        $s->execute([$anggotaId, $bukuId, $pinjam, $kembali, $status]);
    }

    public function update(int $id, int $anggotaId, int $bukuId, string $pinjam, ?string $kembali, string $status): void
    {
        $s = $this->db->prepare("UPDATE peminjaman SET anggota_id = ?, buku_id = ?, tanggal_pinjam = ?, tanggal_kembali = ?, status = ? WHERE id = ?");
        $s->execute([$anggotaId, $bukuId, $pinjam, $kembali, $status, $id]);
    }
}
