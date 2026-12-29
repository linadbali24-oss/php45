<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/layout.php';
$user=current_user($pdo);

$departure= trim((string) ($_GET['departure'] ?? ''));
$destination =trim((string)( $_GET['destination'] ?? ''));


$sql = 'SELECT
t.*,
COUNT(b.id) AS booked_count,
GREATEST(t.capacity - COUNT(b.id),0) AS places_disponibles
FROM trips t
LEFT JOIN trip_bookings b On b.trip_id=t.id
WHERE 1=1';

$params=[];

if ($departure !==''){
    $sql .= ' AND t.departure LIKE :departure';
    $params[':departure'] = "% . $departure . %";
}
if( $destination !==''){
    $sql .= ' AND t.destination LIKE :destination';
    $params[':destination'] = "% . $destination . %";
}
$sql .= ' GROUP BY t.id ORDER BY t.departure_time ASC';
$stmt=$pdo->prepare($sql);
$stmt->execute($params);
$trips=$stmt->fetchAll();

?>