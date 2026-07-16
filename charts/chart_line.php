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
    $img = imagecreate(800, 400);
    $bg = imagecolorallocate($img, 17, 24, 39);
    $text = imagecolorallocate($img, 239, 68, 68);
    imagefilledrectangle($img, 0, 0, 800, 400, $bg);
    imagestring($img, 3, 300, 180, 'Please login first', $text);
    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    exit();
}

// Database connection
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

$userId = $_SESSION['user_id'];
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$year = max(2000, min(2100, $year));

try {
    $conn = getConnection();
    
    $incomeData = [];
    $expenseData = [];
    $months = [];

    for ($m = 1; $m <= 12; $m++) {
        $startDate = "$year-$m-01";
        $endDate = date('Y-m-t', strtotime($startDate));
        $months[] = date('M', mktime(0, 0, 0, $m, 1, $year));
        
        // Get income
        $stmt = $conn->prepare("
            SELECT COALESCE(SUM(t.amount), 0) as total
            FROM transactions t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE t.user_id = ? AND c.type = 'income'
            AND t.transaction_date BETWEEN ? AND ?
        ");
        $stmt->bind_param("iss", $userId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $incomeData[] = (float)$result->fetch_assoc()['total'];
        
        // Get expense
        $stmt = $conn->prepare("
            SELECT COALESCE(SUM(t.amount), 0) as total
            FROM transactions t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE t.user_id = ? AND c.type = 'expense'
            AND t.transaction_date BETWEEN ? AND ?
        ");
        $stmt->bind_param("iss", $userId, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $expenseData[] = (float)$result->fetch_assoc()['total'];
    }
    $conn->close();
    
} catch (Exception $e) {
    $img = imagecreate(800, 400);
    $bg = imagecolorallocate($img, 17, 24, 39);
    $error = imagecolorallocate($img, 239, 68, 68);
    imagefilledrectangle($img, 0, 0, 800, 400, $bg);
    imagestring($img, 3, 250, 180, 'DB Error: ' . $e->getMessage(), $error);
    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
    exit();
}

// Create image
$width = 800;
$height = 450;
$image = imagecreatetruecolor($width, $height);

// Colors
$bg = imagecolorallocate($image, 17, 24, 39);
$textColor = imagecolorallocate($image, 229, 231, 235);
$textColor2 = imagecolorallocate($image, 156, 163, 175);
$gridColor = imagecolorallocate($image, 45, 55, 72);
$borderColor = imagecolorallocate($image, 45, 55, 72);
$incomeColor = imagecolorallocate($image, 16, 185, 129);
$expenseColor = imagecolorallocate($image, 239, 68, 68);
$incomeLight = imagecolorallocatealpha($image, 16, 185, 129, 60);
$expenseLight = imagecolorallocatealpha($image, 239, 68, 68, 60);

imagefilledrectangle($image, 0, 0, $width, $height, $bg);
imagerectangle($image, 0, 0, $width-1, $height-1, $borderColor);

// Chart area
$chartLeft = 70;
$chartRight = 750;
$chartTop = 50;
$chartBottom = 370;
$chartWidth = $chartRight - $chartLeft;
$chartHeight = $chartBottom - $chartTop;

$maxValue = max(max($incomeData), max($expenseData));
if ($maxValue == 0) $maxValue = 1;

// Draw grid
for ($i = 0; $i <= 5; $i++) {
    $y = $chartTop + ($i * $chartHeight / 5);
    imageline($image, $chartLeft, $y, $chartRight, $y, $gridColor);
    $val = $maxValue - ($i * $maxValue / 5);
    imagestring($image, 1, 10, $y - 5, 'PKR ' . number_format($val, 0), $textColor2);
}

// Title
$title = "Income vs Expense - $year";
$titleX = ($width - strlen($title) * 8) / 2;
imagestring($image, 4, $titleX, 15, $title, $textColor);

$hasData = array_sum($incomeData) > 0 || array_sum($expenseData) > 0;

if (!$hasData) {
    imagestring($image, 3, 310, 200, 'No data for this year', $textColor2);
} else {
    $points = count($months);
    $spacing = $chartWidth / max(1, $points - 1);
    
    $incomePoints = [];
    $expensePoints = [];
    
    for ($i = 0; $i < $points; $i++) {
        $x = $chartLeft + ($i * $spacing);
        $incomeY = $chartBottom - (($incomeData[$i] / $maxValue) * $chartHeight);
        $expenseY = $chartBottom - (($expenseData[$i] / $maxValue) * $chartHeight);
        
        $incomePoints[] = ['x' => $x, 'y' => $incomeY];
        $expensePoints[] = ['x' => $x, 'y' => $expenseY];
        
        $labelX = $x - 15;
        imagestring($image, 2, $labelX, $chartBottom + 5, $months[$i], $textColor2);
    }
    
    // Fill area under income
    if (count($incomePoints) > 1) {
        $polygonPoints = [];
        for ($i = 0; $i < count($incomePoints); $i++) {
            $polygonPoints[] = $incomePoints[$i]['x'];
            $polygonPoints[] = $incomePoints[$i]['y'];
        }
        $polygonPoints[] = $incomePoints[count($incomePoints)-1]['x'];
        $polygonPoints[] = $chartBottom;
        $polygonPoints[] = $incomePoints[0]['x'];
        $polygonPoints[] = $chartBottom;
        imagefilledpolygon($image, $polygonPoints, count($polygonPoints)/2, $incomeLight);
    }
    
    // Fill area under expense
    if (count($expensePoints) > 1) {
        $polygonPoints = [];
        for ($i = 0; $i < count($expensePoints); $i++) {
            $polygonPoints[] = $expensePoints[$i]['x'];
            $polygonPoints[] = $expensePoints[$i]['y'];
        }
        $polygonPoints[] = $expensePoints[count($expensePoints)-1]['x'];
        $polygonPoints[] = $chartBottom;
        $polygonPoints[] = $expensePoints[0]['x'];
        $polygonPoints[] = $chartBottom;
        imagefilledpolygon($image, $polygonPoints, count($polygonPoints)/2, $expenseLight);
    }
    
    // Draw income line
    for ($i = 0; $i < count($incomePoints) - 1; $i++) {
        imageline($image, $incomePoints[$i]['x'], $incomePoints[$i]['y'], 
                 $incomePoints[$i+1]['x'], $incomePoints[$i+1]['y'], $incomeColor);
        imagefilledellipse($image, $incomePoints[$i]['x'], $incomePoints[$i]['y'], 8, 8, $incomeColor);
    }
    if (count($incomePoints) > 0) {
        $last = count($incomePoints) - 1;
        imagefilledellipse($image, $incomePoints[$last]['x'], $incomePoints[$last]['y'], 8, 8, $incomeColor);
    }
    
    // Draw expense line
    for ($i = 0; $i < count($expensePoints) - 1; $i++) {
        imageline($image, $expensePoints[$i]['x'], $expensePoints[$i]['y'], 
                 $expensePoints[$i+1]['x'], $expensePoints[$i+1]['y'], $expenseColor);
        imagefilledellipse($image, $expensePoints[$i]['x'], $expensePoints[$i]['y'], 8, 8, $expenseColor);
    }
    if (count($expensePoints) > 0) {
        $last = count($expensePoints) - 1;
        imagefilledellipse($image, $expensePoints[$last]['x'], $expensePoints[$last]['y'], 8, 8, $expenseColor);
    }
    
    // Legend
    $legendX = 30;
    $legendY = 400;
    imagefilledrectangle($image, $legendX, $legendY, $legendX + 15, $legendY + 10, $incomeColor);
    imagestring($image, 2, $legendX + 20, $legendY, 'Income', $textColor);
    
    $legendX2 = 150;
    imagefilledrectangle($image, $legendX2, $legendY, $legendX2 + 15, $legendY + 10, $expenseColor);
    imagestring($image, 2, $legendX2 + 20, $legendY, 'Expenses', $textColor);
}

header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>