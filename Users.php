<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Users = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Custom Template para sa Users Page
// Ilagay ito sa Table-Specific > Custom Template > List Page

if (!function_exists('GetUsersData')) {
    function GetUsersData() {
        global $CurrentUser, $Security;
        
        // Get current user's level
        $currentUserLevelID = $Security->currentUserLevelID();
        
        // Base query
        $sql = "SELECT u.*, ul.UserLevelName 
                FROM users u 
                LEFT JOIN userlevels ul ON u.userlevelid = ul.UserLevelID 
                WHERE u.active IS NOT NULL";
        
        // Role-based filtering
        if ($currentUserLevelID == 1) { // STAFF Level 1
            // STAFF can only see Job Seekers (level 2) and Employers (level 3)
            $sql .= " AND (u.userlevelid = 2 OR u.userlevelid = 3)";
        } 
        // ADMIN (level -1) can see ALL users - no filter needed
        // Default (level 0) can see ALL users - no filter needed
        
        $sql .= " ORDER BY u.userlevelid, u.id DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to get user level name
if (!function_exists('GetUserLevelName')) {
    function GetUserLevelName($levelID) {
        $sql = "SELECT UserLevelName FROM userlevels WHERE UserLevelID = " . (int)$levelID;
        $result = ExecuteRow($sql);
        return $result ? $result['UserLevelName'] : 'Unknown';
    }
}

// SweetAlert2 CSS at JS
echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Get current user info
global $CurrentUser, $Security;
$currentUserLevelID = $Security->currentUserLevelID();
$isSuperAdmin = ($currentUserLevelID == -1); // Administrator level
$isDefaultAdmin = ($currentUserLevelID == 0); // Default admin level
$isStaff = ($currentUserLevelID == 1); // Staff is level 1
$isAdmin = $isSuperAdmin || $isDefaultAdmin; // Both are admin types

// Get users data based on role
$usersData = GetUsersData();
$totalUsers = count($usersData);

// Calculate statistics based on visible users
$activeUsers = 0;
$jobSeekerCount = 0;
$employerCount = 0;
$adminCount = 0;
$staffCount = 0;

foreach ($usersData as $user) {
    if ($user['active'] == 1) {
        $activeUsers++;
    }
    
    // Count by user level
    switch ($user['userlevelid']) {
        case -1:
            $adminCount++; // Super Admin
            break;
        case 0:
            $adminCount++; // Default Admin
            break;
        case 1:
            $staffCount++; // Staff
            break;
        case 2:
            $jobSeekerCount++;
            break;
        case 3:
            $employerCount++;
            break;
    }
}
?>

<style>
/* ===== MODERN VARIABLES ===== */
:root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --primary-light: #3b82f6;
    --secondary: #10b981;
    --secondary-dark: #059669;
    --danger: #ef4444;
    --warning: #f59e0b;
    --info: #6366f1;
    --dark: #1f2937;
    --darker: #111827;
    --light: #f9fafb;
    --lighter: #ffffff;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-800: #1f2937;
    --gray-900: #111827;
    
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
    
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    
    --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ===== RESET & BASE STYLES ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

/* ===== MAIN WRAPPER ===== */
.user-management-wrapper {
    padding: 2rem;
    max-width: 1600px;
    margin: 0 auto;
    animation: fadeIn 0.5s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== HEADER SECTION ===== */
.user-header {
    background: var(--lighter);
    padding: 1.5rem 2rem;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid var(--gray-200);
    position: relative;
    overflow: hidden;
}

.user-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
}

.user-header h1 {
    color: var(--gray-800);
    font-size: 1.875rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: -0.025em;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* ===== USER BADGE ===== */
.user-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.25rem;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 0.875rem;
    background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
    color: white;
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(255, 255, 255, 0.2);
    height: 45px;
}

.user-type-badge.badge-super-admin {
    background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
}

.user-type-badge.badge-admin {
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
}

.user-type-badge.badge-staff {
    background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%);
}

/* ===== STATISTICS CARDS ===== */
.user-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-box {
    background: var(--lighter);
    padding: 1.25rem 1rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    border: 1px solid var(--gray-200);
    position: relative;
    overflow: hidden;
    text-align: center;
}

.stat-box:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
}

.stat-icon {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-800);
    line-height: 1.2;
    margin-bottom: 0.25rem;
    letter-spacing: -0.025em;
}

.stat-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.stat-trend {
    font-size: 0.7rem;
    margin-top: 0.5rem;
    padding: 0.2rem 0.5rem;
    background: var(--gray-100);
    border-radius: 9999px;
    display: inline-block;
}

/* ===== FILTER SECTION ===== */
.filter-section {
    background: var(--lighter);
    padding: 1.25rem 1.5rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    margin-bottom: 2rem;
    border: 1px solid var(--gray-200);
}

.filter-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filter-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    align-items: center;
}

.search-wrapper {
    flex: 2;
    min-width: 280px;
    position: relative;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-400);
    font-size: 1rem;
    pointer-events: none;
}

.search-input {
    width: 100%;
    padding: 0.6rem 1rem 0.6rem 2.75rem;
    border: 2px solid var(--gray-200);
    border-radius: var(--radius-md);
    font-size: 0.9rem;
    transition: var(--transition);
    background: var(--light);
    height: 40px;
}

.search-input:focus {
    outline: none;
    border-color: var(--primary);
    background: var(--lighter);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.filter-select {
    flex: 1;
    min-width: 150px;
    padding: 0.6rem 2rem 0.6rem 1rem;
    border: 2px solid var(--gray-200);
    border-radius: var(--radius-md);
    font-size: 0.9rem;
    background: var(--light);
    cursor: pointer;
    transition: var(--transition);
    height: 40px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 14px;
    color: var(--gray-700);
}

.filter-select:hover {
    border-color: var(--gray-300);
}

.filter-select:focus {
    outline: none;
    border-color: var(--primary);
    background-color: var(--lighter);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.filter-actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-wrap: wrap;
}

/* ===== BUTTONS ===== */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0 1.25rem;
    border-radius: var(--radius-md);
    font-weight: 500;
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    text-decoration: none;
    white-space: nowrap;
    height: 40px;
    letter-spacing: -0.01em;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-secondary {
    background: var(--gray-100);
    color: var(--gray-700);
    border: 1px solid var(--gray-200);
}

.btn-secondary:hover {
    background: var(--gray-200);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.btn-success {
    background: var(--secondary);
    color: white;
}

.btn-success:hover {
    background: var(--secondary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-icon {
    font-size: 1rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
}

/* ===== USERS TABLE ===== */
.table-container {
    background: var(--lighter);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--gray-200);
    margin-bottom: 2rem;
    overflow-x: auto;
}

.users-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
    min-width: 1100px;
}

.users-table th {
    background: linear-gradient(135deg, var(--gray-800), var(--gray-700));
    padding: 0.9rem 1rem;
    text-align: left;
    font-weight: 600;
    color: white;
    border-bottom: 2px solid var(--gray-600);
    white-space: nowrap;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.users-table td {
    padding: 0.9rem 1rem;
    border-bottom: 1px solid var(--gray-200);
    color: var(--gray-600);
    vertical-align: middle;
}

.users-table tr {
    transition: var(--transition);
}

.users-table tbody tr:hover {
    background: var(--gray-50);
}

.users-table tbody tr:last-child td {
    border-bottom: none;
}

/* User Level Badges */
.user-level-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.3rem 0.75rem;
    border-radius: var(--radius-md);
    font-size: 0.7rem;
    font-weight: 600;
    color: white;
    white-space: nowrap;
    height: 28px;
}

.level--1 { background: linear-gradient(135deg, #dc3545 0%, #f87171 100%); }
.level-0 { background: linear-gradient(135deg, #007bff 0%, #3b82f6 100%); }
.level-1 { background: linear-gradient(135deg, #6c757d 0%, #9ca3af 100%); }
.level-2 { background: linear-gradient(135deg, #28a745 0%, #34d399 100%); }
.level-3 { background: linear-gradient(135deg, #fd7e14 0%, #f59e0b 100%); }

/* Status Indicators */
.status-active {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--secondary-dark);
    font-weight: 600;
    font-size: 0.8rem;
}

.status-active:before {
    content: "●";
    font-size: 1rem;
    color: var(--secondary);
    animation: pulse 2s infinite;
}

.status-inactive {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--danger);
    font-weight: 600;
    font-size: 0.8rem;
}

.status-inactive:before {
    content: "●";
    font-size: 1rem;
    color: var(--danger);
}

/* Action Buttons - PERFECT SIZE */
.action-buttons {
    display: flex;
    gap: 0.4rem;
    flex-wrap: nowrap;
    align-items: center;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    padding: 0.4rem 0.8rem;
    border-radius: var(--radius-md);
    font-weight: 500;
    font-size: 0.75rem;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    text-decoration: none;
    color: white;
    min-width: 55px;
    height: 32px;
    white-space: nowrap;
}

.btn-action:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-view { background: linear-gradient(135deg, #28a745, #34d399); }
.btn-edit { background: linear-gradient(135deg, #17a2b8, #3b82f6); }
.btn-delete { background: linear-gradient(135deg, #dc3545, #f87171); }
.btn-reset { background: linear-gradient(135deg, #6c757d, #9ca3af); }

/* Protected Account */
.protected-account {
    background-color: rgba(255, 243, 205, 0.3);
}

.protected-account:hover {
    background-color: rgba(255, 243, 205, 0.5);
}

/* Role Notice */
.role-notice {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    border: 1px solid #ffeaa7;
    color: #856404;
    padding: 0.9rem 1.25rem;
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.role-notice:before {
    content: "ℹ";
    font-size: 1.25rem;
    background: rgba(133, 100, 4, 0.1);
    width: 2rem;
    height: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

/* Active Filters Display */
.active-filters {
    margin-top: 1rem;
    padding-top: 0.75rem;
    border-top: 1px solid var(--gray-200);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.filter-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.filter-tag {
    background: var(--gray-100);
    padding: 0.3rem 0.8rem;
    border-radius: var(--radius-full);
    font-size: 0.8rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--gray-700);
    border: 1px solid var(--gray-200);
    font-weight: 500;
    height: 32px;
}

.filter-tag-remove {
    cursor: pointer;
    font-size: 1rem;
    line-height: 1;
    opacity: 0.5;
    transition: opacity 0.2s;
    display: inline-flex;
    align-items: center;
}

.filter-tag-remove:hover {
    opacity: 1;
}

/* ===== PAGINATION ===== */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.4rem;
    margin-top: 1.5rem;
    flex-wrap: wrap;
}

.pagination-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 2.2rem;
    height: 2.2rem;
    padding: 0 0.4rem;
    border: 2px solid var(--gray-200);
    background: white;
    border-radius: var(--radius-md);
    font-weight: 600;
    font-size: 0.8rem;
    color: var(--gray-700);
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
}

.pagination-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.pagination-btn.active {
    background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
    color: white;
    border-color: transparent;
}

/* ===== EMPTY STATE ===== */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
    margin-bottom: 2rem;
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state h3 {
    font-size: 1.25rem;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.empty-state p {
    color: var(--gray-500);
    margin-bottom: 1.25rem;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
    font-size: 0.9rem;
    line-height: 1.5;
}

/* ===== SWEET ALERT CUSTOM STYLES ===== */
.swal-popup {
    border-radius: var(--radius-lg) !important;
    padding: 1.5rem !important;
}

.swal-title {
    color: var(--gray-800) !important;
    font-size: 1.25rem !important;
}

.swal-confirm-btn, .swal-cancel-btn {
    border-radius: var(--radius-md) !important;
    padding: 0.6rem 1.25rem !important;
    font-weight: 500 !important;
    font-size: 0.9rem !important;
}

/* ===== ANIMATIONS ===== */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .user-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-grid {
        gap: 0.5rem;
    }
    
    .search-wrapper {
        flex: 100%;
        min-width: 100%;
    }
    
    .filter-select {
        flex: 1 1 calc(50% - 0.375rem);
        min-width: 0;
    }
    
    .filter-actions {
        flex: 100%;
        justify-content: flex-start;
        margin-top: 0.25rem;
    }
}

@media (max-width: 768px) {
    .user-management-wrapper {
        padding: 1rem;
    }
    
    .user-header {
        flex-direction: column;
        gap: 0.75rem;
        text-align: center;
        padding: 1.25rem;
    }
    
    .user-header h1 {
        font-size: 1.5rem;
    }
    
    .user-type-badge {
        height: 38px;
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
    }
    
    .user-stats {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .filter-section {
        padding: 1rem;
    }
    
    .filter-select {
        flex: 100%;
    }
    
    .btn {
        flex: 1;
        padding: 0 0.75rem;
        font-size: 0.85rem;
    }
    
    .users-table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    
    .action-buttons {
        flex-direction: row;
        min-width: 220px;
    }
    
    .btn-action {
        flex: 1;
        padding: 0.4rem 0.4rem;
        font-size: 0.7rem;
        min-width: 45px;
    }
}
</style>

<div class="user-management-wrapper">
    <!-- Header Section -->
    <div class="user-header">
        <h1>
            <span class="section-title-icon">👥</span>
            Users Management
        </h1>
        <span class="user-type-badge <?php 
            echo $isSuperAdmin ? 'badge-super-admin' : ($isDefaultAdmin ? 'badge-admin' : ($isStaff ? 'badge-staff' : '')); 
        ?>">
            <span class="badge-icon">
                <?php 
                if ($isSuperAdmin) echo '👑';
                elseif ($isDefaultAdmin) echo '👑';
                elseif ($isStaff) echo '👤';
                else echo '🔹';
                ?>
            </span>
            <?php 
            if ($isSuperAdmin) {
                echo 'Super Admin';
            } elseif ($isDefaultAdmin) {
                echo 'Administrator';
            } elseif ($isStaff) {
                echo 'Staff';
            } else {
                echo 'User';
            }
            ?>
        </span>
    </div>
    
    <!-- Statistics -->
    <div class="user-stats">
        <div class="stat-box">
            <div class="stat-icon">👥</div>
            <div class="stat-number"><?php echo $totalUsers; ?></div>
            <div class="stat-label">TOTAL</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">✅</div>
            <div class="stat-number"><?php echo $activeUsers; ?></div>
            <div class="stat-label">ACTIVE</div>
        </div>
        
        <?php if ($isStaff): ?>
        <!-- Staff Statistics -->
        <div class="stat-box">
            <div class="stat-icon">👤</div>
            <div class="stat-number"><?php echo $jobSeekerCount; ?></div>
            <div class="stat-label">JOB SEEKERS</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">🏢</div>
            <div class="stat-number"><?php echo $employerCount; ?></div>
            <div class="stat-label">EMPLOYERS</div>
        </div>
        
        <?php else: ?>
        <!-- Admin Statistics -->
        <div class="stat-box">
            <div class="stat-icon">👑</div>
            <div class="stat-number"><?php echo $adminCount; ?></div>
            <div class="stat-label">ADMINS</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">👥</div>
            <div class="stat-number"><?php echo $staffCount; ?></div>
            <div class="stat-label">STAFF</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">👤</div>
            <div class="stat-number"><?php echo $jobSeekerCount; ?></div>
            <div class="stat-label">JOB SEEKERS</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">🏢</div>
            <div class="stat-number"><?php echo $employerCount; ?></div>
            <div class="stat-label">EMPLOYERS</div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Role Notice for Staff -->
    <?php if ($isStaff): ?>
    <div class="role-notice">
        <span></span>
        As Staff, you can only manage Job Seekers and Employers.
    </div>
    <?php endif; ?>
    
    <!-- Search and Filter Section -->
    <div class="filter-section">
        <div class="filter-title">
            <span>🔍</span>
            Search & Filter Users
        </div>
        <div class="filter-grid">
            <div class="search-wrapper">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       id="searchInput" 
                       class="search-input" 
                       placeholder="Search by username, name, or email..."
                       autocomplete="off">
            </div>
            
            <?php if ($isAdmin): ?>
            <select id="levelFilter" class="filter-select">
                <option value="">All Levels</option>
                <option value="-1">👑 Super Admin</option>
                <option value="0">👑 Admin</option>
                <option value="1">👥 Staff</option>
                <option value="2">👤 Job Seeker</option>
                <option value="3">🏢 Employer</option>
            </select>
            <?php elseif ($isStaff): ?>
            <select id="levelFilter" class="filter-select">
                <option value="">All Levels</option>
                <option value="2">👤 Job Seeker</option>
                <option value="3">🏢 Employer</option>
            </select>
            <?php endif; ?>
            
            <select id="statusFilter" class="filter-select">
                <option value="">All Status</option>
                <option value="active">✅ Active</option>
                <option value="inactive">❌ Inactive</option>
            </select>
            
            <div class="filter-actions">
                <button onclick="performSearch()" class="btn btn-primary">
                    <span class="btn-icon">🔍</span>
                    Search
                </button>
                
                <button onclick="resetFilters()" class="btn btn-secondary">
                    <span class="btn-icon">↻</span>
                    Reset
                </button>
                
                <?php if ($isAdmin): ?>
                <a href="Users2Add" class="btn btn-success">
                    <span class="btn-icon">+</span>
                    Add User
                </a>
                <?php elseif ($isStaff): ?>
                <a href="Users2Add" class="btn btn-success">
                    <span class="btn-icon">+</span>
                    Add
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Active Filters Display -->
        <div id="activeFilters" class="active-filters" style="display: none;">
            <span style="font-size: 0.8rem; color: var(--gray-500);">Active:</span>
            <div class="filter-tags"></div>
        </div>
    </div>
    
    <!-- Users Table -->
    <?php if (!empty($usersData)): ?>
    <div class="table-container">
        <table class="users-table" id="usersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>User Level</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <?php foreach ($usersData as $user): 
                    $levelClass = 'level-' . $user['userlevelid'];
                    $levelName = GetUserLevelName($user['userlevelid']);
                    $isSuperAdminAccount = ($user['userlevelid'] == -1);
                    $isDefaultAdminAccount = ($user['userlevelid'] == 0);
                    $isAdminAccount = $isSuperAdminAccount || $isDefaultAdminAccount;
                    $isStaffAccount = ($user['userlevelid'] == 1);
                    $isJobSeekerAccount = ($user['userlevelid'] == 2);
                    $isEmployerAccount = ($user['userlevelid'] == 3);
                    $isRegularAccount = $isJobSeekerAccount || $isEmployerAccount;
                    
                    // Add protected class for certain accounts
                    $rowClass = '';
                    if ($isAdminAccount && !$isSuperAdmin && !$isDefaultAdmin) {
                        $rowClass = 'protected-account';
                    }
                ?>
                <tr class="user-row <?php echo $rowClass; ?>" 
                    data-id="<?php echo $user['id']; ?>"
                    data-level="<?php echo $user['userlevelid']; ?>"
                    data-status="<?php echo $user['active'] == 1 ? 'active' : 'inactive'; ?>"
                    data-search="<?php echo htmlspecialchars(strtolower($user['username'] . ' ' . $user['name'] . ' ' . $user['email'])); ?>">
                    
                    <td><strong>#<?php echo str_pad($user['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['name'] ?: 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($user['email'] ?: 'N/A'); ?></td>
                    <td>
                        <span class="user-level-badge <?php echo $levelClass; ?>">
                            <?php echo htmlspecialchars($levelName); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($user['active'] == 1): ?>
                            <span class="status-active">Active</span>
                        <?php else: ?>
                            <span class="status-inactive">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <!-- VIEW BUTTON -->
                            <?php if ($isAdmin || ($isStaff && $isRegularAccount)): ?>
                                <a href="Users2View/<?php echo $user['id']; ?>" class="btn-action btn-view" title="View">
                                    <span>👁️</span> View
                                </a>
                            <?php endif; ?>
                            
                            <!-- EDIT BUTTON -->
                            <?php if ($isSuperAdmin || ($isDefaultAdmin && !$isSuperAdminAccount) || ($isStaff && $isRegularAccount)): ?>
                                <a href="Users2Edit/<?php echo $user['id']; ?>" class="btn-action btn-edit" title="Edit">
                                    <span>✏️</span> Edit
                                </a>
                            <?php endif; ?>
                            
                            <!-- DELETE BUTTON with SweetAlert -->
                            <?php if (($isSuperAdmin && !$isSuperAdminAccount) || ($isDefaultAdmin && $isRegularAccount) || ($isStaff && $isRegularAccount)): ?>
                                <a href="javascript:void(0);" 
                                   class="btn-action btn-delete" 
                                   title="Delete"
                                   onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo addslashes($user['username']); ?>', '<?php echo addslashes($levelName); ?>', <?php echo $user['userlevelid']; ?>)">
                                    <span>🗑️</span> 
                                </a>
                            <?php endif; ?>
                            
                            <!-- RESET BUTTON -->
                            <?php if ($isAdmin): ?>
                                <a href="Users2Reset/<?php echo $user['id']; ?>" 
                                   class="btn-action btn-reset" 
                                   title="Reset Password"
                                   onclick="return confirm('Reset password for <?php echo addslashes($user['username']); ?>?')">
                                    <span>🔄</span> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="pagination">
        <button class="pagination-btn disabled">«</button>
        <button class="pagination-btn disabled">‹</button>
        <button class="pagination-btn active">1</button>
        <button class="pagination-btn">2</button>
        <button class="pagination-btn">3</button>
        <span class="pagination-btn" style="background: none; border: none;">...</span>
        <button class="pagination-btn">10</button>
        <button class="pagination-btn">›</button>
        <button class="pagination-btn">»</button>
    </div>
    
    <?php else: ?>
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">👥</div>
        <h3>No Users Found</h3>
        <p>No users match your current role and filters.</p>
        
        <?php if ($isStaff): ?>
        <p style="font-size: 0.8rem; color: var(--gray-500);">
            <em>Note: As Staff, you can only view Job Seekers and Employers.</em>
        </p>
        <?php endif; ?>
        
        <?php if ($isAdmin || $isStaff): ?>
        <a href="Users2Add" class="btn btn-success" style="margin-top: 1rem;">
            <span class="btn-icon">+</span>
            Add User
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<script>
// ===== FILTER FUNCTIONALITY =====
let searchTimeout;

function performSearch() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
    const levelFilter = document.getElementById('levelFilter')?.value || '';
    const statusFilter = document.getElementById('statusFilter').value;
    
    const rows = document.querySelectorAll('.user-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const matchesSearch = searchTerm === '' || row.dataset.search.includes(searchTerm);
        const matchesLevel = !levelFilter || row.dataset.level === levelFilter;
        const matchesStatus = !statusFilter || row.dataset.status === statusFilter;
        
        if (matchesSearch && matchesLevel && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update active filters display
    updateActiveFilters(searchTerm, levelFilter, statusFilter);
    
    // Show/hide no results message
    const tableContainer = document.querySelector('.table-container');
    const noResultsMsg = document.querySelector('.no-results-message');
    
    if (visibleCount === 0 && rows.length > 0) {
        if (!noResultsMsg) {
            const message = document.createElement('div');
            message.className = 'empty-state no-results-message';
            message.innerHTML = `
                <div class="empty-icon">🔍</div>
                <h3>No Results Found</h3>
                <p>No users match your search criteria.</p>
                <button onclick="resetFilters()" class="btn btn-primary" style="margin-top: 1rem;">
                    <span class="btn-icon">↻</span> Reset Filters
                </button>
            `;
            tableContainer.after(message);
        }
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
}

function updateActiveFilters(searchTerm, levelFilter, statusFilter) {
    const activeFiltersDiv = document.getElementById('activeFilters');
    const filterTags = activeFiltersDiv.querySelector('.filter-tags');
    filterTags.innerHTML = '';
    
    let hasActiveFilters = false;
    
    if (searchTerm) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag">
                <span>🔍 "${searchTerm}"</span>
                <span class="filter-tag-remove" onclick="document.getElementById('searchInput').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (levelFilter) {
        hasActiveFilters = true;
        const levelLabels = {
            '-1': '👑 Super Admin',
            '0': '👑 Admin',
            '1': '👥 Staff',
            '2': '👤 Job Seeker',
            '3': '🏢 Employer'
        };
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--info); color: white;">
                <span>${levelLabels[levelFilter] || 'Level ' + levelFilter}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('levelFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (statusFilter) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--secondary); color: white;">
                <span>${statusFilter === 'active' ? '✅ Active' : '❌ Inactive'}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('statusFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    activeFiltersDiv.style.display = hasActiveFilters ? 'block' : 'none';
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    
    if (document.getElementById('levelFilter')) {
        document.getElementById('levelFilter').value = '';
    }
    
    document.getElementById('statusFilter').value = '';
    
    const rows = document.querySelectorAll('.user-row');
    rows.forEach(row => {
        row.style.display = '';
    });
    
    const noResultsMsg = document.querySelector('.no-results-message');
    if (noResultsMsg) noResultsMsg.remove();
    
    document.getElementById('activeFilters').style.display = 'none';
    document.getElementById('searchInput').focus();
}

// ===== SWEET ALERT DELETE CONFIRMATION =====
function confirmDelete(userId, username, userLevel, userLevelId) {
    let warningMessage = '';
    let icon = 'warning';
    
    if (userLevelId == -1) {
        warningMessage = '<p style="color: #dc3545; font-weight: bold; margin: 10px 0;">⚠️ This is a SUPER ADMIN account!</p>';
        icon = 'error';
    } else if (userLevelId == 0) {
        warningMessage = '<p style="color: #dc3545; font-weight: bold; margin: 10px 0;">⚠️ This is an ADMIN account!</p>';
    } else if (userLevelId == 1) {
        warningMessage = '<p style="color: #dc3545; font-weight: bold; margin: 10px 0;">⚠️ This is a STAFF account!</p>';
    }
    
    Swal.fire({
        title: 'Delete User?',
        html: `
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">👤</div>
                <p style="font-size: 1rem; margin-bottom: 0.5rem; color: var(--gray-800);">
                    Are you sure you want to delete this user?
                </p>
                <div style="background: var(--gray-100); padding: 0.75rem; border-radius: var(--radius-md); margin: 0.75rem 0;">
                    <div style="font-weight: 600; color: var(--danger); margin-bottom: 0.2rem;">
                        ${username}
                    </div>
                    <div style="font-size: 0.8rem; color: var(--gray-600);">
                        ${userLevel}
                    </div>
                </div>
                ${warningMessage}
                <p style="font-size: 0.8rem; color: var(--gray-500);">
                    This action cannot be undone.
                </p>
            </div>
        `,
        icon: icon,
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        customClass: {
            popup: 'swal-popup',
            title: 'swal-title',
            confirmButton: 'swal-confirm-btn',
            cancelButton: 'swal-cancel-btn'
        },
        preConfirm: () => {
            Swal.showLoading();
            setTimeout(() => {
                window.location.href = 'Users2Delete/' + userId;
            }, 500);
        }
    });
}

// ===== EVENT LISTENERS =====
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 300);
    });
    
    const levelFilter = document.getElementById('levelFilter');
    if (levelFilter) levelFilter.addEventListener('change', performSearch);
    document.getElementById('statusFilter').addEventListener('change', performSearch);
    
    // Keyboard shortcut: Ctrl+F to focus search
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }
        
        if (e.key === 'Escape' && document.getElementById('searchInput') === document.activeElement) {
            document.getElementById('searchInput').value = '';
            performSearch();
        }
    });
});
</script>
<?= GetDebugMessage() ?>
