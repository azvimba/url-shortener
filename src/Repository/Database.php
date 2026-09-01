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
                `shortened_url` VARCHAR(100) NOT NULL
            );
        SQL;

        $this->db->exec($sql);
    }

    public function insert(string $longUrl, string $shortenedUrl): void
    {
        $sql = 'INSERT INTO `url_shortener` (`long_url`, `shortened_url`) VALUES (:long_url, :shortened_url)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':long_url' => $longUrl,
            ':shortened_url' => $shortenedUrl,
        ]);

        if ($this->db->lastInsertId() === false) {
            throw new RuntimeException('Failed to generate the shortened URL.');
        }
    }

    public function findByLongUrl(string $longUrl): ?array
    {
        $sql = 'SELECT * FROM `url_shortener` WHERE `long_url` = :long_url';
        $stmt = $this->db->prepare($sql);
       
        $stmt->execute([':long_url' => $longUrl]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}   