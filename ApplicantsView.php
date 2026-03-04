<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$ApplicantsView = &$Page;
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
<form name="fapplicantsview" id="fapplicantsview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicants: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fapplicantsview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicantsview")
        .setPageId("view")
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
<input type="hidden" name="t" value="applicants">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_applicants_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->fname->Visible) { // fname ?>
    <tr id="r_fname"<?= $Page->fname->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_fname"><?= $Page->fname->caption() ?></span></td>
        <td data-name="fname"<?= $Page->fname->cellAttributes() ?>>
<span id="el_applicants_fname">
<span<?= $Page->fname->viewAttributes() ?>>
<?= $Page->fname->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->mname->Visible) { // mname ?>
    <tr id="r_mname"<?= $Page->mname->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_mname"><?= $Page->mname->caption() ?></span></td>
        <td data-name="mname"<?= $Page->mname->cellAttributes() ?>>
<span id="el_applicants_mname">
<span<?= $Page->mname->viewAttributes() ?>>
<?= $Page->mname->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->lname->Visible) { // lname ?>
    <tr id="r_lname"<?= $Page->lname->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_lname"><?= $Page->lname->caption() ?></span></td>
        <td data-name="lname"<?= $Page->lname->cellAttributes() ?>>
<span id="el_applicants_lname">
<span<?= $Page->lname->viewAttributes() ?>>
<?= $Page->lname->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->suffix->Visible) { // suffix ?>
    <tr id="r_suffix"<?= $Page->suffix->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_suffix"><?= $Page->suffix->caption() ?></span></td>
        <td data-name="suffix"<?= $Page->suffix->cellAttributes() ?>>
<span id="el_applicants_suffix">
<span<?= $Page->suffix->viewAttributes() ?>>
<?= $Page->suffix->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->birthday->Visible) { // birthday ?>
    <tr id="r_birthday"<?= $Page->birthday->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_birthday"><?= $Page->birthday->caption() ?></span></td>
        <td data-name="birthday"<?= $Page->birthday->cellAttributes() ?>>
<span id="el_applicants_birthday">
<span<?= $Page->birthday->viewAttributes() ?>>
<?= $Page->birthday->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->civil->Visible) { // civil ?>
    <tr id="r_civil"<?= $Page->civil->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_civil"><?= $Page->civil->caption() ?></span></td>
        <td data-name="civil"<?= $Page->civil->cellAttributes() ?>>
<span id="el_applicants_civil">
<span<?= $Page->civil->viewAttributes() ?>>
<?= $Page->civil->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sex->Visible) { // sex ?>
    <tr id="r_sex"<?= $Page->sex->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_sex"><?= $Page->sex->caption() ?></span></td>
        <td data-name="sex"<?= $Page->sex->cellAttributes() ?>>
<span id="el_applicants_sex">
<span<?= $Page->sex->viewAttributes() ?>>
<?= $Page->sex->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
    <tr id="r_city"<?= $Page->city->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_city"><?= $Page->city->caption() ?></span></td>
        <td data-name="city"<?= $Page->city->cellAttributes() ?>>
<span id="el_applicants_city">
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
    <tr id="r_barangay"<?= $Page->barangay->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_barangay"><?= $Page->barangay->caption() ?></span></td>
        <td data-name="barangay"<?= $Page->barangay->cellAttributes() ?>>
<span id="el_applicants_barangay">
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->street->Visible) { // street ?>
    <tr id="r_street"<?= $Page->street->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_street"><?= $Page->street->caption() ?></span></td>
        <td data-name="street"<?= $Page->street->cellAttributes() ?>>
<span id="el_applicants_street">
<span<?= $Page->street->viewAttributes() ?>>
<?= $Page->street->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->phone->Visible) { // phone ?>
    <tr id="r_phone"<?= $Page->phone->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_phone"><?= $Page->phone->caption() ?></span></td>
        <td data-name="phone"<?= $Page->phone->cellAttributes() ?>>
<span id="el_applicants_phone">
<span<?= $Page->phone->viewAttributes() ?>>
<?= $Page->phone->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
    <tr id="r__email"<?= $Page->_email->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants__email"><?= $Page->_email->caption() ?></span></td>
        <td data-name="_email"<?= $Page->_email->cellAttributes() ?>>
<span id="el_applicants__email">
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_working->Visible) { // is_working ?>
    <tr id="r_is_working"<?= $Page->is_working->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_working"><?= $Page->is_working->caption() ?></span></td>
        <td data-name="is_working"<?= $Page->is_working->cellAttributes() ?>>
<span id="el_applicants_is_working">
<span<?= $Page->is_working->viewAttributes() ?>>
<?= $Page->is_working->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_student->Visible) { // is_student ?>
    <tr id="r_is_student"<?= $Page->is_student->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_student"><?= $Page->is_student->caption() ?></span></td>
        <td data-name="is_student"<?= $Page->is_student->cellAttributes() ?>>
<span id="el_applicants_is_student">
<span<?= $Page->is_student->viewAttributes() ?>>
<?= $Page->is_student->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_overseas->Visible) { // is_overseas ?>
    <tr id="r_is_overseas"<?= $Page->is_overseas->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_overseas"><?= $Page->is_overseas->caption() ?></span></td>
        <td data-name="is_overseas"<?= $Page->is_overseas->cellAttributes() ?>>
<span id="el_applicants_is_overseas">
<span<?= $Page->is_overseas->viewAttributes() ?>>
<?= $Page->is_overseas->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_available->Visible) { // is_available ?>
    <tr id="r_is_available"<?= $Page->is_available->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_available"><?= $Page->is_available->caption() ?></span></td>
        <td data-name="is_available"<?= $Page->is_available->cellAttributes() ?>>
<span id="el_applicants_is_available">
<span<?= $Page->is_available->viewAttributes() ?>>
<?= $Page->is_available->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
    <tr id="r_is_shortlisted"<?= $Page->is_shortlisted->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_shortlisted"><?= $Page->is_shortlisted->caption() ?></span></td>
        <td data-name="is_shortlisted"<?= $Page->is_shortlisted->cellAttributes() ?>>
<span id="el_applicants_is_shortlisted">
<span<?= $Page->is_shortlisted->viewAttributes() ?>>
<?= $Page->is_shortlisted->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
    <tr id="r_is_blacklisted"<?= $Page->is_blacklisted->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_blacklisted"><?= $Page->is_blacklisted->caption() ?></span></td>
        <td data-name="is_blacklisted"<?= $Page->is_blacklisted->cellAttributes() ?>>
<span id="el_applicants_is_blacklisted">
<span<?= $Page->is_blacklisted->viewAttributes() ?>>
<?= $Page->is_blacklisted->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_4ps->Visible) { // is_4ps ?>
    <tr id="r_is_4ps"<?= $Page->is_4ps->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_4ps"><?= $Page->is_4ps->caption() ?></span></td>
        <td data-name="is_4ps"<?= $Page->is_4ps->cellAttributes() ?>>
<span id="el_applicants_is_4ps">
<span<?= $Page->is_4ps->viewAttributes() ?>>
<?= $Page->is_4ps->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
    <tr id="r_is_jobstart"<?= $Page->is_jobstart->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_jobstart"><?= $Page->is_jobstart->caption() ?></span></td>
        <td data-name="is_jobstart"<?= $Page->is_jobstart->cellAttributes() ?>>
<span id="el_applicants_is_jobstart">
<span<?= $Page->is_jobstart->viewAttributes() ?>>
<?= $Page->is_jobstart->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->is_spes->Visible) { // is_spes ?>
    <tr id="r_is_spes"<?= $Page->is_spes->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_is_spes"><?= $Page->is_spes->caption() ?></span></td>
        <td data-name="is_spes"<?= $Page->is_spes->cellAttributes() ?>>
<span id="el_applicants_is_spes">
<span<?= $Page->is_spes->viewAttributes() ?>>
<?= $Page->is_spes->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
    <tr id="r_processed_by"<?= $Page->processed_by->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_processed_by"><?= $Page->processed_by->caption() ?></span></td>
        <td data-name="processed_by"<?= $Page->processed_by->cellAttributes() ?>>
<span id="el_applicants_processed_by">
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
    <tr id="r_upload_id"<?= $Page->upload_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_upload_id"><?= $Page->upload_id->caption() ?></span></td>
        <td data-name="upload_id"<?= $Page->upload_id->cellAttributes() ?>>
<span id="el_applicants_upload_id">
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->created_at->Visible) { // created_at ?>
    <tr id="r_created_at"<?= $Page->created_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_created_at"><?= $Page->created_at->caption() ?></span></td>
        <td data-name="created_at"<?= $Page->created_at->cellAttributes() ?>>
<span id="el_applicants_created_at">
<span<?= $Page->created_at->viewAttributes() ?>>
<?= $Page->created_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->updated_at->Visible) { // updated_at ?>
    <tr id="r_updated_at"<?= $Page->updated_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_updated_at"><?= $Page->updated_at->caption() ?></span></td>
        <td data-name="updated_at"<?= $Page->updated_at->cellAttributes() ?>>
<span id="el_applicants_updated_at">
<span<?= $Page->updated_at->viewAttributes() ?>>
<?= $Page->updated_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->deleted_at->Visible) { // deleted_at ?>
    <tr id="r_deleted_at"<?= $Page->deleted_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicants_deleted_at"><?= $Page->deleted_at->caption() ?></span></td>
        <td data-name="deleted_at"<?= $Page->deleted_at->cellAttributes() ?>>
<span id="el_applicants_deleted_at">
<span<?= $Page->deleted_at->viewAttributes() ?>>
<?= $Page->deleted_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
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
