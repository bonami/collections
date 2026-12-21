<?php

declare(strict_types=1);

namespace Bonami\Collection;

use ArrayObject;
use PHPUnit\Framework\TestCase;
use stdClass;

class HelpersTest extends TestCase
{
    public function testCompose(): void
    {
        $multiplyBy3 = static fn (int $x): int => $x * 3;
        $add2 = static fn (int $x): int => $x + 2;

        self::assertEquals(9, compose($multiplyBy3, $add2)(1));
        self::assertEquals(5, compose($add2, $multiplyBy3)(1));
    }

    public function testObjectHashIsSameAsSplObjectHash(): void
    {
        $objects = [new stdClass(), new ArrayObject(), static fn () => null];

        foreach ($objects as $object) {
            // spl_object_hash is deprecated since PHP 8.6, objectHash must keep returning the same values
            self::assertSame(@spl_object_hash($object), objectHash($object));
        }
    }

    public function testObjectHashDiffersForDifferentObjects(): void
    {
        $a = new stdClass();
        $b = new stdClass();

        self::assertNotSame(objectHash($a), objectHash($b));
        self::assertSame(objectHash($a), objectHash($a));
    }
}
