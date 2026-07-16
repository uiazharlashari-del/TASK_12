<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include required files - ORDER MATTERS!
require_once dirname(__DIR__) . '/config/database.php';  // First: Database
require_once dirname(__DIR__) . '/config/session.php';   // Second: Session (contains requireLogin)
require_once dirname(__DIR__) . '/includes/functions.php'; // Third: Helper functions
require_once dirname(__DIR__) . '/includes/messages.php';  // Fourth: Messages

// Check if user is logged in - NOW requireLogin() IS DEFINED
requireLogin();

$pageTitle = 'Dashboard';
include_once dirname(__DIR__) . '/includes/header.php';
include_once dirname(__DIR__) . '/includes/navbar.php';

// Get current user ID
$userId = getCurrentUserId();

// Get dashboard statistics
$currentMonth = date('m');
$currentYear = date('Y');

// Total Income
$stmt = $conn->prepare("
    SELECT SUM(t.amount) as total 
    FROM transactions t 
    JOIN categories c ON t.category_id = c.id 
    WHERE t.user_id = ? AND c.type = 'income' 
    AND MONTH(t.transaction_date) = ? AND YEAR(t.transaction_date) = ?
");
$stmt->bind_param("iii", $userId, $currentMonth, $currentYear);
$stmt->execute();
$incomeResult = $stmt->get_result()->fetch_assoc();
$totalIncome = $incomeResult['total'] ?? 0;

// Total Expense
$stmt = $conn->prepare("
    SELECT SUM(t.amount) as total 
    FROM transactions t 
    JOIN categories c ON t.category_id = c.id 
    WHERE t.user_id = ? AND c.type = 'expense' 
    AND MONTH(t.transaction_date) = ? AND YEAR(t.transaction_date) = ?
");
$stmt->bind_param("iii", $userId, $currentMonth, $currentYear);
$stmt->execute();
$expenseResult = $stmt->get_result()->fetch_assoc();
$totalExpense = $expenseResult['total'] ?? 0;

$balance = $totalIncome - $totalExpense;

// Recent transactions
$stmt = $conn->prepare("
    SELECT t.*, c.name as category_name, c.type as category_type 
    FROM transactions t 
    JOIN categories c ON t.category_id = c.id 
    WHERE t.user_id = ? 
    ORDER BY t.transaction_date DESC, t.created_at DESC 
    LIMIT 5
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentTransactions = $stmt->get_result();
?>

<div class="container">
    <?php 
    // Display welcome message
    echo "<h1>Welcome back, " . htmlspecialchars(getCurrentUserName()) . "!</h1>";
    echo "<p class='subtitle'>Here's your financial summary for " . date('F Y') . "</p>";
    
    // Display messages
    echo displayMessages();
    ?>
    
    <!-- Summary Cards -->
    <div class="dashboard-summary">
        <div class="summary-card">
            <div class="label">Total Income</div>
            <div class="value income"><?php echo formatCurrency($totalIncome); ?></div>
        </div>
        <div class="summary-card">
            <div class="label">Total Expenses</div>
            <div class="value expense"><?php echo formatCurrency($totalExpense); ?></div>
        </div>
        <div class="summary-card">
            <div class="label">Balance</div>
            <div class="value balance"><?php echo formatCurrency($balance); ?></div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="dashboard-actions">
        <a href="../transactions/transactions.php" class="action-card">
            <span class="icon">📊</span>
            <h3>My Data</h3>
            <p>View, add, or manage your transactions</p>
        </a>
        <a href="../dashboard/charts.php" class="action-card">
            <span class="icon">📈</span>
            <h3>My Charts</h3>
            <p>Visualize your income and expenses</p>
        </a>
    </div>
    
    <!-- Recent Transactions -->
    <?php if ($recentTransactions->num_rows > 0): ?>
        <div class="card" style="margin-top: 2rem;">
            <div class="card-title">Recent Transactions</div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($transaction = $recentTransactions->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo formatDate($transaction['transaction_date']); ?></td>
                                <td><?php echo htmlspecialchars($transaction['category_name']); ?></td>
                                <td><?php echo getTypeBadge($transaction['category_type']); ?></td>
                                <td style="font-weight: bold; color: <?php echo $transaction['category_type'] == 'income' ? '#48bb78' : '#fc8181'; ?>">
                                    <?php echo formatCurrency($transaction['amount']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($transaction['description'] ?? '-'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
include_once dirname(__DIR__) . '/includes/footer.php';
?>