# Changelog

All notable changes to `laravel-simple-cold-storage` will be documented in this file

## 2.0.0 - 2025-01-22

### Breaking Changes

This is a major rewrite with significant breaking changes from v1.x. No backward compatibility with v1.x.

### Architecture Changes

- **Complete rewrite**: New storage-agnostic architecture using StorageKey DTOs
- **Removed**: UUID-based identifiers replaced with type-safe StorageKey DTOs
- **Removed**: Metadata support removed for cleaner architecture
- **Removed**: Multi-tier automatic tiering system removed
- **Changed**: `archive()` method replaced with `store()` (returns void instead of identifier)
- **Changed**: API methods now use StorageKey instead of string identifiers

### New Features

- **StorageKey DTO**: Type-safe data identification with type, identifier, and optional variant
- **Multiple Storage Backends**: MySQL, Local Filesystem, S3
- **Encoder Abstraction**: Pluggable encoder system (JSON included, extensible for MessagePack, etc.)
- **Factory Pattern**: Clean dependency injection with EncoderFactory and ColdStorageFactory
- **Manager Pattern**: ColdStorageManager orchestrates multiple storage backends
- **Template Pattern**: AbstractColdStorage base class for easy custom storage implementations
- **PHP 8.2+**: Uses readonly properties and modern PHP features
- **Comprehensive Testing**: Full unit and integration test coverage

### New Components

#### Core
- `DTOs/StorageKey.php` - Immutable DTO for storage identification
- `ColdStorageManager.php` - Main orchestration class

#### Contracts
- `Contracts/ColdStorageInterface.php` - Main storage interface
- `Contracts/EncoderInterface.php` - Encoder interface

#### Storage Implementations
- `Storage/AbstractColdStorage.php` - Template base class
- `Storage/MySqlColdStorage.php` - MySQL backend
- `Storage/LocalFileSystemColdStorage.php` - Local filesystem backend
- `Storage/S3ColdStorage.php` - S3 backend

#### Encoders
- `Encoders/JsonEncoder.php` - JSON encoder implementation

#### Factories
- `Factories/EncoderFactory.php` - Creates encoder instances
- `Factories/ColdStorageFactory.php` - Creates storage backend instances

#### Exceptions
- `Exceptions/StorageNotFoundException.php` - Thrown when data not found
- `Exceptions/EncodingException.php` - Thrown on encoding/decoding errors
- `Exceptions/InvalidStorageKeyException.php` - Thrown for invalid storage keys

### Database Changes

- New migration: `create_cold_storage_table.php.stub`
- New schema: `id`, `type`, `identifier`, `variant`, `data`, `created_at`, `updated_at`
- Composite unique key: `(type, identifier, variant)`
- Indexes: `type`, `(type, identifier)`

### Configuration Changes

Complete configuration restructure:

```php
// Old v1.x
'tiers' => [...],
'default_tier' => 'hot',

// New v2.0
'default' => 'mysql',
'storages' => [
    'mysql' => [...],
    'local' => [...],
    's3' => [...],
],
```

### API Changes

#### Before (v1.x)
```php
$id = LaravelSimpleColdStorage::archive($data, $metadata, 'tier');
$data = LaravelSimpleColdStorage::retrieve($id);
LaravelSimpleColdStorage::delete($id);
```

#### After (v2.0)
```php
$key = new StorageKey('type', 'identifier', 'variant');
LaravelSimpleColdStorage::store($data, $key, 'storage');
$data = LaravelSimpleColdStorage::retrieve($key, 'storage');
LaravelSimpleColdStorage::delete($key, 'storage');
```

### Migration Guide from v1.x to v2.0

1. **Update Dependencies**
   ```bash
   composer require websolutionfalcon/laravel-simple-cold-storage:^2.0
   ```

2. **Publish New Configuration**
   ```bash
   php artisan vendor:publish --provider="Websolutionfalcon\LaravelSimpleColdStorage\LaravelSimpleColdStorageServiceProvider" --tag="config" --force
   ```

3. **Run New Migration**
   ```bash
   php artisan vendor:publish --provider="Websolutionfalcon\LaravelSimpleColdStorage\LaravelSimpleColdStorageServiceProvider" --tag="migrations"
   php artisan migrate
   ```

4. **Update Code**
   - Replace `archive()` calls with `store()` using StorageKey
   - Remove metadata - store it as part of your data payload instead
   - Update retrieval to use StorageKey instead of UUID strings
   - Replace tier names with storage backend names

5. **Data Migration**
   - v1.x data is not automatically migrated
   - Write custom migration script if needed to move old archives to new structure

### Removed Features

- UUID-based identifiers
- Metadata system
- Multi-tier automatic archiving rules
- `moveBetweenTiers()` method
- `getTiers()` method
- `getMetadata()` method
- Old database driver and filesystem driver classes

### Testing

- New comprehensive unit tests for all components
- Integration tests for MySQL, Local Filesystem storage
- End-to-end tests via facade
- All tests use Orchestra Testbench for Laravel integration

### Documentation

- Complete README rewrite with v2.0 architecture
- New usage examples for all storage backends
- StorageKey usage patterns
- Custom encoder and storage backend extension examples

## 1.0.0 - 201X-XX-XX

- initial release
