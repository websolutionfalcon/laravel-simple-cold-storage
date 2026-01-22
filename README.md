# Laravel Simple Cold Storage

[![Latest Version on Packagist](https://img.shields.io/packagist/v/websolutionfalcon/laravel-simple-cold-storage.svg?style=flat-square)](https://packagist.org/packages/websolutionfalcon/laravel-simple-cold-storage)
[![Total Downloads](https://img.shields.io/packagist/dt/websolutionfalcon/laravel-simple-cold-storage.svg?style=flat-square)](https://packagist.org/packages/websolutionfalcon/laravel-simple-cold-storage)
![GitHub Actions](https://github.com/websolutionfalcon/laravel-simple-cold-storage/actions/workflows/main.yml/badge.svg)

A simple Laravel package for storing data to the local filesystem using a clean, type-safe API with StorageKey DTOs.

## Features

- **Simple local filesystem storage**: Store data as JSON files
- **Type-safe API**: Modern PHP 8.2+ with readonly properties
- **StorageKey DTO**: Organized storage with type, identifier, and optional variant
- **Automatic directory creation**: Creates directory structure automatically
- **Atomic writes**: Uses temp file + rename for data integrity
- **Clean architecture**: Encoder abstraction, factory pattern, comprehensive testing

## Installation

Install the package via composer:

```bash
composer require websolutionfalcon/laravel-simple-cold-storage
```

Publish the configuration file:

```bash
php artisan vendor:publish --provider="Websolutionfalcon\LaravelSimpleColdStorage\LaravelSimpleColdStorageServiceProvider" --tag="config"
```

## Configuration

The configuration file `config/laravel-simple-cold-storage.php`:

```php
return [
    'base_path' => env('COLD_STORAGE_PATH', storage_path('cold-storage')),
    'encoder' => 'json',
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

### StorageKey

Data is identified by a `StorageKey` composed of:
- **type**: Category or entity type (e.g., "orders", "users")
- **identifier**: Unique identifier within the type (e.g., user ID)
- **variant** (optional): Version or variant (e.g., "archived", "backup")

```php
// Create a key
$key = new StorageKey('users', '123', 'profile');

// Create from string
$key = StorageKey::fromString('users:123:profile');

// Convert to string
$keyString = $key->toString(); // "users:123:profile"
$keyString = (string) $key;     // "users:123:profile"
```

### File Structure

Files are stored in a hierarchical structure:

```
storage/cold-storage/
  orders/
    12345.json                 # StorageKey('orders', '12345')
    12345.archived.json        # StorageKey('orders', '12345', 'archived')
  users/
    789.profile.json           # StorageKey('users', '789', 'profile')
  chats/
    456.messages.json          # StorageKey('chats', '456', 'messages')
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

### 2. Versioned Backups

```php
// Create versioned backups
$timestamp = now()->format('Y-m-d-His');
$key = new StorageKey('backups', 'database', $timestamp);

LaravelSimpleColdStorage::store([
    'tables' => $databaseDump,
    'created_at' => now(),
], $key);

// Retrieve specific version
$backup = LaravelSimpleColdStorage::retrieve(
    new StorageKey('backups', 'database', '2025-01-15-120000')
);
```

### 3. Chat Message Archives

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
], $key);

// Delete old messages from database
$oldMessages->each->delete();
```

### 4. Temporary Data Storage

```php
// Store temporary processing results
$key = new StorageKey('temp', session()->getId(), 'processing');

LaravelSimpleColdStorage::store([
    'step' => 'processing',
    'data' => $intermediateResults,
    'timestamp' => now(),
], $key);

// Retrieve later
if (LaravelSimpleColdStorage::exists($key)) {
    $tempData = LaravelSimpleColdStorage::retrieve($key);
}

// Clean up
LaravelSimpleColdStorage::delete($key);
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

## Architecture

### Components

- **StorageKey DTO**: Immutable value object for identifying stored data
- **EncoderInterface**: Abstraction for data serialization (JSON)
- **ColdStorageInterface**: Storage contract
- **LocalFileSystemColdStorage**: Filesystem implementation with atomic writes
- **ColdStorageFactory**: Creates storage instances
- **ColdStorageManager**: Main facade accessor

### How It Works

1. Create a `StorageKey` with type, identifier, and optional variant
2. Store data - it gets JSON-encoded and saved to the filesystem
3. File path: `{base_path}/{type}/{identifier}[.{variant}].json`
4. Atomic writes ensure data integrity
5. Retrieve using the same StorageKey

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
