<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        if (
            $app['config']->get('database.default') !== 'sqlite'
            || $app['config']->get('database.connections.sqlite.database') !== ':memory:'
        ) {
            throw new \RuntimeException(
                'Test dihentikan. default='.$app['config']->get('database.default')
                .' | sqlite.database='.$app['config']->get('database.connections.sqlite.database')
                .' | APP_ENV='.$app['config']->get('app.env')
                .' | session='.$app['config']->get('session.driver')
                .'. Cek phpunit.xml dan variabel environment.'
            );
        }

        return $app;
    }
}