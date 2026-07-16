<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit();
}

$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = max(1, min(12, $month));
$year = max(2000, min(2100, $year));

$pageTitle = 'My Charts - Finance Tracker';
$showNavbar = true;

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container" style="padding-top: 2rem; padding-bottom: 2rem;">
    <div class="page-header">
        <h1><i class="fas fa-chart-pie"></i> Financial Charts</h1>
        <p class="text-muted">Visualize your income and expense patterns</p>
    </div>

    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-body">
            <form method="GET" action="" class="form-row">
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Month</label>
                    <select name="month" class="form-control">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo $m; ?>" <?php echo $month == $m ? 'selected' : ''; ?>>
                                <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-calendar"></i> Year</label>
                    <select name="year" class="form-control">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?php echo $y; ?>" <?php echo $year == $y ? 'selected' : ''; ?>>
                                <?php echo $y; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-sync-alt"></i> Update Charts</button>
                </div>
            </form>
        </div>
    </div>

    <div class="charts-container">
        <div class="chart-wrapper">
            <h3><i class="fas fa-chart-pie" style="color: var(--accent-primary);"></i> Expense Breakdown - <?php echo date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?></h3>
            <div class="chart-image-wrapper">
                <img src="<?php echo BASE_URL; ?>/charts/chart_pie.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>&t=<?php echo time(); ?>" 
                     alt="Pie Chart - Expense Breakdown"
                     style="width:100%; max-width:600px; height:auto;"
                     onerror="this.alt='Chart failed to load'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'padding:2rem;color:var(--text-muted);\'><i class=\'fas fa-exclamation-triangle\' style=\'font-size:2rem;display:block;margin-bottom:1rem;\'></i>Chart could not be generated</div>'">
            </div>
        </div>

        <div class="chart-wrapper">
            <h3><i class="fas fa-chart-line" style="color: var(--accent-success);"></i> Monthly Income vs Expense - <?php echo $year; ?></h3>
            <div class="chart-image-wrapper">
                <img src="<?php echo BASE_URL; ?>/charts/chart_line.php?year=<?php echo $year; ?>&t=<?php echo time(); ?>" 
                     alt="Line Chart - Income vs Expense"
                     style="width:100%; max-width:800px; height:auto;"
                     onerror="this.alt='Chart failed to load'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'padding:2rem;color:var(--text-muted);\'><i class=\'fas fa-exclamation-triangle\' style=\'font-size:2rem;display:block;margin-bottom:1rem;\'></i>Chart could not be generated</div>'">
            </div>
        </div>
    </div>
</div>

<style>
.charts-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.chart-wrapper {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    text-align: center;
}

.chart-wrapper h3 {
    color: #2d3748;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.chart-image-wrapper {
    background: #f7fafc;
    border-radius: 8px;
    padding: 1rem;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chart-image-wrapper img {
    border-radius: 4px;
}

.page-header {
    margin-bottom: 2rem;
}

.page-header h1 {
    color: #2d3748;
    font-size: 2rem;
}

.page-header .text-muted {
    color: #718096;
}

.form-row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    align-items: flex-end;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.3rem;
    font-weight: 500;
    color: #2d3748;
}

.form-control {
    padding: 0.5rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 6px;
    font-size: 1rem;
    min-width: 150px;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.card-body {
    padding: 1.5rem;
}

@media (max-width: 768px) {
    .charts-container {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        flex-direction: column;
    }
    
    .form-control {
        width: 100%;
    }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>