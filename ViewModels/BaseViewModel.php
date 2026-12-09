<?php
abstract class BaseViewModel
{
    /** Sanitasi output */
    protected function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Data binding: baca template .html murni, lalu ganti {{placeholder}}
     * dengan data. Semua nilai di-escape, kecuali key di $raw
     * (berisi HTML yang sudah dibangun dari template lain yang aman).
     */
    protected function template(string $name, array $data = [], array $raw = []): string
    {
        $html = file_get_contents(__DIR__ . '/../Views/' . $name . '.html');
        foreach ($data as $key => $value) {
            $val = in_array($key, $raw, true) ? (string) $value : $this->e($value);
            $html = str_replace('{{' . $key . '}}', $val, $html);
        }
        return $html;
    }

    /** Render halaman penuh (layout + konten) */
    protected function page(string $title, string $active, string $content): void
    {
        $flash = '';
        if (isset($_SESSION['flash'])) {
            $flash = $this->template('flash', $_SESSION['flash']);
            unset($_SESSION['flash']);
        }
        $data = ['title' => $title, 'flash' => $flash, 'content' => $content];
        foreach (['home', 'kategori', 'buku', 'anggota', 'peminjaman'] as $p) {
            $data['nav_' . $p] = ($p === $active) ? 'active' : '';
        }
        echo $this->template('layout', $data, ['flash', 'content']);
    }

    /** Bangun <option> dari array [value => label] */
    protected function options(array $items, $selected = null): string
    {
        $out = '';
        foreach ($items as $value => $label) {
            $out .= $this->template('option', [
                'value'    => $value,
                'label'    => $label,
                'selected' => ((string) $value === (string) $selected) ? 'selected' : '',
            ], ['selected']);
        }
        return $out;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function redirect(string $page, string $extra = ''): void
    {
        header('Location: index.php?page=' . $page . $extra);
        exit;
    }
}
