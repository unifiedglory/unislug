# slug.php

Fast, Unicode-aware slug generator for PHP.

## Features

- Unicode-preserving (no transliteration)
- Fast (microsecond-level per call)
- Simple zero-dependency function
- Designed for predictable, minimal behavior

## Installation

Just include the file:

```php
require_once 'slug.php';
```

## Usage

There is only one function: `slug`. It is used to create a slug. When not possible, it returns null.

```php
echo slug("Hello World"); 
// hello-world
```

It's usage is simple enough. Due to its simple implementation, it is able to handle edge cases.

```php
echo slug("    "); // null
echo slug("hello-----world---") // hello-world
echo slug("why   is this    function so     easy ??"); // why-is-this-function-so-easy
echo slug(" -- "); // null
echo slug("Hello мир 世界 𐌇𐌇"); // hello-мир-世界-𐌇𐌇
```
## License

This project is licensed under the MIT License.

