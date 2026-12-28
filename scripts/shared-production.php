<?php

declare(strict_types=1);

use App\Core\Development\SharedProductionHttp;
use App\Core\Environment\ProjectEnvironmentLoader;

if (PHP_SAPI !== 'cli-server') {
    return;
}

(static function (): void {
    $root = dirname(__DIR__);
    $environment = (new ProjectEnvironmentLoader())->load($root);
    if (!$environment->isUsable()) {
        return;
    }
    $values = $environment->values();
    if (($values['LIQUIDSTACK_SHARED_PRODUCTION'] ?? '') !== '1' || ($values['DEV_MODE'] ?? '') !== '1') {
        return;
    }

    // Only the project owner's configured HTTPS origin can receive navigation.
    $origin = rtrim(trim((string) ($values['DOMAIN_URL'] ?? '')), '/');
    try {
        $shared = new SharedProductionHttp($origin);
        if (in_array(parse_url($origin, PHP_URL_HOST), ['example.com', 'example.org', 'example.net'], true)) {
            throw new InvalidArgumentException();
        }
    } catch (InvalidArgumentException) {
        http_response_code(503);
        header('Cache-Control: no-store');
        exit('Revisa DOMAIN_URL antes de activar LIQUIDSTACK_SHARED_PRODUCTION.');
    }
    $shared->handle($root);
})();
