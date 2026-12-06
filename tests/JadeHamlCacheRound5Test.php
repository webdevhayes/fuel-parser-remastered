<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class JadeHamlCacheRound5Test extends TestCase
{
    public static function cacheCases(): array
    {
        $cases = [];
        foreach ([\Parser\View_Jade::class, \Parser\View_Haml::class] as $driver) {
            foreach (['index', 'nested/index', 'admin/index', '0', 'café'] as $name) {
                foreach (['jade', 'haml', 'tpl', 'html', 'php'] as $extension) {
                    $cases[$driver.'/'.$name.'.'.$extension] = [$driver, $name.'.'.$extension];
                }
            }
        }
        return $cases;
    }

    #[DataProvider('cacheCases')]
    public function testCacheDirectoryIsStableAndRestricted(string $driver, string $name): void
    {
        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'fuel-cache-'.bin2hex(random_bytes(8)).DIRECTORY_SEPARATOR;
        $key = 'parser.'.substr($driver, strlen('Parser\\')).'.cache_dir';
        $previous = \Config::get($key);
        $cache = $driver === \Parser\View_Haml::class ? new ReflectionProperty($driver, '_cache') : null;
        $oldCache = $cache?->getValue();
        $hash = md5($name);
        $expected = $root.substr($hash, 0, 2).DIRECTORY_SEPARATOR.substr($hash, 2, 2);
        $oldUmask = umask(0);
        try {
            \Config::set($key, $root);
            $view = new $driver(null, [], false);
            $method = new ReflectionMethod($driver, 'cache_init');
            $result = $method->invoke($view, $name);
            self::assertSame($expected, $cache ? $cache->getValue() : $result);
            self::assertDirectoryExists($expected);
            clearstatcache(true, $expected);
            self::assertSame(0750, fileperms($expected) & 0777);
            $result = $method->invoke($view, $name);
            self::assertSame($expected, $cache ? $cache->getValue() : $result);
        } finally {
            umask($oldUmask);
            \Config::set($key, $previous);
            if ($cache) {
                $cache->setValue(null, $oldCache);
            }
            foreach ([$expected, dirname($expected), $root] as $directory) {
                if (is_dir($directory)) {
                    rmdir($directory);
                }
            }
        }
    }
}
