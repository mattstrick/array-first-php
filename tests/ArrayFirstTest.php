<?php

require_once __DIR__ . '/../src/array_first.php';

use PHPUnit\Framework\TestCase;

class ArrayFirstTest extends TestCase
{
    public function testReturnsFirstElement(): void
    {
        $arr = ['a', 'b', 'c', 'd', 'e', 'f'];
        $this->assertSame('a', array_first($arr));
    }

    public function testReturnsFirstElementWhenNIs1(): void
    {
        $arr = ['a', 'b', 'c', 'd', 'e', 'f'];
        $this->assertSame('a', array_first($arr, 1));
    }

    public function testReturnsFirstNElements(): void
    {
        $arr = ['a', 'b', 'c', 'd', 'e', 'f'];
        $this->assertEquals(['a', 'b', 'c'], array_first($arr, 3));
    }

    public function testReturnsNullForEmptyArray(): void
    {
        $this->assertNull(array_first([]));
        $this->assertNull(array_first([], 3));
    }
}
