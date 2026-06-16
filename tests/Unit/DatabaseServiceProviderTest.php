<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Database\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Database\DatabaseServiceProvider;

/**
 * Tests for DatabaseServiceProvider.
 */
class DatabaseServiceProviderTest extends TestCase
{
    public function testProviderIsInstantiable(): void
    {
        $provider = new DatabaseServiceProvider();
        $this->assertInstanceOf(DatabaseServiceProvider::class, $provider);
    }
}
