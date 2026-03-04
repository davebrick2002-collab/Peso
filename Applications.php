<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Applications = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Custom Template para sa Applications Page
// Ilagay sa Table-Specific > Custom File > Content

// Get current user info
global $CurrentUser, $Security, $Language;

$currentUserID = CurrentUserID();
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

// Function to get employer ID of current user (for Employer role)
if (!function_exists('GetCurrentUserEmployerId')) {
    function GetCurrentUserEmployerId($currentUserID) {
        $sql = "SELECT id, business FROM employers WHERE processed_by = " . (int)$currentUserID . " LIMIT 1";
        $result = ExecuteRow($sql);
        return $result;
    }
}

// Function to get employer's vacancy IDs (for Employer role)
if (!function_exists('GetEmployerVacancyIds')) {
    function GetEmployerVacancyIds($employerId) {
        if (!$employerId) return [];
        
        $sql = "SELECT id FROM vacancies WHERE employer_id = " . (int)$employerId;
        $results = ExecuteRows($sql);
        
        $ids = [];
        foreach ($results as $row) {
            $ids[] = $row['id'];
        }
        
        return $ids;
    }
}

// Check if user has access to applications page
$canAccess = false;
$accessMessage = '';

switch ($currentUserLevelID) {
    case -1: // Administrator
    case 0:  // Default Admin
    case 1:  // Staff
    case 4:  // TEST
        $canAccess = true;
        break;
        
    case 3: // Employer
        $canAccess = true; // Employers can access but only applications for their vacancies
        break;
        
    case 2: // Job Seeker
    case -2: // Anonymous
    default:
        $canAccess = false;
        $accessMessage = 'Job Seekers and Anonymous users cannot access Applications page.';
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
    return;
}

// Function to get applications data based on user role
if (!function_exists('GetApplicationsData')) {
    function GetApplicationsData($currentUserLevelID, $currentUserID) {
        
        // Get employer ID and vacancy IDs if current user is an Employer
        $employerData = null;
        $vacancyIds = [];
        
        if ($currentUserLevelID == 3) {
            $employerData = GetCurrentUserEmployerId($currentUserID);
            if ($employerData) {
                $vacancyIds = GetEmployerVacancyIds($employerData['id']);
            }
            
            // If no employer record or no vacancies, return empty
            if (empty($vacancyIds)) {
                return [];
            }
        }
        
        // Base query
        $sql = "SELECT 
                    app.*,
                    app.id as application_id,
                    app.application_code,
                    app.status as application_status,
                    app.created_at as application_date,
                    app.processed_by,
                    
                    -- Vacancy Information
                    v.id as vacancy_id,
                    v.job_title as vacancy_name,
                    v.job_type as vacancy_type,
                    v.slots as vacancy_slots,
                    v.deadline as vacancy_deadline,
                    v.status as vacancy_status,
                    
                    -- Employer Information
                    e.id as employer_id,
                    e.business as employer_name,
                    e.contact_person,
                    e.contact_phone as employer_phone,
                    e.contact_email as employer_email,
                    
                    -- Applicant Information
                    a.id as applicant_id,
                    CONCAT(
                        TRIM(a.fname), ' ', 
                        IF(a.mname != '' AND a.mname IS NOT NULL, CONCAT(LEFT(a.mname, 1), '. '), ''),
                        TRIM(a.lname), 
                        IF(a.suffix != '' AND a.suffix IS NOT NULL, CONCAT(' ', a.suffix), '')
                    ) as applicant_name,
                    a.email as applicant_email,
                    a.phone as applicant_phone,
                    a.is_available as applicant_available,
                    
                    -- Processed By Information
                    u.name as processed_by_name,
                    
                    -- Status Name
                    s.name as status_name,
                    
                    -- Additional Counts
                    (SELECT COUNT(*) FROM applications WHERE applicant_id = a.id) as total_applications_by_applicant,
                    (SELECT COUNT(*) FROM application_logs WHERE application_id = app.id) as total_logs
                    
                FROM applications app
                LEFT JOIN vacancies v ON app.vacancy_id = v.id
                LEFT JOIN employers e ON v.employer_id = e.id
                LEFT JOIN applicants a ON app.applicant_id = a.id
                LEFT JOIN users u ON app.processed_by = u.id
                LEFT JOIN application_status s ON app.status = s.id";
        
        // ROLE-BASED FILTERING
        switch ($currentUserLevelID) {
            case -1: // Administrator
            case 0:  // Default Admin
            case 1:  // Staff
            case 4:  // TEST
                // No filter, see all applications
                break;
                
            case 3: // Employer - can ONLY see applications for their vacancies
                if (!empty($vacancyIds)) {
                    $idsStr = implode(',', $vacancyIds);
                    $sql .= " WHERE app.vacancy_id IN ($idsStr)";
                } else {
                    return []; // No vacancies
                }
                break;
                
            default:
                return [];
        }
        
        $sql .= " ORDER BY app.created_at DESC, app.id DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to check if user can modify a specific application
if (!function_exists('CanModifyApplication')) {
    function CanModifyApplication($application, $currentUserLevelID, $currentUserID) {
        // Admin/Staff can modify all
        if (in_array($currentUserLevelID, [-1, 0, 1, 4])) {
            return true;
        }
        
        // Employers can only modify applications for their vacancies
        if ($currentUserLevelID == 3) {
            $employerData = GetCurrentUserEmployerId($currentUserID);
            if (!$employerData) return false;
            
            $vacancyIds = GetEmployerVacancyIds($employerData['id']);
            return in_array($application['vacancy_id'], $vacancyIds);
        }
        
        return false;
    }
}

// Function to get application status badge
if (!function_exists('GetApplicationStatusBadge')) {
    function GetApplicationStatusBadge($statusId, $statusName = '') {
        $statusConfig = [
            0 => ['bg' => '#FEF3C7', 'text' => '#92400E', 'icon' => '⏳', 'label' => 'Pending'],
            1 => ['bg' => '#DBEAFE', 'text' => '#1E40AF', 'icon' => '🔍', 'label' => 'For Screening'],
            2 => ['bg' => '#EDE9FE', 'text' => '#5B21B6', 'icon' => '✨', 'label' => 'Shortlisted'],
            3 => ['bg' => '#FCE7F3', 'text' => '#9D174D', 'icon' => '📅', 'label' => 'For Interview'],
            4 => ['bg' => '#D1FAE5', 'text' => '#065F46', 'icon' => '🎉', 'label' => 'Hired'],
            5 => ['bg' => '#FEE2E2', 'text' => '#991B1B', 'icon' => '❌', 'label' => 'Rejected'],
            6 => ['bg' => '#F3F4F6', 'text' => '#1F2937', 'icon' => '🚫', 'label' => 'Withdrawn'],
            7 => ['bg' => '#FFF3E0', 'text' => '#B45309', 'icon' => '⏸️', 'label' => 'On Hold']
        ];
        
        $statusId = intval($statusId);
        
        if (isset($statusConfig[$statusId])) {
            $config = $statusConfig[$statusId];
            return sprintf(
                '<span class="status-badge" style="background: %s; color: %s;">
                    <span class="badge-icon">%s</span> %s
                </span>',
                $config['bg'],
                $config['text'],
                $config['icon'],
                $config['label']
            );
        }
        
        return '<span class="status-badge" style="background: #F3F4F6; color: #4B5563;">Unknown</span>';
    }
}

// Function to get job type badge
if (!function_exists('GetJobTypeBadge')) {
    function GetJobTypeBadge($type) {
        if (empty($type)) return '';
        
        $typeConfig = [
            'full_time' => ['bg' => '#E0F2FE', 'text' => '#0369A1', 'icon' => '⌛', 'label' => 'Full Time'],
            'fulltime' => ['bg' => '#E0F2FE', 'text' => '#0369A1', 'icon' => '⌛', 'label' => 'Full Time'],
            'full-time' => ['bg' => '#E0F2FE', 'text' => '#0369A1', 'icon' => '⌛', 'label' => 'Full Time'],
            'part_time' => ['bg' => '#FEF9C3', 'text' => '#854D0E', 'icon' => '⏱️', 'label' => 'Part Time'],
            'parttime' => ['bg' => '#FEF9C3', 'text' => '#854D0E', 'icon' => '⏱️', 'label' => 'Part Time'],
            'part-time' => ['bg' => '#FEF9C3', 'text' => '#854D0E', 'icon' => '⏱️', 'label' => 'Part Time'],
            'contractual' => ['bg' => '#F3E8FF', 'text' => '#6B21A8', 'icon' => '📝', 'label' => 'Contractual'],
            'project' => ['bg' => '#FCE7F3', 'text' => '#9D174D', 'icon' => '📊', 'label' => 'Project Based'],
            'project_based' => ['bg' => '#FCE7F3', 'text' => '#9D174D', 'icon' => '📊', 'label' => 'Project Based'],
            'internship' => ['bg' => '#D1FAE5', 'text' => '#065F46', 'icon' => '🎓', 'label' => 'Internship'],
            'seasonal' => ['bg' => '#FFEDD5', 'text' => '#9A3412', 'icon' => '🌦️', 'label' => 'Seasonal'],
            'temporary' => ['bg' => '#F3F4F6', 'text' => '#4B5563', 'icon' => '📅', 'label' => 'Temporary'],
            'permanent' => ['bg' => '#DBEAFE', 'text' => '#1E40AF', 'icon' => '📌', 'label' => 'Permanent']
        ];
        
        $typeKey = strtolower(trim($type));
        
        if (isset($typeConfig[$typeKey])) {
            $config = $typeConfig[$typeKey];
            return sprintf(
                '<span class="type-badge" style="background: %s; color: %s;">
                    <span class="badge-icon">%s</span> %s
                </span>',
                $config['bg'],
                $config['text'],
                $config['icon'],
                $config['label']
            );
        }
        
        return sprintf(
            '<span class="type-badge" style="background: #F3F4F6; color: #4B5563;">%s</span>',
            htmlspecialchars($type)
        );
    }
}

// Function to format relative date
if (!function_exists('FormatRelativeDate')) {
    function FormatRelativeDate($dateString) {
        if (empty($dateString)) return 'N/A';
        
        $timestamp = strtotime($dateString);
        $now = time();
        $diff = $now - $timestamp;
        
        $seconds = $diff;
        $minutes = round($seconds / 60);
        $hours = round($seconds / 3600);
        $days = round($seconds / 86400);
        
        if ($seconds < 60) {
            return $seconds . ' seconds ago';
        } elseif ($minutes < 60) {
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
        } elseif ($hours < 24) {
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($days == 1) {
            return 'Yesterday';
        } elseif ($days < 7) {
            return $days . ' days ago';
        } elseif ($days < 30) {
            $weeks = floor($days / 7);
            return $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
        } else {
            return date('M d, Y', $timestamp);
        }
    }
}

// Function to format date
if (!function_exists('FormatDate')) {
    function FormatDate($dateString) {
        if (empty($dateString)) return 'N/A';
        return date('M d, Y', strtotime($dateString));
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

// Get current user info
$currentUserLevelID = $Security->currentUserLevelID();
$isSuperAdmin = ($currentUserLevelID == -1);
$isDefaultAdmin = ($currentUserLevelID == 0);
$isStaff = ($currentUserLevelID == 1);
$isEmployer = ($currentUserLevelID == 3);

// Get user badge function
if (!function_exists('GetUserBadge')) {
    function GetUserBadge($isSuperAdmin, $isDefaultAdmin, $isStaff, $isEmployer) {
        if ($isSuperAdmin) {
            return ['class' => 'badge-super-admin', 'icon' => '👑', 'label' => 'Super Administrator'];
        } elseif ($isDefaultAdmin) {
            return ['class' => 'badge-admin', 'icon' => '⚡', 'label' => 'Administrator'];
        } elseif ($isStaff) {
            return ['class' => 'badge-staff', 'icon' => '👤', 'label' => 'Staff'];
        } elseif ($isEmployer) {
            return ['class' => 'badge-employer', 'icon' => '🏢', 'label' => 'Employer'];
        }
        return ['class' => 'badge-user', 'icon' => '🔹', 'label' => 'User'];
    }
}

$userBadge = GetUserBadge($isSuperAdmin, $isDefaultAdmin, $isStaff, $isEmployer);

// Get applications data with role-based filtering
$applicationsData = GetApplicationsData($currentUserLevelID, $currentUserID);
$totalApplications = count($applicationsData);

// Get employer info for display
$employerData = null;
if ($isEmployer) {
    $employerData = GetCurrentUserEmployerId($currentUserID);
}

// Calculate statistics
$stats = [
    'pending' => 0, 'screening' => 0, 'shortlisted' => 0, 'interview' => 0,
    'hired' => 0, 'rejected' => 0, 'withdrawn' => 0, 'onhold' => 0,
    'today' => 0, 'this_week' => 0
];

$today = date('Y-m-d');
$weekAgo = date('Y-m-d', strtotime('-7 days'));

foreach ($applicationsData as $app) {
    $status = intval($app['application_status'] ?? 0);
    
    switch($status) {
        case 0: $stats['pending']++; break;
        case 1: $stats['screening']++; break;
        case 2: $stats['shortlisted']++; break;
        case 3: $stats['interview']++; break;
        case 4: $stats['hired']++; break;
        case 5: $stats['rejected']++; break;
        case 6: $stats['withdrawn']++; break;
        case 7: $stats['onhold']++; break;
    }
    
    $appDate = date('Y-m-d', strtotime($app['application_date'] ?? ''));
    if ($appDate == $today) $stats['today']++;
    if ($appDate >= $weekAgo) $stats['this_week']++;
}

$baseUrl = GetBaseUrl();
?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* ===== SAME THEME AS APPLICANTS PAGE ===== */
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
.application-management-wrapper {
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
.application-header {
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

.application-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
}

.application-header h1 {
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
    padding: 0.75rem 1.25rem;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 0.875rem;
    background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
    color: white;
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(255, 255, 255, 0.2);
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

/* ===== STATISTICS CARDS ===== */
.application-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-box {
    background: var(--lighter);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    border: 1px solid var(--gray-200);
    position: relative;
    overflow: hidden;
}

.stat-box:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
}

.stat-box::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(16, 185, 129, 0.1));
    opacity: 0;
    transition: var(--transition);
}

.stat-box:hover::after {
    opacity: 1;
}

.stat-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.stat-number {
    font-size: 2.25rem;
    font-weight: 700;
    color: var(--gray-800);
    line-height: 1.2;
    margin-bottom: 0.25rem;
    letter-spacing: -0.025em;
}

.stat-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.stat-trend {
    font-size: 0.75rem;
    margin-top: 0.5rem;
    padding: 0.25rem 0.5rem;
    background: var(--gray-100);
    border-radius: 9999px;
    display: inline-block;
}

/* ===== FILTER SECTION ===== */
.filter-section {
    background: var(--lighter);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    margin-bottom: 2rem;
    border: 1px solid var(--gray-200);
}

.filter-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    letter-spacing: -0.01em;
}

.filter-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
}

.search-wrapper {
    flex: 2;
    min-width: 300px;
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
    padding: 0.75rem 1rem 0.75rem 2.75rem;
    border: 2px solid var(--gray-200);
    border-radius: var(--radius-md);
    font-size: 0.95rem;
    transition: var(--transition);
    background: var(--light);
    height: 45px;
}

.search-input:focus {
    outline: none;
    border-color: var(--primary);
    background: var(--lighter);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.search-input::placeholder {
    color: var(--gray-400);
    font-size: 0.9rem;
}

.filter-select {
    flex: 1;
    min-width: 160px;
    padding: 0.75rem 2rem 0.75rem 1rem;
    border: 2px solid var(--gray-200);
    border-radius: var(--radius-md);
    font-size: 0.95rem;
    background: var(--light);
    cursor: pointer;
    transition: var(--transition);
    height: 45px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px;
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

.filter-select option {
    padding: 0.5rem;
    font-size: 0.95rem;
}

.filter-actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-wrap: wrap;
}

.btn {
    padding: 0 1.25rem;
    border: none;
    border-radius: var(--radius-md);
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    text-decoration: none;
    height: 45px;
    white-space: nowrap;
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

.btn-danger {
    background: var(--danger);
    color: white;
}

.btn-danger:hover {
    background: #dc2626;
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-icon {
    font-size: 1rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
}

/* Active Filters Display */
.active-filters {
    margin-top: 1.25rem;
    padding-top: 1rem;
    border-top: 1px solid var(--gray-200);
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.filter-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.filter-tag {
    background: var(--gray-100);
    padding: 0.4rem 1rem;
    border-radius: var(--radius-full);
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-700);
    border: 1px solid var(--gray-200);
    font-weight: 500;
}

.filter-tag-remove {
    cursor: pointer;
    font-size: 1.1rem;
    line-height: 1;
    opacity: 0.5;
    transition: opacity 0.2s;
    display: inline-flex;
    align-items: center;
}

.filter-tag-remove:hover {
    opacity: 1;
}

/* View Toggle */
.view-toggle {
    display: inline-flex;
    gap: 0.25rem;
    margin-top: 1.25rem;
    background: var(--gray-100);
    padding: 0.25rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--gray-200);
}

.view-toggle-btn {
    padding: 0.5rem 1.25rem;
    border: none;
    background: transparent;
    border-radius: var(--radius-sm);
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--gray-600);
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    white-space: nowrap;
}

.view-toggle-btn.active {
    background: var(--lighter);
    color: var(--primary);
    box-shadow: var(--shadow-sm);
}

.view-toggle-btn:hover:not(.active) {
    background: var(--gray-200);
    color: var(--gray-800);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .filter-grid {
        gap: 0.75rem;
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
    .filter-section {
        padding: 1.25rem;
    }
    
    .filter-select {
        flex: 100%;
    }
    
    .btn {
        flex: 1;
        padding: 0 1rem;
    }
    
    .view-toggle {
        width: 100%;
    }
    
    .view-toggle-btn {
        flex: 1;
        justify-content: center;
    }
}

/* ===== BUTTONS ===== */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.875rem 1.5rem;
    border-radius: var(--radius-md);
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    text-decoration: none;
    white-space: nowrap;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
    color: white;
    box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 12px -1px rgba(37, 99, 235, 0.3);
    color: white;
}

.btn-secondary {
    background: var(--gray-100);
    color: var(--gray-700);
    border: 1px solid var(--gray-300);
}

.btn-secondary:hover {
    background: var(--gray-200);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    color: var(--gray-800);
}

.btn-success {
    background: linear-gradient(135deg, var(--secondary) 0%, #34d399 100%);
    color: white;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 12px -1px rgba(16, 185, 129, 0.3);
    color: white;
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 12px -1px rgba(239, 68, 68, 0.3);
    color: white;
}

.btn-icon {
    font-size: 1.25rem;
}

/* ===== TABLE STYLES ===== */
.table-container {
    background: var(--lighter);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--gray-200);
    margin-bottom: 2rem;
    overflow-x: auto;
}

.applications-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9375rem;
    min-width: 1200px;
}

.applications-table th {
    background: linear-gradient(135deg, var(--gray-50), var(--gray-100));
    padding: 1rem 1.5rem;
    text-align: left;
    font-weight: 600;
    color: var(--gray-700);
    border-bottom: 2px solid var(--gray-200);
    white-space: nowrap;
    cursor: pointer;
    transition: var(--transition);
}

.applications-table th:hover {
    background: var(--gray-200);
    color: var(--primary);
}

.applications-table td {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--gray-200);
    color: var(--gray-600);
    vertical-align: middle;
}

.applications-table tr {
    transition: var(--transition);
}

.applications-table tbody tr:hover {
    background: var(--gray-50);
}

.applications-table tbody tr:last-child td {
    border-bottom: none;
}

/* ===== APPLICATION CODE ===== */
.application-code {
    font-family: 'Courier New', monospace;
    font-weight: 600;
    color: var(--primary);
    background: var(--gray-100);
    padding: 0.25rem 0.75rem;
    border-radius: var(--radius-sm);
    display: inline-block;
    font-size: 0.875rem;
    letter-spacing: -0.025em;
}

/* ===== VACANCY INFO ===== */
.vacancy-info {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.vacancy-name {
    font-weight: 600;
    color: var(--gray-800);
}

.vacancy-meta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

/* ===== TYPE BADGE ===== */
.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.5rem;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 500;
    white-space: nowrap;
}

/* ===== DEADLINE BADGE ===== */
.deadline-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.5rem;
    border-radius: var(--radius-sm);
    background: var(--gray-100);
    color: var(--gray-600);
    font-size: 0.75rem;
}

.deadline-urgent {
    background: #fee2e2;
    color: #dc2626;
    font-weight: 600;
}

/* ===== EMPLOYER INFO ===== */
.employer-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.employer-name {
    font-weight: 600;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.employer-contact {
    font-size: 0.75rem;
    color: var(--gray-500);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* ===== APPLICANT INFO ===== */
.applicant-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.applicant-name {
    font-weight: 600;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.applicant-available {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.125rem 0.5rem;
    border-radius: var(--radius-sm);
    font-size: 0.7rem;
    font-weight: 500;
    background: rgba(16, 185, 129, 0.1);
    color: var(--secondary-dark);
}

.applicant-unavailable {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
}

.applicant-contact {
    font-size: 0.75rem;
    color: var(--gray-500);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.contact-item {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

/* ===== STATUS BADGE ===== */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid transparent;
    white-space: nowrap;
}

.badge-icon {
    font-size: 0.875rem;
}

/* ===== PROCESSED BY ===== */
.processed-by {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.processed-by-avatar {
    width: 2.5rem;
    height: 2.5rem;
    background: linear-gradient(135deg, var(--primary-light), var(--info));
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1rem;
}

.processed-by-info {
    display: flex;
    flex-direction: column;
}

.processed-by-name {
    font-weight: 600;
    color: var(--gray-700);
}

.processed-by-date {
    font-size: 0.75rem;
    color: var(--gray-500);
}

/* ===== ACTION BUTTONS ===== */
.action-cell {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    align-items: center;
}

.btn-icon {
    width: 2.5rem;
    height: 2.5rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: var(--radius-md);
    border: 1px solid var(--gray-200);
    background: white;
    color: var(--gray-600);
    cursor: pointer;
    transition: var(--transition);
    font-size: 1.25rem;
    text-decoration: none;
}

.btn-icon:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.btn-icon.view:hover { background: var(--primary); }
.btn-icon.edit:hover { background: var(--secondary); }
.btn-icon.delete:hover { background: var(--danger); }
.btn-icon.more:hover { background: var(--info); }

/* ===== VIEW TOGGLE ===== */
.view-toggle {
    display: flex;
    gap: 0.5rem;
    background: var(--gray-100);
    padding: 0.25rem;
    border-radius: var(--radius-lg);
    margin-top: 1rem;
}

.view-toggle-btn {
    padding: 0.5rem 1rem;
    border: none;
    background: transparent;
    border-radius: var(--radius-md);
    cursor: pointer;
    font-weight: 500;
    color: var(--gray-600);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.view-toggle-btn.active {
    background: white;
    color: var(--primary);
    box-shadow: var(--shadow-sm);
}

/* ===== TIMELINE VIEW - UPDATED FOR 3 COLUMNS ===== */
.timeline-view {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-bottom: 2rem;
}

@media (max-width: 1200px) {
    .timeline-view {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .timeline-view {
        grid-template-columns: 1fr;
    }
}

.timeline-card {
    background: var(--lighter);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    border: 1px solid var(--gray-200);
    overflow: hidden;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    position: relative;
}

.timeline-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-light);
}

.timeline-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    opacity: 0;
    transition: var(--transition);
}

.timeline-card:hover::before {
    opacity: 1;
}

.timeline-header {
    background: linear-gradient(135deg, var(--gray-800) 0%, var(--gray-700) 100%);
    padding: 1.25rem 1.5rem;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--gray-600);
}

.timeline-header .application-code {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    font-size: 0.875rem;
}

.timeline-header span:last-child {
    font-size: 0.75rem;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
}

.timeline-body {
    padding: 1.5rem;
    flex: 1;
}

.timeline-info-grid {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 1rem;
}

.timeline-info-item {
    display: flex;
    gap: 0.75rem;
    padding: 0.5rem 0;
    border-bottom: 1px dashed var(--gray-200);
}

.timeline-info-item:last-child {
    border-bottom: none;
}

.timeline-icon {
    width: 2rem;
    height: 2rem;
    background: var(--gray-100);
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-600);
    font-size: 1rem;
    flex-shrink: 0;
}

.timeline-content {
    flex: 1;
    min-width: 0;
}

.timeline-label {
    font-size: 0.7rem;
    color: var(--gray-500);
    margin-bottom: 0.125rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.timeline-value {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.875rem;
    word-break: break-word;
}

.timeline-value-small {
    font-size: 0.75rem;
    color: var(--gray-500);
    margin-top: 0.125rem;
}

.timeline-footer {
    padding: 1.25rem 1.5rem;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.timeline-footer .type-badge {
    font-size: 0.7rem;
}

.timeline-footer .action-cell {
    gap: 0.5rem;
}

.timeline-footer .btn-icon {
    width: 2.5rem;
    height: 2.5rem;
    font-size: 1.25rem;
}

/* ===== MODAL STYLES ===== */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    padding: 1rem;
}

.application-modal {
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-xl);
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow: hidden;
    animation: modalSlideIn 0.3s ease-out;
    display: flex;
    flex-direction: column;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-header {
    background: linear-gradient(135deg, var(--gray-800) 0%, var(--gray-700) 100%);
    padding: 1rem 1.5rem;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
}

.modal-title {
    font-weight: 600;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 2rem;
    height: 2rem;
    border-radius: 9999px;
    cursor: pointer;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

.modal-body {
    padding: 1.5rem;
    overflow-y: auto;
    flex: 1;
}

.modal-section {
    margin-bottom: 1.5rem;
}

.modal-section:last-child {
    margin-bottom: 0;
}

.modal-section-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--gray-200);
}

.modal-info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.modal-info-item {
    padding: 0.75rem;
    background: var(--gray-50);
    border-radius: var(--radius-md);
}

.modal-info-label {
    font-size: 0.75rem;
    color: var(--gray-500);
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.modal-info-value {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.9375rem;
}

.modal-footer {
    padding: 1rem 1.5rem;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    flex-shrink: 0;
}

.modal-footer .btn {
    height: 40px;
    padding: 0 1.25rem;
    font-size: 0.9rem;
}

/* ===== PAGINATION ===== */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.pagination-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 2.5rem;
    height: 2.5rem;
    padding: 0 0.5rem;
    border: 2px solid var(--gray-200);
    background: white;
    border-radius: var(--radius-md);
    font-weight: 600;
    color: var(--gray-700);
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
}

.pagination-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.pagination-btn.active {
    background: linear-gradient(135deg, var(--primary) 0%, var(--info) 100%);
    color: white;
    border-color: transparent;
}

/* ===== EMPTY STATE ===== */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
    margin-bottom: 2rem;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state h3 {
    font-size: 1.5rem;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.empty-state p {
    color: var(--gray-500);
    margin-bottom: 1.5rem;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

/* ===== ACTIVE FILTERS ===== */
.active-filters {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--gray-200);
}

.filter-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-top: 0.5rem;
}

.filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.5rem;
    background: var(--primary-light);
    color: white;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
}

.filter-tag span:last-child {
    cursor: pointer;
    margin-left: 0.25rem;
}

/* ===== TOOLTIPS ===== */
[data-tooltip] {
    position: relative;
    cursor: help;
}

[data-tooltip]:before {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(-5px);
    padding: 0.5rem 0.75rem;
    background: var(--gray-800);
    color: white;
    font-size: 0.75rem;
    white-space: nowrap;
    border-radius: var(--radius-sm);
    pointer-events: none;
    opacity: 0;
    transition: var(--transition);
    z-index: 100;
}

[data-tooltip]:hover:before {
    opacity: 1;
    transform: translateX(-50%) translateY(-10px);
}

/* ===== SWEET ALERT CUSTOM STYLES ===== */
.swal-popup {
    border-radius: var(--radius-lg) !important;
    padding: 2rem !important;
}

.swal-title {
    color: var(--gray-800) !important;
    font-size: 1.5rem !important;
}

.swal-confirm-btn {
    border-radius: var(--radius-md) !important;
    padding: 0.75rem 1.5rem !important;
    font-weight: 600 !important;
}

.swal-cancel-btn {
    border-radius: var(--radius-md) !important;
    padding: 0.75rem 1.5rem !important;
    font-weight: 600 !important;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .application-stats {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 768px) {
    .application-management-wrapper {
        padding: 1rem;
    }
    
    .application-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .application-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-actions {
        flex-wrap: wrap;
    }
    
    .btn {
        flex: 1;
    }
}

@media (max-width: 480px) {
    .application-stats {
        grid-template-columns: 1fr;
    }
    
    .modal-info-grid {
        grid-template-columns: 1fr;
    }
}

/* ===== ANIMATIONS ===== */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

.pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>

<div class="application-management-wrapper">
    <!-- Header Section -->
    <div class="application-header">
        <h1>
            <span class="section-title-icon">📋</span>
            Applications Management
            <?php if ($isEmployer && $employerData): ?>
            <span style="font-size: 1rem; color: var(--gray-500); margin-left: 0.5rem;">
                - <?php echo htmlspecialchars($employerData['business']); ?>
            </span>
            <?php endif; ?>
        </h1>
        <span class="user-type-badge <?php echo $userBadge['class']; ?>">
            <span class="badge-icon"><?php echo $userBadge['icon']; ?></span>
            <?php echo $userBadge['label']; ?>
        </span>
    </div>
    
    <!-- Role Notice -->
    <?php if ($isEmployer): ?>
    <div class="role-notice employer">
        <span>🏢</span>
        <span>You are viewing applications for <strong>YOUR COMPANY'S JOB VACANCIES</strong> only. You cannot see applications for other employers.</span>
    </div>
    <?php elseif (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
    <div class="role-notice">
        <span>👑</span>
        <span>You have <strong>FULL ACCESS</strong> to all applications.</span>
    </div>
    <?php endif; ?>
    
    <!-- Statistics Cards -->
    <?php if (!empty($applicationsData)): ?>
    <div class="application-stats">
        <div class="stat-box" data-tooltip="Total job applications">
            <div class="stat-icon">📋</div>
            <div class="stat-number"><?php echo number_format($totalApplications); ?></div>
            <div class="stat-label">Total Applications</div>
            <?php if ($stats['this_week'] > 0): ?>
            <span class="stat-trend">+<?php echo $stats['this_week']; ?> this week</span>
            <?php endif; ?>
        </div>
        
        <div class="stat-box" data-tooltip="Pending review">
            <div class="stat-icon">⏳</div>
            <div class="stat-number"><?php echo $stats['pending']; ?></div>
            <div class="stat-label">Pending</div>
        </div>
        
        <div class="stat-box" data-tooltip="Under screening">
            <div class="stat-icon">🔍</div>
            <div class="stat-number"><?php echo $stats['screening']; ?></div>
            <div class="stat-label">For Screening</div>
        </div>
        
        <div class="stat-box" data-tooltip="Shortlisted candidates">
            <div class="stat-icon">✨</div>
            <div class="stat-number"><?php echo $stats['shortlisted']; ?></div>
            <div class="stat-label">Shortlisted</div>
        </div>
        
        <div class="stat-box" data-tooltip="For interview">
            <div class="stat-icon">📅</div>
            <div class="stat-number"><?php echo $stats['interview']; ?></div>
            <div class="stat-label">For Interview</div>
        </div>
        
        <div class="stat-box" data-tooltip="Successfully hired">
            <div class="stat-icon">🎉</div>
            <div class="stat-number"><?php echo $stats['hired']; ?></div>
            <div class="stat-label">Hired</div>
        </div>
        
        <div class="stat-box" data-tooltip="Applications today">
            <div class="stat-icon">📊</div>
            <div class="stat-number"><?php echo $stats['today']; ?></div>
            <div class="stat-label">Today</div>
        </div>
        
        <div class="stat-box" data-tooltip="Applications this week">
            <div class="stat-icon">📈</div>
            <div class="stat-number"><?php echo $stats['this_week']; ?></div>
            <div class="stat-label">This Week</div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Search and Filter Section -->
    <div class="filter-section">
        <div class="filter-title">
            <span>🔍</span>
            Search & Filter Applications
        </div>
        <div class="filter-grid">
            <div class="search-wrapper">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       id="searchInput" 
                       class="search-input" 
                       placeholder="Search by application code, job title, applicant name..."
                       autocomplete="off">
            </div>
            
            <select id="statusFilter" class="filter-select">
                <option value="">All Status</option>
                <option value="0">⏳ Pending</option>
                <option value="1">🔍 For Screening</option>
                <option value="2">✨ Shortlisted</option>
                <option value="3">📅 For Interview</option>
                <option value="4">🎉 Hired</option>
                <option value="5">❌ Rejected</option>
                <option value="6">🚫 Withdrawn</option>
                <option value="7">⏸️ On Hold</option>
            </select>
            
            <select id="typeFilter" class="filter-select">
                <option value="">All Job Types</option>
                <option value="full_time">⌛ Full Time</option>
                <option value="part_time">⏱️ Part Time</option>
                <option value="contractual">📝 Contractual</option>
                <option value="project">📊 Project Based</option>
                <option value="internship">🎓 Internship</option>
                <option value="temporary">📅 Temporary</option>
                <option value="permanent">📌 Permanent</option>
            </select>
            
            <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
            <select id="employerFilter" class="filter-select">
                <option value="">All Employers</option>
                <?php
                // Get unique employers from data
                $employers = [];
                foreach ($applicationsData as $app) {
                    if (!empty($app['employer_name']) && !in_array($app['employer_name'], $employers)) {
                        $employers[] = $app['employer_name'];
                    }
                }
                sort($employers);
                foreach ($employers as $employer) {
                    echo '<option value="' . htmlspecialchars($employer) . '">' . htmlspecialchars($employer) . '</option>';
                }
                ?>
            </select>
            <?php endif; ?>
            
            <div class="filter-actions">
                <button onclick="performSearch()" class="btn btn-primary">
                    Search
                </button>
                
                <button onclick="resetFilters()" class="btn btn-secondary">
                    Reset
                </button>
                
                <a href="<?php echo $baseUrl; ?>Applications2Add" class="btn btn-success">
                    New Application
                </a>
            </div>
        </div>
        
        <!-- Active Filters Display -->
        <div id="activeFilters" class="active-filters" style="display: none;">
            <span style="font-size: 0.875rem; color: var(--gray-500);">Active filters:</span>
            <div class="filter-tags"></div>
        </div>
        
        <!-- View Toggle -->
        <div class="view-toggle">
            <button class="view-toggle-btn active" onclick="toggleView('timeline')">
                <span>⏰</span> Card View
            </button>
            <button class="view-toggle-btn" onclick="toggleView('table')">
                <span>📊</span> Table View
            </button>
        </div>
    </div>
    
    <?php if (!empty($applicationsData)): ?>
    
    <!-- Timeline/Card View -->
    <div id="timelineView" class="timeline-view">
        <?php foreach ($applicationsData as $app): 
            $appId = $app['application_id'] ?? $app['id'];
            $appCode = htmlspecialchars($app['application_code'] ?? 'APP-' . str_pad($appId, 6, '0', STR_PAD_LEFT));
            $jobTitle = htmlspecialchars($app['vacancy_name'] ?? 'N/A');
            $employerName = htmlspecialchars($app['employer_name'] ?? 'N/A');
            $contactPerson = htmlspecialchars($app['contact_person'] ?? '');
            $applicantName = htmlspecialchars($app['applicant_name'] ?? 'N/A');
            $applicantEmail = htmlspecialchars($app['applicant_email'] ?? '');
            $applicantPhone = htmlspecialchars($app['applicant_phone'] ?? '');
            $applicantAvailable = $app['applicant_available'] ?? 0;
            $statusId = $app['application_status'] ?? 0;
            $statusName = $app['status_name'] ?? '';
            $processedByName = htmlspecialchars($app['processed_by_name'] ?? 'System');
            $relativeDate = FormatRelativeDate($app['application_date'] ?? '');
            $jobType = $app['vacancy_type'] ?? '';
            $deadline = $app['vacancy_deadline'] ?? '';
            
            $canModify = CanModifyApplication($app, $currentUserLevelID, $currentUserID);
            
            $isUrgent = false;
            if ($deadline) {
                $daysUntilDeadline = round((strtotime($deadline) - time()) / 86400);
                $isUrgent = ($daysUntilDeadline <= 7 && $daysUntilDeadline > 0);
            }
        ?>
        <div class="timeline-card" 
             data-id="<?php echo $appId; ?>"
             data-search="<?php echo strtolower($appCode . ' ' . $jobTitle . ' ' . $employerName . ' ' . $applicantName . ' ' . $applicantEmail); ?>"
             data-status="<?php echo $statusId; ?>"
             data-type="<?php echo strtolower(trim($jobType)); ?>"
             data-employer="<?php echo htmlspecialchars($employerName); ?>">
            
            <div class="timeline-header">
                <span class="application-code"><?php echo $appCode; ?></span>
                <span><?php echo $relativeDate; ?></span>
            </div>
            
            <div class="timeline-body">
                <div class="timeline-info-grid">
                    <div class="timeline-info-item">
                        <div class="timeline-icon">💼</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Position</div>
                            <div class="timeline-value"><?php echo $jobTitle; ?></div>
                            <?php if ($deadline): ?>
                            <div class="timeline-value-small <?php echo $isUrgent ? 'deadline-urgent' : ''; ?>">
                                📅 <?php echo FormatDate($deadline); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="timeline-info-item">
                        <div class="timeline-icon">🏢</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Employer</div>
                            <div class="timeline-value"><?php echo $employerName; ?></div>
                            <?php if ($contactPerson): ?>
                            <div class="timeline-value-small">👤 <?php echo $contactPerson; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="timeline-info-item">
                        <div class="timeline-icon">👤</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Applicant</div>
                            <div class="timeline-value"><?php echo $applicantName; ?></div>
                            <div class="timeline-value-small">
                                <?php if ($applicantEmail): ?>✉️ <?php echo $applicantEmail; ?><br><?php endif; ?>
                                <?php if ($applicantPhone): ?>📞 <?php echo $applicantPhone; ?><?php endif; ?>
                            </div>
                            <span class="<?php echo $applicantAvailable ? 'applicant-available' : 'applicant-unavailable'; ?>" style="display: inline-block; margin-top: 0.25rem;">
                                <?php echo $applicantAvailable ? '✓ Available' : '✗ Unavailable'; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="timeline-info-item">
                        <div class="timeline-icon">📊</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Status</div>
                            <div class="timeline-value">
                                <?php echo GetApplicationStatusBadge($statusId, $statusName); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="timeline-info-item">
                        <div class="timeline-icon">⚙️</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Processed By</div>
                            <div class="timeline-value"><?php echo $processedByName; ?></div>
                        </div>
                    </div>
                    
                    <div class="timeline-info-item">
                        <div class="timeline-icon">📋</div>
                        <div class="timeline-content">
                            <div class="timeline-label">Job Type</div>
                            <div class="timeline-value">
                                <?php echo GetJobTypeBadge($jobType); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="timeline-footer">
                <div class="action-cell">
                    <a href="<?php echo $baseUrl; ?>Applications2View/<?php echo $appId; ?>" class="btn-icon view" title="View Details">👁️</a>
                    
                    <?php if ($canModify): ?>
                    <a href="<?php echo $baseUrl; ?>Applications2Edit/<?php echo $appId; ?>" class="btn-icon edit" title="Edit">✏️</a>
                    <?php endif; ?>
                    
                    <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4]) && $canModify): ?>
                    <a href="javascript:void(0);" class="btn-icon delete" title="Delete" onclick="confirmDelete(<?php echo $appId; ?>, '<?php echo addslashes($appCode); ?>')">🗑️</a>
                    <?php endif; ?>
                    
                    <button class="btn-icon more" onclick="showApplicationModal(<?php echo $appId; ?>)" title="Quick View">⋯</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Table View (Hidden by default) -->
    <div id="tableView" class="table-container" style="display: none;">
        <table class="applications-table">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">ID</th>
                    <th onclick="sortTable(1)">Application Code</th>
                    <th onclick="sortTable(2)">Job Vacancy</th>
                    <th onclick="sortTable(3)">Employer</th>
                    <th onclick="sortTable(4)">Applicant</th>
                    <th>Status</th>
                    <th onclick="sortTable(6)">Processed By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applicationsData as $app): 
                    $appId = $app['application_id'] ?? $app['id'];
                    $appCode = htmlspecialchars($app['application_code'] ?? 'APP-' . str_pad($appId, 6, '0', STR_PAD_LEFT));
                    $jobTitle = htmlspecialchars($app['vacancy_name'] ?? 'N/A');
                    $jobType = $app['vacancy_type'] ?? '';
                    $deadline = $app['vacancy_deadline'] ?? '';
                    $employerName = htmlspecialchars($app['employer_name'] ?? 'N/A');
                    $contactPerson = htmlspecialchars($app['contact_person'] ?? '');
                    $applicantName = htmlspecialchars($app['applicant_name'] ?? 'N/A');
                    $applicantEmail = htmlspecialchars($app['applicant_email'] ?? '');
                    $applicantPhone = htmlspecialchars($app['applicant_phone'] ?? '');
                    $applicantAvailable = $app['applicant_available'] ?? 0;
                    $statusId = $app['application_status'] ?? 0;
                    $statusName = $app['status_name'] ?? '';
                    $processedByName = htmlspecialchars($app['processed_by_name'] ?? 'System');
                    $relativeDate = FormatRelativeDate($app['application_date'] ?? '');
                    
                    $canModify = CanModifyApplication($app, $currentUserLevelID, $currentUserID);
                    
                    $isUrgent = false;
                    if ($deadline) {
                        $daysUntilDeadline = round((strtotime($deadline) - time()) / 86400);
                        $isUrgent = ($daysUntilDeadline <= 7 && $daysUntilDeadline > 0);
                    }
                    
                    // Prepare search data
                    $searchData = strtolower($appCode . ' ' . $jobTitle . ' ' . $employerName . ' ' . $applicantName . ' ' . $applicantEmail);
                ?>
                <tr data-id="<?php echo $appId; ?>"
                    data-search="<?php echo htmlspecialchars($searchData); ?>"
                    data-status="<?php echo $statusId; ?>"
                    data-type="<?php echo strtolower(trim($jobType)); ?>"
                    data-employer="<?php echo htmlspecialchars($employerName); ?>">
                    
                    <td><span class="application-code">#<?php echo str_pad($appId, 6, '0', STR_PAD_LEFT); ?></span></td>
                    
                    <td>
                        <div style="font-weight: 500; color: var(--gray-800);"><?php echo $appCode; ?></div>
                        <div style="font-size: 0.75rem; color: var(--gray-500); margin-top: 0.25rem;">
                            <?php echo $relativeDate; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div class="vacancy-info">
                            <span class="vacancy-name"><?php echo $jobTitle; ?></span>
                            <div class="vacancy-meta">
                                <?php echo GetJobTypeBadge($jobType); ?>
                                <?php if ($deadline): ?>
                                <span class="deadline-badge <?php echo $isUrgent ? 'deadline-urgent' : ''; ?>">
                                    <span>📅</span>
                                    <?php echo FormatDate($deadline); ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    
                    <td>
                        <div class="employer-info">
                            <span class="employer-name">
                                <span>🏢</span>
                                <?php echo $employerName; ?>
                            </span>
                            <?php if ($contactPerson): ?>
                            <div class="employer-contact">
                                <span>👤</span>
                                <?php echo $contactPerson; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <div class="applicant-info">
                            <span class="applicant-name">
                                <?php echo $applicantName; ?>
                                <span class="<?php echo $applicantAvailable ? 'applicant-available' : 'applicant-unavailable'; ?>">
                                    <?php echo $applicantAvailable ? '✓ Available' : '✗ Unavailable'; ?>
                                </span>
                            </span>
                            <div class="applicant-contact">
                                <?php if ($applicantEmail): ?>
                                <span class="contact-item">
                                    <span>✉️</span>
                                    <?php echo $applicantEmail; ?>
                                </span>
                                <?php endif; ?>
                                <?php if ($applicantPhone): ?>
                                <span class="contact-item">
                                    <span>📞</span>
                                    <?php echo $applicantPhone; ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    
                    <td>
                        <?php echo GetApplicationStatusBadge($statusId, $statusName); ?>
                    </td>
                    
                    <td>
                        <div class="processed-by">
                            <div class="processed-by-avatar">
                                <?php echo strtoupper(substr($processedByName, 0, 1)); ?>
                            </div>
                            <div class="processed-by-info">
                                <span class="processed-by-name"><?php echo $processedByName; ?></span>
                                <span class="processed-by-date"><?php echo $relativeDate; ?></span>
                            </div>
                        </div>
                    </td>
                    
                    <td>
                        <div class="action-cell">
                            <a href="<?php echo $baseUrl; ?>Applications2View/<?php echo $appId; ?>" 
                               class="btn-icon view" 
                               data-tooltip="View Details">
                                👁️
                            </a>
                            
                            <?php if ($canModify): ?>
                            <a href="<?php echo $baseUrl; ?>Applications2Edit/<?php echo $appId; ?>" 
                               class="btn-icon edit" 
                               data-tooltip="Edit">
                                ✏️
                            </a>
                            <?php endif; ?>
                            
                            <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4]) && $canModify): ?>
                            <a href="javascript:void(0);" 
                               class="btn-icon delete" 
                               data-tooltip="Delete"
                               onclick="confirmDelete(<?php echo $appId; ?>, '<?php echo addslashes($appCode); ?>')">
                                🗑️
                            </a>
                            <?php endif; ?>
                            
                            <button class="btn-icon more" onclick="showApplicationModal(<?php echo $appId; ?>)" data-tooltip="Quick View">
                                ⋯
                            </button>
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
        <div class="empty-icon">📋</div>
        <h3>No Applications Found</h3>
        <p>
            <?php if ($isEmployer): ?>
            There are no applications for your job vacancies yet.
            <?php else: ?>
            No applications match your current filters.
            <?php endif; ?>
        </p>
        <?php if (in_array($currentUserLevelID, [-1, 0, 1, 3, 4])): ?>
        <a href="<?php echo $baseUrl; ?>Applications2Add" class="btn btn-success">
            <span class="btn-icon">+</span>
            Create New Application
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Application Details Modal -->
<div id="applicationModal" class="modal-overlay">
    <div class="application-modal">
        <div class="modal-header">
            <div class="modal-title">
                <span class="modal-title-icon">📋</span>
                Application Details
            </div>
            <button class="modal-close" onclick="closeApplicationModal()">×</button>
        </div>
        <div class="modal-body" id="applicationModalBody">
            <!-- Dynamic content will be loaded here -->
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeApplicationModal()">Close</button>
            <a href="#" id="modalViewFullBtn" class="btn btn-primary">View Full Details</a>
        </div>
    </div>
</div>

<script>
// ===== FILTER FUNCTIONALITY =====
let searchTimeout;

function performSearch() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('statusFilter').value;
    const typeFilter = document.getElementById('typeFilter').value;
    const employerFilter = document.getElementById('employerFilter')?.value || '';
    
    const rows = document.querySelectorAll('#tableView tbody tr');
    const cards = document.querySelectorAll('#timelineView .timeline-card');
    let visibleCount = 0;
    
    // Filter table rows
    rows.forEach(row => {
        const matchesSearch = searchTerm === '' || row.dataset.search.includes(searchTerm);
        const matchesStatus = !statusFilter || row.dataset.status === statusFilter;
        const matchesType = !typeFilter || row.dataset.type.includes(typeFilter.toLowerCase());
        const matchesEmployer = !employerFilter || (row.dataset.employer && row.dataset.employer.toLowerCase().includes(employerFilter.toLowerCase()));
        
        if (matchesSearch && matchesStatus && matchesType && matchesEmployer) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Filter timeline cards
    cards.forEach(card => {
        const matchesSearch = searchTerm === '' || card.dataset.search.includes(searchTerm);
        const matchesStatus = !statusFilter || card.dataset.status === statusFilter;
        const matchesType = !typeFilter || card.dataset.type.includes(typeFilter.toLowerCase());
        const matchesEmployer = !employerFilter || (card.dataset.employer && card.dataset.employer.toLowerCase().includes(employerFilter.toLowerCase()));
        
        if (matchesSearch && matchesStatus && matchesType && matchesEmployer) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Update active filters
    updateActiveFilters(searchTerm, statusFilter, typeFilter, employerFilter);
    
    // Show/hide no results message
    const tableView = document.getElementById('tableView');
    const timelineView = document.getElementById('timelineView');
    const activeView = tableView.style.display !== 'none' ? tableView : timelineView;
    
    const existingNoResults = document.querySelector('.no-results-message');
    if (visibleCount === 0 && rows.length > 0) {
        if (!existingNoResults) {
            const message = document.createElement('div');
            message.className = 'empty-state no-results-message';
            message.innerHTML = `
                <div class="empty-icon">🔍</div>
                <h3>No Results Found</h3>
                <p>No applications match your search criteria.</p>
                <button onclick="resetFilters()" class="btn btn-primary">Reset Filters</button>
            `;
            activeView.after(message);
        }
    } else if (existingNoResults) {
        existingNoResults.remove();
    }
}

function updateActiveFilters(searchTerm, statusFilter, typeFilter, employerFilter) {
    const activeFiltersDiv = document.getElementById('activeFilters');
    const filterTags = activeFiltersDiv.querySelector('.filter-tags');
    filterTags.innerHTML = '';
    
    let hasActiveFilters = false;
    
    if (searchTerm) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag">
                <span>🔍 "${searchTerm}"</span>
                <span onclick="document.getElementById('searchInput').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (statusFilter) {
        hasActiveFilters = true;
        const statusLabels = {
            '0': '⏳ Pending',
            '1': '🔍 For Screening',
            '2': '✨ Shortlisted',
            '3': '📅 For Interview',
            '4': '🎉 Hired',
            '5': '❌ Rejected',
            '6': '🚫 Withdrawn',
            '7': '⏸️ On Hold'
        };
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--info);">
                <span>${statusLabels[statusFilter] || statusFilter}</span>
                <span onclick="document.getElementById('statusFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (typeFilter) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--secondary);">
                <span>📋 ${typeFilter.replace('_', ' ')}</span>
                <span onclick="document.getElementById('typeFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (employerFilter) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--primary); color: white;">
                <span>🏢 ${employerFilter}</span>
                <span onclick="document.getElementById('employerFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    activeFiltersDiv.style.display = hasActiveFilters ? 'block' : 'none';
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('typeFilter').value = '';
    
    const employerFilter = document.getElementById('employerFilter');
    if (employerFilter) employerFilter.value = '';
    
    performSearch();
}

// ===== VIEW TOGGLE =====
function toggleView(view) {
    const tableView = document.getElementById('tableView');
    const timelineView = document.getElementById('timelineView');
    const tableBtn = document.querySelectorAll('.view-toggle-btn')[1];
    const timelineBtn = document.querySelectorAll('.view-toggle-btn')[0];
    
    if (view === 'table') {
        tableView.style.display = 'block';
        timelineView.style.display = 'none';
        tableBtn.classList.add('active');
        timelineBtn.classList.remove('active');
    } else {
        tableView.style.display = 'none';
        timelineView.style.display = 'grid';
        tableBtn.classList.remove('active');
        timelineBtn.classList.add('active');
    }
}

// ===== SORT TABLE =====
let sortDirection = true;

function sortTable(columnIndex) {
    const table = document.querySelector('.applications-table tbody');
    const rows = Array.from(table.querySelectorAll('tr'));
    
    sortDirection = !sortDirection;
    
    rows.sort((a, b) => {
        const aVal = a.cells[columnIndex].textContent.trim();
        const bVal = b.cells[columnIndex].textContent.trim();
        
        if (columnIndex === 0) {
            const aNum = parseInt(aVal.replace(/[^0-9]/g, '')) || 0;
            const bNum = parseInt(bVal.replace(/[^0-9]/g, '')) || 0;
            return sortDirection ? aNum - bNum : bNum - aNum;
        }
        
        return sortDirection ? 
            aVal.localeCompare(bVal) : 
            bVal.localeCompare(aVal);
    });
    
    rows.forEach(row => table.appendChild(row));
}

// ===== MODAL FUNCTIONALITY =====
function showApplicationModal(applicationId) {
    // Find the data from table row or timeline card
    const tableRow = document.querySelector(`#tableView tbody tr[data-id="${applicationId}"]`);
    const timelineCard = document.querySelector(`#timelineView .timeline-card[data-id="${applicationId}"]`);
    
    let appData = {};
    
    if (tableRow) {
        // Get data from table row
        const cells = tableRow.cells;
        appData = {
            id: applicationId,
            code: cells[1]?.querySelector('div:first-child')?.textContent || '',
            date: cells[1]?.querySelector('div:last-child')?.textContent || '',
            jobTitle: cells[2]?.querySelector('.vacancy-name')?.textContent || '',
            jobType: cells[2]?.querySelector('.type-badge')?.outerHTML || '',
            deadline: cells[2]?.querySelector('.deadline-badge')?.textContent?.replace('📅', '').trim() || '',
            employerName: cells[3]?.querySelector('.employer-name')?.textContent?.replace('🏢', '').trim() || '',
            contactPerson: cells[3]?.querySelector('.employer-contact')?.textContent?.replace('👤', '').trim() || '',
            applicantName: cells[4]?.querySelector('.applicant-name')?.childNodes[0]?.textContent?.trim() || '',
            applicantEmail: cells[4]?.querySelector('.contact-item:first-child')?.textContent?.replace('✉️', '').trim() || '',
            applicantPhone: cells[4]?.querySelector('.contact-item:last-child')?.textContent?.replace('📞', '').trim() || '',
            applicantAvailable: cells[4]?.querySelector('.applicant-available') ? '✓ Available' : '✗ Unavailable',
            status: cells[5]?.innerHTML || '',
            processedBy: cells[6]?.querySelector('.processed-by-name')?.textContent || ''
        };
    } else if (timelineCard) {
        // Get data from timeline card
        appData = {
            id: applicationId,
            code: timelineCard.querySelector('.timeline-header .application-code')?.textContent || '',
            date: timelineCard.querySelector('.timeline-header span:last-child')?.textContent || '',
            jobTitle: timelineCard.querySelector('.timeline-info-item:first-child .timeline-value')?.textContent || '',
            deadline: timelineCard.querySelector('.timeline-value-small')?.textContent?.replace('📅', '').trim() || '',
            employerName: timelineCard.querySelector('.timeline-info-item:nth-child(2) .timeline-value')?.textContent || '',
            contactPerson: timelineCard.querySelector('.timeline-info-item:nth-child(2) .timeline-value-small')?.textContent?.replace('👤', '').trim() || '',
            applicantName: timelineCard.querySelector('.timeline-info-item:nth-child(3) .timeline-value')?.textContent || '',
            applicantEmail: timelineCard.querySelector('.timeline-info-item:nth-child(3) .timeline-value-small')?.innerHTML?.split('<br>')[0]?.replace('✉️', '').trim() || '',
            applicantPhone: timelineCard.querySelector('.timeline-info-item:nth-child(3) .timeline-value-small')?.innerHTML?.split('<br>')[1]?.replace('📞', '').trim() || '',
            applicantAvailable: timelineCard.querySelector('.applicant-available') ? '✓ Available' : '✗ Unavailable',
            status: timelineCard.querySelector('.status-badge')?.outerHTML || '',
            processedBy: timelineCard.querySelector('.timeline-info-item:nth-child(5) .timeline-value')?.textContent || '',
            jobType: timelineCard.querySelector('.type-badge')?.outerHTML || ''
        };
    }
    
    // Create modal content
    const modalContent = `
        <div class="modal-section">
            <div style="background: linear-gradient(135deg, #2563eb, #6366f1); padding: 1rem 1.25rem; border-radius: var(--radius-lg); color: white; margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-size: 1.1rem; font-weight: 700;">${appData.code}</div>
                    <div style="background: rgba(255,255,255,0.2); padding: 0.2rem 0.75rem; border-radius: 9999px; font-size: 0.8rem;">${appData.date}</div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <!-- Job Details -->
                <div style="grid-column: span 2; background: var(--gray-50); padding: 1rem; border-radius: var(--radius-lg);">
                    <h4 style="font-size: 0.8rem; color: var(--gray-500); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 1.1rem;">💼</span> Job Information
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                        <div>
                            <div style="font-size: 0.7rem; color: var(--gray-500); margin-bottom: 0.2rem;">Position</div>
                            <div style="font-weight: 600; color: var(--gray-800); font-size: 0.9rem;">${appData.jobTitle}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: var(--gray-500); margin-bottom: 0.2rem;">Job Type</div>
                            <div style="font-size: 0.85rem;">${appData.jobType || ''}</div>
                        </div>
                        ${appData.deadline ? `
                        <div>
                            <div style="font-size: 0.7rem; color: var(--gray-500); margin-bottom: 0.2rem;">Deadline</div>
                            <div style="font-weight: 500; font-size: 0.85rem;">📅 ${appData.deadline}</div>
                        </div>
                        ` : ''}
                    </div>
                </div>
                
                <!-- Employer Details -->
                <div style="background: var(--gray-50); padding: 1rem; border-radius: var(--radius-lg);">
                    <h4 style="font-size: 0.8rem; color: var(--gray-500); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 1.1rem;">🏢</span> Employer
                    </h4>
                    <div style="font-weight: 600; color: var(--gray-800); font-size: 0.9rem; margin-bottom: 0.25rem;">${appData.employerName}</div>
                    ${appData.contactPerson ? `<div style="font-size: 0.8rem; color: var(--gray-600);">👤 ${appData.contactPerson}</div>` : ''}
                </div>
                
                <!-- Applicant Details -->
                <div style="background: var(--gray-50); padding: 1rem; border-radius: var(--radius-lg);">
                    <h4 style="font-size: 0.8rem; color: var(--gray-500); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 1.1rem;">👤</span> Applicant
                    </h4>
                    <div style="font-weight: 600; color: var(--gray-800); font-size: 0.9rem; margin-bottom: 0.25rem;">${appData.applicantName}</div>
                    <div style="font-size: 0.8rem; color: var(--gray-600);">
                        ${appData.applicantEmail ? `<div>✉️ ${appData.applicantEmail}</div>` : ''}
                        ${appData.applicantPhone ? `<div>📞 ${appData.applicantPhone}</div>` : ''}
                    </div>
                    <span style="display: inline-block; margin-top: 0.5rem; padding: 0.2rem 0.75rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 500; ${appData.applicantAvailable.includes('Available') ? 'background: rgba(16,185,129,0.1); color: #059669;' : 'background: rgba(239,68,68,0.1); color: #dc2626;'}">
                        ${appData.applicantAvailable}
                    </span>
                </div>
                
                <!-- Status & Processing -->
                <div style="grid-column: span 2; background: var(--gray-50); padding: 1rem; border-radius: var(--radius-lg);">
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                        <div>
                            <div style="font-size: 0.7rem; color: var(--gray-500); margin-bottom: 0.25rem;">Status</div>
                            <div style="font-size: 0.85rem;">${appData.status}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: var(--gray-500); margin-bottom: 0.25rem;">Processed By</div>
                            <div style="font-weight: 500; color: var(--gray-800); font-size: 0.9rem;">${appData.processedBy}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('applicationModalBody').innerHTML = modalContent;
    document.getElementById('modalViewFullBtn').href = `<?php echo $baseUrl; ?>Applications2View/${applicationId}`;
    
    document.getElementById('applicationModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeApplicationModal() {
    document.getElementById('applicationModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// ===== SWEET ALERT DELETE CONFIRMATION =====
function confirmDelete(applicationId, applicationCode) {
    Swal.fire({
        title: 'Delete Application?',
        html: `
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🗑️</div>
                <p style="font-size: 1.1rem; margin-bottom: 0.5rem; color: var(--gray-800);">
                    Are you sure you want to delete this application?
                </p>
                <p style="background: var(--gray-100); padding: 0.5rem; border-radius: var(--radius-md); font-family: monospace; font-weight: 600; color: var(--primary);">
                    ${applicationCode}
                </p>
                <p style="font-size: 0.9rem; color: var(--gray-500); margin-top: 0.5rem;">
                    This action cannot be undone.
                </p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        customClass: {
            container: 'swal-container',
            popup: 'swal-popup',
            title: 'swal-title',
            confirmButton: 'swal-confirm-btn',
            cancelButton: 'swal-cancel-btn'
        },
        preConfirm: () => {
            Swal.showLoading();
            setTimeout(() => {
                window.location.href = '<?php echo $baseUrl; ?>Applications2Delete/' + applicationId;
            }, 500);
        }
    });
}

// Close modal when clicking outside
document.getElementById('applicationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeApplicationModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (document.getElementById('applicationModal').style.display === 'flex') {
            closeApplicationModal();
        }
    }
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Search with debounce
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 300);
    });
    
    // Filter changes
    document.getElementById('statusFilter').addEventListener('change', performSearch);
    document.getElementById('typeFilter').addEventListener('change', performSearch);
    
    const employerFilter = document.getElementById('employerFilter');
    if (employerFilter) employerFilter.addEventListener('change', performSearch);
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }
        
        if (e.key === 'Escape') {
            const searchInput = document.getElementById('searchInput');
            if (searchInput && document.activeElement === searchInput) {
                searchInput.value = '';
                performSearch();
            }
        }
    });
    
    // Card view is default
    document.getElementById('tableView').style.display = 'none';
    document.getElementById('timelineView').style.display = 'grid';
});

// ===== RESIZE HANDLER =====
let resizeTimeout;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function() {
        // Just handle responsive grid
    }, 250);
});

// ===== EXPORT FUNCTION =====
function exportToCSV() {
    const rows = document.querySelectorAll('.applications-table tbody tr');
    const csv = [];
    
    csv.push(['ID', 'Code', 'Position', 'Employer', 'Applicant', 'Status', 'Processed By', 'Date'].join(','));
    
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            csv.push([
                row.cells[0]?.textContent.trim(),
                row.cells[1]?.querySelector('div:first-child')?.textContent.trim() || '',
                row.cells[2]?.querySelector('.vacancy-name')?.textContent.trim() || '',
                row.cells[3]?.querySelector('.employer-name')?.textContent.replace('🏢', '').trim() || '',
                row.cells[4]?.querySelector('.applicant-name')?.childNodes[0]?.textContent?.trim() || '',
                row.cells[5]?.textContent.trim().replace(/\n/g, ' '),
                row.cells[6]?.querySelector('.processed-by-name')?.textContent.trim() || '',
                row.cells[1]?.querySelector('div:last-child')?.textContent.trim() || ''
            ].join(','));
        }
    });
    
    const blob = new Blob([csv.join('\n')], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'applications_export.csv';
    a.click();
}

// Add export button
document.addEventListener('DOMContentLoaded', function() {
    const filterActions = document.querySelector('.filter-actions');
    if (filterActions && !document.querySelector('.btn-export')) {
        const exportBtn = document.createElement('button');
        exportBtn.className = 'btn btn-secondary btn-export';
        exportBtn.innerHTML = '📊 Export';
        exportBtn.onclick = exportToCSV;
        filterActions.appendChild(exportBtn);
    }
});
</script>
<?= GetDebugMessage() ?>
