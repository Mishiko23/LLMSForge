<?php
declare(strict_types=1);

namespace MODX\Revolution { class modX { const LOG_LEVEL_ERROR = 1; } }
namespace xPDO { final class xPDO { const OPT_CACHE_KEY = 'cache_key'; } }

namespace {
    // The router plugin exits after answering, so each scenario runs in a child process.
    if (($argv[1] ?? '') === '') {
        $run = static fn(string $mode): string => (string) shell_exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . $mode);
        if ($run('hit') !== 'CACHED') { throw new RuntimeException('Cached text was not served'); }
        $miss = $run('miss');
        if (!str_starts_with($miss, '# Card') || !str_ends_with($miss, "STORED:300\n")) { throw new RuntimeException('Card was not built and cached: ' . $miss); }
        if ($run('save') !== 'FLUSHED') { throw new RuntimeException('Resource change did not flush the cache'); }
        echo "Router cache checks passed\n";
        exit;
    }
    define('MODX_CORE_PATH', dirname(__DIR__) . '/core/');
    $_SERVER['REQUEST_URI'] = '/llms-txt/card';
    $modx = new class($argv[1] === 'hit' ? ['web/llms-txt/card' => 'CACHED'] : []) extends \MODX\Revolution\modX {
        public object $event; public object $context; public object $cacheManager;
        public function __construct(array $cache)
        {
            $this->event = (object) ['name' => $GLOBALS['argv'][1] === 'save' ? 'OnDocFormSave' : 'OnPageNotFound'];
            $this->context = new class { public function get(string $key): string { return 'web'; } };
            $this->cacheManager = new class($cache) {
                public function __construct(public array $store) {}
                public function get(string $key, array $options): mixed { return $options['cache_key'] === 'llmsforge' ? ($this->store[$key] ?? null) : null; }
                public function refresh(array $providers): void { echo $providers === ['llmsforge' => []] ? 'FLUSHED' : 'WRONG'; }
                public function set(string $key, string $value, int $ttl, array $options): void { register_shutdown_function(static function () use ($ttl) { echo "STORED:$ttl\n"; }); }
            };
        }
        public function getOption(string $key, $options = null, $default = null): mixed
        {
            return ['llmsforge.enabled' => '1', 'base_url' => '/', 'llmsforge.documents' => json_encode([['slug' => 'card', 'title' => 'Card', 'url' => 'https://example.com/card', 'mode' => 'manual', 'markdown' => '# Card', 'section' => '', 'resource_id' => 0]])][$key] ?? $default;
        }
        public function log(int $level, string $message): void { echo 'ERROR ' . $message; }
    };
    require dirname(__DIR__) . '/core/components/llmsforge/elements/plugins/router.php';
}
