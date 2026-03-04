<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Vacancies = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Custom Template para sa Vacancies Table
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

// Check if user has access to vacancies page
$canAccess = false;
$accessMessage = '';

switch ($currentUserLevelID) {
    case -1: // Administrator
    case 0:  // Default Admin
    case 1:  // Staff
    case 2:  // Job Seeker - NOW ALLOWED
    case 3:  // Employer
    case 4:  // TEST
        $canAccess = true;
        break;
        
    case -2: // Anonymous
    default:
        $canAccess = false;
        $accessMessage = 'Please log in to view job vacancies.';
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

// Function to get employer ID of current user (for Employer role)
if (!function_exists('GetCurrentUserEmployerId')) {
    function GetCurrentUserEmployerId($currentUserID) {
        $sql = "SELECT id, business FROM employers WHERE processed_by = " . (int)$currentUserID . " LIMIT 1";
        $result = ExecuteRow($sql);
        return $result;
    }
}

// Function to get applicant ID of current user (for Job Seeker role)
if (!function_exists('GetCurrentUserApplicantId')) {
    function GetCurrentUserApplicantId($currentUserID) {
        $sql = "SELECT id, CONCAT(fname, ' ', lname) as full_name FROM applicants WHERE processed_by = " . (int)$currentUserID . " LIMIT 1";
        $result = ExecuteRow($sql);
        return $result;
    }
}

// Function to check if applicant has already applied to a vacancy
if (!function_exists('HasUserApplied')) {
    function HasUserApplied($vacancyId, $applicantId) {
        $sql = "SELECT COUNT(*) as count FROM applications WHERE vacancy_id = " . (int)$vacancyId . " AND applicant_id = " . (int)$applicantId;
        $result = ExecuteRow($sql);
        return ($result && $result['count'] > 0);
    }
}

// Function to get application status for a specific vacancy and applicant
if (!function_exists('GetApplicationStatus')) {
    function GetApplicationStatus($vacancyId, $applicantId) {
        $sql = "SELECT status FROM applications WHERE vacancy_id = " . (int)$vacancyId . " AND applicant_id = " . (int)$applicantId . " LIMIT 1";
        $result = ExecuteRow($sql);
        return $result ? $result['status'] : null;
    }
}

// Function to get vacancies data based on user role
if (!function_exists('GetVacanciesData')) {
    function GetVacanciesData($currentUserLevelID, $currentUserID) {
        
        // Get employer ID if current user is an Employer
        $employerData = null;
        if ($currentUserLevelID == 3) {
            $employerData = GetCurrentUserEmployerId($currentUserID);
            if (!$employerData) {
                return []; // No employer record found for this user
            }
        }
        
        // Get applicant ID if current user is a Job Seeker
        $applicantData = null;
        if ($currentUserLevelID == 2) {
            $applicantData = GetCurrentUserApplicantId($currentUserID);
            // Don't return empty array if no applicant record - job seekers can still view vacancies
        }
        
        // Base query
        $sql = "SELECT v.*, 
                       e.business as employer_business,
                       e.trade as employer_trade,
                       e.contact_person as employer_contact,
                       e.contact_phone as employer_phone,
                       e.contact_email as employer_email,
                       (SELECT COUNT(*) FROM applications a WHERE a.vacancy_id = v.id) as total_applications,
                       (SELECT COUNT(*) FROM applications a WHERE a.vacancy_id = v.id AND a.status = 0) as pending_applications,
                       (SELECT COUNT(*) FROM applications a WHERE a.vacancy_id = v.id AND a.status = 1) as approved_applications,
                       (SELECT COUNT(*) FROM applications a WHERE a.vacancy_id = v.id AND a.status = 2) as rejected_applications
                FROM vacancies v 
                LEFT JOIN employers e ON v.employer_id = e.id";
        
        // ROLE-BASED FILTERING
        switch ($currentUserLevelID) {
            case -1: // Administrator
            case 0:  // Default Admin
            case 1:  // Staff
            case 4:  // TEST
                // No filter, see all vacancies
                break;
                
            case 3: // Employer - can ONLY see their own vacancies
                if ($employerData) {
                    $sql .= " WHERE v.employer_id = " . (int)$employerData['id'];
                } else {
                    return []; // No employer record
                }
                break;
                
            case 2: // Job Seeker - see all ACTIVE vacancies (not expired)
                $today = date('Y-m-d');
                $sql .= " WHERE (v.status = '1' OR v.status = 'active' OR v.status = 'open') 
                         AND (v.deadline IS NULL OR v.deadline >= '" . $today . "')";
                break;
                
            default:
                return [];
        }
        
        $sql .= " ORDER BY v.created_at DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to check if user can modify a specific vacancy
if (!function_exists('CanModifyVacancy')) {
    function CanModifyVacancy($vacancy, $currentUserLevelID, $currentUserID) {
        // Admin/Staff can modify all
        if (in_array($currentUserLevelID, [-1, 0, 1, 4])) {
            return true;
        }
        
        // Employers can only modify their own vacancies
        if ($currentUserLevelID == 3) {
            $employerData = GetCurrentUserEmployerId($currentUserID);
            return ($employerData && $vacancy['employer_id'] == $employerData['id']);
        }
        
        // Job Seekers cannot modify vacancies
        return false;
    }
}

// Function to get job type display
if (!function_exists('GetJobType')) {
    function GetJobType($type) {
        $types = [
            'full-time' => 'Full Time',
            'part-time' => 'Part Time',
            'contract' => 'Contract',
            'temporary' => 'Temporary',
            'internship' => 'Internship',
            'freelance' => 'Freelance',
            'Full Time' => 'Full Time',
            'Part Time' => 'Part Time',
            'Contract' => 'Contract',
            'Temporary' => 'Temporary',
            'Internship' => 'Internship',
            'Freelance' => 'Freelance'
        ];
        return $types[$type] ?? $type ?? 'N/A';
    }
}

// Function to get status badge
if (!function_exists('GetStatusBadge')) {
    function GetStatusBadge($status) {
        $status = strtolower($status ?? '');
        switch ($status) {
            case '1':
            case 'active':
            case 'open':
                return '<span class="status-badge active">● Active</span>';
            case '0':
            case 'inactive':
            case 'closed':
                return '<span class="status-badge inactive">● Inactive</span>';
            default:
                return '<span class="status-badge">' . htmlspecialchars($status) . '</span>';
        }
    }
}

// Function to check if deadline is passed
if (!function_exists('IsDeadlinePassed')) {
    function IsDeadlinePassed($deadline) {
        if (!$deadline) return false;
        return strtotime($deadline) < strtotime(date('Y-m-d'));
    }
}

// SweetAlert2 CSS at JS
echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Get vacancies data with role-based filtering
$vacanciesData = GetVacanciesData($currentUserLevelID, $currentUserID);
$totalVacancies = count($vacanciesData);

// Get applicant data if Job Seeker
$applicantData = null;
if ($currentUserLevelID == 2) {
    $applicantData = GetCurrentUserApplicantId($currentUserID);
}

// Calculate statistics
$activeVacancies = 0;
$expiredVacancies = 0;
$totalSlots = 0;
$totalApplications = 0;
$fullTimeCount = 0;
$partTimeCount = 0;

foreach ($vacanciesData as $vacancy) {
    $status = strtolower($vacancy['status'] ?? '');
    if ($status == '1' || $status == 'active' || $status == 'open') {
        if (!IsDeadlinePassed($vacancy['deadline'])) {
            $activeVacancies++;
        } else {
            $expiredVacancies++;
        }
    }
    
    $totalSlots += $vacancy['slots'] ?? 0;
    $totalApplications += $vacancy['total_applications'] ?? 0;
    
    $jobType = strtolower($vacancy['job_type'] ?? '');
    if ($jobType == 'full-time' || $jobType == 'full time') $fullTimeCount++;
    if ($jobType == 'part-time' || $jobType == 'part time') $partTimeCount++;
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

// Get current employer name for display (if Employer)
$currentEmployerData = null;
if ($currentUserLevelID == 3) {
    $currentEmployerData = GetCurrentUserEmployerId($currentUserID);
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
.vacancy-management-wrapper {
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
.vacancy-header {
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

.vacancy-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
}

.vacancy-header h1 {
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

.user-type-badge.badge-jobseeker {
    background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
}

/* ===== STATISTICS CARDS ===== */
.vacancy-stats {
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

.role-notice.jobseeker {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    border-color: #fcd34d;
    color: #92400e;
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

.btn-apply {
    background: var(--info);
    color: white;
}

.btn-apply:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-applied {
    background: var(--gray-400);
    color: white;
    cursor: not-allowed;
}

.btn-icon {
    font-size: 1rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
}

/* ===== VACANCIES TABLE ===== */
.table-container {
    background: var(--lighter);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--gray-200);
    margin-bottom: 2rem;
    overflow-x: auto;
}

.vacancies-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
    min-width: <?php echo ($currentUserLevelID == 2) ? '1000px' : '1300px'; ?>;
}

.vacancies-table th {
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

.vacancies-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--gray-200);
    color: var(--gray-600);
    vertical-align: middle;
}

.vacancies-table tr {
    transition: var(--transition);
}

.vacancies-table tbody tr:hover {
    background: var(--gray-50);
}

.vacancies-table tbody tr:last-child td {
    border-bottom: none;
}

/* Employer-owned row highlight */
.employer-owned-row {
    background-color: rgba(139, 92, 246, 0.05);
    border-left: 3px solid #8b5cf6;
}

/* Already applied row highlight */
.applied-row {
    background-color: rgba(16, 185, 129, 0.05);
    border-left: 3px solid var(--secondary);
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    white-space: nowrap;
}

.status-badge.active {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.active:before {
    content: "●";
    color: #10b981;
    margin-right: 0.25rem;
}

.status-badge.inactive {
    background: #fee2e2;
    color: #991b1b;
}

.status-badge.inactive:before {
    content: "●";
    color: #ef4444;
    margin-right: 0.25rem;
}

.status-badge.expired {
    background: #fef3c7;
    color: #92400e;
}

.status-badge.expired:before {
    content: "●";
    color: #f59e0b;
    margin-right: 0.25rem;
}

/* Job Type Badges */
.job-type-badge {
    display: inline-block;
    padding: 0.2rem 0.5rem;
    border-radius: var(--radius-sm);
    font-size: 0.7rem;
    font-weight: 500;
    background: var(--gray-100);
    color: var(--gray-700);
}

/* Application Stats */
.app-stats {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.app-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 24px;
    height: 24px;
    padding: 0 0.4rem;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
}

.app-count.total {
    background: var(--primary);
    color: white;
}

.app-count.pending {
    background: var(--warning);
    color: white;
}

.app-count.approved {
    background: var(--secondary);
    color: white;
}

.app-count.rejected {
    background: var(--danger);
    color: white;
}

/* Application Status for Job Seekers */
.application-status {
    display: inline-block;
    padding: 0.2rem 0.5rem;
    border-radius: 9999px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.status-approved {
    background: #d1fae5;
    color: #065f46;
}

.status-rejected {
    background: #fee2e2;
    color: #991b1b;
}

/* Deadline indicator */
.deadline {
    font-size: 0.8rem;
}

.deadline-passed {
    color: var(--danger);
    font-weight: 600;
}

.deadline-near {
    color: var(--warning);
    font-weight: 600;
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

.btn-view { background: linear-gradient(135deg, #28a745, #34d399); }
.btn-edit { background: linear-gradient(135deg, #17a2b8, #3b82f6); }
.btn-delete { background: linear-gradient(135deg, #dc3545, #f87171); }
.btn-applications { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
.btn-apply-action { background: linear-gradient(135deg, #6366f1, #8b5cf6); }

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
    .vacancy-stats {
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
    .vacancy-management-wrapper {
        padding: 1rem;
    }
    
    .vacancy-header {
        flex-direction: column;
        gap: 0.75rem;
        text-align: center;
        padding: 1.25rem;
    }
    
    .vacancy-header h1 {
        font-size: 1.5rem;
    }
    
    .user-type-badge {
        height: 38px;
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
    }
    
    .vacancy-stats {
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
    
    .vacancies-table {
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

<div class="vacancy-management-wrapper">
    <!-- Header Section -->
    <div class="vacancy-header">
        <h1>
            <span class="section-title-icon">💼</span>
            Job Vacancies Management
            <?php if ($currentUserLevelID == 3 && $currentEmployerData): ?>
            <span style="font-size: 1rem; color: var(--gray-500); margin-left: 0.5rem;">
                - <?php echo htmlspecialchars($currentEmployerData['business']); ?>
            </span>
            <?php endif; ?>
            <?php if ($currentUserLevelID == 2 && $applicantData): ?>
            <span style="font-size: 1rem; color: var(--gray-500); margin-left: 0.5rem;">
                - Browse Available Jobs
            </span>
            <?php endif; ?>
        </h1>
        <span class="user-type-badge <?php 
            if ($currentUserLevelID == -1) echo 'badge-super-admin';
            elseif ($currentUserLevelID == 0) echo 'badge-admin';
            elseif ($currentUserLevelID == 1) echo 'badge-staff';
            elseif ($currentUserLevelID == 2) echo 'badge-jobseeker';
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
        <span>You are viewing <strong>YOUR COMPANY'S JOB VACANCIES</strong> only. You cannot see other employers' vacancies.</span>
    </div>
    <?php elseif ($currentUserLevelID == 2): ?>
    <div class="role-notice jobseeker">
        <span>👤</span>
        <span>You are viewing <strong>AVAILABLE JOB VACANCIES</strong>. Only active and non-expired vacancies are shown.</span>
    </div>
    <?php elseif (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
    <div class="role-notice">
        <span>👑</span>
        <span>You have <strong>FULL ACCESS</strong> to all job vacancies.</span>
    </div>
    <?php endif; ?>
    
    <!-- Statistics -->
    <?php if (!empty($vacanciesData)): ?>
    <div class="vacancy-stats">
        <div class="stat-box">
            <div class="stat-icon">📋</div>
            <div class="stat-number"><?php echo $totalVacancies; ?></div>
            <div class="stat-label">TOTAL VACANCIES</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">✅</div>
            <div class="stat-number"><?php echo $activeVacancies; ?></div>
            <div class="stat-label">ACTIVE</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">⏰</div>
            <div class="stat-number"><?php echo $expiredVacancies; ?></div>
            <div class="stat-label">EXPIRED</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-icon">👥</div>
            <div class="stat-number"><?php echo $totalSlots; ?></div>
            <div class="stat-label">TOTAL SLOTS</div>
        </div>
        
        <?php if ($currentUserLevelID != 2): ?>
        <div class="stat-box">
            <div class="stat-icon">📝</div>
            <div class="stat-number"><?php echo $totalApplications; ?></div>
            <div class="stat-label">APPLICATIONS</div>
        </div>
        <?php endif; ?>
        
        <div class="stat-box">
            <div class="stat-icon">⏱️</div>
            <div class="stat-number"><?php echo $fullTimeCount; ?> / <?php echo $partTimeCount; ?></div>
            <div class="stat-label">FULL/PART TIME</div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Search and Filter Section -->
    <div class="filter-section">
        <div class="filter-title">
            <span>🔍</span>
            Search & Filter Job Vacancies
        </div>
        <div class="filter-grid">
            <div class="search-wrapper">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       id="searchInput" 
                       class="search-input" 
                       placeholder="Search by job title, description, qualifications..."
                       autocomplete="off">
            </div>
            
            <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
            <select id="employerFilter" class="filter-select">
                <option value="">All Employers</option>
                <?php
                // Get unique employers from data
                $employers = [];
                foreach ($vacanciesData as $vac) {
                    if (!empty($vac['employer_business']) && !in_array($vac['employer_business'], $employers)) {
                        $employers[] = $vac['employer_business'];
                    }
                }
                sort($employers);
                foreach ($employers as $employer) {
                    echo '<option value="' . htmlspecialchars($employer) . '">' . htmlspecialchars($employer) . '</option>';
                }
                ?>
            </select>
            <?php endif; ?>
            
            <?php if ($currentUserLevelID == 2): ?>
            <!-- For Job Seekers - Only show job type filter -->
            <select id="typeFilter" class="filter-select">
                <option value="">All Job Types</option>
                <option value="full-time">⏱️ Full Time</option>
                <option value="part-time">⏱️ Part Time</option>
                <option value="contract">📄 Contract</option>
                <option value="temporary">🔄 Temporary</option>
                <option value="internship">🎓 Internship</option>
                <option value="freelance">💻 Freelance</option>
            </select>
            <?php else: ?>
            <!-- For Admin/Staff/Employer - Full filters -->
            <select id="statusFilter" class="filter-select">
                <option value="">All Status</option>
                <option value="active">✅ Active</option>
                <option value="inactive">❌ Inactive</option>
                <option value="expired">⏰ Expired</option>
            </select>
            
            <select id="typeFilter" class="filter-select">
                <option value="">All Job Types</option>
                <option value="full-time">⏱️ Full Time</option>
                <option value="part-time">⏱️ Part Time</option>
                <option value="contract">📄 Contract</option>
                <option value="temporary">🔄 Temporary</option>
                <option value="internship">🎓 Internship</option>
                <option value="freelance">💻 Freelance</option>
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
                
                <!-- ADD BUTTON - Only for users who can add vacancies -->
                <?php if (in_array($currentUserLevelID, [-1, 0, 1, 3, 4])): ?>
                <a href="/peso_jps/Vacancies2Add" class="btn btn-success">
                    <span class="btn-icon">+</span>
                    Add Vacancy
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
    
    <!-- Vacancies Table -->
    <?php if (!empty($vacanciesData)): ?>
    <div class="table-container">
        <table class="vacancies-table" id="vacanciesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Job Title</th>
                    <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
                    <th>Employer</th>
                    <?php endif; ?>
                    <?php if ($currentUserLevelID == 2): ?>
                    <th>Employer</th>
                    <?php endif; ?>
                    <th>Description</th>
                    <th>Job Type</th>
                    <th>Slots</th>
                    <th>Deadline</th>
                    <?php if ($currentUserLevelID != 2): ?>
                    <th>Status</th>
                    <th>Applications</th>
                    <?php endif; ?>
                    <?php if ($currentUserLevelID == 2): ?>
                    <th>Status</th>
                    <?php endif; ?>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vacanciesData as $vacancy): 
                    $jobType = GetJobType($vacancy['job_type']);
                    $deadlinePassed = IsDeadlinePassed($vacancy['deadline']);
                    $status = strtolower($vacancy['status'] ?? '');
                    $isActive = ($status == '1' || $status == 'active' || $status == 'open');
                    
                    // Determine status display
                    if (!$isActive) {
                        $statusBadge = '<span class="status-badge inactive">Inactive</span>';
                    } elseif ($deadlinePassed) {
                        $statusBadge = '<span class="status-badge expired">Expired</span>';
                    } else {
                        $statusBadge = '<span class="status-badge active">Active</span>';
                    }
                    
                    // Check if this vacancy belongs to current user's employer
                    $isOwnedByCurrentUser = false;
                    if ($currentUserLevelID == 3 && $currentEmployerData) {
                        $isOwnedByCurrentUser = ($vacancy['employer_id'] == $currentEmployerData['id']);
                    }
                    
                    // Check if current user (Job Seeker) has already applied
                    $hasApplied = false;
                    $applicationStatus = null;
                    if ($currentUserLevelID == 2 && $applicantData) {
                        $hasApplied = HasUserApplied($vacancy['id'], $applicantData['id']);
                        if ($hasApplied) {
                            $applicationStatus = GetApplicationStatus($vacancy['id'], $applicantData['id']);
                        }
                    }
                    
                    $rowClass = '';
                    if ($currentUserLevelID == 3 && $isOwnedByCurrentUser) {
                        $rowClass = 'employer-owned-row';
                    } elseif ($currentUserLevelID == 2 && $hasApplied) {
                        $rowClass = 'applied-row';
                    }
                    
                    // Check if user can modify
                    $canModify = CanModifyVacancy($vacancy, $currentUserLevelID, $currentUserID);
                    
                    // Build search string
                    $searchString = strtolower(
                        ($vacancy['job_title'] ?? '') . ' ' . 
                        ($vacancy['description'] ?? '') . ' ' . 
                        ($vacancy['qualification'] ?? '') . ' ' . 
                        ($vacancy['employer_business'] ?? '')
                    );
                ?>
                <tr class="vacancy-row <?php echo $rowClass; ?>" 
                    data-employer="<?php echo htmlspecialchars($vacancy['employer_business'] ?? ''); ?>"
                    data-status="<?php 
                        if (!$isActive) echo 'inactive';
                        elseif ($deadlinePassed) echo 'expired';
                        else echo 'active';
                    ?>"
                    data-type="<?php echo strtolower($vacancy['job_type'] ?? ''); ?>"
                    data-search="<?php echo htmlspecialchars($searchString); ?>">
                    
                    <td><strong>#<?php echo str_pad($vacancy['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                    
                    <td>
                        <div style="font-weight: 600; color: var(--gray-800);">
                            <?php echo htmlspecialchars($vacancy['job_title'] ?? 'N/A'); ?>
                        </div>
                        <?php if ($currentUserLevelID == 3 && $isOwnedByCurrentUser): ?>
                        <div style="font-size: 0.7rem; color: #8b5cf6; font-weight: 600; margin-top: 0.25rem;">
                            ⭐ Your Vacancy
                        </div>
                        <?php endif; ?>
                        <?php if ($currentUserLevelID == 2 && $hasApplied): ?>
                        <div style="font-size: 0.7rem; color: var(--secondary); font-weight: 600; margin-top: 0.25rem;">
                            ✅ You applied
                        </div>
                        <?php endif; ?>
                    </td>
                    
                    <td>
                        <div style="font-weight: 500;">
                            <?php echo htmlspecialchars($vacancy['employer_business'] ?? 'N/A'); ?>
                        </div>
                        <div style="font-size: 0.7rem; color: var(--gray-500);">
                            <?php echo htmlspecialchars($vacancy['employer_trade'] ?? ''); ?>
                        </div>
                    </td>
                    
                    <td>
                        <div style="max-width: 250px;">
                            <div style="font-size: 0.8rem; color: var(--gray-600); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars(substr($vacancy['description'] ?? '', 0, 100)) . '...'; ?>
                            </div>
                            <?php if (!empty($vacancy['qualification'])): ?>
                            <div style="font-size: 0.7rem; color: var(--gray-500); margin-top: 0.25rem;">
                                <strong>Qualification:</strong> <?php echo htmlspecialchars(substr($vacancy['qualification'], 0, 50)) . '...'; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <td>
                        <span class="job-type-badge"><?php echo $jobType; ?></span>
                    </td>
                    
                    <td style="text-align: center;">
                        <span style="font-weight: 600;"><?php echo $vacancy['slots'] ?? 0; ?></span>
                    </td>
                    
                    <td>
                        <?php if (!empty($vacancy['deadline'])): ?>
                        <div class="deadline <?php 
                            if ($deadlinePassed) echo 'deadline-passed';
                            elseif (strtotime($vacancy['deadline']) < strtotime('+7 days')) echo 'deadline-near';
                        ?>">
                            <?php echo date('M d, Y', strtotime($vacancy['deadline'])); ?>
                        </div>
                        <?php else: ?>
                        <span class="text-muted">No deadline</span>
                        <?php endif; ?>
                    </td>
                    
                    <?php if ($currentUserLevelID != 2): ?>
                    <td>
                        <?php echo $statusBadge; ?>
                    </td>
                    
                    <td>
                        <div class="app-stats">
                            <span class="app-count total" title="Total Applications"><?php echo $vacancy['total_applications'] ?? 0; ?></span>
                            <?php if (($vacancy['pending_applications'] ?? 0) > 0): ?>
                            <span class="app-count pending" title="Pending"><?php echo $vacancy['pending_applications']; ?></span>
                            <?php endif; ?>
                            <?php if (($vacancy['approved_applications'] ?? 0) > 0): ?>
                            <span class="app-count approved" title="Approved"><?php echo $vacancy['approved_applications']; ?></span>
                            <?php endif; ?>
                            <?php if (($vacancy['rejected_applications'] ?? 0) > 0): ?>
                            <span class="app-count rejected" title="Rejected"><?php echo $vacancy['rejected_applications']; ?></span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <?php else: ?>
                    <td>
                        <?php echo $statusBadge; ?>
                        <?php if ($hasApplied && $applicationStatus !== null): ?>
                        <div style="margin-top: 0.25rem;">
                            <?php
                            $statusClass = '';
                            $statusText = '';
                            switch ($applicationStatus) {
                                case 0:
                                    $statusClass = 'status-pending';
                                    $statusText = 'Pending';
                                    break;
                                case 1:
                                    $statusClass = 'status-approved';
                                    $statusText = 'Approved';
                                    break;
                                case 2:
                                    $statusClass = 'status-rejected';
                                    $statusText = 'Rejected';
                                    break;
                                default:
                                    $statusClass = 'status-pending';
                                    $statusText = 'Pending';
                            }
                            ?>
                            <span class="application-status <?php echo $statusClass; ?>">
                                Your application: <?php echo $statusText; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                    
                    <td>
                        <div class="action-buttons">
                            <!-- VIEW BUTTON - All users can view -->
                            <a href="/peso_jps/Vacancies2View/<?php echo $vacancy['id']; ?>" class="btn-action btn-view" title="View Details">
                                <span>👁️</span> View
                            </a>
                            
                            <!-- EDIT BUTTON - Only for authorized users -->
                            <?php if ($canModify): ?>
                            <a href="/peso_jps/Vacancies2Edit/<?php echo $vacancy['id']; ?>" class="btn-action btn-edit" title="Edit">
                                <span>✏️</span> Edit
                            </a>
                            <?php endif; ?>
                            
                            <!-- APPLICATIONS BUTTON - Only for Admin/Staff/Employer -->
                            <?php if (in_array($currentUserLevelID, [-1, 0, 1, 3, 4]) && $canModify): ?>
                            <a href="/peso_jps/applicationslist?vacancy_id=<?php echo $vacancy['id']; ?>" class="btn-action btn-applications" title="View Applications">
                                <span>📝</span> Apps
                            </a>
                            <?php endif; ?>
                            
                            <!-- APPLY BUTTON - Only for Job Seekers who haven't applied and vacancy is active -->
                            <?php if ($currentUserLevelID == 2): ?>
                                <?php if (!$applicantData): ?>
                                <a href="http://localhost/peso_jps/RegApplicantAdd" class="btn-action btn-apply-action" title="Complete your profile first to apply">
                                    <span>📋</span> Register
                                </a>
                                <?php elseif (!$hasApplied && $isActive && !$deadlinePassed): ?>
                                <a href="javascript:void(0);" 
                                   class="btn-action btn-apply-action" 
                                   title="Apply for this job"
                                   onclick="confirmApply(<?php echo $vacancy['id']; ?>, '<?php echo addslashes($vacancy['job_title']); ?>', <?php echo $applicantData['id']; ?>)">
                                    <span>📝</span> Apply
                                </a>
                                <?php elseif ($hasApplied): ?>
                                <span class="btn-action" style="background: var(--gray-400); cursor: not-allowed;" title="You already applied">
                                    <span>✅</span> Applied
                                </span>
                                <?php elseif (!$isActive || $deadlinePassed): ?>
                                <span class="btn-action" style="background: var(--gray-400); cursor: not-allowed;" title="This vacancy is no longer accepting applications">
                                    <span>🚫</span> Closed
                                </span>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <!-- DELETE BUTTON - Only for Admin/Staff -->
                            <?php if (in_array($currentUserLevelID, [-1, 0, 1, 4]) && $canModify): ?>
                            <a href="javascript:void(0);" 
                               class="btn-action btn-delete" 
                               title="Delete"
                               onclick="confirmDelete(<?php echo $vacancy['id']; ?>, '<?php echo addslashes($vacancy['job_title'] ?? 'Unknown'); ?>', <?php echo $vacancy['total_applications'] ?? 0; ?>)">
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
        <div class="empty-icon">💼</div>
        <h3>No Job Vacancies Found</h3>
        <p>
            <?php if ($currentUserLevelID == 3): ?>
            You haven't posted any job vacancies yet. Click "Add Vacancy" to get started.
            <?php elseif ($currentUserLevelID == 2): ?>
            There are no active job vacancies available at the moment. Please check back later.
            <?php else: ?>
            No job vacancies match your current filters.
            <?php endif; ?>
        </p>
        
        <?php if (in_array($currentUserLevelID, [-1, 0, 1, 3, 4])): ?>
        <a href="/peso_jps/Vacancies2Add" class="btn btn-success" style="margin-top: 1rem;">
            <span class="btn-icon">+</span>
            Add Vacancy
        </a>
        <?php endif; ?>
        
        <?php if ($currentUserLevelID == 2 && !$applicantData): ?>
        <a href="/peso_jps/applicantsadd" class="btn btn-primary" style="margin-top: 1rem;">
            <span class="btn-icon">📋</span>
            Complete Your Profile to Apply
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
    const employerFilter = document.getElementById('employerFilter')?.value || '';
    const statusFilter = document.getElementById('statusFilter')?.value || '';
    const typeFilter = document.getElementById('typeFilter')?.value || '';
    
    const rows = document.querySelectorAll('.vacancy-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const matchesSearch = searchTerm === '' || row.dataset.search.includes(searchTerm);
        const matchesEmployer = !employerFilter || row.dataset.employer.toLowerCase().includes(employerFilter.toLowerCase());
        const matchesStatus = !statusFilter || row.dataset.status === statusFilter;
        const matchesType = !typeFilter || row.dataset.type.includes(typeFilter.toLowerCase());
        
        if (matchesSearch && matchesEmployer && matchesStatus && matchesType) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update active filters display
    updateActiveFilters(searchTerm, employerFilter, statusFilter, typeFilter);
    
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
                <p>No vacancies match your search criteria.</p>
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

function updateActiveFilters(searchTerm, employerFilter, statusFilter, typeFilter) {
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
    
    if (employerFilter) {
        hasActiveFilters = true;
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--info); color: white;">
                <span>🏢 ${employerFilter}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('employerFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (statusFilter) {
        hasActiveFilters = true;
        const statusLabels = {
            'active': '✅ Active',
            'inactive': '❌ Inactive',
            'expired': '⏰ Expired'
        };
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--secondary); color: white;">
                <span>${statusLabels[statusFilter] || statusFilter}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('statusFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    if (typeFilter) {
        hasActiveFilters = true;
        const typeLabels = {
            'full-time': '⏱️ Full Time',
            'part-time': '⏱️ Part Time',
            'contract': '📄 Contract',
            'temporary': '🔄 Temporary',
            'internship': '🎓 Internship',
            'freelance': '💻 Freelance'
        };
        filterTags.innerHTML += `
            <span class="filter-tag" style="background: var(--warning); color: white;">
                <span>${typeLabels[typeFilter] || typeFilter}</span>
                <span class="filter-tag-remove" onclick="document.getElementById('typeFilter').value=''; performSearch();">✕</span>
            </span>
        `;
    }
    
    activeFiltersDiv.style.display = hasActiveFilters ? 'block' : 'none';
}

function resetFilters() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.value = '';
    
    const employerFilter = document.getElementById('employerFilter');
    if (employerFilter) employerFilter.value = '';
    
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) statusFilter.value = '';
    
    const typeFilter = document.getElementById('typeFilter');
    if (typeFilter) typeFilter.value = '';
    
    const rows = document.querySelectorAll('.vacancy-row');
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
function confirmDelete(vacancyId, jobTitle, appCount) {
    let warningMessage = '';
    if (appCount > 0) {
        warningMessage = `<p style="color: #dc3545; font-weight: bold; margin: 10px 0;">
            ⚠️ This vacancy has ${appCount} applications already!
        </p>`;
    }
    
    Swal.fire({
        title: 'Delete Vacancy?',
        html: `
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">💼</div>
                <p style="font-size: 1rem; margin-bottom: 0.5rem; color: var(--gray-800);">
                    Are you sure you want to delete this job vacancy?
                </p>
                <div style="background: var(--gray-100); padding: 0.75rem; border-radius: var(--radius-md); margin: 0.75rem 0;">
                    <div style="font-weight: 600; color: var(--danger); margin-bottom: 0.2rem;">
                        ${jobTitle}
                    </div>
                </div>
                ${warningMessage}
                <p style="font-size: 0.8rem; color: var(--gray-500);">
                    This action cannot be undone.
                </p>
            </div>
        `,
        icon: appCount > 0 ? 'warning' : 'question',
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
                window.location.href = '/peso_jps/Vacancies2Delete/' + vacancyId;
            }, 500);
        }
    });
}

// ===== SWEET ALERT APPLY CONFIRMATION =====
function confirmApply(vacancyId, jobTitle, applicantId) {
    Swal.fire({
        title: 'Apply for this job?',
        html: `
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">📝</div>
                <p style="font-size: 1rem; margin-bottom: 0.5rem; color: var(--gray-800);">
                    You are applying for:
                </p>
                <div style="background: var(--gray-100); padding: 0.75rem; border-radius: var(--radius-md); margin: 0.75rem 0;">
                    <div style="font-weight: 600; color: var(--primary); font-size: 1.1rem;">
                        ${jobTitle}
                    </div>
                </div>
                <p style="font-size: 0.9rem; color: var(--gray-600);">
                    Your application will be sent to the employer for review.
                </p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, apply now!',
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
            // Redirect to application page with vacancy ID
            setTimeout(() => {
                window.location.href = '/peso_jps/applicationsadd?vacancy_id=' + vacancyId;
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
    
    const employerFilter = document.getElementById('employerFilter');
    if (employerFilter) employerFilter.addEventListener('change', performSearch);
    
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) statusFilter.addEventListener('change', performSearch);
    
    const typeFilter = document.getElementById('typeFilter');
    if (typeFilter) typeFilter.addEventListener('change', performSearch);
    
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
