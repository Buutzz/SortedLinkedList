<?php
declare(strict_types=1);

namespace App\Tests\Unit\Collections;

use App\Collections\SortedLinkedList;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class SortedLinkedListTest extends TestCase {

    public function testIntegersAreSortedAutomatically() :void {
        $list = new SortedLinkedList();

        $list->add(3);
        $list->add(1);
        $list->add(2);

        self::assertSame([1, 2, 3], $list->toArray());
        self::assertCount(3, $list);
    }

    public function testStringsAreSortedAutomatically() :void {
        $list = new SortedLinkedList();

        $list->add('banana');
        $list->add('apple');
        $list->add('cherry');

        self::assertSame(['apple', 'banana', 'cherry'], $list->toArray());
    }

    public function testMixedTypesAreNotAllowed() :void {
        $list = new SortedLinkedList();

        $list->add(1);

        $this->expectException(InvalidArgumentException::class);

        $list->add('string');
    }

    public function testRemoveExistingValue() :void {
        $list = new SortedLinkedList();
        $list->add(1);
        $list->add(2);
        $list->add(3);

        $result = $list->remove(2);

        self::assertTrue($result);
        self::assertSame([1, 3], $list->toArray());
        self::assertCount(2, $list);
    }

    public function testRemoveNonExistingValueReturnsFalse() :void {
        $list = new SortedLinkedList();
        $list->add(1);

        self::assertFalse($list->remove(99));
        self::assertCount(1, $list);
    }

    public function testContains() :void {
        $list = new SortedLinkedList();
        $list->add(10);
        $list->add(20);

        self::assertTrue($list->contains(10));
        self::assertFalse($list->contains(30));
    }

    public function testListIsIterable() :void {
        $list = new SortedLinkedList();
        $list->add(2);
        $list->add(1);

        $values = [];

        foreach ($list as $value) {
            $values[] = $value;
        }

        self::assertSame([1, 2], $values);
    }

    public function testIsEmptyAndClear() :void {
        $list = new SortedLinkedList();

        self::assertTrue($list->isEmpty());

        $list->add(1);
        self::assertFalse($list->isEmpty());

        $list->clear();

        self::assertTrue($list->isEmpty());
        self::assertSame([], $list->toArray());
    }

    public function testToString() :void {
        $list = new SortedLinkedList();
        $list->add(1);
        $list->add(3);
        $list->add(2);

        self::assertSame('1 -> 2 -> 3', (string) $list);
    }
}
