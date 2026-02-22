# array-first (PHP)

Get the first element or first n elements of an array. PHP port of [js-array-first-clone](https://github.com/mattstrick/js-array-first-clone).

## Usage

```php
<?php
require_once __DIR__ . '/src/array_first.php';

$arr = ['a', 'b', 'c', 'd', 'e', 'f'];

array_first($arr);
// => 'a'

array_first($arr, 1);
// => 'a'

array_first($arr, 3);
// => ['a', 'b', 'c']
```

## API

- **`array_first(array $arr)`** — Returns the first element, or `null` if empty.
- **`array_first(array $arr, int $n)`** — Returns the first `n` elements (single element if n is 1).

## Running tests

```bash
composer test
```

## License

MIT
