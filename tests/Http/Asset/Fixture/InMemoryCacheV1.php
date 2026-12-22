<?php

namespace Devkit\Tests\Http\Asset\Fixture;

use Psr\SimpleCache\CacheInterface;

/**
 * Binds the in-memory store to PSR-16 1.x / 2.x (no return types).
 */
class InMemoryCacheV1 extends InMemoryCacheStore implements CacheInterface
{
}
