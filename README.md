# Database Query Builder

Visual drag-and-drop query builder for creating complex SQL queries without writing code.

## Features

- Visual query construction
- Support for MySQL, PostgreSQL, SQLite
- Joins (inner, left, right, cross)
- Aggregations and grouping
- Subqueries
- Query optimization suggestions
- Export to raw SQL
- Query history and favorites
- Schema visualization

## Usage

```php
// Build query visually, get SQL
$query = QueryBuilder::table('users')
    ->select(['name', 'email'])
    ->join('orders', 'users.id', '=', 'orders.user_id')
    ->where('users.active', true)
    ->groupBy('users.id')
    ->having('COUNT(orders.id)', '>', 5)
    ->toSql();

// Execute
$results = QueryBuilder::execute($query);
```

## Web Interface

- Drag tables to canvas
- Click to add joins
- Visual filter builder
- Live query preview
- Result pagination
- Export to CSV/JSON

## Features

- Syntax highlighting
- Auto-completion
- Query validation
- Performance hints
- Visual execution plan

## Requirements

- PHP 7.2+
- Laravel 6.0
