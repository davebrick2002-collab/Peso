<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Applicants = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Custom Template para sa Applicants Page - Professional Version
// Ilagay ito sa Table-Specific > Custom Template > List Page > Content

if (!function_exists('GetApplicantsData')) {
    function GetApplicantsData() {
        global $CurrentUser, $Security;
        
        // Optimized query with better performance
        $sql = "SELECT 
                    a.*,
                    CONCAT(
                        TRIM(a.fname), ' ', 
                        IF(a.mname != '', CONCAT(LEFT(a.mname, 1), '. '), ''),
                        TRIM(a.lname), 
                        IF(a.suffix != '', CONCAT(' ', a.suffix), '')
                    ) as full_name,
                    TIMESTAMPDIFF(YEAR, a.birthday, CURDATE()) as age,
                    TIMESTAMPDIFF(DAY, a.created_at, CURDATE()) as days_registered,
                    u.name as processed_by_name,
                    (SELECT COUNT(*) FROM applications WHERE applicant_id = a.id) as total_applications,
                    (SELECT COUNT(*) FROM applicant_documents WHERE applicant_id = a.id) as total_documents
                FROM applicants a
                LEFT JOIN users u ON a.processed_by = u.id
                WHERE a.deleted_at IS NULL
                ORDER BY a.created_at DESC, a.id DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to get applicant status badges with enhanced styling
if (!function_exists('GetApplicantStatusBadges')) {
    function GetApplicantStatusBadges($applicant) {
        $statuses = [];
        
        $statusConfig = [
            'is_working' => ['class' => 'badge-working', 'icon' => 'briefcase-outline', 'label' => 'Working'],
            'is_student' => ['class' => 'badge-student', 'icon' => 'school-outline', 'label' => 'Student'],
            'is_overseas' => ['class' => 'badge-overseas', 'icon' => 'airplane-outline', 'label' => 'Overseas'],
            'is_4ps' => ['class' => 'badge-4ps', 'icon' => 'home-outline', 'label' => '4Ps'],
            'is_spes' => ['class' => 'badge-spes', 'icon' => 'star-outline', 'label' => 'SPES'],
            'is_shortlisted' => ['class' => 'badge-shortlisted', 'icon' => 'checkmark-outline', 'label' => 'Shortlisted'],
            'is_blacklisted' => ['class' => 'badge-blacklisted', 'icon' => 'close-outline', 'label' => 'Blacklisted'],
            'is_jobstart' => ['class' => 'badge-jobstart', 'icon' => 'rocket-outline', 'label' => 'Job Start']
        ];
        
        foreach ($statusConfig as $field => $config) {
            if (isset($applicant[$field]) && $applicant[$field] == 1) {
                $statuses[] = sprintf(
                    '<span class="status-badge %s" title="%s"><ion-icon name="%s"></ion-icon> <span>%s</span></span>',
                    $config['class'],
                    $config['label'],
                    $config['icon'],
                    $config['label']
                );
            }
        }
        
        return implode(' ', $statuses);
    }
}

// Enhanced availability status
if (!function_exists('GetAvailabilityStatus')) {
    function GetAvailabilityStatus($applicant) {
        if ($applicant['is_available'] == 1) {
            return '<span class="status-indicator status-available"><span class="status-dot"></span> Available Now</span>';
        }
        return '<span class="status-indicator status-unavailable"><span class="status-dot"></span> Not Available</span>';
    }
}

// Enhanced user badge function
if (!function_exists('GetUserBadge')) {
    function GetUserBadge($isSuperAdmin, $isDefaultAdmin, $isStaff) {
        if ($isSuperAdmin) {
            return ['class' => 'badge-super-admin', 'icon' => 'shield-checkmark-outline', 'label' => 'Super Administrator'];
        } elseif ($isDefaultAdmin) {
            return ['class' => 'badge-admin', 'icon' => 'flash-outline', 'label' => 'Administrator'];
        } elseif ($isStaff) {
            return ['class' => 'badge-staff', 'icon' => 'person-outline', 'label' => 'Staff'];
        }
        return ['class' => 'badge-user', 'icon' => 'ellipse-outline', 'label' => 'User'];
    }
}

// Ionicons for better icons
echo '<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>';
echo '<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>';

// SweetAlert2 CSS at JS
echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Get current user info
global $CurrentUser, $Security;
$currentUserLevelID = $Security->currentUserLevelID();
$isSuperAdmin = ($currentUserLevelID == -1);
$isDefaultAdmin = ($currentUserLevelID == 0);
$isStaff = ($currentUserLevelID == 1);

$userBadge = GetUserBadge($isSuperAdmin, $isDefaultAdmin, $isStaff);

// Get applicants data
$applicantsData = GetApplicantsData();
$totalApplicants = count($applicantsData);

// Calculate statistics efficiently
$stats = [
    'available' => 0,
    'working' => 0,
    'student' => 0,
    'overseas' => 0,
    'shortlisted' => 0,
    'blacklisted' => 0,
    'fourps' => 0,
    'spes' => 0,
    'jobstart' => 0,
    'new_this_week' => 0
];

$oneWeekAgo = date('Y-m-d H:i:s', strtotime('-7 days'));

foreach ($applicantsData as $applicant) {
    if ($applicant['is_available'] == 1) $stats['available']++;
    if ($applicant['is_working'] == 1) $stats['working']++;
    if ($applicant['is_student'] == 1) $stats['student']++;
    if ($applicant['is_overseas'] == 1) $stats['overseas']++;
    if ($applicant['is_shortlisted'] == 1) $stats['shortlisted']++;
    if ($applicant['is_blacklisted'] == 1) $stats['blacklisted']++;
    if ($applicant['is_4ps'] == 1) $stats['fourps']++;
    if ($applicant['is_spes'] == 1) $stats['spes']++;
    if ($applicant['is_jobstart'] == 1) $stats['jobstart']++;
    if (strtotime($applicant['created_at']) >= strtotime($oneWeekAgo)) $stats['new_this_week']++;
}
?>

<style>
/* ===== MODERN VARIABLES - Clean & Professional ===== */
:root {
    /* Primary Colors - Softer */
    --primary: #4f46e5;
    --primary-light: #818cf8;
    --primary-dark: #3730a3;
    --primary-bg: #eef2ff;
    
    /* Secondary Colors */
    --secondary: #0ea5e9;
    --secondary-light: #7dd3fc;
    --secondary-dark: #0369a1;
    --secondary-bg: #e0f2fe;
    
    /* Status Colors - Softer */
    --success: #10b981;
    --success-light: #d1fae5;
    --warning: #f59e0b;
    --warning-light: #fef3c7;
    --danger: #ef4444;
    --danger-light: #fee2e2;
    --info: #6366f1;
    --info-light: #e0e7ff;
    --purple: #8b5cf6;
    --purple-light: #ede9fe;
    
    /* Neutral Colors - Clean */
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-800: #1f2937;
    --gray-900: #111827;
    
    /* White & Background */
    --white: #ffffff;
    --background: #f8fafc;
    
    /* Shadows - Subtle */
    --shadow-xs: 0 1px 2px 0 rgb(0 0 0 / 0.02);
    --shadow-sm: 0 1px 3px 0 rgb(0 0 0 / 0.03), 0 1px 2px -1px rgb(0 0 0 / 0.02);
    --shadow-md: 0 4px 6px -2px rgb(0 0 0 / 0.03), 0 2px 4px -2px rgb(0 0 0 / 0.02);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.03), 0 4px 6px -4px rgb(0 0 0 / 0.02);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.03), 0 8px 10px -6px rgb(0 0 0 / 0.02);
    
    /* Border Radius - Consistent */
    --radius-xs: 0.25rem;
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    
    /* Transitions */
    --transition: all 0.15s ease;
}

/* ===== RESET & BASE ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: var(--background);
    color: var(--gray-700);
    line-height: 1.5;
}

/* ===== MAIN CONTAINER ===== */
.applicant-management-wrapper {
    max-width: 1440px;
    margin: 0 auto;
    padding: 1.5rem;
}

/* ===== HEADER SECTION ===== */
.applicant-header {
    background: var(--white);
    padding: 1.25rem 1.5rem;
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-sm);
}

.applicant-header h1 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.applicant-header h1::before {
    content: '';
    width: 4px;
    height: 24px;
    background: var(--primary);
    border-radius: var(--radius-xs);
}

/* ===== USER BADGE ===== */
.user-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 999px;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--gray-700);
}

.user-type-badge ion-icon {
    font-size: 1.1rem;
    color: var(--primary);
}

.user-type-badge.badge-super-admin ion-icon { color: var(--warning); }
.user-type-badge.badge-admin ion-icon { color: var(--info); }
.user-type-badge.badge-staff ion-icon { color: var(--success); }

/* ===== STATISTICS CARDS ===== */
.applicant-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-box {
    background: var(--white);
    padding: 1.25rem;
    border-radius: var(--radius-lg);
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-xs);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.stat-box:hover {
    border-color: var(--gray-300);
    box-shadow: var(--shadow-md);
}

.stat-box::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--primary-light), var(--secondary-light));
    opacity: 0;
    transition: var(--transition);
}

.stat-box:hover::after {
    opacity: 1;
}

.stat-icon {
    color: var(--gray-400);
    margin-bottom: 0.75rem;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.stat-icon ion-icon {
    font-size: 1.5rem;
    color: var(--primary);
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 600;
    color: var(--gray-900);
    line-height: 1.2;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

.stat-trend {
    position: absolute;
    top: 1rem;
    right: 1rem;
    font-size: 0.7rem;
    padding: 0.2rem 0.5rem;
    background: var(--success-light);
    color: var(--success);
    border-radius: 999px;
    font-weight: 500;
}

/* ===== FILTER SECTION ===== */
.filter-section {
    background: var(--white);
    padding: 1.25rem;
    border-radius: var(--radius-lg);
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-xs);
    margin-bottom: 1.5rem;
}

.filter-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-600);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filter-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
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
    display: flex;
    align-items: center;
    pointer-events: none;
}

.search-icon ion-icon {
    font-size: 1.1rem;
}

.search-input {
    width: 100%;
    height: 42px;
    padding: 0.5rem 1rem 0.5rem 2.75rem;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    transition: var(--transition);
    background: var(--gray-50);
}

.search-input:focus {
    outline: none;
    border-color: var(--primary);
    background: var(--white);
    box-shadow: 0 0 0 3px var(--primary-bg);
}

.filter-select {
    flex: 1;
    min-width: 140px;
    height: 42px;
    padding: 0.5rem 2rem 0.5rem 1rem;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    background: var(--gray-50);
    cursor: pointer;
    transition: var(--transition);
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 14px;
    color: var(--gray-700);
}

.filter-select:focus {
    outline: none;
    border-color: var(--primary);
    background-color: var(--white);
    box-shadow: 0 0 0 3px var(--primary-bg);
}

.filter-actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

/* ===== BUTTONS ===== */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    height: 42px;
    padding: 0 1.25rem;
    border-radius: var(--radius-md);
    font-weight: 500;
    font-size: 0.875rem;
    cursor: pointer;
    transition: var(--transition);
    border: 1px solid transparent;
    text-decoration: none;
    white-space: nowrap;
}

.btn-primary {
    background: var(--primary);
    color: var(--white);
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-secondary {
    background: var(--white);
    border-color: var(--gray-200);
    color: var(--gray-700);
}

.btn-secondary:hover {
    background: var(--gray-50);
    border-color: var(--gray-300);
}

.btn-success {
    background: var(--success);
    color: var(--white);
}

.btn-success:hover {
    background: #0b9f6e;
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-outline {
    background: transparent;
    border-color: var(--gray-200);
    color: var(--gray-600);
}

.btn-outline:hover {
    background: var(--gray-50);
    border-color: var(--gray-300);
}

.btn-sm {
    height: 36px;
    padding: 0 1rem;
    font-size: 0.8125rem;
}

.btn-icon {
    display: flex;
    align-items: center;
}

.btn-icon ion-icon {
    font-size: 1.1rem;
}

/* ===== APPLICANTS GRID ===== */
.applicants-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.5rem;
}

/* ===== APPLICANT CARD ===== */
.applicant-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-xs);
    overflow: hidden;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
}

.applicant-card:hover {
    border-color: var(--primary-light);
    box-shadow: var(--shadow-md);
}

/* Card Header */
.applicant-card-header {
    padding: 1rem 1.5rem;
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.applicant-fullname {
    font-weight: 600;
    font-size: 1rem;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.applicant-fullname ion-icon {
    color: var(--primary);
    font-size: 1.2rem;
}

.applicant-id {
    font-size: 0.7rem;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    background: var(--white);
    border-radius: 999px;
    color: var(--gray-500);
    border: 1px solid var(--gray-200);
}

/* Card Body */
.applicant-card-body {
    padding: 1.5rem;
    flex: 1;
}

/* Two Column Layout */
.two-col-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    margin-bottom: 1.25rem;
}

/* Info Sections */
.info-section {
    background: var(--gray-50);
    border-radius: var(--radius-md);
    padding: 1rem;
}

.section-title {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.025em;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.section-title ion-icon {
    font-size: 0.9rem;
    color: var(--primary);
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--gray-200);
}

.info-item:last-child {
    border-bottom: none;
}

.info-icon {
    color: var(--gray-400);
    min-width: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-icon ion-icon {
    font-size: 0.9rem;
}

.info-content {
    flex: 1;
}

.info-label {
    font-size: 0.65rem;
    color: var(--gray-500);
    margin-bottom: 0.125rem;
}

.info-value {
    font-size: 0.8125rem;
    font-weight: 500;
    color: var(--gray-800);
    line-height: 1.4;
}

.info-value a {
    color: var(--primary);
    text-decoration: none;
}

.info-value a:hover {
    text-decoration: underline;
}

/* Status Preview */
.status-preview-section {
    background: var(--gray-50);
    border-radius: var(--radius-md);
    padding: 1rem;
    cursor: pointer;
    transition: var(--transition);
    border: 1px solid transparent;
}

.status-preview-section:hover {
    background: var(--white);
    border-color: var(--primary-light);
    box-shadow: var(--shadow-sm);
}

.status-preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.status-preview-title {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--gray-600);
}

.status-preview-title ion-icon {
    font-size: 0.9rem;
    color: var(--primary);
}

.status-preview-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.375rem;
}

.status-preview-badge {
    font-size: 0.7rem;
    padding: 0.2rem 0.5rem;
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 0.2rem;
    color: var(--gray-600);
}

.status-preview-badge ion-icon {
    font-size: 0.7rem;
    color: var(--gray-500);
}

/* Card Footer */
.applicant-card-footer {
    padding: 1.25rem 1.5rem;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
}

/* Metrics */
.metrics {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.metric {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.5rem;
    background: var(--white);
    border-radius: var(--radius-sm);
    border: 1px solid var(--gray-200);
    font-size: 0.75rem;
    transition: var(--transition);
}

.metric:hover {
    background: var(--primary-bg);
    border-color: var(--primary-light);
}

.metric ion-icon {
    font-size: 0.875rem;
    color: var(--primary);
}

.metric-count {
    font-weight: 600;
    color: var(--gray-800);
}

.metric-label {
    color: var(--gray-500);
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.375rem;
    flex-wrap: wrap;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.25rem;
    padding: 0.5rem 0.75rem;
    border-radius: var(--radius-sm);
    font-weight: 500;
    font-size: 0.75rem;
    cursor: pointer;
    transition: var(--transition);
    border: 1px solid var(--gray-200);
    text-decoration: none;
    background: var(--white);
    color: var(--gray-700);
    flex: 1;
}

.btn-action:hover {
    background: var(--gray-100);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.btn-view {
    color: var(--primary);
}
.btn-view:hover {
    background: var(--primary-bg);
    border-color: var(--primary-light);
}

.btn-edit {
    color: var(--success);
}
.btn-edit:hover {
    background: var(--success-light);
    border-color: var(--success);
}

.btn-delete {
    color: var(--danger);
}
.btn-delete:hover {
    background: var(--danger-light);
    border-color: var(--danger);
}

.btn-more {
    color: var(--gray-500);
}
.btn-more:hover {
    background: var(--gray-200);
}

/* Dropdown */
.dropdown {
    position: relative;
    flex: 0 0 auto;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    margin-top: 0.25rem;
    min-width: 200px;
    background: var(--white);
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--gray-200);
    overflow: hidden;
    z-index: 1000;
    display: none;
}

.dropdown-menu.show {
    display: block;
    animation: slideIn 0.15s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    text-decoration: none;
    color: var(--gray-700);
    transition: var(--transition);
    font-size: 0.8125rem;
    border-bottom: 1px solid var(--gray-100);
    cursor: pointer;
}

.dropdown-item:last-child {
    border-bottom: none;
}

.dropdown-item:hover {
    background: var(--gray-50);
    color: var(--primary);
}

.dropdown-item ion-icon {
    font-size: 1rem;
    color: var(--gray-500);
}

.dropdown-item:hover ion-icon {
    color: var(--primary);
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.2rem 0.5rem;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 500;
    background: var(--white);
    border: 1px solid var(--gray-200);
    color: var(--gray-600);
}

.status-badge ion-icon {
    font-size: 0.7rem;
}

.badge-working ion-icon { color: var(--success); }
.badge-student ion-icon { color: var(--primary); }
.badge-overseas ion-icon { color: var(--warning); }
.badge-4ps ion-icon { color: var(--purple); }
.badge-spes ion-icon { color: #ec4899; }
.badge-shortlisted ion-icon { color: var(--warning); }
.badge-blacklisted ion-icon { color: var(--danger); }
.badge-jobstart ion-icon { color: var(--success); }

/* Status Indicator */
.status-indicator {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.5rem;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 500;
    background: var(--gray-100);
}

.status-dot {
    width: 0.375rem;
    height: 0.375rem;
    border-radius: 50%;
    background: currentColor;
}

.status-available {
    background: var(--success-light);
    color: var(--success);
}

.status-unavailable {
    background: var(--danger-light);
    color: var(--danger);
}

/* ===== MODAL ===== */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(4px);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    padding: 1rem;
}

.status-modal {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-xl);
    width: 100%;
    max-width: 500px;
    max-height: 85vh;
    overflow: hidden;
    animation: modalIn 0.2s ease;
}

@keyframes modalIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.modal-header {
    padding: 1.25rem 1.5rem;
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-title {
    font-weight: 600;
    font-size: 1rem;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-title ion-icon {
    color: var(--primary);
    font-size: 1.2rem;
}

.modal-close {
    background: transparent;
    border: none;
    color: var(--gray-400);
    cursor: pointer;
    width: 2rem;
    height: 2rem;
    border-radius: 999px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
}

.modal-close:hover {
    background: var(--gray-200);
    color: var(--gray-600);
}

.modal-close ion-icon {
    font-size: 1.2rem;
}

.modal-body {
    padding: 1.5rem;
    overflow-y: auto;
    max-height: calc(85vh - 120px);
}

.modal-section {
    margin-bottom: 1.5rem;
}

.modal-section:last-child {
    margin-bottom: 0;
}

.modal-section-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-600);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--gray-200);
}

.modal-section-title ion-icon {
    color: var(--primary);
    font-size: 1rem;
}

.status-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem;
    background: var(--gray-50);
    border-radius: var(--radius-md);
    border-left: 3px solid var(--gray-300);
    transition: var(--transition);
}

.status-item.active {
    border-left-color: var(--success);
    background: var(--success-light);
}

.status-item.inactive {
    opacity: 0.7;
}

.status-icon {
    font-size: 1.25rem;
    min-width: 2rem;
    text-align: center;
}

.status-details {
    flex: 1;
}

.status-name {
    font-weight: 600;
    font-size: 0.8125rem;
    color: var(--gray-800);
    margin-bottom: 0.125rem;
}

.status-description {
    font-size: 0.7rem;
    color: var(--gray-500);
}

.status-badge-modal {
    font-size: 0.7rem;
    padding: 0.2rem 0.5rem;
    border-radius: 999px;
    font-weight: 500;
}

.status-badge-modal.active {
    background: var(--white);
    color: var(--success);
}

.status-badge-modal.inactive {
    background: var(--gray-200);
    color: var(--gray-500);
}

.modal-footer {
    padding: 1rem 1.5rem;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    display: flex;
    justify-content: flex-end;
}

/* ===== EMPTY STATE ===== */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow-sm);
}

.empty-icon {
    color: var(--gray-300);
    font-size: 3rem;
    margin-bottom: 1rem;
    display: flex;
    justify-content: center;
}

.empty-icon ion-icon {
    font-size: 3rem;
}

.empty-state h3 {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: var(--gray-500);
    margin-bottom: 1.5rem;
    font-size: 0.875rem;
}

/* ===== ACTIVE FILTERS ===== */
.active-filters {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--gray-200);
}

.filter-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.5rem;
    background: var(--primary-bg);
    color: var(--primary-dark);
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 500;
}

.filter-tag ion-icon {
    font-size: 0.875rem;
    cursor: pointer;
    color: var(--primary);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .applicant-management-wrapper {
        padding: 1rem;
    }
    
    .applicant-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
    
    .filter-grid {
        flex-direction: column;
    }
    
    .search-wrapper,
    .filter-select,
    .filter-actions {
        width: 100%;
    }
    
    .applicants-grid {
        grid-template-columns: 1fr;
    }
    
    .two-col-layout {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .action-buttons {
        flex-wrap: wrap;
    }
    
    .btn-action {
        flex: 1 1 calc(50% - 0.2rem);
    }
}

@media (max-width: 480px) {
    .applicant-stats {
        grid-template-columns: 1fr 1fr;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .applicant-card-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .applicant-id {
        align-self: flex-start;
    }
}
</style>

<div class="applicant-management-wrapper">
    <!-- Header Section -->
    <div class="applicant-header">
        <h1>
            <ion-icon name="people-outline"></ion-icon>
            Applicants
        </h1>
        <span class="user-type-badge <?php echo $userBadge['class']; ?>">
            <ion-icon name="<?php echo $userBadge['icon']; ?>"></ion-icon>
            <?php echo $userBadge['label']; ?>
        </span>
    </div>
    
    <!-- Statistics Cards -->
    <div class="applicant-stats">
        <div class="stat-box">
            <div class="stat-icon">
                <ion-icon name="people-outline"></ion-icon>
            </div>
            <div class="stat-number"><?php echo number_format($totalApplicants); ?></div>
            <div class="stat-label">Total Applicants</div>
            <?php if ($stats['new_this_week'] > 0): ?>
            <span class="stat-trend">+<?php echo $stats['new_this_week']; ?> new</span>
            <?php endif; ?>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
            </div>
            <div class="stat-number"><?php echo $stats['available']; ?></div>
            <div class="stat-label">Available</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">
                <ion-icon name="briefcase-outline"></ion-icon>
            </div>
            <div class="stat-number"><?php echo $stats['working']; ?></div>
            <div class="stat-label">Working</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">
                <ion-icon name="school-outline"></ion-icon>
            </div>
            <div class="stat-number"><?php echo $stats['student']; ?></div>
            <div class="stat-label">Students</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">
                <ion-icon name="star-outline"></ion-icon>
            </div>
            <div class="stat-number"><?php echo $stats['shortlisted']; ?></div>
            <div class="stat-label">Shortlisted</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">
                <ion-icon name="rocket-outline"></ion-icon>
            </div>
            <div class="stat-number"><?php echo $stats['jobstart']; ?></div>
            <div class="stat-label">Job Start</div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-title">
            <ion-icon name="funnel-outline"></ion-icon>
            Filter Applicants
        </div>
        <div class="filter-grid">
            <div class="search-wrapper">
                <span class="search-icon">
                    <ion-icon name="search-outline"></ion-icon>
                </span>
                <input type="text" 
                       id="searchInput" 
                       class="search-input" 
                       placeholder="Search name, phone, email..."
                       autocomplete="off">
            </div>
            
            <select id="statusFilter" class="filter-select">
                <option value="">All Status</option>
                <option value="working">Working</option>
                <option value="student">Student</option>
                <option value="overseas">Overseas</option>
                <option value="shortlisted">Shortlisted</option>
                <option value="blacklisted">Blacklisted</option>
                <option value="4ps">4Ps</option>
                <option value="spes">SPES</option>
                <option value="jobstart">Job Start</option>
            </select>
            
            <select id="availabilityFilter" class="filter-select">
                <option value="">All Availability</option>
                <option value="available">Available</option>
                <option value="not-available">Not Available</option>
            </select>
            
            <div class="filter-actions">
                <button onclick="performSearch()" class="btn btn-primary">
                    <span class="btn-icon"><ion-icon name="search-outline"></ion-icon></span>
                    Search
                </button>
                
                <button onclick="resetFilters()" class="btn btn-outline">
                    <span class="btn-icon"><ion-icon name="refresh-outline"></ion-icon></span>
                    Reset
                </button>
                
                <a href="Applicants2Add" class="btn btn-success">
                    <span class="btn-icon"><ion-icon name="add-outline"></ion-icon></span>
                    Add
                </a>
            </div>
        </div>
        
        <!-- Active Filters -->
        <div id="activeFilters" class="active-filters" style="display: none;">
            <div class="filter-tags" id="filterTags"></div>
        </div>
    </div>
    
    <!-- Applicants Grid -->
    <?php if (!empty($applicantsData)): ?>
    <div class="applicants-grid" id="applicantsGrid">
        <?php foreach ($applicantsData as $applicant): 
            $fullName = $applicant['full_name'];
            $age = $applicant['age'];
            $phone = htmlspecialchars($applicant['phone'] ?? 'N/A');
            $email = htmlspecialchars($applicant['email'] ?? 'N/A');
            $address = trim(
                ($applicant['street'] ? htmlspecialchars($applicant['street']) . ', ' : '') . 
                ($applicant['barangay'] ? htmlspecialchars($applicant['barangay']) . ', ' : '') . 
                ($applicant['city'] ? htmlspecialchars($applicant['city']) : '')
            ) ?: 'Address not specified';
            
            $sex = htmlspecialchars($applicant['sex'] ?? 'N/A');
            $civil = htmlspecialchars($applicant['civil'] ?? 'N/A');
            $birthday = !empty($applicant['birthday']) ? date('M d, Y', strtotime($applicant['birthday'])) : 'N/A';
            
            $statusBadges = GetApplicantStatusBadges($applicant);
            $availabilityStatus = GetAvailabilityStatus($applicant);
            $totalApplications = $applicant['total_applications'] ?: 0;
            $totalDocuments = $applicant['total_documents'] ?: 0;
            
            // Search data
            $searchData = strtolower($fullName . ' ' . $phone . ' ' . $email . ' ' . $address);
            $statusData = [];
            if ($applicant['is_working'] == 1) $statusData[] = 'working';
            if ($applicant['is_student'] == 1) $statusData[] = 'student';
            if ($applicant['is_overseas'] == 1) $statusData[] = 'overseas';
            if ($applicant['is_shortlisted'] == 1) $statusData[] = 'shortlisted';
            if ($applicant['is_blacklisted'] == 1) $statusData[] = 'blacklisted';
            if ($applicant['is_4ps'] == 1) $statusData[] = '4ps';
            if ($applicant['is_spes'] == 1) $statusData[] = 'spes';
            if ($applicant['is_jobstart'] == 1) $statusData[] = 'jobstart';
        ?>
        <div class="applicant-card" 
             data-id="<?php echo $applicant['id']; ?>"
             data-search="<?php echo htmlspecialchars($searchData); ?>"
             data-status="<?php echo implode(' ', $statusData); ?>"
             data-availability="<?php echo $applicant['is_available'] == 1 ? 'available' : 'not-available'; ?>">
            
            <div class="applicant-card-header">
                <div class="applicant-fullname">
                    <ion-icon name="person-circle-outline"></ion-icon>
                    <?php echo htmlspecialchars($fullName); ?>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div class="applicant-id">#<?php echo str_pad($applicant['id'], 6, '0', STR_PAD_LEFT); ?></div>
                    
                    <!-- Dropdown Button -->
                    <div class="dropdown">
                        <button class="btn-action btn-more" style="padding: 0.25rem 0.5rem;" onclick="toggleDropdown(this)" title="More Options">
                            <ion-icon name="ellipsis-horizontal"></ion-icon>
                        </button>
                        <div class="dropdown-menu">
                            <!-- Documents Section -->
                            <div style="padding: 0.5rem 1rem; background: var(--gray-100); font-size: 0.7rem; font-weight: 600; color: var(--gray-600);">
                                <ion-icon name="document-text-outline"></ion-icon> DOCUMENTS
                            </div>
                            <a href="ApplicantDocuments2List?showmaster=applicants2&fk_id=<?php echo $applicant['id']; ?>" 
                               class="dropdown-item">
                                <ion-icon name="folder-outline"></ion-icon>
                                View Documents (<?php echo $totalDocuments; ?>)
                            </a>
                            
                            <div style="height: 1px; background: var(--gray-200); margin: 0.25rem 0;"></div>
                            
                            <!-- Applications Section -->
                            <div style="padding: 0.5rem 1rem; background: var(--gray-100); font-size: 0.7rem; font-weight: 600; color: var(--gray-600);">
                                <ion-icon name="briefcase-outline"></ion-icon> APPLICATIONS
                            </div>
                            <a href="Applications2List?showmaster=applicants2&fk_id=<?php echo $applicant['id']; ?>" 
                               class="dropdown-item">
                                <ion-icon name="document-text-outline"></ion-icon>
                                View Applications (<?php echo $totalApplications; ?>)
                            </a>
                        </div>
                    </div>
                    <!-- End Dropdown -->
                </div>
            </div>

            <div class="applicant-card-body">
                <div class="two-col-layout">
                    <!-- Personal Info -->
                    <div class="info-section">
                        <div class="section-title">
                            <ion-icon name="person-outline"></ion-icon>
                            Personal
                        </div>
                        
                        <div class="info-item">
                            <span class="info-icon"><ion-icon name="calendar-outline"></ion-icon></span>
                            <div class="info-content">
                                <div class="info-label">Age</div>
                                <div class="info-value"><?php echo $age; ?> years</div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-icon"><ion-icon name="male-female-outline"></ion-icon></span>
                            <div class="info-content">
                                <div class="info-label">Sex</div>
                                <div class="info-value"><?php echo $sex; ?></div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-icon"><ion-icon name="heart-outline"></ion-icon></span>
                            <div class="info-content">
                                <div class="info-label">Civil Status</div>
                                <div class="info-value"><?php echo $civil; ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="info-section">
                        <div class="section-title">
                            <ion-icon name="call-outline"></ion-icon>
                            Contact
                        </div>
                        
                        <div class="info-item">
                            <span class="info-icon"><ion-icon name="call-outline"></ion-icon></span>
                            <div class="info-content">
                                <div class="info-label">Phone</div>
                                <div class="info-value"><?php echo $phone; ?></div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-icon"><ion-icon name="mail-outline"></ion-icon></span>
                            <div class="info-content">
                                <div class="info-label">Email</div>
                                <div class="info-value">
                                    <?php if ($email != 'N/A'): ?>
                                        <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                                    <?php else: ?>
                                        <?php echo $email; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-icon"><ion-icon name="location-outline"></ion-icon></span>
                            <div class="info-content">
                                <div class="info-label">Address</div>
                                <div class="info-value"><?php echo htmlspecialchars($address); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Preview -->
                <div class="status-preview-section" onclick="showStatusModal(<?php echo $applicant['id']; ?>)">
                    <div class="status-preview-header">
                        <div class="status-preview-title">
                            <ion-icon name="options-outline"></ion-icon>
                            Status Overview
                        </div>
                        <ion-icon name="chevron-forward-outline" style="color: var(--gray-400);"></ion-icon>
                    </div>
                    
                    <div class="status-preview-badges">
                        <?php 
                        if ($applicant['is_available'] == 1): 
                        ?>
                            <span class="status-preview-badge">
                                <ion-icon name="checkmark-circle" style="color: var(--success);"></ion-icon>
                                Available
                            </span>
                        <?php endif; ?>
                        
                        <?php 
                        $displayed = 0;
                        $statusFields = [
                            'is_working' => ['icon' => 'briefcase', 'label' => 'Working'],
                            'is_student' => ['icon' => 'school', 'label' => 'Student'],
                            'is_4ps' => ['icon' => 'home', 'label' => '4Ps'],
                            'is_spes' => ['icon' => 'star', 'label' => 'SPES']
                        ];
                        
                        foreach ($statusFields as $field => $config):
                            if ($applicant[$field] == 1 && $displayed < 2):
                                $displayed++;
                        ?>
                            <span class="status-preview-badge">
                                <ion-icon name="<?php echo $config['icon']; ?>-outline" style="color: var(--primary);"></ion-icon>
                                <?php echo $config['label']; ?>
                            </span>
                        <?php 
                            endif;
                        endforeach; 
                        
                        $totalActive = count(array_filter([
                            $applicant['is_working'],
                            $applicant['is_student'],
                            $applicant['is_overseas'],
                            $applicant['is_4ps'],
                            $applicant['is_spes'],
                            $applicant['is_shortlisted'],
                            $applicant['is_blacklisted'],
                            $applicant['is_jobstart']
                        ]));
                        
                        if ($totalActive > 3):
                        ?>
                            <span class="status-preview-badge">+<?php echo $totalActive - 3; ?> more</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="applicant-card-footer">
                <!-- Metrics -->
                <div class="metrics">
                    <?php if ($totalApplications > 0): ?>
                    <div class="metric">
                        <ion-icon name="document-text-outline"></ion-icon>
                        <span class="metric-count"><?php echo $totalApplications; ?></span>
                        <span class="metric-label">apps</span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($totalDocuments > 0): ?>
                    <div class="metric">
                        <ion-icon name="folder-outline"></ion-icon>
                        <span class="metric-count"><?php echo $totalDocuments; ?></span>
                        <span class="metric-label">docs</span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Actions -->
                <div class="action-buttons">
                    <a href="Applicants2View/<?php echo $applicant['id']; ?>" 
                       class="btn-action btn-view" title="View">
                        <ion-icon name="eye-outline"></ion-icon>
                        View
                    </a>
                    
                    <a href="Applicants2Edit/<?php echo $applicant['id']; ?>" 
                       class="btn-action btn-edit" title="Edit">
                        <ion-icon name="create-outline"></ion-icon>
                        Edit
                    </a>
                    
                    <a href="javascript:void(0);" 
                       class="btn-action btn-delete" title="Delete"
                       onclick="confirmDelete(<?php echo $applicant['id']; ?>, '<?php echo addslashes($fullName); ?>')">
                        <ion-icon name="trash-outline"></ion-icon>
                        Delete
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php else: ?>
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">
            <ion-icon name="people-outline"></ion-icon>
        </div>
        <h3>No applicants found</h3>
        <p>Get started by adding your first applicant</p>
        <a href="Applicants2Add" class="btn btn-success">
            <ion-icon name="add-outline"></ion-icon>
            Add Applicant
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Status Modal -->
<div id="statusModal" class="modal-overlay">
    <div class="status-modal">
        <div class="modal-header">
            <div class="modal-title">
                <ion-icon name="options-outline"></ion-icon>
                Applicant Status
            </div>
            <button class="modal-close" onclick="closeStatusModal()">
                <ion-icon name="close-outline"></ion-icon>
            </button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer">
            <button class="btn btn-outline btn-sm" onclick="closeStatusModal()">
                <ion-icon name="close-outline"></ion-icon>
                Close
            </button>
        </div>
    </div>
</div>

<script>
// ===== SEARCH & FILTER =====
let searchTimeout;

function performSearch() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('statusFilter').value;
    const availabilityFilter = document.getElementById('availabilityFilter').value;
    
    const cards = document.querySelectorAll('.applicant-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const matchesSearch = searchTerm === '' || card.dataset.search.includes(searchTerm);
        const matchesStatus = !statusFilter || card.dataset.status.includes(statusFilter);
        const matchesAvailability = !availabilityFilter || card.dataset.availability === availabilityFilter;
        
        if (matchesSearch && matchesStatus && matchesAvailability) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    updateActiveFilters(searchTerm, statusFilter, availabilityFilter);
    
    // No results message
    const noResultsMsg = document.querySelector('.no-results-message');
    if (visibleCount === 0 && cards.length > 0) {
        if (!noResultsMsg) {
            const message = document.createElement('div');
            message.className = 'empty-state no-results-message';
            message.innerHTML = `
                <div class="empty-icon"><ion-icon name="search-outline"></ion-icon></div>
                <h3>No results found</h3>
                <p>Try adjusting your filters</p>
                <button onclick="resetFilters()" class="btn btn-outline btn-sm">
                    <ion-icon name="refresh-outline"></ion-icon>
                    Reset Filters
                </button>
            `;
            document.querySelector('.applicants-grid').after(message);
        }
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
}

function updateActiveFilters(searchTerm, statusFilter, availabilityFilter) {
    const activeFiltersDiv = document.getElementById('activeFilters');
    const filterTags = document.getElementById('filterTags');
    filterTags.innerHTML = '';
    
    let hasFilters = false;
    
    if (searchTerm) {
        hasFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag">
                <ion-icon name="search-outline"></ion-icon>
                "${searchTerm}"
                <ion-icon name="close-outline" onclick="document.getElementById('searchInput').value=''; performSearch();"></ion-icon>
            </span>
        `;
    }
    
    if (statusFilter) {
        hasFilters = true;
        const labels = {
            'working': 'Working', 'student': 'Student', 'overseas': 'Overseas',
            'shortlisted': 'Shortlisted', 'blacklisted': 'Blacklisted',
            '4ps': '4Ps', 'spes': 'SPES', 'jobstart': 'Job Start'
        };
        filterTags.innerHTML += `
            <span class="filter-tag">
                <ion-icon name="pricetag-outline"></ion-icon>
                ${labels[statusFilter] || statusFilter}
                <ion-icon name="close-outline" onclick="document.getElementById('statusFilter').value=''; performSearch();"></ion-icon>
            </span>
        `;
    }
    
    if (availabilityFilter) {
        hasFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
                ${availabilityFilter === 'available' ? 'Available' : 'Not Available'}
                <ion-icon name="close-outline" onclick="document.getElementById('availabilityFilter').value=''; performSearch();"></ion-icon>
            </span>
        `;
    }
    
    activeFiltersDiv.style.display = hasFilters ? 'block' : 'none';
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('availabilityFilter').value = '';
    
    document.querySelectorAll('.applicant-card').forEach(card => {
        card.style.display = '';
    });
    
    document.querySelector('.no-results-message')?.remove();
    document.getElementById('activeFilters').style.display = 'none';
}

// ===== DELETE CONFIRMATION =====
function confirmDelete(applicantId, applicantName) {
    Swal.fire({
        title: 'Delete Applicant?',
        html: `
            <div style="text-align: center;">
                <p style="margin-bottom: 0.5rem;">Are you sure you want to delete</p>
                <p style="font-weight: 600; color: var(--danger);">${applicantName}</p>
                <p style="font-size: 0.875rem; color: var(--gray-500); margin-top: 0.5rem;">This action cannot be undone.</p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        customClass: {
            popup: 'swal-popup',
            confirmButton: 'swal-confirm-btn',
            cancelButton: 'swal-cancel-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'Applicants2Delete/' + applicantId;
        }
    });
}

// ===== DROPDOWN =====
function toggleDropdown(button) {
    // Close all other dropdowns first
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        if (menu !== button.closest('.dropdown').querySelector('.dropdown-menu')) {
            menu.classList.remove('show');
        }
    });
    
    // Toggle current dropdown
    const dropdown = button.closest('.dropdown').querySelector('.dropdown-menu');
    dropdown.classList.toggle('show');
    
    // Close when clicking outside
    if (dropdown.classList.contains('show')) {
        const closeDropdown = (e) => {
            if (!button.closest('.dropdown').contains(e.target)) {
                dropdown.classList.remove('show');
                document.removeEventListener('click', closeDropdown);
            }
        };
        
        // Use setTimeout to avoid immediate triggering
        setTimeout(() => {
            document.addEventListener('click', closeDropdown);
        }, 0);
    }
}

// ===== STATUS MODAL =====
function showStatusModal(applicantId) {
    const card = document.querySelector(`.applicant-card[data-id="${applicantId}"]`);
    if (!card) return;
    
    const name = card.querySelector('.applicant-fullname').textContent.trim();
    const statusData = card.dataset.status || '';
    const availability = card.dataset.availability || '';
    
    const statuses = [
        { id: 'available', icon: 'checkmark-circle', name: 'Available for Work', desc: 'Ready for employment', active: availability === 'available' },
        { id: 'working', icon: 'briefcase', name: 'Currently Working', desc: 'Presently employed', active: statusData.includes('working') },
        { id: 'student', icon: 'school', name: 'Student', desc: 'Currently enrolled', active: statusData.includes('student') },
        { id: 'overseas', icon: 'airplane', name: 'Overseas', desc: 'Working abroad', active: statusData.includes('overseas') },
        { id: '4ps', icon: 'home', name: '4Ps Beneficiary', desc: 'Pantawid Pamilya', active: statusData.includes('4ps') },
        { id: 'spes', icon: 'star', name: 'SPES', desc: 'Special Program', active: statusData.includes('spes') },
        { id: 'shortlisted', icon: 'checkmark-done', name: 'Shortlisted', desc: 'Selected for positions', active: statusData.includes('shortlisted') },
        { id: 'blacklisted', icon: 'close-circle', name: 'Blacklisted', desc: 'Restricted from hiring', active: statusData.includes('blacklisted') },
        { id: 'jobstart', icon: 'rocket', name: 'Job Start', desc: 'Recently hired', active: statusData.includes('jobstart') }
    ];
    
    let content = `
        <div class="modal-section">
            <div style="background: var(--gray-50); padding: 0.75rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-weight: 600;">${name}</div>
                    <div style="font-size: 0.75rem; color: var(--gray-500);">ID: #${String(applicantId).padStart(6, '0')}</div>
                </div>
            </div>
        </div>
        
        <div class="modal-section">
            <div class="modal-section-title">
                <ion-icon name="options-outline"></ion-icon>
                Status Details
            </div>
            <div class="status-list">
    `;
    
    statuses.forEach(status => {
        content += `
            <div class="status-item ${status.active ? 'active' : 'inactive'}">
                <div class="status-icon">
                    <ion-icon name="${status.icon}${status.active ? '' : '-outline'}" 
                              style="color: ${status.active ? 'var(--success)' : 'var(--gray-400)'};"></ion-icon>
                </div>
                <div class="status-details">
                    <div class="status-name">${status.name}</div>
                    <div class="status-description">${status.desc}</div>
                </div>
                <span class="status-badge-modal ${status.active ? 'active' : 'inactive'}">
                    ${status.active ? 'Active' : 'Inactive'}
                </span>
            </div>
        `;
    });
    
    content += `
            </div>
        </div>
        
        <div class="modal-section">
            <div class="modal-section-title">
                <ion-icon name="stats-chart-outline"></ion-icon>
                Summary
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                <div style="text-align: center; padding: 0.5rem; background: var(--gray-50); border-radius: var(--radius-md);">
                    <div style="font-weight: 600; color: var(--primary);">${statuses.filter(s => s.active).length}</div>
                    <div style="font-size: 0.7rem; color: var(--gray-500);">Active</div>
                </div>
                <div style="text-align: center; padding: 0.5rem; background: var(--gray-50); border-radius: var(--radius-md);">
                    <div style="font-weight: 600; color: var(--gray-600);">${statuses.length - statuses.filter(s => s.active).length}</div>
                    <div style="font-size: 0.7rem; color: var(--gray-500);">Inactive</div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('modalBody').innerHTML = content;
    document.getElementById('statusModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeStatusModal() {
    document.getElementById('statusModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// ===== EVENT LISTENERS =====
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 300);
    });
    
    document.getElementById('statusFilter').addEventListener('change', performSearch);
    document.getElementById('availabilityFilter').addEventListener('change', performSearch);
    
    document.getElementById('statusModal').addEventListener('click', function(e) {
        if (e.target === this) closeStatusModal();
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('statusModal').style.display === 'flex') {
            closeStatusModal();
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }
    });
});
</script>
<?= GetDebugMessage() ?>
