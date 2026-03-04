<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$ApplicantDocuments = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// Custom Template para sa Applicant Documents Page
// Ilagay sa Table-Specific > Custom File > Content

// Get current user info
global $CurrentUser, $Security, $Language, $conn;

$currentUserID = CurrentUserID();
$currentUserLevelID = $Security->currentUserLevelID();
$currentUsername = $Security->currentUserName();

// Define user levels for display
$roleNames = [
    -2 => 'Anonymous',
    -1 => 'Administrator',
    0 => 'Default Admin',
    1 => 'Staff',
    2 => 'Job Seeker',
    3 => 'Employer',
    4 => 'TEST'
];

// Define role-based variables
$isAdmin = in_array($currentUserLevelID, [-1, 0, 4]);
$isStaff = ($currentUserLevelID == 1);
$isEmployer = ($currentUserLevelID == 3);

// Check if user has access to applicant documents page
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
        $canAccess = true; // Employers can access but only their own documents
        break;
        
    case 2: // Job Seeker
    case -2: // Anonymous
    default:
        $canAccess = false;
        $accessMessage = 'Job Seekers and Anonymous users cannot access Applicant Documents page.';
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

// Function to get current user's username (for filtering)
if (!function_exists('GetCurrentUserUsername')) {
    function GetCurrentUserUsername($currentUserID) {
        $sql = "SELECT username FROM users WHERE id = " . (int)$currentUserID . " LIMIT 1";
        $result = ExecuteRow($sql);
        return $result ? trim($result['username']) : '';
    }
}

// Function to get current user's fullname (for display)
if (!function_exists('GetCurrentUserFullName')) {
    function GetCurrentUserFullName($currentUserID) {
        $sql = "SELECT name FROM users WHERE id = " . (int)$currentUserID . " LIMIT 1";
        $result = ExecuteRow($sql);
        return $result ? trim($result['name']) : '';
    }
}

// Function to get applicant documents data based on user role
if (!function_exists('GetApplicantDocumentsData')) {
    function GetApplicantDocumentsData($currentUserLevelID, $currentUserID) {
        global $conn;
        
        // Get current user's username if current user is an Employer (for filtering)
        $userUsername = '';
        if ($currentUserLevelID == 3) {
            $userUsername = GetCurrentUserUsername($currentUserID);
            
            if (empty($userUsername)) {
                return []; // No user record found for this employer
            }
        }
        
        // Base query - join with users table to get employer fullname
        $sql = "SELECT 
                    ad.*,
                    ad.id as document_id,
                    ad.file_path,
                    ad.employer_name as employer_username,
                    u.name as employer_fullname,
                    ad.uploaded_at,
                    a.id as applicant_id,
                    CONCAT(
                        TRIM(a.lname), ', ', 
                        TRIM(a.fname), ', ',
                        IF(a.mname IS NOT NULL AND a.mname != '', TRIM(a.mname), '')
                    ) as applicant_name_formatted
                FROM applicant_documents ad
                LEFT JOIN applicants a ON ad.applicant_id = a.id
                LEFT JOIN users u ON ad.employer_name = u.username";
        
        // ROLE-BASED FILTERING
        switch ($currentUserLevelID) {
            case -1: // Administrator
            case 0:  // Default Admin
            case 1:  // Staff
            case 4:  // TEST
                // No filter, see all documents
                break;
                
            case 3: // Employer - can ONLY see documents with their username
                if (!empty($userUsername)) {
                    // Filter by username (which is stored in employer_name field)
                    $sql .= " WHERE TRIM(ad.employer_name) = '" . addslashes(trim($userUsername)) . "'";
                } else {
                    return []; // No username
                }
                break;
                
            default:
                return [];
        }
        
        $sql .= " ORDER BY ad.uploaded_at DESC";
        
        return ExecuteRows($sql) ?: [];
    }
}

// Function to check if user can modify a specific document
if (!function_exists('CanModifyDocument')) {
    function CanModifyDocument($document, $currentUserLevelID, $currentUserID) {
        // Admin/Staff can modify all
        if (in_array($currentUserLevelID, [-1, 0, 1, 4])) {
            return true;
        }
        
        // Employers can only modify their own documents
        if ($currentUserLevelID == 3) {
            $userUsername = GetCurrentUserUsername($currentUserID);
            return (!empty($userUsername) && trim($document['employer_name']) == trim($userUsername));
        }
        
        return false;
    }
}

// Function to get file size
if (!function_exists('GetFileSize')) {
    function GetFileSize($filePath) {
        if (empty($filePath)) return '—';
        
        // TAMANG PATH - files are in uploads/applicant_documents folder
        $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/peso_jps/uploads/applicant_documents/' . $filePath;
        
        if (!file_exists($fullPath)) return '—';
        
        // Use @ to suppress warnings
        $bytes = @filesize($fullPath);
        
        // If filesize failed or file is empty
        if ($bytes === false) return '—';
        if ($bytes <= 0) return '—';
        
        $units = ['B', 'KB', 'MB', 'GB'];
        
        // Safe calculation with check for zero
        if ($bytes == 0) return '0 B';
        
        // Calculate power safely
        $logBytes = log($bytes);
        $log1024 = log(1024);
        
        // Prevent division by zero
        if ($log1024 == 0) return '—';
        
        $pow = floor($logBytes / $log1024);
        $pow = min($pow, count($units) - 1);
        
        // Calculate size with safe division
        $size = $bytes / pow(1024, $pow);
        
        return round($size, 2) . ' ' . $units[$pow];
    }
}

// Function to get base URL
if (!function_exists('GetBaseUrl')) {
    function GetBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'];
        return $protocol . $host;
    }
}

// Function to format date
if (!function_exists('FormatDate')) {
    function FormatDate($dateString) {
        if (empty($dateString)) return '—';
        return date('m/d/y', strtotime($dateString));
    }
}

// Function to check if file exists and log debug info
if (!function_exists('DebugFileExists')) {
    function DebugFileExists($filePath) {
        $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/peso_jps/uploads/applicant_documents/' . $filePath;
        return [
            'exists' => file_exists($fullPath),
            'path' => $fullPath,
            'url' => '/peso_jps/uploads/applicant_documents/' . $filePath
        ];
    }
}

// SweetAlert2 CSS at JS
echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Get documents data with role-based filtering
$documentsData = GetApplicantDocumentsData($currentUserLevelID, $currentUserID);
$totalDocuments = count($documentsData);

// Debug: Check if files exist
if (!empty($documentsData)) {
    foreach ($documentsData as $doc) {
        $fileDebug = DebugFileExists($doc['file_path']);
        error_log("Document ID: " . ($doc['document_id'] ?? $doc['id']) . 
                 " - File: " . $doc['file_path'] . 
                 " - Exists: " . ($fileDebug['exists'] ? 'YES' : 'NO') . 
                 " - Path: " . $fileDebug['path']);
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

// Get current user fullname for display (if Employer)
$currentUserFullName = '';
if ($currentUserLevelID == 3) {
    $currentUserFullName = GetCurrentUserFullName($currentUserID);
}

$baseUrl = GetBaseUrl();
$currentPage = $_SERVER['PHP_SELF'];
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
.document-management-wrapper {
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
.document-header {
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

.document-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
}

.document-header h1 {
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
.document-stats {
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

/* ===== DOCUMENTS TABLE ===== */
.table-container {
    background: var(--lighter);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--gray-200);
    margin-bottom: 2rem;
    overflow-x: auto;
}

.documents-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
    min-width: 1000px;
}

.documents-table th {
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

.documents-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--gray-200);
    color: var(--gray-600);
    vertical-align: middle;
}

.documents-table tr {
    transition: var(--transition);
}

.documents-table tbody tr:hover {
    background: var(--gray-50);
}

.documents-table tbody tr:last-child td {
    border-bottom: none;
}

/* Employer-owned row highlight */
.employer-owned-row {
    background-color: rgba(139, 92, 246, 0.05);
    border-left: 3px solid #8b5cf6;
}

/* Applicant Name */
.applicant-name {
    font-weight: 500;
    color: var(--gray-800);
}

/* File Info */
.file-info {
    display: flex;
    flex-direction: column;
}

/* === FILENAME: plain text lang, hindi clickable === */
.file-name-text {
    font-weight: 500;
    color: var(--gray-700);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.file-name-text i {
    color: var(--gray-500);
    font-size: 1rem;
}

.file-meta {
    font-size: 0.7rem;
    color: var(--gray-500);
    margin-top: 0.2rem;
    margin-left: 2rem;
}

/* Employer Name - Now showing fullname */
.employer-name {
    font-weight: 500;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.employer-fullname {
    font-weight: 600;
    color: var(--primary-dark);
}

.employer-username {
    font-size: 0.7rem;
    color: var(--gray-500);
    margin-left: 0.25rem;
}

/* Date */
.upload-date {
    font-size: 0.85rem;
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

.btn-view     { background: linear-gradient(135deg, #28a745, #34d399); }
.btn-download { background: linear-gradient(135deg, #0ea5e9, #6366f1); }
.btn-edit     { background: linear-gradient(135deg, #17a2b8, #3b82f6); }
.btn-delete   { background: linear-gradient(135deg, #dc3545, #f87171); }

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

/* ===== FILE PREVIEW MODAL ===== */
.preview-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.75);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    backdrop-filter: blur(4px);
    animation: fadeIn 0.2s ease-out;
}

.preview-modal-overlay.active {
    display: flex;
}

.preview-modal {
    background: #fff;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-xl);
    width: 100%;
    max-width: 960px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: slideUp 0.25s ease-out;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}

.preview-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--gray-200);
    background: var(--gray-50);
    gap: 1rem;
}

.preview-modal-title {
    font-weight: 600;
    font-size: 1rem;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.preview-modal-actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-shrink: 0;
}

.preview-modal-close {
    background: var(--gray-200);
    border: none;
    border-radius: var(--radius-md);
    width: 36px;
    height: 36px;
    cursor: pointer;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    color: var(--gray-600);
}

.preview-modal-close:hover {
    background: var(--danger);
    color: white;
}

.preview-modal-body {
    flex: 1;
    overflow: hidden;
    background: var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    position: relative;
}

/* Loading spinner inside modal */
.preview-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    color: var(--gray-500);
    font-size: 0.9rem;
}

.preview-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid var(--gray-300);
    border-top-color: var(--primary);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* PDF / Office embedded iframe */
.preview-iframe {
    width: 100%;
    height: 70vh;
    border: none;
    display: block;
}

/* Image preview */
.preview-image {
    max-width: 100%;
    max-height: 70vh;
    object-fit: contain;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-md);
}

/* Unsupported file notice */
.preview-unsupported {
    text-align: center;
    padding: 3rem 2rem;
    color: var(--gray-500);
}

.preview-unsupported .unsupported-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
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
    .document-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-grid {
        gap: 0.5rem;
    }
    
    .search-wrapper {
        flex: 100%;
        min-width: 100%;
    }
    
    .filter-actions {
        flex: 100%;
        justify-content: flex-start;
        margin-top: 0.25rem;
    }
}

@media (max-width: 768px) {
    .document-management-wrapper {
        padding: 1rem;
    }
    
    .document-header {
        flex-direction: column;
        gap: 0.75rem;
        text-align: center;
        padding: 1.25rem;
    }
    
    .document-header h1 {
        font-size: 1.5rem;
    }
    
    .user-type-badge {
        height: 38px;
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
    }
    
    .document-stats {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .filter-section {
        padding: 1rem;
    }
    
    .btn {
        flex: 1;
        padding: 0 0.75rem;
        font-size: 0.85rem;
    }
    
    .documents-table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    
    .action-buttons {
        flex-direction: row;
        min-width: 130px;
    }
    
    .btn-action {
        flex: 1;
        padding: 0.4rem 0.4rem;
        font-size: 0.7rem;
        min-width: 40px;
    }

    .preview-modal {
        max-height: 95vh;
    }

    .preview-iframe {
        height: 60vh;
    }
}
</style>

<!-- ===== FILE PREVIEW MODAL ===== -->
<div class="preview-modal-overlay" id="previewModalOverlay" onclick="closePreviewOnOverlay(event)">
    <div class="preview-modal" id="previewModal">
        <div class="preview-modal-header">
            <div class="preview-modal-title" id="previewModalTitle">
                📄 <span id="previewFileName">Document</span>
            </div>
            <div class="preview-modal-actions">
                <!-- Download button inside modal -->
                <a id="previewDownloadBtn" href="#" class="btn-action btn-download" title="Download this file" style="height:36px; padding: 0 1rem; font-size:0.8rem;">
                    ⬇️ Download
                </a>
                <button class="preview-modal-close" onclick="closePreviewModal()" title="Close">✕</button>
            </div>
        </div>
        <div class="preview-modal-body" id="previewModalBody">
            <div class="preview-loading" id="previewLoading">
                <div class="preview-spinner"></div>
                <span>Loading preview...</span>
            </div>
        </div>
    </div>
</div>

<div class="document-management-wrapper">
    <!-- Header Section -->
    <div class="document-header">
        <h1>
            <span class="section-title-icon">📄</span>
            Applicant Documents
            <?php if ($currentUserLevelID == 3 && !empty($currentUserFullName)): ?>
            <span style="font-size: 1rem; color: var(--gray-500); margin-left: 0.5rem;">
                - <?php echo htmlspecialchars($currentUserFullName); ?>
            </span>
            <?php endif; ?>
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
        <span>You are viewing documents for <strong><?php echo htmlspecialchars($currentUserFullName); ?></strong> only. You cannot see other employers' documents.</span>
    </div>
    <?php elseif (in_array($currentUserLevelID, [-1, 0, 1, 4])): ?>
    <div class="role-notice">
        <span>👑</span>
        <span>You have <strong>FULL ACCESS</strong> to all applicant documents.</span>
    </div>
    <?php endif; ?>
    
    <!-- Statistics -->
    <?php if (!empty($documentsData)): ?>
    <div class="document-stats">
        <div class="stat-box">
            <div class="stat-icon">📄</div>
            <div class="stat-number"><?php echo $totalDocuments; ?></div>
            <div class="stat-label">TOTAL DOCUMENTS</div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Search and Filter Section -->
    <div class="filter-section">
        <div class="filter-title">
            <span>🔍</span>
            Search Documents
        </div>
        <div class="filter-grid">
            <div class="search-wrapper">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       id="searchInput" 
                       class="search-input" 
                       placeholder="Search by applicant name or file name..."
                       autocomplete="off">
            </div>
            
            <div class="filter-actions">
                <button onclick="performSearch()" class="btn btn-primary">
                    <span class="btn-icon">🔍</span>
                    Search
                </button>
                
                <button onclick="resetFilters()" class="btn btn-secondary">
                    <span class="btn-icon">↻</span>
                    Reset
                </button>
                
                <!-- ADD BUTTON - Only for Admin/Staff -->
                <?php if ($isAdmin || $isStaff): ?>
                <a href="http://localhost/peso_jps/ApplicantDocuments2List?showadd=1" class="btn btn-success">
                    <span class="btn-icon">+</span>
                    Add Document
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
    
    <!-- Documents Table -->
    <?php if (!empty($documentsData)): ?>
    <div class="table-container">
        <table class="documents-table" id="documentsTable">
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>File Information</th>
                    <th>Employer Name</th>
                    <th>Upload Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($documentsData as $doc): 
                    $docId = $doc['document_id'] ?? $doc['id'];
                    $filePath = $doc['file_path'] ?? '';
                    $fileName = basename($filePath);
                    $fileSize = GetFileSize($filePath);
                    $applicantName = htmlspecialchars($doc['applicant_name_formatted'] ?? '—');
                    
                    // Use the fullname from users table if available, otherwise use the username
                    $employerDisplayName = !empty($doc['employer_fullname']) ? htmlspecialchars($doc['employer_fullname']) : htmlspecialchars($doc['employer_username'] ?? '—');
                    $employerUsername = htmlspecialchars($doc['employer_username'] ?? '');
                    
                    $uploadedAt = FormatDate($doc['uploaded_at'] ?? '');
                    
                    // Check if this document belongs to current user's employer
                    $isOwnedByCurrentEmployer = false;
                    if ($currentUserLevelID == 3 && !empty($currentUsername)) {
                        $isOwnedByCurrentEmployer = (trim($doc['employer_username']) == trim($currentUsername));
                    }
                    $rowClass = ($currentUserLevelID == 3 && $isOwnedByCurrentEmployer) ? 'employer-owned-row' : '';
                    
                    // Check if user can modify
                    $canModify = CanModifyDocument($doc, $currentUserLevelID, $currentUserID);
                    
                    // Build search string
                    $searchString = strtolower(
                        $applicantName . ' ' . 
                        $fileName . ' ' .
                        $employerDisplayName
                    );

                    // FIXED: File URL for viewing
                    $fileViewUrl = '/peso_jps/uploads/applicant_documents/' . $filePath;
                    
                    // FIXED: DIRECT DOWNLOAD URL - hindi na dumadaan sa route
                    $fileDownloadUrl = '/peso_jps/uploads/applicant_documents/' . $filePath;
                    
                    // Debug: Check if file exists
                    $fileDebug = DebugFileExists($filePath);
                ?>
                <tr class="document-row <?php echo $rowClass; ?>" 
                    data-search="<?php echo htmlspecialchars($searchString); ?>">
                    
                    <!-- Applicant Column -->
                    <td>
                        <span class="applicant-name">
                            <i class="far fa-user" style="margin-right: 0.5rem; color: var(--gray-400);"></i>
                            <?php echo $applicantName; ?>
                        </span>
                    </td>
                    
                    <!-- File Information Column -->
                    <td>
                        <div class="file-info">
                            <span class="file-name-text">
                                <i class="fas fa-file"></i>
                                <?php echo htmlspecialchars($fileName); ?>
                                <?php if (!$fileDebug['exists']): ?>
                                <span style="color: #ef4444; font-size: 0.7rem; margin-left: 0.5rem;">(File missing)</span>
                                <?php endif; ?>
                            </span>
                            <?php if ($fileSize !== '—'): ?>
                            <span class="file-meta">
                                <i class="fas fa-weight-hanging"></i> <?php echo $fileSize; ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </td>
                    
                    <!-- Employer Name Column -->
                    <td>
                        <span class="employer-name">
                            <i class="fas fa-building" style="margin-right: 0.5rem; color: var(--gray-400);"></i>
                            <span class="employer-fullname" title="Username: <?php echo $employerUsername; ?>">
                                <?php echo $employerDisplayName; ?>
                            </span>
                            <?php if ($isAdmin || $isStaff): ?>
                            <span class="employer-username">(<?php echo $employerUsername; ?>)</span>
                            <?php endif; ?>
                            <?php if ($currentUserLevelID == 3 && $isOwnedByCurrentEmployer): ?>
                            <span style="font-size: 0.7rem; color: #8b5cf6; font-weight: 600; margin-left: 0.25rem;">
                                (Your Company)
                            </span>
                            <?php endif; ?>
                        </span>
                    </td>
                    
                    <!-- Upload Date Column -->
                    <td>
                        <span class="upload-date">
                            <i class="far fa-calendar" style="margin-right: 0.5rem; color: var(--gray-400);"></i>
                            <?php echo $uploadedAt; ?>
                        </span>
                    </td>
                    
                    <!-- Actions Column -->
                    <td>
                        <div class="action-buttons">
                            <!-- VIEW BUTTON → opens preview modal -->
                            <button
                                class="btn-action btn-view"
                                title="Preview document"
                                onclick="openPreviewModal(
                                    '<?php echo addslashes(htmlspecialchars($fileName)); ?>',
                                    '<?php echo addslashes($fileViewUrl); ?>',
                                    '<?php echo addslashes($fileDownloadUrl); ?>'
                                )">
                                <span>👁️</span> View
                            </button>

                            <!-- DOWNLOAD BUTTON → direct link to file -->
                            <a href="<?php echo $fileDownloadUrl; ?>" class="btn-action btn-download" title="Download file" download>
                                <span>⬇️</span> DL
                            </a>
                            
                            <!-- EDIT BUTTON - Only for Admin/Staff -->
                            <?php if ($isAdmin || $isStaff): ?>
                            <a href="/peso_jps/ApplicantDocuments2Edit/<?php echo $docId; ?>" class="btn-action btn-edit" title="Edit">
                                <span>✏️</span> Edit
                            </a>
                            <?php endif; ?>
                            
                            <!-- DELETE BUTTON - Only for Admin/Staff -->
                            <?php if ($isAdmin || $isStaff): ?>
                            <a href="javascript:void(0);" 
                               class="btn-action btn-delete" 
                               title="Delete"
                               onclick="confirmDelete(<?php echo $docId; ?>, '<?php echo addslashes($fileName); ?>')">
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
        <div class="empty-icon">📄</div>
        <h3>No Documents Found</h3>
        <p>
            <?php if ($currentUserLevelID == 3): ?>
            No documents found for <strong><?php echo htmlspecialchars($currentUserFullName); ?></strong>. 
            Documents will appear here when staff assigns documents to your company.
            <?php else: ?>
            No documents have been uploaded yet.
            <?php endif; ?>
        </p>
        
        <?php if ($isAdmin || $isStaff): ?>
        <a href="http://localhost/peso_jps/ApplicantDocuments2List?showadd=1" class="btn btn-success" style="margin-top: 1rem;">
            <span class="btn-icon">+</span>
            Add Document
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
    
    const rows = document.querySelectorAll('.document-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const matchesSearch = searchTerm === '' || row.dataset.search.includes(searchTerm);
        
        if (matchesSearch) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    updateActiveFilters(searchTerm);
    
    const tableContainer = document.querySelector('.table-container');
    const noResultsMsg = document.querySelector('.no-results-message');
    
    if (visibleCount === 0 && rows.length > 0) {
        if (!noResultsMsg && tableContainer) {
            const message = document.createElement('div');
            message.className = 'empty-state no-results-message';
            message.innerHTML = `
                <div class="empty-icon">🔍</div>
                <h3>No Results Found</h3>
                <p>No documents match your search criteria.</p>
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

function updateActiveFilters(searchTerm) {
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
    
    activeFiltersDiv.style.display = hasActiveFilters ? 'block' : 'none';
}

function resetFilters() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.value = '';
    
    const rows = document.querySelectorAll('.document-row');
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
function confirmDelete(documentId, fileName) {
    Swal.fire({
        title: 'Delete Document?',
        html: `
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">📄</div>
                <p style="font-size: 1rem; margin-bottom: 0.5rem; color: var(--gray-800);">
                    Are you sure you want to delete this document?
                </p>
                <div style="background: var(--gray-100); padding: 0.75rem; border-radius: var(--radius-md); margin: 0.75rem 0;">
                    <div style="font-weight: 600; color: var(--danger); margin-bottom: 0.2rem;">
                        ${fileName}
                    </div>
                </div>
                <p style="font-size: 0.8rem; color: var(--gray-500);">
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
            popup: 'swal-popup',
            title: 'swal-title',
            confirmButton: 'swal-confirm-btn',
            cancelButton: 'swal-cancel-btn'
        },
        preConfirm: () => {
            Swal.showLoading();
            setTimeout(() => {
                window.location.href = '/peso_jps/ApplicantDocuments2Delete/' + documentId;
            }, 500);
        }
    });
}

// ===== FILE PREVIEW MODAL =====
const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
const pdfExtension    = 'pdf';
// Office files: use Google Docs Viewer for inline preview
const officeExtensions = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

function getFileExtension(fileName) {
    return fileName.split('.').pop().toLowerCase();
}

function openPreviewModal(fileName, fileViewUrl, fileDownloadUrl) {
    const overlay      = document.getElementById('previewModalOverlay');
    const body         = document.getElementById('previewModalBody');
    const titleEl      = document.getElementById('previewFileName');
    const downloadBtn  = document.getElementById('previewDownloadBtn');

    // Set title & download link
    titleEl.textContent    = fileName;
    downloadBtn.href       = fileDownloadUrl;

    // Show overlay
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    // Show loading spinner
    body.innerHTML = `
        <div class="preview-loading" id="previewLoading">
            <div class="preview-spinner"></div>
            <span>Loading preview...</span>
        </div>
    `;

    // Log for debugging
    console.log('Preview URL:', fileViewUrl);
    console.log('Download URL:', fileDownloadUrl);

    const ext = getFileExtension(fileName);

    if (imageExtensions.includes(ext)) {
        // IMAGE PREVIEW
        const img = document.createElement('img');
        img.className = 'preview-image';
        img.alt = fileName;
        img.onload = () => { 
            body.innerHTML = ''; 
            body.appendChild(img); 
        };
        img.onerror = (e) => {
            console.error('Image failed to load:', fileViewUrl, e);
            showUnsupported(body, fileName, fileDownloadUrl, 'Image could not be loaded. File might be missing or corrupted.');
        };
        img.src = fileViewUrl;

    } else if (ext === pdfExtension) {
        // PDF PREVIEW
        const iframe = document.createElement('iframe');
        iframe.className = 'preview-iframe';
        iframe.title = fileName;
        iframe.src = fileViewUrl + '#toolbar=0&navpanes=0&scrollbar=1';
        iframe.onerror = (e) => {
            console.error('PDF failed to load:', fileViewUrl, e);
            showUnsupported(body, fileName, fileDownloadUrl, 'PDF could not be loaded. File might be missing.');
        };
        body.innerHTML = '';
        body.appendChild(iframe);

    } else if (officeExtensions.includes(ext)) {
        // OFFICE FILES → Google Docs Viewer
        // Make sure URL is absolute for Google Viewer
        let absoluteUrl = fileViewUrl;
        if (!absoluteUrl.startsWith('http')) {
            absoluteUrl = window.location.protocol + '//' + window.location.host + absoluteUrl;
        }
        
        const googleViewUrl = 'https://docs.google.com/viewer?url=' + encodeURIComponent(absoluteUrl) + '&embedded=true';
        console.log('Google Viewer URL:', googleViewUrl);
        
        const iframe = document.createElement('iframe');
        iframe.className = 'preview-iframe';
        iframe.title = fileName;
        iframe.src = googleViewUrl;
        iframe.onerror = (e) => {
            console.error('Google Viewer failed:', e);
            showUnsupported(body, fileName, fileDownloadUrl, 'Could not load document in Google Viewer.');
        };
        body.innerHTML = '';
        body.appendChild(iframe);

    } else {
        // UNSUPPORTED
        showUnsupported(body, fileName, fileDownloadUrl);
    }
}

function showUnsupported(body, fileName, fileDownloadUrl, customMessage = '') {
    const ext = fileName.split('.').pop().toUpperCase();
    const message = customMessage || `This file type (${ext}) cannot be previewed in the browser.`;
    
    body.innerHTML = `
        <div class="preview-unsupported">
            <div class="unsupported-icon">📁</div>
            <h3 style="color: var(--gray-700); margin-bottom: 0.5rem;">Preview Not Available</h3>
            <p style="color: var(--gray-500); font-size: 0.9rem; margin-bottom: 0.5rem;">
                ${message}
            </p>
            <p style="color: var(--gray-400); font-size: 0.8rem; margin-bottom: 1.25rem;">
                Please download the file to view it.
            </p>
            <a href="${fileDownloadUrl}" class="btn-action btn-download" style="padding: 0.6rem 1.5rem; font-size: 0.9rem; height: auto; border-radius: 0.5rem;">
                ⬇️ Download File
            </a>
        </div>
    `;
}

function closePreviewModal() {
    const overlay = document.getElementById('previewModalOverlay');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
    // Clear iframe/content to stop any loading
    document.getElementById('previewModalBody').innerHTML = '';
}

function closePreviewOnOverlay(event) {
    // Close only when clicking the dark backdrop, not the modal itself
    if (event.target === document.getElementById('previewModalOverlay')) {
        closePreviewModal();
    }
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
    
    // Keyboard shortcut: Ctrl+F to focus search
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            const searchInput = document.getElementById('searchInput');
            if (searchInput) searchInput.focus();
        }
        
        // ESC closes modal OR clears search
        if (e.key === 'Escape') {
            const overlay = document.getElementById('previewModalOverlay');
            if (overlay && overlay.classList.contains('active')) {
                closePreviewModal();
                return;
            }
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
