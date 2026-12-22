<?php

namespace Devkit\Tests\Http\Asset\Fixture;

use Psr\SimpleCache\CacheInterface;

/**
 * Binds the in-memory store to PSR-16 3.x, which requires return types.
 * Only loaded when 3.x is installed, so `mixed` never reaches PHP 7.
 */
class InMemoryCacheV3 extends InMemoryCacheStore implements CacheInterface
{
    public function get($key, $default = null): mixed
    {
        return parent::get($key, $default);
    }

    public function set($key, $value, $ttl = null): bool
    {
        return parent::set($key, $value, $ttl);
    }

    public function delete($key): bool
    {
        return parent::delete($key);
    }

    public function clear(): bool
    {
        return parent::clear();
    }

    public function getMultiple($keys, $default = null): iterable
    {
        return parent::getMultiple($keys, $default);
    }

    public function setMultiple($values, $ttl = null): bool
    {
        return parent::setMultiple($values, $ttl);
    }

    public function deleteMultiple($keys): bool
    {
        return parent::deleteMultiple($keys);
    }

    public function has($key): bool
    {
        return parent::has($key);
    }
}
