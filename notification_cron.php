<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use KsfCommon\Notification\NotificationService;

$service = new NotificationService();
$count = $service->dispatchDue(function ($notification) {
    if (function_exists('hook_invoke_all')) {
        $payload = [
            'module' => 'ksf_FA_Common',
            'level' => 'error',
            'message' => '[ksf_FA_Common] notification dispatch: ' . json_encode($notification->toArray()),
        ];
        hook_invoke_all('ksf_log', $payload);
    }
});

echo 'dispatched=' . $count . PHP_EOL;
