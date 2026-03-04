<?php

namespace PHPMaker2024\PESO_FINAL;

// Navbar menu
$topMenu = new Menu("navbar", true, true);
echo $topMenu->toScript();

// Sidebar menu
$sideMenu = new Menu("menu", true, false);
$sideMenu->addMenuItem(21, "mi_dashboard2", $Language->menuPhrase("21", "MenuText"), "Dashboard2", -1, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}dashboard.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(15, "mci_Job_Seekers", $Language->menuPhrase("15", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(26, "mi_applicants", $Language->menuPhrase("26", "MenuText"), "Applicants", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}applicants.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(27, "mi_applications", $Language->menuPhrase("27", "MenuText"), "Applications", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}applications.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(28, "mi_applicant_documents", $Language->menuPhrase("28", "MenuText"), "ApplicantDocuments", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}applicant_documents.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(29, "mi_applicant_logs", $Language->menuPhrase("29", "MenuText"), "ApplicantLogs", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}applicant_logs.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(20, "mi_application_status", $Language->menuPhrase("20", "MenuText"), "ApplicationStatusList", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}application_status'), false, false, "", "", false, true);
$sideMenu->addMenuItem(1, "mi_applicants2", $Language->menuPhrase("1", "MenuText"), "Applicants2List", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}applicants'), false, false, "", "", false, true);
$sideMenu->addMenuItem(2, "mi_applications2", $Language->menuPhrase("2", "MenuText"), "Applications2List?cmd=resetall", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}applications'), false, false, "", "", false, true);
$sideMenu->addMenuItem(18, "mi_applicant_documents2", $Language->menuPhrase("18", "MenuText"), "ApplicantDocuments2List?cmd=resetall", 15, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}applicant_documents'), false, false, "", "", false, true);
$sideMenu->addMenuItem(14, "mci_Clients", $Language->menuPhrase("14", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(30, "mi_vacancies", $Language->menuPhrase("30", "MenuText"), "Vacancies", 14, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}vacancies.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(31, "mi_employers", $Language->menuPhrase("31", "MenuText"), "Employers", 14, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}employers.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(5, "mi_industries", $Language->menuPhrase("5", "MenuText"), "IndustriesList", 14, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}industries'), false, false, "", "", false, true);
$sideMenu->addMenuItem(32, "mi_reg_applicant", $Language->menuPhrase("32", "MenuText"), "RegApplicantList", 14, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}reg_applicant'), false, false, "", "", false, true);
$sideMenu->addMenuItem(13, "mci_Job_Queuee", $Language->menuPhrase("13", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(6, "mi_job_batches", $Language->menuPhrase("6", "MenuText"), "JobBatchesList", 13, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}job_batches'), false, false, "", "", false, true);
$sideMenu->addMenuItem(7, "mi_jobs", $Language->menuPhrase("7", "MenuText"), "JobsList", 13, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}jobs'), false, false, "", "", false, true);
$sideMenu->addMenuItem(12, "mci_User", $Language->menuPhrase("12", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(22, "mi_userlevelpermissions", $Language->menuPhrase("22", "MenuText"), "UserlevelpermissionsList", 12, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}userlevelpermissions'), false, false, "", "", false, true);
$sideMenu->addMenuItem(23, "mi_userlevels", $Language->menuPhrase("23", "MenuText"), "UserlevelsList", 12, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}userlevels'), false, false, "", "", false, true);
$sideMenu->addMenuItem(25, "mi_users", $Language->menuPhrase("25", "MenuText"), "Users", 12, "", AllowListMenu('{DD18B690-6D10-451B-BFDC-CA732D883B48}users.php'), false, false, "", "", false, true);
echo $sideMenu->toScript();
