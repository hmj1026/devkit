<?php

/**
 * Dispatcher for the PSR-16 test cache: exposes the concrete that matches the
 * installed psr/simple-cache major as InMemoryCache. 3.x is recognised by the
 * return type it added to CacheInterface::get().
 */

namespace Devkit\Tests\Http\Asset\Fixture;

use Psr\SimpleCache\CacheInterface;
use ReflectionMethod;

$get = new ReflectionMethod(CacheInterface::class, 'get');

class_alias(
    $get->hasReturnType() ? InMemoryCacheV3::class : InMemoryCacheV1::class,
    InMemoryCache::class
);
