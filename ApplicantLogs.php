<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$ApplicantLogs = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Custom Template para sa Application Logs Page
// Ilagay ito sa Table-Specific > Custom Template > List Page > Content

// Get current user info and permissions
global $CurrentUser, $Security, $Language;

// Get current user level
$currentUserLevelID = $Security->CurrentUserLevelID();
$currentUserID = $CurrentUser ? $CurrentUser->get('id') : 0;

// Define user levels
define('USER_LEVEL_ADMIN', -1);
define('USER_LEVEL_STAFF', 1);

// Check user permissions - Staff and Admin only
$hasAccess = ($currentUserLevelID == USER_LEVEL_ADMIN || $currentUserLevelID == USER_LEVEL_STAFF);
$isAdmin = ($currentUserLevelID == USER_LEVEL_ADMIN);
$isStaff = ($currentUserLevelID == USER_LEVEL_STAFF);

// Redirect if no access
if (!$hasAccess) {
    echo '<div style="text-align: center; padding: 4rem 2rem; background: white; border: 1px solid #e0e0e0; margin: 2rem; border-radius: 8px;">';
    echo '<i class="fas fa-lock" style="font-size: 3rem; color: #333; margin-bottom: 1rem;"></i>';
    echo '<h2 style="color: #333; margin-bottom: 0.5rem; font-weight: 500;">Access Denied</h2>';
    echo '<p style="color: #666; margin-bottom: 1.5rem;">This area is restricted to staff and administrators only.</p>';
    echo '<a href="index.php" style="display: inline-block; padding: 0.75rem 1.5rem; background: #333; color: white; text-decoration: none; border-radius: 6px; font-weight: 500;">Return to Dashboard</a>';
    echo '</div>';
    return;
}

// Function to get application logs data
if (!function_exists('GetApplicationLogsData')) {
    function GetApplicationLogsData() {
        $sql = "SELECT 
                    al.*,
                    al.id as log_id,
                    al.application_id,
                    al.status_id,
                    al.remarks,
                    al.changed_by,
                    al.created_at,
                    
                    -- Application Information
                    a.id as app_id,
                    a.application_code,
                    a.vacancy_id,
                    a.applicant_id,
                    
                    -- Vacancy Information
                    v.job_title as vacancy_title,
                    v.job_type,
                    v.employer_id,
                    
                    -- Employer Information
                    e.business as employer_name,
                    
                    -- Applicant Information
                    CONCAT(
                        TRIM(app.fname), ' ', 
                        IF(app.mname != '' AND app.mname IS NOT NULL, CONCAT(LEFT(app.mname, 1), '. '), ''),
                        TRIM(app.lname), 
                        IF(app.suffix != '' AND app.suffix IS NOT NULL, CONCAT(' ', app.suffix), '')
                    ) as applicant_name,
                    app.email as applicant_email,
                    app.phone as applicant_phone,
                    
                    -- Status Information
                    s.name as status_name,
                    
                    -- User Information (who changed)
                    u.name as changed_by_name,
                    u.username as changed_by_username,
                    u.email as changed_by_email
                    
                FROM application_logs al
                LEFT JOIN applications a ON al.application_id = a.id
                LEFT JOIN vacancies v ON a.vacancy_id = v.id
                LEFT JOIN employers e ON v.employer_id = e.id
                LEFT JOIN applicants app ON a.applicant_id = app.id
                LEFT JOIN application_status s ON al.status_id = s.id
                LEFT JOIN users u ON al.changed_by = u.id
                ORDER BY al.created_at DESC, al.id DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to get all applications for dropdown
if (!function_exists('GetAllApplications')) {
    function GetAllApplications() {
        $sql = "SELECT 
                    a.id,
                    a.application_code,
                    CONCAT(
                        TRIM(app.fname), ' ', 
                        TRIM(app.lname)
                    ) as applicant_name,
                    v.job_title
                FROM applications a
                LEFT JOIN applicants app ON a.applicant_id = app.id
                LEFT JOIN vacancies v ON a.vacancy_id = v.id
                ORDER BY a.created_at DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to get all statuses
if (!function_exists('GetAllStatuses')) {
    function GetAllStatuses() {
        $sql = "SELECT id, name FROM application_status ORDER BY id ASC";
        return ExecuteRows($sql) ?: [];
    }
}

// Function to get all users
if (!function_exists('GetAllUsers')) {
    function GetAllUsers() {
        $sql = "SELECT id, name, username FROM users WHERE active = 1 ORDER BY name ASC";
        return ExecuteRows($sql) ?: [];
    }
}

// Function to get status badge
if (!function_exists('GetStatusBadge')) {
    function GetStatusBadge($statusName) {
        if (empty($statusName)) return '<span class="status-badge">—</span>';
        
        $colors = [
            'pending' => '#f0f0f0',
            'screening' => '#e0e0e0',
            'shortlist' => '#d0d0d0',
            'interview' => '#c0c0c0',
            'hired' => '#b0b0b0',
            'rejected' => '#a0a0a0',
            'withdrawn' => '#909090',
            'hold' => '#808080'
        ];
        
        $statusLower = strtolower($statusName);
        $bgColor = '#f0f0f0';
        
        foreach ($colors as $key => $color) {
            if (strpos($statusLower, $key) !== false) {
                $bgColor = $color;
                break;
            }
        }
        
        return '<span class="status-badge" style="background: ' . $bgColor . ';">' . htmlspecialchars($statusName) . '</span>';
    }
}

// Function to get base URL
if (!function_exists('GetBaseUrl')) {
    function GetBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'];
        $path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
        return $protocol . $host . $path;
    }
}

// RENAMED: Custom format date time function (was FormatDateTime)
if (!function_exists('FormatLogDateTime')) {
    function FormatLogDateTime($dateString) {
        if (empty($dateString)) return '—';
        return date('M d, Y h:i A', strtotime($dateString));
    }
}

// RENAMED: Custom format date only function (was FormatDateOnly)
if (!function_exists('FormatLogDate')) {
    function FormatLogDate($dateString) {
        if (empty($dateString)) return '—';
        return date('M d, Y', strtotime($dateString));
    }
}

// Function to get time ago
if (!function_exists('TimeAgo')) {
    function TimeAgo($timestamp) {
        if (empty($timestamp)) return '—';
        
        $time_ago = strtotime($timestamp);
        $current_time = time();
        $time_difference = $current_time - $time_ago;
        $seconds = $time_difference;
        
        $minutes = round($seconds / 60);
        $hours = round($seconds / 3600);
        $days = round($seconds / 86400);
        $weeks = round($seconds / 604800);
        $months = round($seconds / 2629440);
        $years = round($seconds / 31553280);
        
        if ($seconds <= 60) {
            return "Just now";
        } else if ($minutes <= 60) {
            return ($minutes == 1) ? "1 minute ago" : "$minutes minutes ago";
        } else if ($hours <= 24) {
            return ($hours == 1) ? "1 hour ago" : "$hours hours ago";
        } else if ($days <= 7) {
            return ($days == 1) ? "yesterday" : "$days days ago";
        } else if ($weeks <= 4.3) {
            return ($weeks == 1) ? "1 week ago" : "$weeks weeks ago";
        } else if ($months <= 12) {
            return ($months == 1) ? "1 month ago" : "$months months ago";
        } else {
            return ($years == 1) ? "1 year ago" : "$years years ago";
        }
    }
}

// Get data
$logsData = GetApplicationLogsData();
$totalLogs = count($logsData);
$applications = GetAllApplications();
$statuses = GetAllStatuses();
$users = GetAllUsers();
$baseUrl = GetBaseUrl();

// Get unique dates for filtering
$uniqueDates = [];
foreach ($logsData as $log) {
    $date = date('Y-m-d', strtotime($log['created_at'] ?? ''));
    if ($date) $uniqueDates[$date] = FormatLogDate($log['created_at']);
}
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* ===== SAME THEME AS APPLICANT DOCUMENTS ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
    background: #f8f8f8;
    color: #333;
    line-height: 1.6;
}

.container {
    max-width: 1400px;
    margin: 2rem auto;
    padding: 0 2rem;
}

/* Header */
.header {
    background: white;
    padding: 1.5rem 2rem;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.header h1 {
    margin: 0;
    font-size: 1.75rem;
    font-weight: 500;
    color: #1a1a1a;
    letter-spacing: -0.01em;
}

.header h1 i {
    margin-right: 0.75rem;
    color: #666;
}

.user-badge {
    padding: 0.5rem 1.25rem;
    background: #1a1a1a;
    color: white;
    border-radius: 30px;
    font-size: 0.875rem;
    font-weight: 500;
    letter-spacing: 0.02em;
}

.user-badge i {
    margin-right: 0.5rem;
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: white;
    padding: 1.25rem;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    transition: all 0.2s;
}

.stat-card:hover {
    border-color: #999;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.75rem;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.stat-desc {
    font-size: 0.8125rem;
    color: #999;
    margin-top: 0.5rem;
}

/* Filters */
.filters {
    background: white;
    padding: 1.5rem 2rem;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.search-wrapper {
    flex: 2;
    min-width: 300px;
    position: relative;
}

.search-wrapper i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}

.search-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.75rem;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 0.9375rem;
    transition: all 0.2s;
}

.search-input:focus {
    outline: none;
    border-color: #666;
    box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
}

.filter-select {
    flex: 1;
    min-width: 160px;
    padding: 0.75rem 2rem 0.75rem 1rem;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background: white;
    font-size: 0.9375rem;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
}

.filter-select:focus {
    outline: none;
    border-color: #666;
}

/* Buttons */
.btn {
    padding: 0.75rem 1.5rem;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background: white;
    color: #333;
    font-size: 0.9375rem;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    transition: all 0.2s;
}

.btn i {
    font-size: 1rem;
}

.btn:hover {
    background: #f8f8f8;
    border-color: #999;
}

.btn-primary {
    background: #1a1a1a;
    color: white;
    border-color: #1a1a1a;
}

.btn-primary:hover {
    background: #333;
    border-color: #333;
}

.btn-secondary {
    background: white;
    color: #333;
}

.btn-secondary:hover {
    background: #f0f0f0;
}

.btn-success {
    background: #1a1a1a;
    color: white;
    border-color: #1a1a1a;
}

.btn-success:hover {
    background: #333;
}

/* Table Container */
.table-container {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9375rem;
}

/* Table Header */
th {
    background: #fafafa;
    padding: 1.25rem 1.5rem;
    text-align: left;
    font-weight: 600;
    color: #1a1a1a;
    border-bottom: 2px solid #e0e0e0;
    white-space: nowrap;
}

th i {
    margin-right: 0.5rem;
    color: #666;
    font-size: 0.875rem;
}

/* Table Cells */
td {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #f0f0f0;
    color: #555;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td {
    background: #fcfcfc;
}

/* Application Info */
.application-info {
    display: flex;
    flex-direction: column;
}

.app-code {
    font-weight: 600;
    color: #1a1a1a;
    font-family: monospace;
    font-size: 0.875rem;
}

.app-job {
    font-size: 0.75rem;
    color: #666;
    margin-top: 0.25rem;
}

.app-employer {
    font-size: 0.75rem;
    color: #999;
    margin-top: 0.125rem;
}

/* Applicant Info */
.applicant-info {
    display: flex;
    flex-direction: column;
}

.applicant-name {
    font-weight: 500;
    color: #333;
}

.applicant-email {
    font-size: 0.75rem;
    color: #999;
    margin-top: 0.25rem;
}

/* Status Badge */
.status-badge {
    display: inline-block;
    padding: 0.375rem 0.875rem;
    background: #f0f0f0;
    color: #333;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 500;
    border: 1px solid #e0e0e0;
}

/* Remarks */
.remarks-cell {
    max-width: 250px;
}

.remarks-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #555;
}

.remarks-text i {
    margin-right: 0.5rem;
    color: #999;
}

/* User Info */
.user-info {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 500;
    color: #333;
}

.user-username {
    font-size: 0.75rem;
    color: #999;
    margin-top: 0.25rem;
}

/* Date Info */
.date-info {
    display: flex;
    flex-direction: column;
}

.date-full {
    font-weight: 500;
    color: #333;
    font-size: 0.875rem;
}

.date-ago {
    font-size: 0.75rem;
    color: #999;
    margin-top: 0.25rem;
}

/* Action Buttons */
.action-cell {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 2.5rem;
    height: 2.5rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background: white;
    color: #555;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    font-size: 1rem;
}

.action-btn:hover {
    background: #1a1a1a;
    color: white;
    border-color: #1a1a1a;
}

.action-btn.view:hover { background: #1a1a1a; }
.action-btn.edit:hover { background: #1a1a1a; }
.action-btn.delete:hover { background: #dc2626; border-color: #dc2626; }

/* Active Filters */
.active-filters {
    background: white;
    padding: 1rem 2rem;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    margin-bottom: 1.5rem;
}

.filter-tags {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.filter-tag {
    background: #f0f0f0;
    padding: 0.375rem 1rem;
    border-radius: 30px;
    font-size: 0.8125rem;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    border: 1px solid #e0e0e0;
}

.filter-tag i {
    color: #666;
}

.filter-tag-remove {
    cursor: pointer;
    color: #999;
    font-weight: bold;
}

.filter-tag-remove:hover {
    color: #333;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
}

.empty-state i {
    font-size: 3rem;
    color: #ccc;
    margin-bottom: 1rem;
}

.empty-state h3 {
    color: #333;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #999;
    margin-bottom: 1.5rem;
}

/* No Results */
.no-results {
    padding: 3rem;
    text-align: center;
    color: #999;
}

.no-results i {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #ccc;
}

/* Modal */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}

.modal {
    background: white;
    border-radius: 12px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    border: 1px solid #e0e0e0;
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    font-weight: 500;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #999;
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    padding: 1.5rem;
    border-top: 1px solid #e0e0e0;
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

.detail-row {
    display: flex;
    margin-bottom: 1rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.detail-label {
    width: 120px;
    font-weight: 500;
    color: #666;
}

.detail-value {
    flex: 1;
    color: #333;
}

/* Responsive */
@media (max-width: 768px) {
    .container { padding: 0 1rem; }
    .header { flex-direction: column; gap: 1rem; text-align: center; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .filters { flex-direction: column; }
    .search-wrapper { width: 100%; }
    .filter-select { width: 100%; }
    .btn { width: 100%; justify-content: center; }
    .action-cell { flex-wrap: wrap; }
}
</style>

<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>
            <i class="fas fa-history"></i>
            Application Logs
        </h1>
        <span class="user-badge">
            <i class="fas <?php echo $isAdmin ? 'fa-crown' : 'fa-user-tie'; ?>"></i>
            <?php echo $isAdmin ? 'ADMINISTRATOR' : 'STAFF'; ?>
        </span>
    </div>
    
    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $totalLogs; ?></div>
            <div class="stat-label">Total Logs</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo count(array_unique(array_column($logsData, 'application_id'))); ?></div>
            <div class="stat-label">Applications</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo count(array_unique(array_column($logsData, 'changed_by'))); ?></div>
            <div class="stat-label">Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo count($statuses); ?></div>
            <div class="stat-label">Status Types</div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="filters">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" 
                   id="searchInput" 
                   class="search-input" 
                   placeholder="Search by application code, applicant, remarks...">
        </div>
        
        <select id="dateFilter" class="filter-select">
            <option value="">All Dates</option>
            <?php foreach ($uniqueDates as $dateValue => $dateLabel): ?>
            <option value="<?php echo $dateValue; ?>"><?php echo $dateLabel; ?></option>
            <?php endforeach; ?>
        </select>
        
        <select id="statusFilter" class="filter-select">
            <option value="">All Status</option>
            <?php foreach ($statuses as $status): ?>
            <option value="<?php echo $status['id']; ?>"><?php echo htmlspecialchars($status['name']); ?></option>
            <?php endforeach; ?>
        </select>
        
        <button onclick="performSearch()" class="btn btn-primary">
            <i class="fas fa-search"></i> Search
        </button>
        
        <button onclick="resetFilters()" class="btn btn-secondary">
            <i class="fas fa-times"></i> Clear
        </button>
        
        <a href="<?php echo $baseUrl; ?>ApplicationLogsAdd" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Log
        </a>
    </div>
    
    <!-- Active Filters -->
    <div id="activeFilters" class="active-filters" style="display: none;">
        <div class="filter-tags"></div>
    </div>
    
    <?php if (!empty($logsData)): ?>
    
    <!-- Logs Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th><i class="fas fa-code"></i> Application</th>
                    <th><i class="fas fa-user"></i> Applicant</th>
                    <th><i class="fas fa-tag"></i> Status</th>
                    <th><i class="fas fa-comment"></i> Remarks</th>
                    <th><i class="fas fa-user-cog"></i> Changed By</th>
                    <th><i class="fas fa-clock"></i> Date & Time</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logsData as $log): 
                    $logId = $log['log_id'] ?? $log['id'];
                    $appCode = htmlspecialchars($log['application_code'] ?? 'N/A');
                    $jobTitle = htmlspecialchars($log['vacancy_title'] ?? '—');
                    $employerName = htmlspecialchars($log['employer_name'] ?? '—');
                    $applicantName = htmlspecialchars($log['applicant_name'] ?? '—');
                    $applicantEmail = htmlspecialchars($log['applicant_email'] ?? '');
                    $statusName = htmlspecialchars($log['status_name'] ?? '—');
                    $remarks = htmlspecialchars($log['remarks'] ?? '—');
                    $changedByName = htmlspecialchars($log['changed_by_name'] ?? 'System');
                    $changedByUsername = htmlspecialchars($log['changed_by_username'] ?? '');
                    $createdAt = $log['created_at'] ?? '';
                    $dateTime = FormatLogDateTime($createdAt);
                    $timeAgo = TimeAgo($createdAt);
                    
                    $searchData = strtolower($appCode . ' ' . $applicantName . ' ' . $remarks . ' ' . $statusName);
                ?>
                <tr data-id="<?php echo $logId; ?>"
                    data-search="<?php echo htmlspecialchars($searchData); ?>"
                    data-date="<?php echo date('Y-m-d', strtotime($createdAt)); ?>"
                    data-status="<?php echo $log['status_id'] ?? ''; ?>">
                    
                    <td>
                        <div class="application-info">
                            <span class="app-code"><?php echo $appCode; ?></span>
                            <span class="app-job"><?php echo $jobTitle; ?></span>
                            <span class="app-employer"><?php echo $employerName; ?></span>
                        </div>
                    </td>
                    
                    <td>
                        <div class="applicant-info">
                            <span class="applicant-name"><?php echo $applicantName; ?></span>
                            <?php if ($applicantEmail): ?>
                            <span class="applicant-email"><?php echo $applicantEmail; ?></span>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <?php echo GetStatusBadge($statusName); ?>
                    </td>
                    
                    <td class="remarks-cell">
                        <div class="remarks-text" title="<?php echo $remarks; ?>">
                            <i class="fas fa-quote-right"></i>
                            <?php echo $remarks; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div class="user-info">
                            <span class="user-name"><?php echo $changedByName; ?></span>
                            <?php if ($changedByUsername): ?>
                            <span class="user-username">@<?php echo $changedByUsername; ?></span>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div class="date-info">
                            <span class="date-full"><?php echo $dateTime; ?></span>
                            <span class="date-ago"><?php echo $timeAgo; ?></span>
                        </div>
                    </td>
                    
                    <td>
                        <div class="action-cell">
                            <a href="javascript:void(0);" onclick="viewLog(<?php echo $logId; ?>)" class="action-btn view" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo $baseUrl; ?>ApplicationLogsEdit/<?php echo $logId; ?>" class="action-btn edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="javascript:void(0);" class="action-btn delete" title="Delete" onclick="confirmDelete(<?php echo $logId; ?>)">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php else: ?>
    <!-- Empty State -->
    <div class="empty-state">
        <i class="fas fa-history"></i>
        <h3>No logs found</h3>
        <p>Application logs will appear here when applications are processed.</p>
        <a href="<?php echo $baseUrl; ?>ApplicationLogsAdd" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Log
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- View Modal -->
<div id="viewModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-history"></i> Log Details</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Dynamic content will be loaded here -->
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal()">Close</button>
            <a href="#" id="modalEditBtn" class="btn btn-primary">Edit</a>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Log data for modal
const logsData = <?php echo json_encode($logsData); ?>;

// Search functionality
let searchTimeout;

function performSearch() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
    const dateFilter = document.getElementById('dateFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('tbody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const matchesSearch = searchTerm === '' || row.dataset.search.includes(searchTerm);
        const matchesDate = !dateFilter || row.dataset.date === dateFilter;
        const matchesStatus = !statusFilter || row.dataset.status === statusFilter;
        
        if (matchesSearch && matchesDate && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    updateActiveFilters(searchTerm, dateFilter, statusFilter);
    
    // Show no results message
    const container = document.querySelector('.table-container');
    let noResults = container.querySelector('.no-results');
    
    if (visibleCount === 0 && rows.length > 0) {
        if (!noResults) {
            noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.innerHTML = '<i class="fas fa-search"></i><p>No matching logs found</p>';
            container.appendChild(noResults);
        }
    } else if (noResults) {
        noResults.remove();
    }
}

function updateActiveFilters(searchTerm, dateFilter, statusFilter) {
    const div = document.getElementById('activeFilters');
    const tags = div.querySelector('.filter-tags');
    tags.innerHTML = '';
    
    let hasFilters = false;
    
    if (searchTerm) {
        hasFilters = true;
        tags.innerHTML += `
            <span class="filter-tag">
                <i class="fas fa-search"></i> "${searchTerm}"
                <span class="filter-tag-remove" onclick="document.getElementById('searchInput').value=''; performSearch();">×</span>
            </span>
        `;
    }
    
    if (dateFilter) {
        hasFilters = true;
        const select = document.getElementById('dateFilter');
        const text = select.options[select.selectedIndex].text;
        tags.innerHTML += `
            <span class="filter-tag">
                <i class="fas fa-calendar"></i> ${text}
                <span class="filter-tag-remove" onclick="document.getElementById('dateFilter').value=''; performSearch();">×</span>
            </span>
        `;
    }
    
    if (statusFilter) {
        hasFilters = true;
        const select = document.getElementById('statusFilter');
        const text = select.options[select.selectedIndex].text;
        tags.innerHTML += `
            <span class="filter-tag">
                <i class="fas fa-tag"></i> ${text}
                <span class="filter-tag-remove" onclick="document.getElementById('statusFilter').value=''; performSearch();">×</span>
            </span>
        `;
    }
    
    div.style.display = hasFilters ? 'block' : 'none';
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('dateFilter').value = '';
    document.getElementById('statusFilter').value = '';
    performSearch();
}

// View log details
function viewLog(id) {
    const log = logsData.find(l => (l.log_id || l.id) == id);
    
    if (!log) {
        Swal.fire('Error', 'Log not found', 'error');
        return;
    }
    
    const statusBadge = getStatusBadgeHtml(log.status_name);
    const dateTime = formatLogDateTime(log.created_at);
    const timeAgo = timeAgoFormat(log.created_at);
    
    const html = `
        <div class="detail-row">
            <div class="detail-label">Application:</div>
            <div class="detail-value">
                <strong>${log.application_code || 'N/A'}</strong><br>
                <small style="color: #666;">${log.vacancy_title || '—'} | ${log.employer_name || '—'}</small>
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Applicant:</div>
            <div class="detail-value">
                ${log.applicant_name || '—'}<br>
                <small style="color: #666;">${log.applicant_email || ''}</small>
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Status:</div>
            <div class="detail-value">${statusBadge}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Remarks:</div>
            <div class="detail-value">${log.remarks || '—'}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Changed By:</div>
            <div class="detail-value">
                ${log.changed_by_name || 'System'}<br>
                <small style="color: #666;">@${log.changed_by_username || ''}</small>
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Date & Time:</div>
            <div class="detail-value">
                ${dateTime}<br>
                <small style="color: #666;">${timeAgo}</small>
            </div>
        </div>
    `;
    
    document.getElementById('modalBody').innerHTML = html;
    document.getElementById('modalEditBtn').href = `<?php echo $baseUrl; ?>ApplicationLogsEdit/${id}`;
    document.getElementById('viewModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('viewModal').style.display = 'none';
}

// Helper functions
function getStatusBadgeHtml(statusName) {
    if (!statusName) return '<span class="status-badge">—</span>';
    
    const colors = {
        'pending': '#f0f0f0',
        'screening': '#e0e0e0', 
        'shortlist': '#d0d0d0',
        'interview': '#c0c0c0',
        'hired': '#b0b0b0',
        'rejected': '#a0a0a0'
    };
    
    let bgColor = '#f0f0f0';
    const statusLower = statusName.toLowerCase();
    
    for (let [key, color] of Object.entries(colors)) {
        if (statusLower.includes(key)) {
            bgColor = color;
            break;
        }
    }
    
    return `<span class="status-badge" style="background: ${bgColor};">${statusName}</span>`;
}

// RENAMED: Custom date time format function (was formatDateTime)
function formatLogDateTime(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleString('en-US', { 
        month: 'short', 
        day: 'numeric', 
        year: 'numeric',
        hour: 'numeric',
        minute: 'numeric',
        hour12: true
    });
}

function timeAgoFormat(timestamp) {
    if (!timestamp) return '—';
    
    const seconds = Math.floor((new Date() - new Date(timestamp)) / 1000);
    
    if (seconds < 60) return 'Just now';
    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) return minutes + ' minute' + (minutes > 1 ? 's' : '') + ' ago';
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return hours + ' hour' + (hours > 1 ? 's' : '') + ' ago';
    const days = Math.floor(hours / 24);
    if (days < 7) return days + ' day' + (days > 1 ? 's' : '') + ' ago';
    const weeks = Math.floor(days / 7);
    return weeks + ' week' + (weeks > 1 ? 's' : '') + ' ago';
}

// Delete confirmation
function confirmDelete(id) {
    Swal.fire({
        title: 'Delete Log?',
        text: "This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#666',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?php echo $baseUrl; ?>ApplicationLogsDelete/' + id;
        }
    });
}

// Initialize search on input
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(performSearch, 300);
});

document.getElementById('dateFilter').addEventListener('change', performSearch);
document.getElementById('statusFilter').addEventListener('change', performSearch);

// Close modal when clicking outside
document.getElementById('viewModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});

// Export function
function exportToCSV() {
    const rows = document.querySelectorAll('tbody tr');
    const data = [['Application Code', 'Job Title', 'Employer', 'Applicant', 'Status', 'Remarks', 'Changed By', 'Date & Time']];
    
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            const appInfo = row.cells[0].querySelector('.application-info');
            const appCode = appInfo.querySelector('.app-code')?.textContent.trim() || '';
            const appJob = appInfo.querySelector('.app-job')?.textContent.trim() || '';
            const appEmployer = appInfo.querySelector('.app-employer')?.textContent.trim() || '';
            
            const applicant = row.cells[1].querySelector('.applicant-name')?.textContent.trim() || '';
            const status = row.cells[2].textContent.trim();
            const remarks = row.cells[3].textContent.trim();
            const user = row.cells[4].querySelector('.user-name')?.textContent.trim() || '';
            const date = row.cells[5].querySelector('.date-full')?.textContent.trim() || '';
            
            data.push([appCode, appJob, appEmployer, applicant, status, remarks, user, date]);
        }
    });
    
    const csv = data.map(row => row.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'application_logs.csv';
    a.click();
}

// Add export button
document.addEventListener('DOMContentLoaded', function() {
    const filters = document.querySelector('.filters');
    if (filters && !document.querySelector('.btn-export')) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-secondary';
        btn.innerHTML = '<i class="fas fa-download"></i> Export';
        btn.onclick = exportToCSV;
        filters.appendChild(btn);
    }
});
</script>
<?= GetDebugMessage() ?>
