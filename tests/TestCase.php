<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits(): array
    {
        $connection = config('database.default');
        $database = config("database.connections.{$connection}.database");
        $url = config("database.connections.{$connection}.url");
        $username = config("database.connections.{$connection}.username");

        if (
            $connection !== 'pgsql' ||
            $database !== 'siakad_test_isolated' ||
            $username !== 'siakad_test_user' ||
            ! empty($url)
        ) {
            throw new RuntimeException(
                'Testing dihentikan: konfigurasi database testing tidak sesuai.'
            );
        }

        return parent::setUpTraits();
    }
}