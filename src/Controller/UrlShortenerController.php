<?php

declare(strict_types=1);

class UrlShortenerController
{

   public function __construct(private readonly UrlShortenerRepository $repository)
   {

   }

   public function generate(String $url): string
   {  
      return json_encode(['success' => true,'url' => $this->repository->findOrCreate($url)]);
   }

   public function redirect(string $shortenedUrl): void
   {
      $longUrl = $this->repository->findByShortenedUrl($shortenedUrl);

      if ($longUrl !== null) {
         header('Location: ' . $longUrl);
         exit;
      }

      http_response_code(404);
      echo 'URL not found.';
   }
}