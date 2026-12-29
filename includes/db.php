<?php
declare(strict_types=1);

// DATABASE_URL varsa məlumat Postgres-də, yoxdursa storage/*.json fayllarında saxlanır.
function db(): ?PDO
{
    static $pdo = null;
    $url = getenv('DATABASE_URL');
    if (!$url) {
        return null;
    }
    if ($pdo === null) {
        $p = parse_url(trim($url));
        $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
            $p['host'], $p['port'] ?? 5432, ltrim($p['path'], '/'));
        $pdo = new PDO($dsn, urldecode($p['user']), urldecode($p['pass']),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('CREATE TABLE IF NOT EXISTS kv (name text PRIMARY KEY, data text NOT NULL)');
        $pdo->exec('CREATE TABLE IF NOT EXISTS sessions (id text PRIMARY KEY, data text NOT NULL, updated bigint NOT NULL)');
    }
    return $pdo;
}

final class DbSessions implements SessionHandlerInterface
{
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string
    {
        $q = db()->prepare('SELECT data FROM sessions WHERE id = ?');
        $q->execute([$id]);
        return (string)($q->fetchColumn() ?: '');
    }

    public function write(string $id, string $data): bool
    {
        return db()->prepare('INSERT INTO sessions VALUES (?, ?, ?)
            ON CONFLICT (id) DO UPDATE SET data = EXCLUDED.data, updated = EXCLUDED.updated')
            ->execute([$id, $data, time()]);
    }

    public function destroy(string $id): bool
    {
        return db()->prepare('DELETE FROM sessions WHERE id = ?')->execute([$id]);
    }

    public function gc(int $max): int|false
    {
        $q = db()->prepare('DELETE FROM sessions WHERE updated < ?');
        $q->execute([time() - $max]);
        return $q->rowCount();
    }
}
