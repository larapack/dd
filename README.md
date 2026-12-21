# dd

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/dd.svg?style=flat-square)](https://packagist.org/packages/larapack/dd)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/dd.svg?style=flat-square)](https://packagist.org/packages/larapack/dd)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/dd/php.svg?style=flat-square)](https://packagist.org/packages/larapack/dd)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/dd/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/dd/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/dd.svg?style=flat-square)](LICENSE)

The two debug helpers you reach for all day, in any PHP project:

- **`dd(...$vars)`**: dump the variables and stop the script ("dump and die").
- **`d(...$vars)`**: dump the variables and keep going.

Both use [Symfony VarDumper](https://symfony.com/doc/current/components/var_dumper.html), so you get the same pretty, collapsible output as in Laravel and Symfony, in the browser and on the command line.

## Installation

```bash
composer require --dev larapack/dd
```

That's it. The helpers are loaded by Composer's autoloader, so there is nothing to register.

## Usage

```php
$user = ['name' => 'Taylor', 'roles' => ['admin']];

d($user);            // dumps $user and carries on
d($user, $request);  // dump as many values as you like

dd($user);           // dumps $user and stops right here
```

## Compatibility

| larapack/dd | PHP        | symfony/var-dumper |
|-------------|------------|--------------------|
| 1.2.x       | 7.4 – 8.5  | 4.1 – 8.x          |
| 1.1 and older | 5.x – 7.x  | any                |

### A note on `dd()`

Since Symfony VarDumper 4.1, `dd()` ships with VarDumper itself, and Laravel has always had it. When one already exists, this package leaves it alone and only adds what's missing, such as `d()`. You never get a "cannot redeclare function" error.

### Laravel

Laravel already has `dd()` and `dump()`. Install this package if you also want the shorter `d()`.

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
