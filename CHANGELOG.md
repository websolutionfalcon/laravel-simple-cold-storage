# Changelog

All notable changes to `laravel-simple-cold-storage` will be documented in this file

## 2.0.0 - 2025-01-22

### Breaking Changes

This is a complete rewrite focused on simplicity. Only local filesystem storage is supported.

### New Architecture

- **StorageKey DTO**: Type-safe data identification with type, identifier, and optional variant
- **Local Filesystem Only**: Simplified to only support local file storage
- **JSON Encoding**: Data is stored as JSON files
- **Atomic Writes**: Uses temp file + rename for data integrity
- **Clean API**: Simple `store()`, `retrieve()`, `delete()`, `exists()` methods

### Components

- `DTOs/StorageKey.php` - Immutable DTO for storage identification
- `ColdStorageManager.php` - Main facade accessor
- `Contracts/ColdStorageInterface.php` - Storage interface
- `Contracts/EncoderInterface.php` - Encoder interface
- `Storage/AbstractColdStorage.php` - Template base class
- `Storage/LocalFileSystemColdStorage.php` - Local filesystem implementation
- `Encoders/JsonEncoder.php` - JSON encoder
- `Factories/EncoderFactory.php` - Creates encoder instances
- `Factories/ColdStorageFactory.php` - Creates storage instances
- `Exceptions/` - Custom exceptions for storage, encoding, and validation errors

### Configuration

Simple configuration:

```php
return [
    'base_path' => env('COLD_STORAGE_PATH', storage_path('cold-storage')),
    'encoder' => 'json',
];
```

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
