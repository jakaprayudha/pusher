<?php
require __DIR__ . '/vendor/autoload.php';

// LOAD ENV
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$options = [
   'cluster' => $_ENV['PUSHER_APP_CLUSTER'],
   'useTLS' => true
];

$pusher = new Pusher\Pusher(
   $_ENV['PUSHER_APP_KEY'],
   $_ENV['PUSHER_APP_SECRET'],
   $_ENV['PUSHER_APP_ID'],
   $options
);

// Ambil data dari GET
$name = $_GET['customer'] ?? 'Unknown Customer';
$total = $_GET['total'] ?? 0;

// Pesan realtime
$data = [
   'message' => "Customer *$name* melakukan pembayaran sebesar Rp " . number_format($total) . " pada " . date("H:i:s")
];

// Trigger ke channel
$pusher->trigger('notif-channel', 'notif-event', $data);

// Response JSON
echo json_encode([
   'status' => 'success',
   'sent'   => $data
]);
