<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

$role = isset($_SESSION['usertype']) ? $_SESSION['usertype'] : '';
$userEmail = isset($_SESSION['user']) ? $_SESSION['user'] : '';
if ($userEmail === '' || !in_array($role, array('p', 'd', 'a'), true)) {
    http_response_code(401);
    echo json_encode(array('error' => 'Please sign in again to view care insights.'));
    exit;
}

include(__DIR__ . '/connection.php');
include_once(__DIR__ . '/includes/care-insights.php');

try {
    $insights = vm_care_insights($database, $role, $userEmail);
} catch (mysqli_sql_exception $exception) {
    error_log('Care insights database error: ' . $exception->getMessage());
    http_response_code(503);
    echo json_encode(array('error' => 'Care insights are unavailable. Check that the configured application database has been imported.'));
    exit;
} catch (RuntimeException $exception) {
    error_log('Care insights error: ' . $exception->getMessage());
    http_response_code(503);
    echo json_encode(array('error' => 'Care insights could not be calculated. Please try again later.'));
    exit;
}

echo json_encode($insights);
