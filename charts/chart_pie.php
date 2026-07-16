<?php
// Turn off error display in output
error_reporting(0);
ini_set('display_errors', 0);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login
if (!isset($_SESSION['user_id'])) {
    $img = imagecreate(600, 400);
    $bg = imagecolorallocate($img, 17, 24, 39);
    $text = imagecolorallocate($img, 239, 68, 68);
    imagefilledrectangle($img, 0, 0, 600, 400, $bg);
    imagestring($img, 3, 200, 180, 'Please login first', $text);
    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    exit();
}

// Database connection
require_once __DIR__ . '/../config/database.php';

$userId = $_SESSION['user_id'];
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = max(1, min(12, $month));
$year = max(2000, min(2100, $year));

$startDate = "$year-$month-01";
$endDate = date('Y-m-t', strtotime($startDate));

try {
    $conn = getConnection();
    
    $stmt = $conn->prepare("
        SELECT c.name as category, COALESCE(SUM(t.amount), 0) as total
        FROM transactions t
        LEFT JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ? 
        AND c.type = 'expense'
        AND t.transaction_date BETWEEN ? AND ?
        GROUP BY c.id, c.name
        HAVING total > 0
        ORDER BY total DESC
    ");
    
    $stmt->bind_param("iss", $userId, $startDate, $endDate);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = ['label' => $row['category'] ?? 'Other', 'value' => (float)$row['total']];
    }
    $conn->close();
    
} catch (Exception $e) {
    $img = imagecreate(600, 400);
    $bg = imagecolorallocate($img, 17, 24, 39);
    $error = imagecolorallocate($img, 239, 68, 68);
    imagefilledrectangle($img, 0, 0, 600, 400, $bg);
    imagestring($img, 3, 150, 180, 'DB Error', $error);
    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    exit();
}

// Create image
$width = 600;
$height = 450;
$image = imagecreatetruecolor($width, $height);

// Colors
$bg = imagecolorallocate($image, 17, 24, 39);
$textColor = imagecolorallocate($image, 229, 231, 235);
$textColor2 = imagecolorallocate($image, 156, 163, 175);
$borderColor = imagecolorallocate($image, 45, 55, 72);

$colorPalette = [
    imagecolorallocate($image, 99, 102, 241),
    imagecolorallocate($image, 16, 185, 129),
    imagecolorallocate($image, 239, 68, 68),
    imagecolorallocate($image, 245, 158, 11),
    imagecolorallocate($image, 59, 130, 246),
    imagecolorallocate($image, 236, 72, 153),
    imagecolorallocate($image, 6, 182, 212),
    imagecolorallocate($image, 168, 85, 247),
];

imagefilledrectangle($image, 0, 0, $width, $height, $bg);
imagerectangle($image, 0, 0, $width-1, $height-1, $borderColor);

// Title
$title = "Expense Breakdown - " . date('F Y', mktime(0, 0, 0, $month, 1, $year));
$titleX = ($width - strlen($title) * 8) / 2;
imagestring($image, 4, $titleX, 15, $title, $textColor);

if (empty($data)) {
    imagestring($image, 3, 210, 200, 'No expense data for this period', $textColor2);
} else {
    $centerX = 250;
    $centerY = 200;
    $radius = 130;
    $total = array_sum(array_column($data, 'value'));
    $startAngle = 0;
    
    foreach ($data as $index => $item) {
        $percentage = ($item['value'] / $total) * 360;
        $endAngle = $startAngle + $percentage;
        $color = $colorPalette[$index % count($colorPalette)];
        
        imagefilledarc($image, $centerX, $centerY, $radius * 2, $radius * 2, 
                       $startAngle, $endAngle, $color, IMG_ARC_PIE);
        
        $midAngle = deg2rad(($startAngle + $endAngle) / 2);
        $labelDist = $radius * 0.65;
        $labelX = $centerX + ($labelDist * cos($midAngle));
        $labelY = $centerY + ($labelDist * sin($midAngle));
        
        $labelText = round($percentage, 1) . '%';
        $labelX = $labelX - (strlen($labelText) * 4);
        imagestring($image, 2, $labelX, $labelY - 5, $labelText, $textColor);
        
        $startAngle = $endAngle;
    }
    
    // Legend
    $legendX = 430;
    $legendY = 50;
    imagestring($image, 2, $legendX, $legendY - 20, 'Categories:', $textColor);
    
    $displayCount = min(count($data), 8);
    for ($i = 0; $i < $displayCount; $i++) {
        $color = $colorPalette[$i % count($colorPalette)];
        $yPos = $legendY + ($i * 22);
        
        imagefilledrectangle($image, $legendX, $yPos, $legendX + 15, $yPos + 12, $color);
        imagerectangle($image, $legendX, $yPos, $legendX + 15, $yPos + 12, $borderColor);
        
        $labelText = $data[$i]['label'] . ': PKR ' . number_format($data[$i]['value'], 2);
        if (strlen($labelText) > 25) {
            $labelText = substr($labelText, 0, 22) . '...';
        }
        imagestring($image, 2, $legendX + 20, $yPos, $labelText, $textColor2);
    }
    
    $totalText = "Total: PKR " . number_format($total, 2);
    imagestring($image, 3, 430, $legendY + ($displayCount * 22) + 15, $totalText, $textColor);
}

header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>