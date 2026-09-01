<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = $_POST['urlLongText'] ?? null;
$expiresAt = $_POST['expiresAt'] ?? null;

if ($path === '/generate' && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($url)) {
    require_once __DIR__ . '/../src/Controller/UrlShortenerController.php';
    require_once __DIR__ . '/../src/Repository/UrlShortenerRepository.php';

    $controller = new UrlShortenerController(new UrlShortenerRepository());
    $data = $controller->generate($url, $expiresAt);

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>URL Shortener</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.3"></script>
    </head>
    <body class="bg-white flex items-center justify-center min-h-screen p-6">
        <div class="w-full max-w-sm">
            <label for="urlLongText" class="mb-3 ml-2 block text-[20px] font-black text-slate-600">
                Enter the url
            </label>

            <form name="urlForm" class="flex flex-col gap-4 bg-white" method="POST" action="#" novalidate>
                <div class="group relative mb-4">
                    <input
                        type="url"
                        id="urlLongText"
                        name="urlLongText"
                        placeholder="https://consumerexperts.com/uk/"
                        required
                        class="peer h-16 w-full rounded-2xl border-2 border-slate-100 bg-white pl-16 pr-6 font-bold text-slate-700 placeholder-slate-300 transition-all focus:border-rose-600 focus:outline-none [.validated_&]:invalid:border-pink-600 [.validated_&]:invalid:ring-2 [.validated_&]:invalid:ring-pink-200"
                    >

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 transition-all group-focus-within:text-rose-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    </span>

                    <p id="urlError" class="mt-2 hidden text-sm text-pink-600 [.validated_&]:peer-invalid:block">
                        Please provide a valid URL.
                    </p>
                </div>

                <div class="mb-4">
                    <label for="expiresAt" class="mb-2 ml-2 block text-[16px] font-bold text-slate-600">
                        Expiry date and time (optional)
                    </label>
                    <input
                        type="datetime-local"
                        id="expiresAt"
                        name="expiresAt"
                        class="h-14 w-full rounded-2xl border-2 border-slate-100 bg-white px-4 font-medium text-slate-700 placeholder-slate-300 transition-all focus:border-rose-600 focus:outline-none"
                    >
                    <p class="ml-2 mt-2 text-xs text-slate-500">Leave empty if the short URL should never expire.</p>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-500 px-14 py-5 font-medium text-white transition hover:bg-pink-60 group-invalid:pointer-events-none group-invalid:opacity-30"
                >
                    Generate
                </button>
            </form>

            <div id="result" class="mt-4 text-center text-lg font-semibold text-gray-700"></div>
        </div>
    </body>
</html>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.querySelector('form[name="urlForm"]');
        const urlInput = document.getElementById('urlLongText');
        const expiresAtInput = document.getElementById('expiresAt');
        const resultText = document.getElementById('result');

        const isValidUrl = (url) => {
            try {
                new URL(url);
                return true;
            } catch {
                return false;
            }
        };

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const longUrl = urlInput.value.trim();
            const expiresAt = expiresAtInput.value || null;

            if (!isValidUrl(longUrl)) {
                resultText.textContent = 'Please enter a valid URL.';
                resultText.classList.add('text-pink-600');
                return;
            }

            resultText.textContent = 'Generating…';
            resultText.classList.remove('text-pink-600');

            try {
                const formData = new FormData();
                formData.append('urlLongText', longUrl);

                if (expiresAt) {
                    formData.append('expiresAt', expiresAt);
                }

                const response = await fetch('/generate', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    const errText = await response.text();
                    throw new Error(errText || `Server returned ${response.status}`);
                }

                const data = await response.json();
                resultText.textContent = '';
                resultText.classList.remove('text-pink-600');

                if (data.success) {
                    const shortUrlLink = document.createElement('a');
                    shortUrlLink.href = data.shortUrl;
                    shortUrlLink.target = '_blank';
                    shortUrlLink.rel = 'noopener noreferrer';
                    shortUrlLink.className = 'text-blue-500 hover:underline';
                    shortUrlLink.textContent = data.shortUrl;
                    resultText.appendChild(shortUrlLink);

                    shortUrlLink.addEventListener('click', (event) => {
                        event.preventDefault();
                        window.location.href = data.fullUrl;
                    });
                } else {
                    resultText.textContent = data.error ?? 'Failed to generate short URL';
                    resultText.classList.add('text-pink-600');
                }
            } catch (err) {
                resultText.textContent = 'An unexpected processingerror has occurred. Please try again.';
                resultText.classList.add('text-pink-600');
            }
        });
    });
</script>
