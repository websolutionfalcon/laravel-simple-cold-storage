# Laravel Simple Cold Storage

[![Latest Version on Packagist](https://img.shields.io/packagist/v/websolutionfalcon/laravel-simple-cold-storage.svg?style=flat-square)](https://packagist.org/packages/websolutionfalcon/laravel-simple-cold-storage)
[![Total Downloads](https://img.shields.io/packagist/dt/websolutionfalcon/laravel-simple-cold-storage.svg?style=flat-square)](https://packagist.org/packages/websolutionfalcon/laravel-simple-cold-storage)
![GitHub Actions](https://github.com/websolutionfalcon/laravel-simple-cold-storage/actions/workflows/main.yml/badge.svg)

A flexible Laravel package for implementing storage-agnostic cold storage solutions. Store and retrieve data using a clean, type-safe API with support for multiple storage backends (MySQL, Local Filesystem, S3).

## Features

- **Storage-agnostic architecture**: Use StorageKey DTOs to identify data across any storage backend
- **Multiple storage backends**: MySQL, Local Filesystem, S3 (easily extensible)
- **Encoder abstraction**: JSON encoding with support for future formats
- **Type-safe API**: Modern PHP 8.2+ with readonly properties and typed methods
- **Factory pattern**: Clean dependency injection and lazy-loading
- **Comprehensive testing**: Unit and integration tests included
- **Laravel integration**: Service provider, facade, and configuration support

## Architecture Overview

### StorageKey DTO

Data is identified by a `StorageKey` composed of:
- **type**: Category or entity type (e.g., "orders", "users")
- **identifier**: Unique identifier within the type (e.g., user ID)
- **variant** (optional): Version or variant (e.g., "archived", "backup")

### Storage Backends

Each backend interprets StorageKey differently:
- **MySQL**: Columns (type, identifier, variant)
- **Local Filesystem**: Directory structure (`{type}/{identifier}.{variant}.json`)
- **S3**: Object keys (`{prefix}/{type}/{identifier}.{variant}.json`)

## Installation

Install the package via composer:

```bash
composer require websolutionfalcon/laravel-simple-cold-storage
```

Publish the configuration file:

```bash
php artisan vendor:publish --provider="Websolutionfalcon\LaravelSimpleColdStorage\LaravelSimpleColdStorageServiceProvider" --tag="config"
```

Publish and run the migration (for MySQL driver):

```bash
php artisan vendor:publish --provider="Websolutionfalcon\LaravelSimpleColdStorage\LaravelSimpleColdStorageServiceProvider" --tag="migrations"
php artisan migrate
```

## Configuration

The configuration file `config/laravel-simple-cold-storage.php` defines storage backends:

```php
return [
    'default' => 'mysql',

    'storages' => [
        'mysql' => [
            'driver' => 'mysql',
            'encoder' => 'json',
            'table' => 'cold_storage',
            'connection' => null,
        ],

        'local' => [
            'driver' => 'local',
            'encoder' => 'json',
            'base_path' => storage_path('cold-storage'),
        ],

        's3' => [
            'driver' => 's3',
            'encoder' => 'json',
            'disk' => 's3',
            'bucket' => env('COLD_STORAGE_S3_BUCKET'),
            'prefix' => 'cold-storage',
        ],
    ],
];
```

## Usage

### Basic Operations

```php
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Facades\LaravelSimpleColdStorage;

// Create a storage key
$key = new StorageKey('orders', '12345', 'archived');

// Store data
LaravelSimpleColdStorage::store([
    'order_id' => 12345,
    'total' => 99.99,
    'items' => [...],
], $key);

// Retrieve data
$data = LaravelSimpleColdStorage::retrieve($key);

// Check existence
if (LaravelSimpleColdStorage::exists($key)) {
    // Data exists
}

// Delete data
LaravelSimpleColdStorage::delete($key);
```

### Using Specific Storage Backends

```php
// Store in MySQL (default)
LaravelSimpleColdStorage::store($data, $key, 'mysql');

// Store in local filesystem
LaravelSimpleColdStorage::store($data, $key, 'local');

// Store in S3
LaravelSimpleColdStorage::store($data, $key, 's3');

// Retrieve from specific storage
$data = LaravelSimpleColdStorage::retrieve($key, 's3');
```

### StorageKey String Representation

```php
// Create from string
$key = StorageKey::fromString('users:123:profile');

// Convert to string
$keyString = $key->toString(); // "users:123:profile"
$keyString = (string) $key;     // "users:123:profile"
```

### Working Without Variant

```php
// Variant is optional
$key = new StorageKey('products', '456');

LaravelSimpleColdStorage::store(['name' => 'Product A'], $key);
```

## Use Cases

### 1. Archive Old User Data

```php
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;
use Websolutionfalcon\LaravelSimpleColdStorage\Facades\LaravelSimpleColdStorage;

// Archive inactive users
$inactiveUsers = User::where('last_login_at', '<', now()->subYears(1))->get();

foreach ($inactiveUsers as $user) {
    $key = new StorageKey('users', (string) $user->id, 'archived');

    LaravelSimpleColdStorage::store([
        'profile' => $user->profile,
        'settings' => $user->settings,
        'activity' => $user->activity,
        'archived_at' => now(),
    ], $key);

    // Store reference
    $user->update(['archived' => true, 'archive_key' => $key->toString()]);
}
```

### 2. Multi-Backend Strategy

```php
// Store frequently accessed data in MySQL
$hotKey = new StorageKey('orders', '12345', 'hot');
LaravelSimpleColdStorage::store($orderData, $hotKey, 'mysql');

// Archive old data to S3
$coldKey = new StorageKey('orders', '12345', 'cold');
LaravelSimpleColdStorage::store($orderData, $coldKey, 's3');

// Delete from MySQL after archiving to S3
LaravelSimpleColdStorage::delete($hotKey, 'mysql');
```

### 3. Versioned Backups

```php
// Create versioned backups
$timestamp = now()->format('Y-m-d-His');
$key = new StorageKey('backups', 'database', $timestamp);

LaravelSimpleColdStorage::store([
    'tables' => $databaseDump,
    'created_at' => now(),
], $key, 's3');

// Retrieve specific version
$backup = LaravelSimpleColdStorage::retrieve(
    new StorageKey('backups', 'database', '2025-01-15-120000'),
    's3'
);
```

### 4. Chat Message Archives

```php
// Archive old chat messages by conversation
$conversationId = '789';
$key = new StorageKey('chats', $conversationId, 'messages');

$oldMessages = Message::where('conversation_id', $conversationId)
    ->where('created_at', '<', now()->subMonths(6))
    ->get();

LaravelSimpleColdStorage::store([
    'conversation_id' => $conversationId,
    'messages' => $oldMessages->toArray(),
    'count' => $oldMessages->count(),
], $key, 'local');

// Delete old messages from database
$oldMessages->each->delete();
```

## Storage Backends

### MySQL

Stores data in a database table with type, identifier, variant columns.

**Configuration:**
```php
'mysql' => [
    'driver' => 'mysql',
    'encoder' => 'json',
    'table' => 'cold_storage',
    'connection' => null, // Use default connection
]
```

**Table Schema:**
```sql
id, type, identifier, variant, data (longtext), created_at, updated_at
UNIQUE KEY (type, identifier, variant)
INDEX (type)
INDEX (type, identifier)
```

### Local Filesystem

Stores data as JSON files in a local directory structure.

**Configuration:**
```php
'local' => [
    'driver' => 'local',
    'encoder' => 'json',
    'base_path' => storage_path('cold-storage'),
]
```

**File Structure:**
```
cold-storage/
  orders/
    12345.json
    12345.archived.json
  users/
    789.profile.json
```

### S3

Stores data as JSON objects in an S3-compatible storage service.

**Configuration:**
```php
's3' => [
    'driver' => 's3',
    'encoder' => 'json',
    'disk' => 's3', // Laravel filesystem disk
    'bucket' => env('COLD_STORAGE_S3_BUCKET'),
    'prefix' => 'cold-storage',
]
```

**Object Keys:**
```
cold-storage/orders/12345.json
cold-storage/orders/12345.archived.json
cold-storage/users/789.profile.json
```

## Dependency Injection

```php
use Websolutionfalcon\LaravelSimpleColdStorage\ColdStorageManager;
use Websolutionfalcon\LaravelSimpleColdStorage\DTOs\StorageKey;

class ArchiveService
{
    public function __construct(
        protected ColdStorageManager $coldStorage
    ) {}

    public function archiveOrder(Order $order): void
    {
        $key = new StorageKey('orders', (string) $order->id, 'archived');

        $this->coldStorage->store([
            'order_data' => $order->toArray(),
            'items' => $order->items->toArray(),
        ], $key);
    }

    public function restoreOrder(string $orderId): array
    {
        $key = new StorageKey('orders', $orderId, 'archived');
        return $this->coldStorage->retrieve($key);
    }
}
```

## Error Handling

```php
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\StorageNotFoundException;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\EncodingException;
use Websolutionfalcon\LaravelSimpleColdStorage\Exceptions\InvalidStorageKeyException;

try {
    $data = LaravelSimpleColdStorage::retrieve($key);
} catch (StorageNotFoundException $e) {
    // Data not found
} catch (EncodingException $e) {
    // Failed to encode/decode data
} catch (InvalidStorageKeyException $e) {
    // Invalid storage key format
}
```

## Testing

Run the package tests:

```bash
composer test
```

Run specific test suites:

```bash
# Unit tests only
vendor/bin/phpunit --testsuite Unit

# Integration tests only
vendor/bin/phpunit --testsuite Integration
```

Run tests with coverage:

```bash
composer test-coverage
```

## Extending

### Adding Custom Encoders

```php
use Websolutionfalcon\LaravelSimpleColdStorage\Contracts\EncoderInterface;

class MsgPackEncoder implements EncoderInterface
{
    public function encode(mixed $data): string
    {
        return msgpack_pack($data);
    }

    public function decode(string $data): mixed
    {
        return msgpack_unpack($data);
    }

    public function getContentType(): string
    {
        return 'application/msgpack';
    }
}

// Register in EncoderFactory
```

### Adding Custom Storage Backends

```php
use Websolutionfalcon\LaravelSimpleColdStorage\Storage\AbstractColdStorage;

class RedisColdStorage extends AbstractColdStorage
{
    protected function doStore(string $encoded, StorageKey $key): void
    {
        // Implementation
    }

    protected function doRetrieve(StorageKey $key): string
    {
        // Implementation
    }

    protected function doDelete(StorageKey $key): bool
    {
        // Implementation
    }

    protected function doExists(StorageKey $key): bool
    {
        // Implementation
    }
}

// Register in ColdStorageFactory
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security

If you discover any security related issues, please email websolution.falcon@gmail.com instead of using the issue tracker.

## Credits

- [Slava Mehovich](https://github.com/websolutionfalcon)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
