<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Employers = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Custom Template para sa Employers2 Table
// Ilagay sa Table-Specific > Custom File > Content

// Get current user info
global $CurrentUser, $Security, $Language;

$currentUserID = CurrentUserID(); // Get current user's ID
$currentUserLevelID = $Security->currentUserLevelID();
$currentUsername = $Security->currentUserName();

// Define role names for display
$roleNames = [
    -2 => 'Anonymous',
    -1 => 'Administrator',
    0 => 'Default Admin',
    1 => 'Staff',
    2 => 'Job Seeker',
    3 => 'Employer',
    4 => 'TEST'
];

// Check if user has access to employers page
$canAccess = false;
$accessMessage = '';

// Check access based on user level
switch ($currentUserLevelID) {
    case -1: // Administrator
    case 0:  // Default Admin
    case 1:  // Staff
    case 4:  // TEST (if you want them to see all)
        $canAccess = true;
        break;
        
    case 3: // Employer
        $canAccess = true; // Employers can access but only their own data
        break;
        
    case 2: // Job Seeker
    case -2: // Anonymous
    default:
        $canAccess = false;
        $accessMessage = 'Job Seekers and Anonymous users cannot access Employers page.';
        break;
}

// If no access, show error message
if (!$canAccess) {
    echo '<div style="padding: 2rem; text-align: center; background: white; border-radius: 0.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin: 2rem;">';
    echo '<div style="font-size: 4rem; margin-bottom: 1rem;">🚫</div>';
    echo '<h2 style="color: #dc3545; margin-bottom: 1rem;">Access Denied</h2>';
    echo '<p style="color: #666; margin-bottom: 1rem;">' . $accessMessage . '</p>';
    echo '<p style="color: #999; font-size: 0.9rem;">You are logged in as: ' . htmlspecialchars($roleNames[$currentUserLevelID] ?? 'Unknown') . ' (Level ' . $currentUserLevelID . ')</p>';
    echo '<a href="/peso_jps/" class="btn btn-primary" style="display: inline-block; margin-top: 1rem; padding: 0.5rem 1.5rem; background: #007bff; color: white; text-decoration: none; border-radius: 0.25rem;">Go to Dashboard</a>';
    echo '</div>';
    return; // Stop execution
}

// Function to get employers data based on user role
if (!function_exists('GetEmployersData')) {
    function GetEmployersData($currentUserLevelID, $currentUserID) {
        global $Security;
        
        // Base query
        $sql = "SELECT e.*, 
                       i.name as industry_name,
                       u.name as processed_by_name,
                       u.username as processed_by_username,
                       (SELECT COUNT(*) FROM vacancies v WHERE v.employer_id = e.id) as total_vacancies,
                       (SELECT COUNT(*) FROM vacancies v WHERE v.employer_id = e.id AND v.status = 1) as active_vacancies
                FROM employers e 
                LEFT JOIN industries i ON e.industry_id = i.id
                LEFT JOIN users u ON e.processed_by = u.id";
        
        // ROLE-BASED FILTERING - CRITICAL PART
        switch ($currentUserLevelID) {
            case -1: // Administrator - can see ALL employers
            case 0:  // Default Admin - can see ALL employers
            case 1:  // Staff - can see ALL employers
            case 4:  // TEST - can see ALL employers (if configured)
                // No filter, see all
                break;
                
            case 3: // Employer - can ONLY see their own employer record
                // Using processed_by field which links to users.id
                $sql .= " WHERE e.processed_by = " . (int)$currentUserID;
                break;
                
            default:
                // No access - return empty
                return [];
        }
        
        $sql .= " ORDER BY e.created_at DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to check if user can edit/delete a specific employer
if (!function_exists('CanModifyEmployer')) {
    function CanModifyEmployer($employer, $currentUserLevelID, $currentUserID) {
        // Admin/Staff can modify all
        if (in_array($currentUserLevelID, [-1, 0, 1, 4])) {
            return true;
        }
        
        // Employers can only modify their own
        if ($currentUserLevelID == 3) {
            // Check if this employer was created by current user
            return ($employer['processed_by'] == $currentUserID);
        }
        
        return false;
    }
}

// Function to get employer type name
if (!function_exists('GetEmployerType')) {
    function GetEmployerType($type) {
        $types = [
            1 => 'Private Company',
            2 => 'Government Agency',
            3 => 'Non-Profit Organization',
            4 => 'Sole Proprietorship',
            5 => 'Partnership',
            6 => 'Corporation'
        ];
        return $types[$type] ?? 'Unknown';
    }
}

// Function to get office type
if (!function_exists('GetOfficeType')) {
    function GetOfficeType($office) {
        $offices = [
            1 => 'Head Office',
            2 => 'Branch Office',
            3 => 'Satellite Office',
            4 => 'Regional Office'
        ];
        return $offices[$office] ?? 'Unknown';
    }
}

// SweetAlert2 CSS at JS
echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Get employers data with role-based filtering
$employersData = GetEmployersData($currentUserLevelID, $currentUserID);
$totalEmployers = count($employersData);

// Calculate statistics based on visible data
$withVacancies = 0;
$totalVacancies = 0;
$privateCompanies = 0;
$governmentAgencies = 0;
$nonProfit = 0;

foreach ($employersData as $employer) {
    if ($employer['total_vacancies'] > 0) {
        $withVacancies++;
        $totalVacancies += $employer['total_vacancies'];
    }
    
    switch ($employer['type']) {
        case 1: $privateCompanies++; break;
        case 2: $governmentAgencies++; break;
        case 3: $nonProfit++; break;
    }
}

// Determine user role display
$roleDisplay = $roleNames[$currentUserLevelID] ?? 'Unknown';
$roleIcon = '';
switch ($currentUserLevelID) {
    case -1: $roleIcon = '👑'; break;
    case 0: $roleIcon = '👑'; break;
    case 1: $roleIcon = '👥'; break;
    case 2: $roleIcon = '👤'; break;
    case 3: $roleIcon = '🏢'; break;
    case 4: $roleIcon = '🔬'; break;
    default: $roleIcon = '👤';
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
.employer-management-wrapper {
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
.employer-header {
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

.employer-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
}

.employer-header h1 {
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

.user-type-badge.badge-employer {
    background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
}

/* ===== STATISTICS CARDS ===== */
.employer-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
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

/* ===== ROLE NOTICE ===== */
.role-notice {
    background: linear-gradient(135deg, #e0f2fe, #bae6fd);
    border: 1px solid #7dd3fc;
    color: #0369a1;
    padding: 0.75rem 1rem;
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.9rem;
}

.role-notice.employer {
    background: linear-gradient(135deg, #ede9fe, #ddd6fe);
    border-color: #c4b5fd;
    color: #5b21b6;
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

/* ===== EMPLOYERS TABLE ===== */
.table-container {
    background: var(--lighter);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--gray-200);
    margin-bottom: 2rem;
    overflow-x: auto;
}

.employers-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
    min-width: 1300px;
}

.employers-table th {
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

.employers-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--gray-200);
    color: var(--gray-600);
    vertical-align: middle;
}

.employers-table tr {
    transition: var(--transition);
}

.employers-table tbody tr:hover {
    background: var(--gray-50);
}

.employers-table tbody tr:last-child td {
    border-bottom: none;
}

/* Employer-owned row highlight */
.employer-owned-row {
    background-color: rgba(139, 92, 246, 0.05);
    border-left: 3px solid #8b5cf6;
}

/* Industry Badges */
.industry-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.3rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    color: white;
    white-space: nowrap;
    background: linear-gradient(135deg, var(--info) 0%, var(--primary) 100%);
}

/* Type Badges */
.type-badge {
    display: inline-block;
    padding: 0.2rem 0.5rem;
    border-radius: var(--radius-sm);
    font-size: 0.7rem;
    font-weight: 500;
    color: var(--gray-700);
    background: var(--gray-100);
    margin-top: 0.2rem;
}

/* Vacancy Indicators */
.vacancy-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 24px;
    height: 24px;
    padding: 0 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    background: var(--gray-100);
    color: var(--gray-700);
}

.vacancy-badge.active {
    background: var(--secondary);
    color: white;
}

.vacancy-badge.total {
    background: var(--primary);
    color: white;
}

/* Contact Info */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    font-size: 0.8rem;
}

.contact-info-item {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--gray-600);
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.4rem;
    flex-wrap: wrap;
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

.btn-action.disabled,
.btn-action[disabled] {
    opacity: 0.5;
    pointer-events: none;
    cursor: not-allowed;
}

.btn-view { background: linear-gradient(135deg, #28a745, #34d399); }
.btn-edit { background: linear-gradient(135deg, #17a2b8, #3b82f6); }
.btn-delete { background: linear-gradient(135deg, #dc3545, #f87171); }
.btn-vacancies { background: linear-gradient(135deg, #f59e0b, #fbbf24); }

/* Location Text */
.location-text {
    font-size: 0.85rem;
    color: var(--gray-700);
}

.location-detail {
    font-size: 0.7rem;
    color: var(--gray-500);
    margin-top: 0.2rem;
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
    border-radius: 9999px;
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
    .employer-stats {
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
    .employer-management-wrapper {
        padding: 1rem;
    }
    
    .employer-header {
        flex-direction: column;
        gap: 0.75rem;
        text-align: center;
        padding: 1.25rem;
    }
    
    .employer-header h1 {
        font-size: 1.5rem;
    }
    
    .user-type-badge {
        height: 38px;
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
    }
    
    .employer-stats {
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
    
    .employers-table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    
    .action-buttons {
        flex-direction: row;
        min-width: 280px;
    }
    
    .btn-action {
        flex: 1;
        padding: 0.4rem 0.4rem;
        font-size: 0.7rem;
        min-width: 45px;
    }
}
</style>

<div class="employer-management-wrapper">
    <!-- Header Section -->
    <div class="employer-header">
        <h1>
            <span class="section-title-icon">🏢</span>
            Employers Management
        </h1>
        <span class="user-type-badge <?php 
            if ($currentUserLevelID == -1) echo 'badge-super-admin';
            elseif ($currentUserLevelID == 0) echo 'badge-admin';
            elseif ($currentUserLevelID == 1) echo 'badge-staff';
            elseif ($currentUserLevelID == 3) echo 'badge-employer';
        ?>">
            <span class="badge-icon"><?php echo $roleIcon; ?></span>
            <?php echo $roleDisplay; ?>
        </span>
    </div>
    
    <!-- Role Notice -->
    <?php if ($currentUserLevelID == 3): ?>
    <div class="role-notice employer">
        <span>🏢</span>
        <span>You are viewing <strong>YOUR COMPANY</strong> records only. You cannot see other employers' data.</span>
    </div>
    <?php elseif (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
    <div class="role-notice">
        <span>👑</span>
        <span>You have <strong>FULL ACCESS</strong> to all employer records.</span>
    </div>
    <?php endif; ?>
    
    <!-- Statistics (Show only if there's data) -->
    <?php if (!empty($employersData)): ?>
    <div class="employer-stats">
        <div class="stat-box">
            <div class="stat-icon">🏢</div>
            <div class="stat-number"><?php echo $totalEmployers; ?></div>
            <div class="stat-label">TOTAL EMPLOYERS</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">📊</div>
            <div class="stat-number"><?php echo $withVacancies; ?></div>
            <div class="stat-label">WITH VACANCIES</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">💼</div>
            <div class="stat-number"><?php echo $totalVacancies; ?></div>
            <div class="stat-label">TOTAL VACANCIES</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">🏭</div>
            <div class="stat-number"><?php echo $privateCompanies; ?></div>
            <div class="stat-label">PRIVATE</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">🏛️</div>
            <div class="stat-number"><?php echo $governmentAgencies; ?></div>
            <div class="stat-label">GOVERNMENT</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">🤝</div>
            <div class="stat-number"><?php echo $nonProfit; ?></div>
            <div class="stat-label">NON-PROFIT</div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Search and Filter Section (Hide for Employer if only 1 record) -->
    <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4]) || ($currentUserLevelID == 3 && $totalEmployers > 1)): ?>
    <div class="filter-section">
        <div class="filter-title">
            <span>🔍</span>
            Search & Filter Employers
        </div>
        <div class="filter-grid">
            <div class="search-wrapper">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       id="searchInput" 
                       class="search-input" 
                       placeholder="Search by business name, trade, TIN, or contact..."
                       autocomplete="off">
            </div>
            
            <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
            <select id="industryFilter" class="filter-select">
                <option value="">All Industries</option>
                <?php
                $industries = [];
                foreach ($employersData as $emp) {
                    if (!empty($emp['industry_name']) && !in_array($emp['industry_name'], $industries)) {
                        $industries[] = $emp['industry_name'];
                    }
                }
                sort($industries);
                foreach ($industries as $industry) {
                    echo '<option value="' . htmlspecialchars($industry) . '">' . htmlspecialchars($industry) . '</option>';
                }
                ?>
            </select>
            
            <select id="typeFilter" class="filter-select">
                <option value="">All Types</option>
                <option value="1">🏭 Private Company</option>
                <option value="2">🏛️ Government Agency</option>
                <option value="3">🤝 Non-Profit</option>
                <option value="4">👤 Sole Proprietorship</option>
                <option value="5">👥 Partnership</option>
                <option value="6">📊 Corporation</option>
            </select>
            
            <select id="vacancyFilter" class="filter-select">
                <option value="">Vacancy Status</option>
                <option value="with">✅ With Vacancies</option>
                <option value="without">❌ No Vacancies</option>
            </select>
            <?php endif; ?>
            
            <div class="filter-actions">
                <button onclick="performSearch()" class="btn btn-primary">
                    <span class="btn-icon">🔍</span>
                    Search
                </button>
                
                <button onclick="resetFilters()" class="btn btn-secondary">
                    <span class="btn-icon">↻</span>
                    Reset
                </button>
                
                <!-- ADD BUTTON - Available for all except Job Seekers -->
                <?php if (in_array($currentUserLevelID, [-1, 0, 1, 3, 4])): ?>
                <a href="/peso_jps/Employers2Add" class="btn btn-success">
                    <span class="btn-icon">+</span>
                    Add Employer
                </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Active Filters Display -->
        <div id="activeFilters" class="active-filters" style="display: none;">
            <span style="font-size: 0.8rem; color: var(--gray-500);">Active Filters:</span>
            <div class="filter-tags"></div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Employers Table -->
    <?php if (!empty($employersData)): ?>
    <div class="table-container">
        <table class="employers-table" id="employersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Business Information</th>
                    <th>Industry / Type</th>
                    <th>Contact Person</th>
                    <th>Location</th>
                    <th>Vacancies</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employersData as $employer): 
                    $employerType = GetEmployerType($employer['type']);
                    $officeType = GetOfficeType($employer['office']);
                    
                    // Check if this record belongs to current user (for Employer role)
                    $isOwnedByCurrentUser = ($employer['processed_by'] == $currentUserID);
                    $rowClass = ($currentUserLevelID == 3 && $isOwnedByCurrentUser) ? 'employer-owned-row' : '';
                    
                    // Check if user can modify this employer
                    $canModify = CanModifyEmployer($employer, $currentUserLevelID, $currentUserID);
                    
                    // Build search string
                    $searchString = strtolower(
                        ($employer['business'] ?? '') . ' ' . 
                        ($employer['trade'] ?? '') . ' ' . 
                        ($employer['tin'] ?? '') . ' ' . 
                        ($employer['contact_person'] ?? '') . ' ' . 
                        ($employer['contact_email'] ?? '') . ' ' . 
                        ($employer['contact_phone'] ?? '') . ' ' . 
                        ($employer['barangay'] ?? '') . ' ' . 
                        ($employer['city'] ?? '')
                    );
                ?>
                <tr class="employer-row <?php echo $rowClass; ?>" 
                    data-industry="<?php echo htmlspecialchars($employer['industry_name'] ?? ''); ?>"
                    data-type="<?php echo $employer['type']; ?>"
                    data-has-vacancies="<?php echo ($employer['total_vacancies'] > 0) ? 'true' : 'false'; ?>"
                    data-search="<?php echo htmlspecialchars($searchString); ?>">
                    
                    <td><strong>#<?php echo str_pad($employer['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                    
                    <td>
                        <div style="font-weight: 600; color: var(--gray-800); font-size: 1rem;">
                            <?php echo htmlspecialchars($employer['business'] ?? 'N/A'); ?>
                        </div>
                        <div style="font-size: 0.8rem; color: var(--gray-600); margin-top: 0.2rem;">
                            Trade: <?php echo htmlspecialchars($employer['trade'] ?? 'N/A'); ?>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--gray-500);">
                            TIN: <?php echo htmlspecialchars($employer['tin'] ?? 'N/A'); ?>
                        </div>
                        <?php if (!empty($employer['office'])): ?>
                        <div style="font-size: 0.7rem; color: var(--gray-500); margin-top: 0.2rem;">
                            📍 <?php echo $officeType; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Show "Your Company" badge for Employer viewing own record -->
                        <?php if ($currentUserLevelID == 3 && $isOwnedByCurrentUser): ?>
                        <div style="font-size: 0.7rem; color: #8b5cf6; font-weight: 600; margin-top: 0.25rem;">
                            ⭐ Your Company
                        </div>
                        <?php endif; ?>
                    </td>
                    
                    <td>
                        <?php if (!empty($employer['industry_name'])): ?>
                        <span class="industry-badge">
                            <?php echo htmlspecialchars($employer['industry_name']); ?>
                        </span>
                        <?php else: ?>
                        <span class="industry-badge" style="background: var(--gray-400);">No Industry</span>
                        <?php endif; ?>
                        <div class="type-badge">
                            <?php echo $employerType; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div class="contact-info">
                            <?php if (!empty($employer['contact_person'])): ?>
                            <div class="contact-info-item">
                                <span>👤</span>
                                <?php echo htmlspecialchars($employer['contact_person']); ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($employer['contact_phone'])): ?>
                            <div class="contact-info-item">
                                <span>📞</span>
                                <?php echo htmlspecialchars($employer['contact_phone']); ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($employer['contact_email'])): ?>
                            <div class="contact-info-item">
                                <span>✉️</span>
                                <?php echo htmlspecialchars($employer['contact_email']); ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (empty($employer['contact_person']) && empty($employer['contact_phone']) && empty($employer['contact_email'])): ?>
                            <span style="color: var(--gray-400);">No contact info</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div class="location-text">
                            <?php echo htmlspecialchars($employer['barangay'] ?? 'N/A'); ?>
                        </div>
                        <div class="location-detail">
                            <?php echo htmlspecialchars($employer['city'] ?? 'N/A'); ?>
                            <?php if (!empty($employer['province'])): ?>
                            , <?php echo htmlspecialchars($employer['province']); ?>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                            <?php if ($employer['active_vacancies'] > 0): ?>
                            <span class="vacancy-badge active" title="Active Vacancies">
                                <?php echo $employer['active_vacancies']; ?> Active
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($employer['total_vacancies'] > 0): ?>
                            <span class="vacancy-badge total" title="Total Vacancies">
                                <?php echo $employer['total_vacancies']; ?> Total
                            </span>
                            <?php else: ?>
                            <span class="vacancy-badge" style="background: var(--gray-200);">No Vacancies</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($employer['processed_by_name']) && in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
                        <div style="font-size: 0.65rem; color: var(--gray-400); margin-top: 0.5rem;">
                            Processed by: <?php echo htmlspecialchars($employer['processed_by_name']); ?>
                        </div>
                        <?php endif; ?>
                    </td>
                    
                    <td>
                        <div class="action-buttons">
                            <!-- VIEW BUTTON - Everyone can view -->
                            <a href="/peso_jps/Employers2View/<?php echo $employer['id']; ?>" class="btn-action btn-view" title="View Details">
                                <span>👁️</span> View
                            </a>
                            
                            <!-- EDIT BUTTON - Only if can modify -->
                            <?php if ($canModify): ?>
                            <a href="/peso_jps/Employers2Edit/<?php echo $employer['id']; ?>" class="btn-action btn-edit" title="Edit">
                                <span>✏️</span> Edit
                            </a>
                            <?php endif; ?>
                            
                            <!-- VACANCIES BUTTON - Everyone can see jobs -->
                            <a href="/peso_jps/vacancieslist?employer_id=<?php echo $employer['id']; ?>" class="btn-action btn-vacancies" title="View Vacancies">
                                <span>📋</span> Jobs
                            </a>
                            
                            <!-- DELETE BUTTON - Only Admin/Staff can delete, Employers cannot delete -->
                            <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4]) && $canModify): ?>
                            <a href="javascript:void(0);" 
                               class="btn-action btn-delete" 
                               title="Delete"
                               onclick="confirmDelete(<?php echo $employer['id']; ?>, '<?php echo addslashes($employer['business'] ?? 'Unknown'); ?>', <?php echo $employer['total_vacancies']; ?>)">
                                <span>🗑️</span> 
                            </a>
                            <?php endif; ?>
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
        <div class="empty-icon">🏢</div>
        <h3>No Employers Found</h3>
        <p>
            <?php if ($currentUserLevelID == 3): ?>
            You haven't added your company information yet. Click "Add Employer" to get started.
            <?php else: ?>
            No employers match your current filters.
            <?php endif; ?>
        </p>
        
        <?php if (in_array($currentUserLevelID, [-1, 0, 1, 3, 4])): ?>
        <a href="/peso_jps/Employers2Add" class="btn btn-success" style="margin-top: 1rem;">
            <span class="btn-icon">+</span>
            Add Employer
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<script>
// ===== FILTER FUNCTIONALITY =====
let searchTimeout;

function performSearch() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;
    
    const searchTerm = searchInput.value.toLowerCase().trim();
    const industryFilter = document.getElementById('industryFilter')?.value || '';
    const typeFilter = document.getElementById('typeFilter')?.value || '';
    const vacancyFilter = document.getElementById('vacancyFilter')?.value || '';
    
    const rows = document.querySelectorAll('.employer-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const matchesSearch = searchTerm === '' || row.dataset.search.includes(searchTerm);
        const matchesIndustry = !industryFilter || row.dataset.industry.toLowerCase().includes(industryFilter.toLowerCase());
        const matchesType = !typeFilter || row.dataset.type === typeFilter;
        
        let matchesVacancy = true;
        if (vacancyFilter === 'with') {
            matchesVacancy = row.dataset.hasVacancies === 'true';
        } else if (vacancyFilter === 'without') {
            matchesVacancy = row.dataset.hasVacancies === 'false';
        }
        
        if (matchesSearch && matchesIndustry && matchesType && matchesVacancy) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update active filters display
    updateActiveFilters(searchTerm, industryFilter, typeFilter, vacancyFilter);
    
    // Show/hide no results message
    const tableContainer = document.querySelector('.table-container');
    const noResultsMsg = document.querySelector('.no-results-message');
    
    if (visibleCount === 0 && rows.length > 0) {
        if (!noResultsMsg && tableContainer) {
            const message = document.createElement('div');
            message.className = 'empty-state no-results-message';
            message.innerHTML = `
                <div class="empty-icon">🔍</div>
                <h3>No Results Found</h3>
                <p>No employers match your search criteria.</p>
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

function updateActiveFilters(searchTerm, industryFilter, typeFilter, vacancyFilter) {
    const activeFiltersDiv = document.getElementById('activeFilters');
    if (!activeFiltersDiv) return;
    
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
    
    if (industryFilter) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--info); color: white;">
                <span>🏭 ${industryFilter}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('industryFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (typeFilter) {
        hasActiveFilters = true;
        const typeLabels = {
            '1': '🏭 Private',
            '2': '🏛️ Government',
            '3': '🤝 Non-Profit',
            '4': '👤 Sole Prop',
            '5': '👥 Partnership',
            '6': '📊 Corporation'
        };
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--secondary); color: white;">
                <span>${typeLabels[typeFilter] || 'Type ' + typeFilter}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('typeFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (vacancyFilter) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--warning); color: white;">
                <span>${vacancyFilter === 'with' ? '✅ With Vacancies' : '❌ No Vacancies'}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('vacancyFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    activeFiltersDiv.style.display = hasActiveFilters ? 'block' : 'none';
}

function resetFilters() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.value = '';
    
    const industryFilter = document.getElementById('industryFilter');
    if (industryFilter) industryFilter.value = '';
    
    const typeFilter = document.getElementById('typeFilter');
    if (typeFilter) typeFilter.value = '';
    
    const vacancyFilter = document.getElementById('vacancyFilter');
    if (vacancyFilter) vacancyFilter.value = '';
    
    const rows = document.querySelectorAll('.employer-row');
    rows.forEach(row => {
        row.style.display = '';
    });
    
    const noResultsMsg = document.querySelector('.no-results-message');
    if (noResultsMsg) noResultsMsg.remove();
    
    const activeFiltersDiv = document.getElementById('activeFilters');
    if (activeFiltersDiv) activeFiltersDiv.style.display = 'none';
    
    if (searchInput) searchInput.focus();
}

// ===== SWEET ALERT DELETE CONFIRMATION =====
function confirmDelete(employerId, businessName, vacancyCount) {
    let warningMessage = '';
    if (vacancyCount > 0) {
        warningMessage = `<p style="color: #dc3545; font-weight: bold; margin: 10px 0;">
            ⚠️ This employer has ${vacancyCount} active job vacancies!
        </p>`;
    }
    
    Swal.fire({
        title: 'Delete Employer?',
        html: `
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">🏢</div>
                <p style="font-size: 1rem; margin-bottom: 0.5rem; color: var(--gray-800);">
                    Are you sure you want to delete this employer?
                </p>
                <div style="background: var(--gray-100); padding: 0.75rem; border-radius: var(--radius-md); margin: 0.75rem 0;">
                    <div style="font-weight: 600; color: var(--danger); margin-bottom: 0.2rem;">
                        ${businessName}
                    </div>
                </div>
                ${warningMessage}
                <p style="font-size: 0.8rem; color: var(--gray-500);">
                    This action cannot be undone.
                </p>
            </div>
        `,
        icon: vacancyCount > 0 ? 'warning' : 'question',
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
                window.location.href = '/peso_jps/Employers2Delete/' + employerId;
            }, 500);
        }
    });
}

// ===== EVENT LISTENERS =====
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
    }
    
    const industryFilter = document.getElementById('industryFilter');
    if (industryFilter) industryFilter.addEventListener('change', performSearch);
    
    const typeFilter = document.getElementById('typeFilter');
    if (typeFilter) typeFilter.addEventListener('change', performSearch);
    
    const vacancyFilter = document.getElementById('vacancyFilter');
    if (vacancyFilter) vacancyFilter.addEventListener('change', performSearch);
    
    // Keyboard shortcut: Ctrl+F to focus search
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            const searchInput = document.getElementById('searchInput');
            if (searchInput) searchInput.focus();
        }
        
        if (e.key === 'Escape') {
            const searchInput = document.getElementById('searchInput');
            if (searchInput && document.activeElement === searchInput) {
                searchInput.value = '';
                performSearch();
            }
        }
    });
});
</script>
<?= GetDebugMessage() ?>
