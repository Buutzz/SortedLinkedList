# SortedLinkedList

A small PHP library implementing a sorted linked list that accepts either
`int` or `string` values (but never both), with enforced invariants and
automatic ordering.

## Features
- Automatic sorted insertion
- Type safety (int or string, locked on first insert)
- Iterable, Countable
- PHPUnit tests documenting behavior

## Running tests
```bash
composer install
vendor/bin/phpunit```