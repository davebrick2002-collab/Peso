<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Dashboard2 = &$Page;
?>
<?php
$Page->showMessage();
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
// Set timezone to Manila/Philippines
date_default_timezone_set('Asia/Manila');

// Helper function for time elapsed
function time_elapsed_string($datetime) {
    $now = time();
    $timestamp = strtotime($datetime);
    $diff = $now - $timestamp;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M d, Y h:i A', $timestamp);
    }
}

// Get statistics with error handling
$applicantsCount = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE deleted_at IS NULL") ?: 0;
$applicantsToday = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE deleted_at IS NULL AND DATE(created_at) = CURDATE()") ?: 0;
$activeApplicants = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE is_available = 1 AND deleted_at IS NULL") ?: 0;
$applicantsYesterday = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE deleted_at IS NULL AND DATE(created_at) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)") ?: 0;

$vacanciesCount = ExecuteScalar("SELECT COUNT(*) FROM vacancies WHERE status = 1") ?: 0;
$totalSlots = ExecuteScalar("SELECT COALESCE(SUM(slots), 0) FROM vacancies WHERE status = 1") ?: 0;
$upcomingDeadlines = ExecuteScalar("SELECT COUNT(*) FROM vacancies WHERE status = 1 AND deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)") ?: 0;

$totalApplications = ExecuteScalar("SELECT COUNT(*) FROM applications") ?: 0;
$pendingCount = ExecuteScalar("SELECT COUNT(*) FROM applications WHERE status = 1") ?: 0;
$hiredCount = ExecuteScalar("SELECT COUNT(*) FROM applications WHERE status = 3") ?: 0;
$forScreening = ExecuteScalar("SELECT COUNT(*) FROM applications WHERE status = 2") ?: 0;
$forInterview = ExecuteScalar("SELECT COUNT(*) FROM applications WHERE status = 4") ?: 0;

$employersCount = ExecuteScalar("SELECT COUNT(*) FROM employers WHERE deleted_at IS NULL") ?: 0;
$employersThisMonth = ExecuteScalar("SELECT COUNT(*) FROM employers WHERE deleted_at IS NULL AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())") ?: 0;
$industriesCount = ExecuteScalar("SELECT COUNT(*) FROM industries") ?: 0;

$beneficiaries4ps = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE is_4ps = 1") ?: 0;
$beneficiariesSpes = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE is_spes = 1") ?: 0;
$beneficiariesOverseas = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE is_overseas = 1") ?: 0;
$beneficiariesJobstart = ExecuteScalar("SELECT COUNT(*) FROM applicants WHERE is_jobstart = 1") ?: 0;

$change = $applicantsYesterday > 0 ? (($applicantsToday - $applicantsYesterday) / $applicantsYesterday) * 100 : ($applicantsToday > 0 ? 100 : 0);
$trendClass = $change >= 0 ? 'text-success' : 'text-danger';
$trendIcon = $change >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';

// Get application status distribution
$statusData = ExecuteRows("
    SELECT 
        ast.id,
        ast.name,
        COUNT(app.id) as count
    FROM application_status ast
    LEFT JOIN applications app ON ast.id = app.status
    GROUP BY ast.id, ast.name
    ORDER BY ast.id
") ?: [];

// Get recent activities with proper date and time
$recentActivities = ExecuteRows("
    SELECT 
        al.created_at,
        u.name as user_name,
        'status_update' as action_type,
        CONCAT('Application ', app.application_code, ' status updated to ', ast.name) as description,
        ast.name as status_name,
        ast.id as status_id,
        DATE_FORMAT(al.created_at, '%M %d, %Y %h:%i %p') as formatted_date
    FROM application_logs al
    JOIN applications app ON al.application_id = app.id
    JOIN application_status ast ON al.status_id = ast.id
    LEFT JOIN users u ON al.changed_by = u.id
    ORDER BY al.created_at DESC
    LIMIT 8
") ?: [];

// Calculate rates
$hiringRate = $totalApplications > 0 ? round(($hiredCount / $totalApplications) * 100, 1) : 0;
$completionRate = $totalApplications > 0 ? round((($hiredCount + $forScreening + $forInterview) / $totalApplications) * 100, 1) : 0;
$activeRate = $applicantsCount > 0 ? round(($activeApplicants / $applicantsCount) * 100, 1) : 0;
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    * {
        font-family: 'Inter', sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .dashboard-container {
        background: #f5f7fb;
        min-height: 100vh;
        padding: 24px;
        position: relative;
    }

    /* Header Styles */
    .dashboard-header {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .header-title {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .header-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .date-badge {
        background: #f8fafc;
        padding: 8px 16px;
        border-radius: 40px;
        font-size: 14px;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .btn-outline {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 40px;
        font-size: 14px;
        font-weight: 500;
        color: #475569;
        transition: all 0.2s;
        margin-left: 8px;
    }

    .btn-outline:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    /* Metrics Grid */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .metric-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        transition: all 0.2s;
        animation: slideUp 0.5s ease forwards;
        opacity: 0;
    }

    .metric-card:nth-child(1) { animation-delay: 0.1s; }
    .metric-card:nth-child(2) { animation-delay: 0.15s; }
    .metric-card:nth-child(3) { animation-delay: 0.2s; }
    .metric-card:nth-child(4) { animation-delay: 0.25s; }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .metric-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }

    .metric-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .icon-applicants { background: #eef2ff; color: #4f46e5; }
    .icon-vacancies { background: #f0f9ff; color: #0284c7; }
    .icon-applications { background: #fef3c7; color: #d97706; }
    .icon-employers { background: #dcfce7; color: #059669; }

    .metric-trend {
        font-size: 13px;
        font-weight: 500;
        padding: 4px 8px;
        border-radius: 40px;
        background: #f8fafc;
    }

    .metric-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 4px;
    }

    .metric-value {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.2;
        margin-bottom: 8px;
    }

    .metric-footer {
        display: flex;
        gap: 16px;
        padding-top: 12px;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
        color: #64748b;
    }

    /* Charts Grid */
    .charts-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        animation: slideUp 0.5s ease forwards;
        opacity: 0;
        animation-delay: 0.3s;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
    }

    .chart-container {
        height: 240px;
        position: relative;
    }

    /* Legend Styles */
    .legend-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin-top: 16px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 4px;
    }

    .legend-label {
        font-size: 13px;
        color: #475569;
    }

    .legend-value {
        font-weight: 600;
        color: #1e293b;
        margin-left: 4px;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        animation: slideUp 0.5s ease forwards;
        opacity: 0;
        animation-delay: 0.4s;
    }

    .stat-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .progress-item {
        margin-bottom: 16px;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 6px;
        color: #475569;
    }

    .progress-bar-bg {
        height: 8px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 1s ease;
    }

    .fill-primary { background: #4f46e5; }
    .fill-success { background: #059669; }
    .fill-info { background: #0284c7; }
    .fill-warning { background: #d97706; }

    /* Quick Stats Mini Grid */
    .quick-stats-mini {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 20px;
    }

    .mini-stat {
        background: #f8fafc;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }

    .mini-stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
    }

    .mini-stat-label {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Activities Card */
    .activities-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        animation: slideUp 0.5s ease forwards;
        opacity: 0;
        animation-delay: 0.5s;
        margin-bottom: 24px;
    }

    .activities-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .activities-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
    }

    .activities-table {
        width: 100%;
        border-collapse: collapse;
    }

    .activities-table th {
        text-align: left;
        padding: 12px 8px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }

    .activities-table td {
        padding: 16px 8px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 14px;
    }

    .activities-table tr:last-child td {
        border-bottom: none;
    }

    .activity-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        background: #eef2ff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
        font-size: 14px;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 40px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-pending { background: #fef3c7; color: #d97706; }
    .status-screening { background: #e0f2fe; color: #0284c7; }
    .status-interview { background: #ede9fe; color: #7c3aed; }
    .status-hired { background: #dcfce7; color: #059669; }
    .status-rejected { background: #fee2e2; color: #dc2626; }

    .datetime {
        display: flex;
        flex-direction: column;
    }

    .datetime-date {
        font-weight: 500;
        color: #1e293b;
    }

    .datetime-time {
        font-size: 12px;
        color: #64748b;
    }

    .no-activities {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
    }

    .no-activities i {
        font-size: 40px;
        margin-bottom: 12px;
        opacity: 0.5;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .metrics-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .charts-grid,
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .activities-table {
            display: block;
            overflow-x: auto;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 16px;
        }
        
        .metrics-grid {
            grid-template-columns: 1fr;
        }
        
        .header-title {
            font-size: 24px;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="header-title">
                    <i class="fas fa-chart-pie me-2" style="color: #4f46e5;"></i>
                    Dashboard Overview
                </h1>
                <div class="header-subtitle">
                    <i class="far fa-calendar-alt me-1"></i>
                    <?php echo date('F d, Y - h:i A'); ?>
                </div>
            </div>
            <div class="d-flex">
                <button class="btn-outline" onclick="refreshDashboard()">
                    <i class="fas fa-sync-alt me-2"></i>Refresh
                </button>
                <button class="btn-outline" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="metrics-grid">
        <!-- Total Applicants -->
        <div class="metric-card">
            <div class="metric-header">
                <div class="metric-icon icon-applicants">
                    <i class="fas fa-users"></i>
                </div>
                <span class="metric-trend">
                    <i class="fas <?php echo $trendIcon; ?> me-1"></i>
                    <?php echo abs(round($change, 1)); ?>%
                </span>
            </div>
            <div class="metric-label">Total Applicants</div>
            <div class="metric-value" id="total-applicants"><?php echo number_format($applicantsCount); ?></div>
            <div class="metric-footer">
                <span><i class="fas fa-user-plus me-1 text-success"></i> +<?php echo $applicantsToday; ?> today</span>
                <span><i class="fas fa-user-check me-1 text-primary"></i> <?php echo $activeApplicants; ?> active</span>
            </div>
        </div>

        <!-- Active Vacancies -->
        <div class="metric-card">
            <div class="metric-header">
                <div class="metric-icon icon-vacancies">
                    <i class="fas fa-briefcase"></i>
                </div>
                <span class="metric-trend text-info">
                    <i class="fas fa-users me-1"></i> <?php echo number_format($totalSlots); ?> slots
                </span>
            </div>
            <div class="metric-label">Active Vacancies</div>
            <div class="metric-value" id="active-vacancies"><?php echo number_format($vacanciesCount); ?></div>
            <div class="metric-footer">
                <span><i class="fas fa-hourglass-half me-1 text-warning"></i> <?php echo $upcomingDeadlines; ?> deadlines</span>
                <span><i class="fas fa-file-signature me-1 text-primary"></i> <?php echo number_format($totalApplications); ?> apps</span>
            </div>
        </div>

        <!-- Applications -->
        <div class="metric-card">
            <div class="metric-header">
                <div class="metric-icon icon-applications">
                    <i class="fas fa-file-alt"></i>
                </div>
                <span class="metric-trend text-warning">
                    <i class="fas fa-clock me-1"></i> <?php echo $pendingCount; ?> pending
                </span>
            </div>
            <div class="metric-label">Total Applications</div>
            <div class="metric-value" id="pending-applications"><?php echo number_format($totalApplications); ?></div>
            <div class="metric-footer">
                <span><i class="fas fa-check-circle me-1 text-success"></i> <?php echo $hiredCount; ?> hired</span>
                <span><i class="fas fa-chart-line me-1 text-info"></i> <?php echo $hiringRate; ?>% rate</span>
            </div>
        </div>

        <!-- Employers -->
        <div class="metric-card">
            <div class="metric-header">
                <div class="metric-icon icon-employers">
                    <i class="fas fa-building"></i>
                </div>
                <span class="metric-trend text-primary">
                    <i class="fas fa-calendar-plus me-1"></i> +<?php echo $employersThisMonth; ?>
                </span>
            </div>
            <div class="metric-label">Total Employers</div>
            <div class="metric-value" id="total-employers"><?php echo number_format($employersCount); ?></div>
            <div class="metric-footer">
                <span><i class="fas fa-tag me-1 text-info"></i> <?php echo $industriesCount; ?> industries</span>
                <span><i class="fas fa-star me-1 text-warning"></i> Active partners</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="charts-grid">
        <!-- Application Status Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h5 class="chart-title">
                    <i class="fas fa-chart-pie me-2" style="color: #4f46e5;"></i>
                    Application Status
                </h5>
            </div>
            <div class="chart-container">
                <canvas id="applicationsPieChart"></canvas>
            </div>
            <div id="pieChartLegend" class="legend-grid"></div>
        </div>

        <!-- Demographics Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h5 class="chart-title">
                    <i class="fas fa-venus-mars me-2" style="color: #4f46e5;"></i>
                    Gender Demographics
                </h5>
                <select class="form-select form-select-sm" style="width: auto;" onchange="updateDemographicsChart(this.value)">
                    <option value="gender">By Gender</option>
                    <option value="status">By Status</option>
                </select>
            </div>
            <div class="chart-container">
                <canvas id="demographicsBarChart"></canvas>
            </div>
            <div class="row mt-3 text-center" id="genderStats">
                <?php
                $genderStats = ExecuteRows("SELECT sex, COUNT(*) as count FROM applicants WHERE deleted_at IS NULL AND sex IS NOT NULL AND sex != '' GROUP BY sex") ?: [];
                foreach ($genderStats as $stat):
                ?>
                <div class="col-4">
                    <div class="fw-bold" style="color: #475569;"><?php echo $stat['sex'] ?: 'N/A'; ?></div>
                    <div class="h5 mb-0" style="color: #4f46e5;"><?php echo $stat['count']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <!-- Performance Metrics -->
        <div class="stat-card">
            <h5 class="stat-title">
                <i class="fas fa-chart-line me-2" style="color: #4f46e5;"></i>
                Performance Metrics
            </h5>
            
            <div class="progress-item">
                <div class="progress-header">
                    <span>Hiring Rate</span>
                    <span class="fw-bold" style="color: #059669;"><?php echo $hiringRate; ?>%</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-fill fill-success" style="width: <?php echo $hiringRate; ?>%"></div>
                </div>
            </div>

            <div class="progress-item">
                <div class="progress-header">
                    <span>Completion Rate</span>
                    <span class="fw-bold" style="color: #0284c7;"><?php echo $completionRate; ?>%</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-fill fill-info" style="width: <?php echo $completionRate; ?>%"></div>
                </div>
            </div>

            <div class="progress-item">
                <div class="progress-header">
                    <span>Active Applicants</span>
                    <span class="fw-bold" style="color: #4f46e5;"><?php echo $activeRate; ?>%</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-fill fill-primary" style="width: <?php echo $activeRate; ?>%"></div>
                </div>
            </div>

            <div class="quick-stats-mini">
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $pendingCount; ?></div>
                    <div class="mini-stat-label">Pending</div>
                </div>
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $forScreening; ?></div>
                    <div class="mini-stat-label">Screening</div>
                </div>
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $forInterview; ?></div>
                    <div class="mini-stat-label">Interview</div>
                </div>
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $hiredCount; ?></div>
                    <div class="mini-stat-label">Hired</div>
                </div>
            </div>
        </div>

        <!-- Special Programs -->
        <div class="stat-card">
            <h5 class="stat-title">
                <i class="fas fa-star me-2" style="color: #4f46e5;"></i>
                Special Programs
            </h5>

            <div class="quick-stats-mini">
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $beneficiaries4ps; ?></div>
                    <div class="mini-stat-label">4Ps</div>
                </div>
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $beneficiariesSpes; ?></div>
                    <div class="mini-stat-label">SPES</div>
                </div>
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $beneficiariesOverseas; ?></div>
                    <div class="mini-stat-label">Overseas</div>
                </div>
                <div class="mini-stat">
                    <div class="mini-stat-value"><?php echo $beneficiariesJobstart; ?></div>
                    <div class="mini-stat-label">JobStart</div>
                </div>
            </div>

            <div class="mt-3">
                <div class="progress-item">
                    <div class="progress-header">
                        <span>4Ps Coverage</span>
                        <span><?php echo $applicantsCount > 0 ? round(($beneficiaries4ps / $applicantsCount) * 100, 1) : 0; ?>%</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-fill fill-primary" style="width: <?php echo $applicantsCount > 0 ? ($beneficiaries4ps / $applicantsCount) * 100 : 0; ?>%"></div>
                    </div>
                </div>
                <div class="progress-item">
                    <div class="progress-header">
                        <span>SPES Coverage</span>
                        <span><?php echo $applicantsCount > 0 ? round(($beneficiariesSpes / $applicantsCount) * 100, 1) : 0; ?>%</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-fill fill-success" style="width: <?php echo $applicantsCount > 0 ? ($beneficiariesSpes / $applicantsCount) * 100 : 0; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent System Activities -->
    <div class="activities-card">
        <div class="activities-header">
            <h5 class="activities-title">
                <i class="fas fa-history me-2" style="color: #4f46e5;"></i>
                Recent System Activities
            </h5>
        </div>
        
        <?php if (!empty($recentActivities)): ?>
        <table class="activities-table">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentActivities as $activity): 
                    $statusClass = '';
                    switch(strtolower($activity['status_name'])) {
                        case 'pending': $statusClass = 'status-pending'; break;
                        case 'for screening': $statusClass = 'status-screening'; break;
                        case 'for interview': $statusClass = 'status-interview'; break;
                        case 'hired': $statusClass = 'status-hired'; break;
                        case 'rejected': $statusClass = 'status-rejected'; break;
                        default: $statusClass = 'status-pending';
                    }
                    
                    // Fix: Use global DateTime class with backslash
                    $datetime = new \DateTime($activity['created_at']);
                    $date = $datetime->format('M d, Y');
                    $time = $datetime->format('h:i A');
                ?>
                <tr>
                    <td>
                        <div class="datetime">
                            <span class="datetime-date"><?php echo $date; ?></span>
                            <span class="datetime-time"><?php echo $time; ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="activity-user">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <?php echo htmlspecialchars($activity['user_name'] ?? 'System'); ?>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($activity['description']); ?></td>
                    <td>
                        <span class="status-badge <?php echo $statusClass; ?>">
                            <?php echo $activity['status_name']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-activities">
            <i class="fas fa-inbox"></i>
            <p>No recent activities found</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header border-0">
                <h5 class="modal-title"><i class="fas fa-filter me-2" style="color: #4f46e5;"></i>Filter Dashboard</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color: #475569;">Date Range</label>
                    <select class="form-select" id="dateRange">
                        <option value="today">Today</option>
                        <option value="week" selected>This Week</option>
                        <option value="month">This Month</option>
                        <option value="quarter">This Quarter</option>
                        <option value="year">This Year</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="color: #475569;">Data Type</label>
                    <select class="form-select" id="dataType">
                        <option value="all">All Data</option>
                        <option value="applicants">Applicants Only</option>
                        <option value="vacancies">Vacancies Only</option>
                        <option value="employers">Employers Only</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn" onclick="applyFilters()" style="background: #4f46e5; color: white;">Apply Filters</button>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize charts
document.addEventListener('DOMContentLoaded', function() {
    initApplicationsPieChart();
    initDemographicsChart('gender');
    startCountAnimations();
});

// Applications Pie Chart
function initApplicationsPieChart() {
    const ctx = document.getElementById('applicationsPieChart').getContext('2d');
    
    <?php
    $labels = [];
    $data = [];
    $colors = ['#4f46e5', '#d97706', '#0284c7', '#059669', '#dc2626'];
    
    foreach ($statusData as $index => $status) {
        $labels[] = $status['name'];
        $data[] = $status['count'];
    }
    ?>
    
    if (window.pieChart) {
        window.pieChart.destroy();
    }
    
    window.pieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($labels ?: []); ?>,
            datasets: [{
                data: <?php echo json_encode($data ?: []); ?>,
                backgroundColor: <?php echo json_encode(array_slice($colors, 0, count($labels))); ?>,
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { size: 12 },
                    bodyFont: { size: 12 },
                    padding: 10,
                    cornerRadius: 8
                }
            }
        }
    });
    
    updatePieChartLegend();
}

function updatePieChartLegend() {
    const legendContainer = document.getElementById('pieChartLegend');
    if (!legendContainer) return;
    
    const statuses = <?php echo json_encode($statusData ?: []); ?>;
    const colors = ['#4f46e5', '#d97706', '#0284c7', '#059669', '#dc2626'];
    
    if (statuses.length === 0) {
        legendContainer.innerHTML = '<div class="text-muted">No data available</div>';
        return;
    }
    
    const total = statuses.reduce((sum, s) => sum + parseInt(s.count), 0);
    
    let legendHtml = '';
    statuses.forEach((status, index) => {
        const percentage = total > 0 ? Math.round((status.count / total) * 100) : 0;
        legendHtml += `
            <div class="legend-item">
                <span class="legend-color" style="background: ${colors[index]};"></span>
                <span class="legend-label">${status.name}:</span>
                <span class="legend-value">${status.count} (${percentage}%)</span>
            </div>
        `;
    });
    
    legendContainer.innerHTML = legendHtml;
}

// Demographics Chart
function initDemographicsChart(type) {
    const ctx = document.getElementById('demographicsBarChart').getContext('2d');
    
    <?php
    $genderLabels = [];
    $genderCounts = [];
    $genderData = ExecuteRows("SELECT sex, COUNT(*) as count FROM applicants WHERE deleted_at IS NULL AND sex IS NOT NULL AND sex != '' GROUP BY sex") ?: [];
    
    foreach ($genderData as $row) {
        $genderLabels[] = $row['sex'];
        $genderCounts[] = $row['count'];
    }
    
    $statusLabels = ['Pending', 'Screening', 'Interview', 'Hired'];
    $statusCounts = [$pendingCount, $forScreening, $forInterview, $hiredCount];
    ?>
    
    const dataByType = {
        gender: {
            labels: <?php echo json_encode($genderLabels ?: []); ?>,
            data: <?php echo json_encode($genderCounts ?: []); ?>,
            colors: ['#4f46e5', '#d97706', '#94a3b8']
        },
        status: {
            labels: <?php echo json_encode($statusLabels); ?>,
            data: <?php echo json_encode($statusCounts); ?>,
            colors: ['#d97706', '#0284c7', '#7c3aed', '#059669']
        }
    };
    
    const currentData = dataByType[type] || dataByType.gender;
    
    if (window.barChart) {
        window.barChart.destroy();
    }
    
    if (currentData.labels.length === 0) {
        ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
        ctx.font = '14px Inter';
        ctx.fillStyle = '#94a3b8';
        ctx.textAlign = 'center';
        ctx.fillText('No data available', ctx.canvas.width / 2, ctx.canvas.height / 2);
        return;
    }
    
    window.barChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: currentData.labels,
            datasets: [{
                data: currentData.data,
                backgroundColor: currentData.colors,
                borderRadius: 6,
                barPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { size: 12 },
                    bodyFont: { size: 12 },
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { display: false },
                    ticks: { stepSize: 1, color: '#64748b' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#475569' }
                }
            }
        }
    });
}

function updateDemographicsChart(type) {
    initDemographicsChart(type);
}

// Number animations
function startCountAnimations() {
    const elements = [
        { id: 'total-applicants', duration: 1500 },
        { id: 'active-vacancies', duration: 1800 },
        { id: 'pending-applications', duration: 2000 },
        { id: 'total-employers', duration: 1700 }
    ];
    
    elements.forEach(item => {
        const element = document.getElementById(item.id);
        if (!element) return;
        
        const finalValue = parseInt(element.textContent.replace(/,/g, '')) || 0;
        animateValue(element, 0, finalValue, item.duration);
    });
}

function animateValue(element, start, end, duration) {
    if (end === 0) {
        element.textContent = '0';
        return;
    }
    
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        element.textContent = value.toLocaleString();
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

// Dashboard functions
function refreshDashboard() {
    const btn = event.currentTarget;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Refreshing...';
    btn.disabled = true;
    
    setTimeout(() => {
        location.reload();
    }, 1000);
}

function applyFilters() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('filterModal'));
    modal.hide();
    
    showNotification('Filters applied successfully', 'success');
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
        ${message}
    `;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        padding: 12px 20px;
        border-radius: 8px;
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-left: 4px solid ${type === 'success' ? '#059669' : '#0284c7'};
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
<?= GetDebugMessage() ?>
