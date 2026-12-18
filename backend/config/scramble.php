<?php

declare(strict_types=1);

return [
    'api_path' => ['include' => 'api', 'exclude' => ['api/docs']],
    'info' => ['version' => '1.0.0', 'description' => 'Бухгалтерия таверны'],
    'servers' => ['Tavern' => '/api'],
    'renderer' => 'scalar',
    'renderers' => ['scalar' => ['view' => 'scalar']],
    'middleware' => [],
];
