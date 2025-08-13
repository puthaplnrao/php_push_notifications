<?php
require 'vendor/autoload.php';

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

$subscriptionData = json_decode(file_get_contents('subscription.json'), true);

$subscription = Subscription::create([
    'endpoint' => $subscriptionData['endpoint'],
    'publicKey' => $subscriptionData['keys']['p256dh'],
    'authToken' => $subscriptionData['keys']['auth'],
]);

$auth = [
    'VAPID' => [
        'subject' => 'mailto:narasimha547@gmail.com',
        'publicKey' => 'BFycoK_mSqhgvBFWxeByM4TXnjj4kWHcI-ODyHNXYcxy25z8SpGTjkTsfUo6YSqY3TtHDO_qBeJZztITj-qfbl4',
        'privateKey' => '45GckkFv1ZnVxiQfvMrySKomdCNDF-_FrcmrSgJ8ln 8',
    ],
];

$webPush = new WebPush($auth);
$webPush->queueNotification($subscription, json_encode([
    'title' => 'Hello!',
    'body' => 'Hello, this is a test notification.',
    'image' => 'https://www.google.com/url?sa=i&url=https%3A%2F%2Fpurepng.com%2Fphoto%2F26947%2Fmario&psig=AOvVaw3gtrc3TR9mvxUEMFsmWGD7&ust=1748342093607000&source=images&cd=vfe&opi=89978449&ved=0CBQQjRxqFwoTCKjl8v73wI0DFQAAAAAdAAAAABAE'
]));

foreach ($webPush->flush() as $report) {
    echo $report->isSuccess() ? 'Success' : 'Fail';
}
