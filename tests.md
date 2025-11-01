# Testing Guide - Laravel Settings Manager

## Prerequisites

Before running tests, ensure you have:

- PHP 8.1 or higher
- Composer installed
- Laravel 10.x or 11.x
- PHPUnit 10.x
- Orchestra Testbench

---

## Installation

### Step 1: Install Test Dependencies

Add the testing dependencies to your `composer.json`:

```json
{
    "require-dev": {
        "orchestra/testbench": "^8.0|^9.0",
        "phpunit/phpunit": "^10.0",
        "mockery/mockery": "^1.5"
    }
}
```

Install dependencies:

```bash
composer install --dev
```

### Step 2: Create PHPUnit Configuration

Create `phpunit.xml` in your package root:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="./vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
         failOnWarning="true"
         failOnRisky="true">
    <testsuites>
        <testsuite name="Unit">
            <directory suffix="Test.php">./tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <directory suffix="Test.php">./tests/Feature</directory>
        </testsuite>
    </testsuites>
    <coverage processUncoveredFiles="true">
        <include>
            <directory suffix=".php">./src</directory>
        </include>
        <exclude>
            <directory>./vendor</directory>
        </exclude>
    </coverage>
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="CACHE_DRIVER" value="array"/>
        <env name="DB_CONNECTION" value="testbench"/>
        <env name="SETTINGS_DRIVER" value="database"/>
    </php>
</phpunit>
```

## Test Structure

### Base TestCase Class

All tests extend from `TestCase.php`:

```php
<?php

namespace YourVendor\Settings\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use YourVendor\Settings\SettingsServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    protected function getPackageProviders($app)
    {
        return [SettingsServiceProvider::class];
    }

    protected function getPackageAliases($app)
    {
        return [
            'Setting' => \YourVendor\Settings\Facades\Setting::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);
    }
}
```

### Test Categories

#### 1. **Unit Tests** (`tests/Unit/`)
Test individual components in isolation:
- Repository classes
- Cache mechanisms
- Data serialization

#### 2. **Feature Tests** (`tests/Feature/`)
Test complete features:
- Facade integration
- Artisan commands
- Real-world scenarios

---

## Running Tests

### Run All Tests

```bash
./vendor/bin/phpunit
```

Expected output:
```
PHPUnit 10.x.x by Sebastian Bergmann and contributors.

...............................................................  63 / 63 (100%)

Time: 00:02.531, Memory: 24.00 MB

OK (63 tests, 145 assertions)
```

### Run Specific Test Suite

**Unit tests only:**
```bash
./vendor/bin/phpunit --testsuite=Unit
```

**Feature tests only:**
```bash
./vendor/bin/phpunit --testsuite=Feature
```

### Run Specific Test File

```bash
./vendor/bin/phpunit tests/Unit/DatabaseRepositoryTest.php
```

### Run Specific Test Method

```bash
./vendor/bin/phpunit --filter it_can_set_and_get_a_setting
```

### Run Tests with Verbose Output

```bash
./vendor/bin/phpunit --verbose
```

### Run Tests with Coverage Report

```bash
./vendor/bin/phpunit --coverage-html coverage
```

Then open `coverage/index.html` in your browser.

### Run Tests in Parallel (Faster)

```bash
composer require --dev brianium/paratest

./vendor/bin/paratest --processes=4
```

---

## Test Coverage

### Generate Coverage Report

**HTML Format:**
```bash
./vendor/bin/phpunit --coverage-html coverage
```

**Text Format:**
```bash
./vendor/bin/phpunit --coverage-text
```

**Clover Format (for CI):**
```bash
./vendor/bin/phpunit --coverage-clover coverage.xml
```

### Coverage Goals

Aim for:
- **Line Coverage**: > 90%
- **Method Coverage**: > 95%
- **Class Coverage**: 100%

### View Coverage

```bash
# Generate and open HTML report
./vendor/bin/phpunit --coverage-html coverage
open coverage/index.html  # macOS
xdg-open coverage/index.html  # Linux
start coverage/index.html  # Windows
```

---

## Continuous Integration

### GitHub Actions Workflow

Create `.github/workflows/tests.yml`:

```yaml
name: Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main, develop ]

jobs:
  test:
    runs-on: ubuntu-latest
    
    strategy:
      matrix:
        php: [8.1, 8.2, 8.3]
        laravel: [10.*, 11.*]
        
    name: PHP ${{ matrix.php }} - Laravel ${{ matrix.laravel }}
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: ${{ matrix.php }}
        extensions: dom, curl, libxml, mbstring, zip, pcntl, pdo, sqlite, pdo_sqlite
        coverage: xdebug
    
    - name: Install dependencies
      run: |
        composer require "laravel/framework:${{ matrix.laravel }}" --no-interaction --no-update
        composer install --prefer-dist --no-interaction
    
    - name: Execute tests
      run: ./vendor/bin/phpunit --coverage-clover coverage.xml
    
    - name: Upload coverage
      uses: codecov/codecov-action@v3
      with:
        files: ./coverage.xml
```

### GitLab CI/CD

Create `.gitlab-ci.yml`:

```yaml
image: php:8.2

stages:
  - test

before_script:
  - apt-get update -yqq
  - apt-get install -yqq git libzip-dev
  - docker-php-ext-install zip
  - curl -sS https://getcomposer.org/installer | php
  - php composer.phar install

test:
  stage: test
  script:
    - php composer.phar install
    - ./vendor/bin/phpunit --coverage-text --colors=never
```

### Travis CI

Create `.travis.yml`:

```yaml
language: php

php:
  - 8.1
  - 8.2
  - 8.3

env:
  matrix:
    - LARAVEL_VERSION=10.*
    - LARAVEL_VERSION=11.*

before_script:
  - composer require "laravel/framework:${LARAVEL_VERSION}" --no-interaction --no-update
  - composer install --prefer-dist --no-interaction

script:
  - ./vendor/bin/phpunit --coverage-clover coverage.xml

after_success:
  - bash <(curl -s https://codecov.io/bash)
```

---

## Troubleshooting

### Common Issues and Solutions

#### Issue 1: Tests Not Found

```
No tests executed!
```

**Solution:**
```bash
# Check your test files follow naming convention
# Files should end with Test.php
# Methods should start with test_ or have @test annotation

# Regenerate autoload files
composer dump-autoload
```

#### Issue 2: Database Connection Error

```
SQLSTATE[HY000]: General error: 1 no such table: settings
```

**Solution:**
```bash
# Ensure migrations run in setUp()
protected function setUp(): void
{
    parent::setUp();
    $this->artisan('migrate')->run();
}
```

#### Issue 3: Class Not Found

```
Error: Class 'YourVendor\Settings\SettingsServiceProvider' not found
```

**Solution:**
```bash
# Check composer.json autoload section
composer dump-autoload
```

#### Issue 4: Memory Limit Exceeded

```
Fatal error: Allowed memory size exhausted
```

**Solution:**
```bash
php -d memory_limit=512M ./vendor/bin/phpunit
```

#### Issue 5: Slow Tests

**Solutions:**
```bash
# Use in-memory SQLite
$app['config']->set('database.connections.testbench', [
    'driver' => 'sqlite',
    'database' => ':memory:',
]);

# Disable cache during tests
$app['config']->set('settings.cache.enabled', false);

# Run tests in parallel
./vendor/bin/paratest --processes=4
```

---

### Useful Commands

```bash
# Run tests
./vendor/bin/phpunit

# Run with coverage
./vendor/bin/phpunit --coverage-html coverage

# Run specific test
./vendor/bin/phpunit --filter test_method_name

# Run with colors
./vendor/bin/phpunit --colors=always

# Stop on first failure
./vendor/bin/phpunit --stop-on-failure

# Show test output
./vendor/bin/phpunit --verbose
```

---

## Resources

- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [Laravel Testing](https://laravel.com/docs/testing)
- [Orchestra Testbench](https://github.com/orchestral/testbench)
- [Pest PHP](https://pestphp.com/) - Alternative testing framework