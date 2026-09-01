<?php

declare(strict_types=1);

final class Database
{
    private string $databaseFile;
    private string $tableName = 'url_shortener';
    private PDO $db;

    public function __construct()
    {
        $this->databaseFile = __DIR__ . '/../../src/storage/database.db';
        $this->db = new PDO('sqlite:' . $this->databaseFile);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->createTable();
    }

    public function createTable(): void
    {
        $sql = <<<'SQL'
            CREATE TABLE IF NOT EXISTS `url_shortener` (
                `id` INTEGER PRIMARY KEY AUTOINCREMENT,
                `long_url` VARCHAR(100) NOT NULL UNIQUE,
                `shortened_url` VARCHAR(100) NOT NULL,
                `expires_at` DATETIME DEFAULT NULL
            );
        SQL;

        $this->db->exec($sql);
    }

    public function insert(string $longUrl, string $shortenedUrl, ?string $expiresAt): void
    {
        $sql = 'INSERT INTO `url_shortener` (`long_url`, `shortened_url`, `expires_at`) VALUES (:long_url, :shortened_url, :expires_at)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':long_url' => $longUrl,
            ':shortened_url' => $shortenedUrl,
            ':expires_at' => $expiresAt,
        ]);

        if ($this->db->lastInsertId() === false) {
            throw new RuntimeException('Failed to generate the shortened URL.');
        }
    }

    public function findByLongUrl(string $longUrl): ?array
    {
        $sql = 'SELECT * FROM `url_shortener` WHERE `long_url` = :long_url AND (`expires_at` IS NULL OR `expires_at` > CURRENT_TIMESTAMP)';
        $stmt = $this->db->prepare($sql);
       
        $stmt->execute([':long_url' => $longUrl]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}   