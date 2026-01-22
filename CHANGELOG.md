# Changelog

All notable changes to `laravel-simple-cold-storage` will be documented in this file

## 2.0.0 - 2025-01-22

### Breaking Changes

This is a complete rewrite focused on simplicity. Only local filesystem storage is supported.

### New Architecture

- **StorageKey DTO**: Type-safe data identification with type, identifier, and optional variant
  - Powered by **Spatie Laravel Data** with validation attributes
  - Automatic array/JSON conversion capabilities
  - Readonly properties for immutability
- **Laravel Storage Integration**: Uses Laravel's Storage facade - works with any disk (local, s3, ftp, etc.)
- **Configurable Prefix**: Path prefix is fully configurable
- **Encoder-Controlled Extensions**: File extensions determined by encoder via `getFileExtension()`
- **Factory Pattern for Settings**: `fromSettings()` method allows flexible constructor signatures
- **JSON Encoding**: Data is stored as JSON files (or any format via custom encoder)
- **Easily Extensible**: Swap storage and encoder implementations via config
- **Clean API**: Simple `store()`, `retrieve()`, `delete()`, `exists()` methods

### Components

- `ColdStorage.php` - Main storage implementation using Laravel Storage facade
- `DTOs/StorageKey.php` - Type-safe DTO powered by Spatie Laravel Data
- `Contracts/ColdStorageInterface.php` - Storage interface with `fromSettings()` factory method
- `Contracts/EncoderInterface.php` - Encoder interface with `getFileExtension()` method
- `Encoders/JsonEncoder.php` - JSON encoder implementation
- `Facades/LaravelSimpleColdStorage.php` - Facade for easy access
- `LaravelSimpleColdStorageServiceProvider.php` - Service provider with config-driven bindings
- `Exceptions/` - Custom exceptions for storage, encoding, and validation errors

### Configuration

Simple, extensible configuration:

```php
return [
    'disk' => env('COLD_STORAGE_DISK', 'local'),  // Any Laravel filesystem disk
    'prefix' => env('COLD_STORAGE_PREFIX', 'cold-storage'),  // Path prefix
    'storage' => \Websolutionfalcon\LaravelSimpleColdStorage\ColdStorage::class,
    'encoder' => \Websolutionfalcon\LaravelSimpleColdStorage\Encoders\JsonEncoder::class,
];
```

**Extension Points:**
- Change `disk` to use S3, FTP, or any Laravel filesystem disk
- Change `prefix` to customize storage location
- Set `storage` to your own `ColdStorageInterface` implementation
- Set `encoder` to your own `EncoderInterface` implementation

### API

```php
$key = new StorageKey('type', 'identifier', 'variant');
LaravelSimpleColdStorage::store($data, $key);
$data = LaravelSimpleColdStorage::retrieve($key);
LaravelSimpleColdStorage::delete($key);
```

### File Structure

```
storage/cold-storage/
  {type}/
    {identifier}.json
    {identifier}.{variant}.json
```

### Removed from v1.x

- UUID-based identifiers
- Metadata system
- MySQL storage backend
- S3 storage backend
- Multi-tier architecture
- Database migrations
- Automatic tiering rules

### Testing

- Comprehensive unit tests
- Integration tests for local filesystem
- 90% code coverage
- Uses Orchestra Testbench

## 1.0.0 - 201X-XX-XX

- initial release
