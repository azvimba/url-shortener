<?php

declare(strict_types=1);

class UrlShortenerController
{

   public function __construct(private readonly UrlShortenerRepository $repository)
   {
   }

   public function generate(String $url, ?String $expiresAt): array
   {
      return [
         'success' => true,
         'shortUrl' => $this->repository->findOrCreate($url, $expiresAt),
         'fullUrl' => $url
      ];
   }
}