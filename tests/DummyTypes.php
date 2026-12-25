<?php

declare(strict_types=1);

namespace voku\tests;

/**
 * Class names, by-reference and variadic parameters for testing the signatures.
 *
 * @internal
 *
 * @template T
 */
class DummyTypes
{
    /**
     * @var DummyUnitEnum <p>A unit enum.</p>
     */
    public $enum;

    /**
     * @var DummyTypes[] <p>Some objects.</p>
     *
     * @phpstan-var array<int, DummyTypes>
     */
    public $objects = [];

    /**
     * @return \ArrayIterator <p>An iterator.</p>
     */
    public function classWithDescription(): \ArrayIterator
    {
        return new \ArrayIterator([]);
    }

    /**
     * @return DummyTypes|static[]
     *                             <p>A collection.</p>
     */
    public function unionWithDescription()
    {
        return $this;
    }

    /**
     * @param T                              $value
     * @param callable(\Closure): DummyTypes $callback <p>Uses \Closure.</p>
     * @param 'a\b'|'\n'                     $literal
     *
     * @return array<string, DummyTypes<T>>|\Traversable
     */
    public function nestedTypes($value, $callback, $literal)
    {
        return [];
    }

    /**
     * @param int    $count <p>The number of matches in $counter.</p>
     * @param string ...$parts
     *
     * @return list<string>
     */
    public function references(&$count, ...$parts): array
    {
        return $parts;
    }

    /**
     * @param \Maß\Größe $size
     */
    public function nonAsciiTypes($size): void
    {
    }

    public function nativeTypes(\Closure $closure, array &...$lists): \ArrayIterator
    {
        return new \ArrayIterator($lists);
    }
}
