<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TFLI URL Shortener</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.3"></script>
    </head>
    <body class="bg-white flex items-center justify-center min-h-screen p-6">
        <div class="w-full max-w-sm">
            <label for="urlLongText" class="block text-[20px] font-black text-slate-600 mb-3 ml-2">Enter the url</label>

            <form name="urlForm" class="bg-white flex flex-col gap-4" method="POST" action="/urlShortener/submit" novalidate>
                <div class="group relative mb-4">
                    <input
                        type="url"
                        id="urlLongText"
                        name="urlLongText"
                        placeholder="https://consumerexperts.com/uk/"
                        required
                        class="peer w-full h-16 bg-white border-2 border-slate-100 rounded-2xl pl-16 pr-6 font-bold placeholder-slate-300 focus:outline-none focus:border-rose-600 transition-all [.validated_&]:invalid:border-pink-600 [.validated_&]:invalid:ring-2 [.validated_&]:invalid:ring-pink-200"
                    >

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-rose-600 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </span>

                    <p id="urlError" class="mt-2 hidden [.validated_&]:peer-invalid:block text-pink-600 text-sm">
                        Please provide a valid URL.
                    </p>
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-500 font-medium rounded-lg py-5 px-14 text-white transition hover:bg-pink-60 group-invalid:pointer-events-none group-invalid:opacity-30"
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

        if (!form) {
            return;
        }

        const urlInput = document.getElementById('urlLongText');
        const urlError = document.getElementById('urlError');

        const isValidUrl = (url) => {
            try {
                new URL(url);
                return true;
            } catch (error) {
                return false;
            }
        };

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const urlValue = urlInput.value.trim();
            urlError.style.display = 'none';
            
            if (!isValidUrl(urlValue)) {
                urlError.style.display = 'block';
                return;
            }

            const formData = new FormData(form);
            
            await fetch(form.action, {
                method: form.method,
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(async (response) => {
                const contentType = response.headers.get('content-type') || '';
                const data = contentType.includes('application/json')
                    ? await response.json()
                    : { success: false, message: await response.text() };

                if (!response.ok) {
                    throw new Error(data.message || 'Request failed');
                }

                return data;
            })
            .then((data) => {
                if (data.success) {
                    document.getElementById('result').textContent = `Shortened URL: ${data.url}`;
                } else {
                     document.getElementById('result').textContent = 'An error occurred while processing your request.';
                }
            })
            .catch((error) => {
                 document.getElementById('result').textContent = 'An error occurred while processing your request.';
            });
        });
    });
</script>

<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = $_POST['urlLongText'];
 if ($path === '/urlShortener/submit' && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($url)) {
    require_once __DIR__ . '/../src/Controller/UrlShortenerController.php';

    require_once __DIR__ . '/../src/Repository/UrlShortenerRepository.php';

    $controller = new UrlShortenerController(new UrlShortenerRepository());
  
    $controller->generate($url);
}