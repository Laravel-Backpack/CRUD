<?php

namespace Backpack\CRUD\Tests\Unit;

use Backpack\CRUD\app\Console\Commands\Traits\PrettyCommandOutput;
use Backpack\CRUD\Tests\BaseTestClass;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;

/**
 * @covers Backpack\CRUD\app\Console\Commands\Traits\PrettyCommandOutput
 */
class PrettyCommandOutputTest extends BaseTestClass
{
    public function test_execute_artisan_process_lets_the_original_exception_through()
    {
        Artisan::command('backpack-test:failing-command', function () {
            throw new RuntimeException('The real reason the command failed.');
        });

        $command = new class
        {
            use PrettyCommandOutput;

            public function option($key)
            {
                return false;
            }
        };

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The real reason the command failed.');

        $command->executeArtisanProcess('backpack-test:failing-command');
    }
}
