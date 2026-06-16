<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Database\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Database\Connection;

/**
 * Tests for Connection class.
 *
 * Note: Full functional tests require WordPress runtime ($GLOBALS['wpdb']).
 * These tests verify the class structure and API surface.
 */
class ConnectionTest extends TestCase
{
    public function testClassExists(): void
    {
        $this->assertTrue(class_exists(Connection::class));
    }

    public function testClassHasQueryMethod(): void
    {
        $this->assertTrue(method_exists(Connection::class, 'query'));
    }

    public function testClassHasTransactionMethods(): void
    {
        $this->assertTrue(method_exists(Connection::class, 'beginTransaction'));
        $this->assertTrue(method_exists(Connection::class, 'commit'));
        $this->assertTrue(method_exists(Connection::class, 'rollback'));
    }

    public function testClassHasCrudMethods(): void
    {
        $this->assertTrue(method_exists(Connection::class, 'getRow'));
        $this->assertTrue(method_exists(Connection::class, 'lastInsertId'));
        $this->assertTrue(method_exists(Connection::class, 'lastError'));
    }

    public function testClassHasTableMethod(): void
    {
        $this->assertTrue(method_exists(Connection::class, 'table'));
    }
}
