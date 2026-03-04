<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Applicants2View = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="view">
<form name="fapplicants2view" id="fapplicants2view" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicants2: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fapplicants2view;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicants2view")
        .setPageId("view")

        // Multi-Page
        .setMultiPage(true)
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="applicants2">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (!$Page->isExport()) { ?>
<div class="ew-multi-page"><!-- multi-page -->
<div class="ew-nav<?= $Page->MultiPages->containerClasses() ?>" id="pages_Applicants2View"><!-- multi-page tabs -->
    <ul class="<?= $Page->MultiPages->navClasses() ?>" role="tablist">
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(1) ?>" data-bs-target="#tab_applicants21" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_applicants21" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(1)) ?>"><?= $Page->pageCaption(1) ?></button></li>
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(2) ?>" data-bs-target="#tab_applicants22" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_applicants22" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(2)) ?>"><?= $Page->pageCaption(2) ?></button></li>
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(3) ?>" data-bs-target="#tab_applicants23" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_applicants23" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(3)) ?>"><?= $Page->pageCaption(3) ?></button></li>
    </ul>
    <div class="<?= $Page->MultiPages->tabContentClasses() ?>">
<?php } ?>
<?php if (!$Page->isExport()) { ?>
        <div class="<?= $Page->MultiPages->tabPaneClasses(1) ?>" id="tab_applicants21" role="tabpanel"><!-- multi-page .tab-pane -->
<?php } ?>
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_applicants2_id" data-page="1">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->fname->Visible) { // fname ?>
    <tr id="r_fname"<?= $Page->fname->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_fname"><?= $Page->fname->caption() ?></span></td>
        <td data-name="fname"<?= $Page->fname->cellAttributes() ?>>
<span id="el_applicants2_fname" data-page="1">
<span<?= $Page->fname->viewAttributes() ?>>
<?= $Page->fname->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->mname->Visible) { // mname ?>
    <tr id="r_mname"<?= $Page->mname->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_mname"><?= $Page->mname->caption() ?></span></td>
        <td data-name="mname"<?= $Page->mname->cellAttributes() ?>>
<span id="el_applicants2_mname" data-page="1">
<span<?= $Page->mname->viewAttributes() ?>>
<?= $Page->mname->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->lname->Visible) { // lname ?>
    <tr id="r_lname"<?= $Page->lname->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_lname"><?= $Page->lname->caption() ?></span></td>
        <td data-name="lname"<?= $Page->lname->cellAttributes() ?>>
<span id="el_applicants2_lname" data-page="1">
<span<?= $Page->lname->viewAttributes() ?>>
<?= $Page->lname->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->suffix->Visible) { // suffix ?>
    <tr id="r_suffix"<?= $Page->suffix->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_suffix"><?= $Page->suffix->caption() ?></span></td>
        <td data-name="suffix"<?= $Page->suffix->cellAttributes() ?>>
<span id="el_applicants2_suffix" data-page="1">
<span<?= $Page->suffix->viewAttributes() ?>>
<?= $Page->suffix->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->birthday->Visible) { // birthday ?>
    <tr id="r_birthday"<?= $Page->birthday->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_birthday"><?= $Page->birthday->caption() ?></span></td>
        <td data-name="birthday"<?= $Page->birthday->cellAttributes() ?>>
<span id="el_applicants2_birthday" data-page="1">
<span<?= $Page->birthday->viewAttributes() ?>>
<?= $Page->birthday->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->civil->Visible) { // civil ?>
    <tr id="r_civil"<?= $Page->civil->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_civil"><?= $Page->civil->caption() ?></span></td>
        <td data-name="civil"<?= $Page->civil->cellAttributes() ?>>
<span id="el_applicants2_civil" data-page="1">
<span<?= $Page->civil->viewAttributes() ?>>
<?= $Page->civil->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sex->Visible) { // sex ?>
    <tr id="r_sex"<?= $Page->sex->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_sex"><?= $Page->sex->caption() ?></span></td>
        <td data-name="sex"<?= $Page->sex->cellAttributes() ?>>
<span id="el_applicants2_sex" data-page="1">
<span<?= $Page->sex->viewAttributes() ?>>
<?= $Page->sex->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
    <tr id="r_processed_by"<?= $Page->processed_by->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_processed_by"><?= $Page->processed_by->caption() ?></span></td>
        <td data-name="processed_by"<?= $Page->processed_by->cellAttributes() ?>>
<span id="el_applicants2_processed_by" data-page="1">
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
    <tr id="r_upload_id"<?= $Page->upload_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_upload_id"><?= $Page->upload_id->caption() ?></span></td>
        <td data-name="upload_id"<?= $Page->upload_id->cellAttributes() ?>>
<span id="el_applicants2_upload_id" data-page="1">
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->created_at->Visible) { // created_at ?>
    <tr id="r_created_at"<?= $Page->created_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_created_at"><?= $Page->created_at->caption() ?></span></td>
        <td data-name="created_at"<?= $Page->created_at->cellAttributes() ?>>
<span id="el_applicants2_created_at" data-page="1">
<span<?= $Page->created_at->viewAttributes() ?>>
<?= $Page->created_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->updated_at->Visible) { // updated_at ?>
    <tr id="r_updated_at"<?= $Page->updated_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_updated_at"><?= $Page->updated_at->caption() ?></span></td>
        <td data-name="updated_at"<?= $Page->updated_at->cellAttributes() ?>>
<span id="el_applicants2_updated_at" data-page="1">
<span<?= $Page->updated_at->viewAttributes() ?>>
<?= $Page->updated_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->deleted_at->Visible) { // deleted_at ?>
    <tr id="r_deleted_at"<?= $Page->deleted_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_deleted_at"><?= $Page->deleted_at->caption() ?></span></td>
        <td data-name="deleted_at"<?= $Page->deleted_at->cellAttributes() ?>>
<span id="el_applicants2_deleted_at" data-page="1">
<span<?= $Page->deleted_at->viewAttributes() ?>>
<?= $Page->deleted_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
<?php if (!$Page->isExport()) { ?>
        </div><!-- /multi-page .tab-pane -->
<?php } ?>
<?php if (!$Page->isExport()) { ?>
        <div class="<?= $Page->MultiPages->tabPaneClasses(2) ?>" id="tab_applicants22" role="tabpanel"><!-- multi-page .tab-pane -->
<?php } ?>
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->city->Visible) { // city ?>
    <tr id="r_city"<?= $Page->city->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_city"><?= $Page->city->caption() ?></span></td>
        <td data-name="city"<?= $Page->city->cellAttributes() ?>>
<span id="el_applicants2_city" data-page="2">
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
    <tr id="r_barangay"<?= $Page->barangay->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_barangay"><?= $Page->barangay->caption() ?></span></td>
        <td data-name="barangay"<?= $Page->barangay->cellAttributes() ?>>
<span id="el_applicants2_barangay" data-page="2">
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->street->Visible) { // street ?>
    <tr id="r_street"<?= $Page->street->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_street"><?= $Page->street->caption() ?></span></td>
        <td data-name="street"<?= $Page->street->cellAttributes() ?>>
<span id="el_applicants2_street" data-page="2">
<span<?= $Page->street->viewAttributes() ?>>
<?= $Page->street->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->phone->Visible) { // phone ?>
    <tr id="r_phone"<?= $Page->phone->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_phone"><?= $Page->phone->caption() ?></span></td>
        <td data-name="phone"<?= $Page->phone->cellAttributes() ?>>
<span id="el_applicants2_phone" data-page="2">
<span<?= $Page->phone->viewAttributes() ?>>
<?= $Page->phone->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
    <tr id="r__email"<?= $Page->_email->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2__email"><?= $Page->_email->caption() ?></span></td>
        <td data-name="_email"<?= $Page->_email->cellAttributes() ?>>
<span id="el_applicants2__email" data-page="2">
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
<?php if (!$Page->isExport()) { ?>
        </div><!-- /multi-page .tab-pane -->
<?php } ?>
<?php if (!$Page->isExport()) { ?>
        <div class="<?= $Page->MultiPages->tabPaneClasses(3) ?>" id="tab_applicants23" role="tabpanel"><!-- multi-page .tab-pane -->
<?php } ?>
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->is_working->Visible) { // is_working ?>
    <tr id="r_is_working"<?= $Page->is_working->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_working"><?= $Page->is_working->caption() ?></span></td>
        <td data-name="is_working"<?= $Page->is_working->cellAttributes() ?>>
<span id="el_applicants2_is_working" data-page="3">
<span<?= $Page->is_working->viewAttributes() ?>>
<?= $Page->is_working->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_student->Visible) { // is_student ?>
    <tr id="r_is_student"<?= $Page->is_student->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_student"><?= $Page->is_student->caption() ?></span></td>
        <td data-name="is_student"<?= $Page->is_student->cellAttributes() ?>>
<span id="el_applicants2_is_student" data-page="3">
<span<?= $Page->is_student->viewAttributes() ?>>
<?= $Page->is_student->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_overseas->Visible) { // is_overseas ?>
    <tr id="r_is_overseas"<?= $Page->is_overseas->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_overseas"><?= $Page->is_overseas->caption() ?></span></td>
        <td data-name="is_overseas"<?= $Page->is_overseas->cellAttributes() ?>>
<span id="el_applicants2_is_overseas" data-page="3">
<span<?= $Page->is_overseas->viewAttributes() ?>>
<?= $Page->is_overseas->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_available->Visible) { // is_available ?>
    <tr id="r_is_available"<?= $Page->is_available->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_available"><?= $Page->is_available->caption() ?></span></td>
        <td data-name="is_available"<?= $Page->is_available->cellAttributes() ?>>
<span id="el_applicants2_is_available" data-page="3">
<span<?= $Page->is_available->viewAttributes() ?>>
<?= $Page->is_available->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
    <tr id="r_is_shortlisted"<?= $Page->is_shortlisted->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_shortlisted"><?= $Page->is_shortlisted->caption() ?></span></td>
        <td data-name="is_shortlisted"<?= $Page->is_shortlisted->cellAttributes() ?>>
<span id="el_applicants2_is_shortlisted" data-page="3">
<span<?= $Page->is_shortlisted->viewAttributes() ?>>
<?= $Page->is_shortlisted->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
    <tr id="r_is_blacklisted"<?= $Page->is_blacklisted->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_blacklisted"><?= $Page->is_blacklisted->caption() ?></span></td>
        <td data-name="is_blacklisted"<?= $Page->is_blacklisted->cellAttributes() ?>>
<span id="el_applicants2_is_blacklisted" data-page="3">
<span<?= $Page->is_blacklisted->viewAttributes() ?>>
<?= $Page->is_blacklisted->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_4ps->Visible) { // is_4ps ?>
    <tr id="r_is_4ps"<?= $Page->is_4ps->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_4ps"><?= $Page->is_4ps->caption() ?></span></td>
        <td data-name="is_4ps"<?= $Page->is_4ps->cellAttributes() ?>>
<span id="el_applicants2_is_4ps" data-page="3">
<span<?= $Page->is_4ps->viewAttributes() ?>>
<?= $Page->is_4ps->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
    <tr id="r_is_jobstart"<?= $Page->is_jobstart->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_jobstart"><?= $Page->is_jobstart->caption() ?></span></td>
        <td data-name="is_jobstart"<?= $Page->is_jobstart->cellAttributes() ?>>
<span id="el_applicants2_is_jobstart" data-page="3">
<span<?= $Page->is_jobstart->viewAttributes() ?>>
<?= $Page->is_jobstart->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_spes->Visible) { // is_spes ?>
    <tr id="r_is_spes"<?= $Page->is_spes->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants2_is_spes"><?= $Page->is_spes->caption() ?></span></td>
        <td data-name="is_spes"<?= $Page->is_spes->cellAttributes() ?>>
<span id="el_applicants2_is_spes" data-page="3">
<span<?= $Page->is_spes->viewAttributes() ?>>
<?= $Page->is_spes->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
<?php if (!$Page->isExport()) { ?>
        </div><!-- /multi-page .tab-pane -->
<?php } ?>
<?php if (!$Page->isExport()) { ?>
    </div>
</div>
</div>
<?php } ?>
<?php
    if (in_array("applicant_documents2", explode(",", $Page->getCurrentDetailTable())) && $applicant_documents2->DetailView) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("applicant_documents2", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "ApplicantDocuments2Grid.php" ?>
<?php } ?>
<?php
    if (in_array("applications2", explode(",", $Page->getCurrentDetailTable())) && $applications2->DetailView) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("applications2", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "Applications2Grid.php" ?>
<?php } ?>
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
