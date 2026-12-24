<?php

declare(strict_types=1);

// Public read-only catalog endpoint. BASE-SEC-001: never resolve caller paths.
(static function (): void {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');

    $reject = static function (int $status, string $error): void {
        http_response_code($status);
        echo json_encode(['error' => $error], JSON_UNESCAPED_SLASHES);
    };

    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        $reject(405, 'method_not_allowed');
        return;
    }

    $length = $_SERVER['CONTENT_LENGTH'] ?? null;
    if ($length !== null) {
        if ((!is_string($length) && !is_int($length)) || !ctype_digit((string) $length)) {
            $reject(400, 'invalid_request');
            return;
        }
        if ((int) $length > 4096) {
            $reject(413, 'request_too_large');
            return;
        }
    }

    $locale = $_POST['lang'] ?? null;
    $catalog = $_POST['route'] ?? null;
    if (!is_string($locale) || !is_string($catalog)
        || count($_POST) !== 2
        || array_diff(array_keys($_POST), ['lang', 'route']) !== []) {
        $reject(400, 'invalid_request');
        return;
    }
    if (strlen($locale) > 35 || strlen($catalog) > 128) {
        $reject(413, 'request_too_large');
        return;
    }
    if (preg_match('/\A[a-z]{2}(?:-[a-z0-9]{2,8})?\z/D', $locale) !== 1
        || preg_match('/\A[A-Za-z0-9_][A-Za-z0-9_-]{0,127}\z/D', $catalog) !== 1) {
        $reject(400, 'invalid_request');
        return;
    }

    $configPath = __DIR__ . '/../config/langs.php';
    $bufferLevel = ob_get_level();
    ob_start();
    try {
        $languages = (static function (string $path): mixed {
            return @include $path;
        })($configPath);
        $configOutput = ob_get_clean();
    } catch (Throwable) {
        while (ob_get_level() > $bufferLevel) {
            ob_end_clean();
        }
        $reject(503, 'catalog_unavailable');
        return;
    }
    if (!is_array($languages) || !array_is_list($languages) || $configOutput !== '') {
        $reject(503, 'catalog_unavailable');
        return;
    }
    $activeLocales = [];
    foreach ($languages as $language) {
        if (!is_string($language)) {
            $reject(503, 'catalog_unavailable');
            return;
        }
        $activeLocales[] = strtolower($language);
    }
    if (!in_array($locale, $activeLocales, true)) {
        $reject(400, 'invalid_request');
        return;
    }

    $languageRoot = __DIR__ . '/../config/languages';
    $root = @realpath($languageRoot);
    if ($root === false || !is_dir($root) || is_link($languageRoot)) {
        $reject(404, 'catalog_not_found');
        return;
    }
    $directory = $root . DIRECTORY_SEPARATOR . $catalog;
    $candidate = $directory . DIRECTORY_SEPARATOR . $locale . '.json';
    $resolved = @realpath($candidate);
    $prefix = str_replace('\\', '/', $root) . '/';
    $resolvedPath = $resolved === false ? '' : str_replace('\\', '/', $resolved);
    $contained = PHP_OS_FAMILY === 'Windows'
        ? strncasecmp($resolvedPath, $prefix, strlen($prefix)) === 0
        : strncmp($resolvedPath, $prefix, strlen($prefix)) === 0;
    if ($resolved === false || !$contained || is_link($directory) || is_link($candidate)
        || !is_file($resolved) || !is_readable($resolved)) {
        $reject(404, 'catalog_not_found');
        return;
    }

    $maxCatalogBytes = 2 * 1024 * 1024;
    $data = @file_get_contents($resolved, false, null, 0, $maxCatalogBytes + 1);
    if (!is_string($data)) {
        $reject(404, 'catalog_not_found');
        return;
    }
    if (strlen($data) > $maxCatalogBytes) {
        $reject(413, 'catalog_too_large');
        return;
    }
    try {
        $decoded = json_decode($data, false, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        $reject(503, 'catalog_unavailable');
        return;
    }
    if (!is_object($decoded)) {
        $reject(503, 'catalog_unavailable');
        return;
    }

    if (class_exists(\App\Core\WebAdmin\Rates\PublishedRates::class)
        && \App\Core\WebAdmin\Rates\RateStore::enabled(dirname(__DIR__, 2))) {
        $decoded = \App\Core\WebAdmin\Rates\PublishedRates::catalog(dirname(__DIR__, 2), $catalog, $locale, $decoded);
        $data = json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
    http_response_code(200);
    echo $data;
})();
