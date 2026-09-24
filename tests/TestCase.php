<?php

declare(strict_types=1);

namespace SharpAPI\HrRelatedJobPositions\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SharpAPI\HrRelatedJobPositions\HrRelatedJobPositionsProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [HrRelatedJobPositionsProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('sharpapi-hr-related-job-positions.api_key', 'test-key');
    }
}
