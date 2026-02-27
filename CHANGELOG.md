# Changelog

All notable changes to `laravel-simple-cold-storage` will be documented in this file

## 2.0.0 - 2026-02-27

### Changed

- Upgraded to Laravel 12 support (`illuminate/collections` and `illuminate/support` `^12.0`)
- Upgraded `orchestra/testbench` to `^10.0`
- Upgraded `larastan/larastan` to `^3.0`

### Removed

- Dropped Laravel 11 support

## 1.0.0 - 2025-01-22

Initial release of Laravel Simple Cold Storage - a simple, extensible package for storing data using Laravel's filesystem.

### Features

- **StorageKey DTO**: Type-safe data identification with type, identifier, and optional variant
  - Powered by **Spatie Laravel Data** with validation attributes
  - Automatic array/JSON conversion capabilities
  - Readonly properties for immutability
- **Laravel Storage Integration**: Uses Laravel's Storage facade - works with any disk (local, s3, ftp, sftp, etc.)
- **Configurable Prefix**: Path prefix is fully customizable via config
- **Encoder-Controlled Extensions**: File extensions automatically determined by encoder
- **Factory Pattern for Settings**: `fromSettings()` method allows flexible constructor signatures
- **JSON Encoding**: Built-in JSON encoder with extensibility for custom formats
- **Easily Extensible**: Swap storage and encoder implementations via config
- **Clean API**: Simple `store()`, `retrieve()`, `delete()`, `exists()` methods

### Components

- `ColdStorage.php` - Main storage implementation using Laravel Storage facade
- `DTOs/StorageKey.php` - Type-safe DTO powered by Spatie Laravel Data
- `Contracts/ColdStorageInterface.php` - Storage interface with `fromSettings()` factory method
- `Contracts/EncoderInterface.php` - Encoder interface with `getFileExtension()` and `getContentType()` methods
- `Encoders/JsonEncoder.php` - JSON encoder implementation
- `Facades/LaravelSimpleColdStorage.php` - Laravel facade for convenient access
- `LaravelSimpleColdStorageServiceProvider.php` - Service provider with config-driven bindings
- `Exceptions/` - Custom exceptions (StorageNotFoundException, EncodingException, InvalidStorageKeyException)

### Configuration

Simple, extensible configuration:

```php
return [
    'storage' => \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorage::class,

    'settings' => [
        'disk' => env('COLD_STORAGE_DISK', 'local'),
        'prefix' => env('COLD_STORAGE_PREFIX', 'cold-storage'),
    ],

    'encoder' => \Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder::class,
];
```

**Extension Points:**
- Change `settings.disk` to use S3, FTP, SFTP, or any Laravel filesystem disk
- Change `settings.prefix` to customize storage path
- Set `storage` to your own `ColdStorageInterface` implementation
- Set `encoder` to your own `EncoderInterface` implementation

### API Usage

```php
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Facades\LaravelSimpleColdStorage;

$key = new StorageKey('orders', '12345', 'archived');
LaravelSimpleColdStorage::store($data, $key);
$data = LaravelSimpleColdStorage::retrieve($key);
LaravelSimpleColdStorage::delete($key);
LaravelSimpleColdStorage::exists($key);
```

### File Structure

Files are stored at: `{disk}/{prefix}/{type}/{identifier}[.{variant}].{extension}`

Examples:
- `storage/app/cold-storage/orders/12345.json`
- `storage/app/cold-storage/orders/12345.archived.json`
- `storage/app/cold-storage/users/789.profile.json`

### Testing

- 44 comprehensive tests with 71 assertions
- 100% code coverage
- PHPStan level 9 with zero errors
- Unit tests for all components
- Integration tests with Laravel Storage fake
- Uses Orchestra Testbench for Laravel integration

### Requirements

- PHP 8.1 or higher
- Laravel 12.0 or higher
- Spatie Laravel Data 4.19 or higher
