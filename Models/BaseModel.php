<?php
abstract class BaseModel
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        $this->db = Database::get();
    }

    public function find(int $id): ?array
    {
        $s = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function delete(int $id): void
    {
        $s = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $s->execute([$id]);
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
