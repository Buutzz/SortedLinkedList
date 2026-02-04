<?php
declare(strict_types=1);

namespace App\Collections;

use Countable;
use IteratorAggregate;
use Traversable;

final class SortedLinkedList implements Countable, IteratorAggregate {
    private ?Node $head = null;
    private int $count = 0;

    private ?string $valueType = null; // 'int' | 'string'

    /* Public usage */
    public function add (int|string $value) :void {

        $this->assertType($value);
        $newNode = new Node($value);

        if ($this->head === null) {
            $this->head = $newNode;
            $this->count++;
            return;
        }

        if ($this->compare($value, $this->head->value) < 0){
            $newNode->next = $this->head;
            $this->head = $newNode;
            $this->count++;
            return;
        }

        $current = $this->head;

        while (
            $current->next !== null && $this->compare($value, $current->next->value) >= 0
        ) {
            $current = $current->next;
        }

        $newNode->next = $current->next;
        $current->next = $newNode;

        $this->count++;
    }

    public function remove (int|string $value) :bool {

        if ($this->head === null) {
            return false;
        }

        if ($this->compare($value, $this->head->value) === 0) {
            $this->head = $this->head->next;
            $this->count--;
            return true;
        }

        $current = $this->head;

        while ($current->next !== null) {
            if ($this->compare($value, $current->next->value) === 0) {
                $current->next = $current->next->next;
                $this->count--;
                return true;
            }

            $current->next;
        }

        return false;
    }

    public function contains (int|string $value) :bool {

        $current = $this->head;

        while ($current !== null) {
            if ($this->compare($value, $current->value) === 0) {
                return true;
            }

            $current = $current->next;
        }

        return false;
    }

    public function isEmpty () :bool {
        return $this->count === 0;
    }

    public function clear () :void {
        $this->head = null;
        $this->count = 0;
        $this->valueType = null;
    }

    public function count () :int {
        return $this->count;
    }
    public function toArray () :array {
        return iterator_to_array($this);
    }
    public function getIterator () :Traversable {
        $current = $this->head;

        while ($current !== null) {
            yield $current->value;
            $current = $current->next;
        }
    }
    public function __toString () :string {
        return implode(' -> ', $this->toArray());
    }

    /* Internal helpers */
    private function assertType (int|string $value) :void {

        $type = gettype($value);

        if ($this->valueType === null){
            $this->valueType = $type;
            return;
        }

        if ($this->valueType !== $type) {
            throw new \InvalidArgumentException(
                sprintf(
                    'SortedLinkedList accepts only %s values.',
                    $this->valueType
                )
            );
        }
    }

    private function compare (int|string $a, int|string $b) :int {
        
        if (is_int($a)) {
            return $a <=> $b;
        }

        return strcmp($a, $b);
    }
}

final class Node {
    public int|string $value;
    public ?Node $next = null;

    public function __construct (int|string $value) {
        $this->value = $value;
    }
}