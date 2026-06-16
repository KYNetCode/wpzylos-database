# WPZylos Database

[![PHP Version](https://img.shields.io/badge/php-%5E8.0-blue)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![GitHub](https://img.shields.io/badge/GitHub-KYNetCode-181717?logo=github)](https://github.com/KYNetCode/wpzylos-database)

Safe `$wpdb` wrapper with fluent query builder for the WPZylos framework.

📖 **[Full Documentation](https://wpzylos.com)** | 🐛 **[Report Issues](https://github.com/KYNetCode/wpzylos-database/issues)**

---

## ✨ Features

- **Connection Class** — Plugin-scoped `$wpdb` wrapper with 21 public methods
- **Query Builder** — Fluent chainable interface for SELECT, INSERT, UPDATE, DELETE
- **Automatic Preparation** — All queries use `$wpdb->prepare()` internally
- **Plugin-Scoped Table Names** — Automatic prefix handling via `ContextInterface`
- **Transaction Support** — Automatic and manual transaction management with rollback
- **CRUD Convenience** — `find()`, `insertGetId()`, and direct table methods
- **Error Inspection** — `hasError()`, `lastError()`, `rowsAffected()`
- **Raw Query Access** — `query()`, `getRow()`, `getResults()`, `getVar()`

---

## 📋 Requirements

| Requirement | Version |
| ----------- | ------- |
| PHP         | ^8.0    |
| WordPress   | 6.0+    |

---

## 🚀 Installation

```bash
composer require KYNetCode/wpzylos-database
```

---

## ⚙️ Service Provider Registration

Register `DatabaseServiceProvider` in your plugin's service providers:

```php
use WPZylos\Framework\Database\DatabaseServiceProvider;

// In your plugin's boot configuration
'providers' => [
    DatabaseServiceProvider::class,
],
```

This registers two singleton bindings:

| Binding             | Resolves To           |
| ------------------- | --------------------- |
| `Connection::class` | `Connection` instance |
| `'db'`              | Same `Connection` instance |

---

## 📖 Quick Start

```php
use WPZylos\Framework\Database\Connection;

// Resolve from container
$db = $app->make(Connection::class);
// or
$db = $app->make('db');

// Fluent queries via QueryBuilder
$users = $db->table('users')->get();
$user  = $db->table('users')->where('id', 1)->first();
```

---

## 🏗️ Core Usage

### Select Queries

```php
// Get all records
$users = $db->table('users')->get();

// Get first record
$user = $db->table('users')->where('email', $email)->first();

// Select specific columns
$names = $db->table('users')->select('id', 'name')->get();

// With conditions
$active = $db->table('users')
    ->where('status', 'active')
    ->where('role', 'admin')
    ->get();

// Comparison operators
$expensive = $db->table('products')
    ->where('price', '>', 100)
    ->orderBy('price', 'DESC')
    ->limit(10)
    ->get();

// Where IN
$selected = $db->table('users')
    ->whereIn('id', [1, 2, 3])
    ->get();

// Count
$total = $db->table('users')
    ->where('status', 'active')
    ->count();
```

### Insert

```php
// Via QueryBuilder — returns insert ID or false
$id = $db->table('users')->insert([
    'name' => 'John Doe',
    'email' => 'john@example.com',
]);
```

### Update

```php
$affected = $db->table('users')
    ->where('id', 1)
    ->update(['status' => 'inactive']);
```

### Delete

```php
$affected = $db->table('users')
    ->where('id', 1)
    ->delete();
```

### Find by Primary Key

```php
// Uses Connection::find() directly (requires full table name)
$user = $db->find('wp_myplugin_users', 1);

// Custom primary key column
$item = $db->find('wp_myplugin_items', 'abc-123', 'uuid');
```

### Insert and Get ID

```php
// Uses Connection::insertGetId() directly (requires full table name)
$id = $db->insertGetId('wp_myplugin_users', [
    'name' => 'Jane Doe',
    'email' => 'jane@example.com',
]);
```

---

## 🔒 Transactions

### Automatic (Recommended)

```php
$orderId = $db->transaction(function () use ($db, $orderData, $paymentData) {
    $orderId = $db->table('orders')->insert($orderData);

    $db->table('payments')->insert([
        'order_id' => $orderId,
        ...$paymentData,
    ]);

    return $orderId;
});
```

### Manual

```php
$db->beginTransaction();

try {
    $db->table('orders')->insert($order);
    $db->table('inventory')
        ->where('product_id', $productId)
        ->update(['stock' => $newStock]);

    $db->commit();
} catch (\Throwable $e) {
    $db->rollback();
    throw $e;
}
```

---

## 🔍 Raw Queries

All raw methods use `$wpdb->prepare()` when arguments are provided:

```php
// Execute raw SQL
$db->query("UPDATE `{$table}` SET views = views + 1 WHERE id = %d", $id);

// Get a single row
$user = $db->getRow("SELECT * FROM `{$table}` WHERE email = %s", $email);

// Get multiple rows
$logs = $db->getResults("SELECT * FROM `{$table}` WHERE level = %s", 'error');

// Get a single value
$count = $db->getVar("SELECT COUNT(*) FROM `{$table}` WHERE status = %s", 'active');
```

---

## 🛠️ Error Handling

```php
$db->table('users')->insert($data);

if ($db->hasError()) {
    $error = $db->lastError();  // Error message string
}

$affected = $db->rowsAffected();
$lastId = $db->lastInsertId();
```

---

## 📦 Related Packages

| Package                                                                    | Description            |
| -------------------------------------------------------------------------- | ---------------------- |
| [wpzylos-core](https://github.com/KYNetCode/wpzylos-core)             | Application foundation |
| [wpzylos-migrations](https://github.com/KYNetCode/wpzylos-migrations) | Database migrations    |
| [wpzylos-scaffold](https://github.com/KYNetCode/wpzylos-scaffold)     | Plugin template        |

---

## 📖 Documentation

- [Usage Guide](docs/usage.md) — Patterns, workflows, and examples
- [API Reference](docs/api-reference.md) — Complete class and method documentation
- [Full Documentation](https://wpzylos.com) — Online docs and tutorials

---

## ☕ Support the Project

- [GitHub Sponsors](https://github.com/sponsors/KYNetCode)
- [PayPal Donate](https://www.paypal.com/donate/?hosted_button_id=66U4L3HG4TLCC)

---

## 📄 License

MIT License. See [LICENSE](LICENSE) for details.

---

## 🤝 Contributing

Contributions are welcome! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

---

**Made with ❤️ by [KYNetCode](https://github.com/KYNetCode)**
