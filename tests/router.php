<?php
declare(strict_types=1);

namespace MODX\Revolution { class modX { const LOG_LEVEL_ERROR = 1; } }
namespace xPDO { final class xPDO { const OPT_CACHE_KEY = 'cache_key'; } }

namespace {
    // The router exits after answering, so each request runs in a child process.
    if (($argv[1] ?? '') === '') {
        $run = static function (string $mode, string $route): string {
            $process = proc_open([PHP_BINARY, __FILE__, $mode, $route], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
            if (!is_resource($process)) { throw new RuntimeException('Could not start router test process'); }
            $output = stream_get_contents($pipes[1]);
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            if (proc_close($process) !== 0 || !is_string($output)) {
                throw new RuntimeException("Router test process failed ($route / $mode): $error");
            }
            return $output;
        };
        $check = static function (string $mode, string $route, string $expected) use ($run): void {
            $actual = $run($mode, $route);
            if ($actual !== $expected) {
                throw new RuntimeException("$route / $mode: expected " . json_encode($expected) . ', got ' . json_encode($actual));
            }
        };
        $expected = [
            'llms-txt/card' => "# Card\n\nИсточник: https://example.com/card\n",
            'llms.txt' => "# Site\n",
        ];
        foreach ($expected as $route => $text) {
            // Authenticated and unknown users must not read or write the public cache.
            foreach (['auth_miss', 'auth_hit', 'unknown_user'] as $mode) {
                $check($mode, $route, $text);
            }
            $check('hit', $route, 'CACHED');
            $check('miss', $route, $text . "STORED:300\n");
            $check('legacy_hit', $route, $text . "STORED:300\n");
            $check('string_zero', $route, 'CACHED');
            $check('other_context', $route, $text . "STORED:300\n");
            $check('other_route', $route, $text . "STORED:300\n");
            $check('head', $route, '');
            $check('disabled', $route, 'NOT_HANDLED');
            $check('manager', $route, 'NOT_HANDLED');
        }
        $check('save', 'llms.txt', 'FLUSHEDNOT_HANDLED');
        $check('miss', 'invalid-path', 'NOT_HANDLED');
        $check('missing_card', 'llms-txt/card', 'NOT_HANDLED');
        echo "Router cache checks passed (27 scenarios)\n";
        exit;
    }
    define('MODX_CORE_PATH', dirname(__DIR__) . '/core/');
    $mode = $argv[1];
    $route = $argv[2] ?? 'llms-txt/card';
    $_SERVER['REQUEST_URI'] = '/' . $route;
    $_SERVER['REQUEST_METHOD'] = $mode === 'head' ? 'HEAD' : 'GET';
    $context = match ($mode) {
        'other_context' => 'public2',
        'manager' => 'mgr',
        default => 'web',
    };
    $cache = match ($mode) {
        'hit', 'auth_hit', 'string_zero', 'head' => ['public-v2/web/' . $route => 'CACHED'],
        'legacy_hit' => ['web/' . $route => 'LEGACY'],
        'other_context' => ['public-v2/web/' . $route => 'OTHER_CONTEXT'],
        'other_route' => ['public-v2/web/' . ($route === 'llms.txt' ? 'llms-txt/card' : 'llms.txt') => 'OTHER_ROUTE'],
        default => [],
    };
    $modx = new class($cache, $mode, $context, $route) extends \MODX\Revolution\modX {
        public object $event; public object $context; public object $cacheManager;
        public ?object $user;
        public function __construct(array $cache, private string $mode, string $context, string $route)
        {
            $this->event = (object) ['name' => $mode === 'save' ? 'OnDocFormSave' : 'OnPageNotFound'];
            $this->context = new class($context) {
                public function __construct(private string $key) {}
                public function get(string $key): string { return $this->key; }
                public function prepare(): bool { return true; }
                public function getOption(string $key, $default = null): mixed
                {
                    return ['llmsforge.main_mode' => 'manual', 'llmsforge.main_markdown' => '# Site', 'site_url' => 'https://example.com/'][$key] ?? $default;
                }
            };
            $authenticated = in_array($mode, ['auth_hit', 'auth_miss'], true);
            $userId = $authenticated ? 42 : ($mode === 'string_zero' ? '0' : 0);
            $this->user = $mode === 'unknown_user' ? null : new class($userId) {
                public function __construct(private int|string $id) {}
                public function get(string $key): int|string { return $this->id; }
            };
            $forbidCache = $authenticated || in_array($mode, ['unknown_user', 'disabled', 'manager'], true);
            $this->cacheManager = new class($cache, $forbidCache, 'public-v2/' . $context . '/' . $route) {
                public function __construct(public array $store, private bool $forbidCache, private string $expectedKey) {}
                public function get(string $key, array $options): mixed
                {
                    if ($this->forbidCache) { throw new RuntimeException('Unexpected shared cache read'); }
                    return $options['cache_key'] === 'llmsforge' ? ($this->store[$key] ?? null) : null;
                }
                public function refresh(array $providers): void { echo $providers === ['llmsforge' => []] ? 'FLUSHED' : 'WRONG'; }
                public function set(string $key, string $value, int $ttl, array $options): void
                {
                    if ($this->forbidCache) { throw new RuntimeException('Unexpected shared cache write'); }
                    if ($key !== $this->expectedKey || $options['cache_key'] !== 'llmsforge') { throw new RuntimeException('Incorrect cache key'); }
                    register_shutdown_function(static function () use ($ttl) { echo "STORED:$ttl\n"; });
                }
            };
        }
        public function getContext(string $context): object { return $this->context; }
        public function getOption(string $key, $options = null, $default = null): mixed
        {
            return [
                'llmsforge.enabled' => $this->mode === 'disabled' ? '0' : '1',
                'base_url' => '/',
                'llmsforge.documents' => $this->mode === 'missing_card' ? '[]' : json_encode([
                    ['slug' => 'card', 'title' => 'Card', 'url' => 'https://example.com/card', 'mode' => 'manual', 'markdown' => '# Card', 'section' => '', 'resource_id' => 0]
                ]),
            ][$key] ?? $default;
        }
        public function log(int $level, string $message): void { echo 'ERROR ' . $message; }
    };
    require dirname(__DIR__) . '/core/components/llmsforge/elements/plugins/router.php';
    echo 'NOT_HANDLED';
}
