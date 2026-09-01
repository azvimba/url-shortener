<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class UrlShortenerRepository
{
    private Database $database;
    private string $baseUrl = 'http://localhost:8000/'; 

    public function __construct()
    {
        $this->database = new Database();
    }

    public function findOrCreate(string $url, ?string $expiresAt): string
    {
        $shortenedUrl = $this->findByLongUrl($url);

        if ($shortenedUrl === null) {
            $shortenedUrl = $this->generateShortenedUrl();
            $this->database->insert($url, $shortenedUrl, $expiresAt);
        }

        return $this->baseUrl . $shortenedUrl;
    }

    private function generateShortenedUrl(): string
    {
        return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 6);
    }

    private function findByLongUrl(string $url): ?string
    {
        $result = $this->database->findByLongUrl($url);
        if ($result !== null) {
            return $result['shortened_url'];
        }

        return null;
    }
}