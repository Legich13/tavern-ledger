<?php

declare(strict_types=1);

use Dedoc\Scramble\Scramble;

if (app()->environment(['local', 'testing'])) {
    Scramble::registerJsonSpecificationRoute('api/docs/openapi.json')->name('docs.json');
    Scramble::registerUiRoute('scalar')->name('docs.scalar');
}
