<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Applicants2Delete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicants2: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fapplicants2delete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicants2delete")
        .setPageId("delete")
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
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fapplicants2delete" id="fapplicants2delete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="applicants2">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($Page->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?= HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid <?= $Page->TableGridClass ?>">
<div class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<table class="<?= $Page->TableClass ?>">
    <thead>
    <tr class="ew-table-header">
<?php if ($Page->id->Visible) { // id ?>
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_applicants2_id" class="applicants2_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->fname->Visible) { // fname ?>
        <th class="<?= $Page->fname->headerCellClass() ?>"><span id="elh_applicants2_fname" class="applicants2_fname"><?= $Page->fname->caption() ?></span></th>
<?php } ?>
<?php if ($Page->mname->Visible) { // mname ?>
        <th class="<?= $Page->mname->headerCellClass() ?>"><span id="elh_applicants2_mname" class="applicants2_mname"><?= $Page->mname->caption() ?></span></th>
<?php } ?>
<?php if ($Page->lname->Visible) { // lname ?>
        <th class="<?= $Page->lname->headerCellClass() ?>"><span id="elh_applicants2_lname" class="applicants2_lname"><?= $Page->lname->caption() ?></span></th>
<?php } ?>
<?php if ($Page->suffix->Visible) { // suffix ?>
        <th class="<?= $Page->suffix->headerCellClass() ?>"><span id="elh_applicants2_suffix" class="applicants2_suffix"><?= $Page->suffix->caption() ?></span></th>
<?php } ?>
<?php if ($Page->birthday->Visible) { // birthday ?>
        <th class="<?= $Page->birthday->headerCellClass() ?>"><span id="elh_applicants2_birthday" class="applicants2_birthday"><?= $Page->birthday->caption() ?></span></th>
<?php } ?>
<?php if ($Page->civil->Visible) { // civil ?>
        <th class="<?= $Page->civil->headerCellClass() ?>"><span id="elh_applicants2_civil" class="applicants2_civil"><?= $Page->civil->caption() ?></span></th>
<?php } ?>
<?php if ($Page->sex->Visible) { // sex ?>
        <th class="<?= $Page->sex->headerCellClass() ?>"><span id="elh_applicants2_sex" class="applicants2_sex"><?= $Page->sex->caption() ?></span></th>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
        <th class="<?= $Page->city->headerCellClass() ?>"><span id="elh_applicants2_city" class="applicants2_city"><?= $Page->city->caption() ?></span></th>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
        <th class="<?= $Page->barangay->headerCellClass() ?>"><span id="elh_applicants2_barangay" class="applicants2_barangay"><?= $Page->barangay->caption() ?></span></th>
<?php } ?>
<?php if ($Page->street->Visible) { // street ?>
        <th class="<?= $Page->street->headerCellClass() ?>"><span id="elh_applicants2_street" class="applicants2_street"><?= $Page->street->caption() ?></span></th>
<?php } ?>
<?php if ($Page->phone->Visible) { // phone ?>
        <th class="<?= $Page->phone->headerCellClass() ?>"><span id="elh_applicants2_phone" class="applicants2_phone"><?= $Page->phone->caption() ?></span></th>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
        <th class="<?= $Page->_email->headerCellClass() ?>"><span id="elh_applicants2__email" class="applicants2__email"><?= $Page->_email->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_working->Visible) { // is_working ?>
        <th class="<?= $Page->is_working->headerCellClass() ?>"><span id="elh_applicants2_is_working" class="applicants2_is_working"><?= $Page->is_working->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_student->Visible) { // is_student ?>
        <th class="<?= $Page->is_student->headerCellClass() ?>"><span id="elh_applicants2_is_student" class="applicants2_is_student"><?= $Page->is_student->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_overseas->Visible) { // is_overseas ?>
        <th class="<?= $Page->is_overseas->headerCellClass() ?>"><span id="elh_applicants2_is_overseas" class="applicants2_is_overseas"><?= $Page->is_overseas->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_available->Visible) { // is_available ?>
        <th class="<?= $Page->is_available->headerCellClass() ?>"><span id="elh_applicants2_is_available" class="applicants2_is_available"><?= $Page->is_available->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
        <th class="<?= $Page->is_shortlisted->headerCellClass() ?>"><span id="elh_applicants2_is_shortlisted" class="applicants2_is_shortlisted"><?= $Page->is_shortlisted->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
        <th class="<?= $Page->is_blacklisted->headerCellClass() ?>"><span id="elh_applicants2_is_blacklisted" class="applicants2_is_blacklisted"><?= $Page->is_blacklisted->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_4ps->Visible) { // is_4ps ?>
        <th class="<?= $Page->is_4ps->headerCellClass() ?>"><span id="elh_applicants2_is_4ps" class="applicants2_is_4ps"><?= $Page->is_4ps->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
        <th class="<?= $Page->is_jobstart->headerCellClass() ?>"><span id="elh_applicants2_is_jobstart" class="applicants2_is_jobstart"><?= $Page->is_jobstart->caption() ?></span></th>
<?php } ?>
<?php if ($Page->is_spes->Visible) { // is_spes ?>
        <th class="<?= $Page->is_spes->headerCellClass() ?>"><span id="elh_applicants2_is_spes" class="applicants2_is_spes"><?= $Page->is_spes->caption() ?></span></th>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
        <th class="<?= $Page->processed_by->headerCellClass() ?>"><span id="elh_applicants2_processed_by" class="applicants2_processed_by"><?= $Page->processed_by->caption() ?></span></th>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
        <th class="<?= $Page->upload_id->headerCellClass() ?>"><span id="elh_applicants2_upload_id" class="applicants2_upload_id"><?= $Page->upload_id->caption() ?></span></th>
<?php } ?>
    </tr>
    </thead>
    <tbody>
<?php
$Page->RecordCount = 0;
$i = 0;
while ($Page->fetch()) {
    $Page->RecordCount++;
    $Page->RowCount++;

    // Set row properties
    $Page->resetAttributes();
    $Page->RowType = RowType::VIEW; // View

    // Get the field contents
    $Page->loadRowValues($Page->CurrentRow);

    // Render row
    $Page->renderRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php if ($Page->id->Visible) { // id ?>
        <td<?= $Page->id->cellAttributes() ?>>
<span id="">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->fname->Visible) { // fname ?>
        <td<?= $Page->fname->cellAttributes() ?>>
<span id="">
<span<?= $Page->fname->viewAttributes() ?>>
<?= $Page->fname->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->mname->Visible) { // mname ?>
        <td<?= $Page->mname->cellAttributes() ?>>
<span id="">
<span<?= $Page->mname->viewAttributes() ?>>
<?= $Page->mname->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->lname->Visible) { // lname ?>
        <td<?= $Page->lname->cellAttributes() ?>>
<span id="">
<span<?= $Page->lname->viewAttributes() ?>>
<?= $Page->lname->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->suffix->Visible) { // suffix ?>
        <td<?= $Page->suffix->cellAttributes() ?>>
<span id="">
<span<?= $Page->suffix->viewAttributes() ?>>
<?= $Page->suffix->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->birthday->Visible) { // birthday ?>
        <td<?= $Page->birthday->cellAttributes() ?>>
<span id="">
<span<?= $Page->birthday->viewAttributes() ?>>
<?= $Page->birthday->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->civil->Visible) { // civil ?>
        <td<?= $Page->civil->cellAttributes() ?>>
<span id="">
<span<?= $Page->civil->viewAttributes() ?>>
<?= $Page->civil->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->sex->Visible) { // sex ?>
        <td<?= $Page->sex->cellAttributes() ?>>
<span id="">
<span<?= $Page->sex->viewAttributes() ?>>
<?= $Page->sex->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
        <td<?= $Page->city->cellAttributes() ?>>
<span id="">
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
        <td<?= $Page->barangay->cellAttributes() ?>>
<span id="">
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->street->Visible) { // street ?>
        <td<?= $Page->street->cellAttributes() ?>>
<span id="">
<span<?= $Page->street->viewAttributes() ?>>
<?= $Page->street->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->phone->Visible) { // phone ?>
        <td<?= $Page->phone->cellAttributes() ?>>
<span id="">
<span<?= $Page->phone->viewAttributes() ?>>
<?= $Page->phone->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
        <td<?= $Page->_email->cellAttributes() ?>>
<span id="">
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_working->Visible) { // is_working ?>
        <td<?= $Page->is_working->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_working->viewAttributes() ?>>
<?= $Page->is_working->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_student->Visible) { // is_student ?>
        <td<?= $Page->is_student->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_student->viewAttributes() ?>>
<?= $Page->is_student->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_overseas->Visible) { // is_overseas ?>
        <td<?= $Page->is_overseas->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_overseas->viewAttributes() ?>>
<?= $Page->is_overseas->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_available->Visible) { // is_available ?>
        <td<?= $Page->is_available->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_available->viewAttributes() ?>>
<?= $Page->is_available->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
        <td<?= $Page->is_shortlisted->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_shortlisted->viewAttributes() ?>>
<?= $Page->is_shortlisted->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
        <td<?= $Page->is_blacklisted->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_blacklisted->viewAttributes() ?>>
<?= $Page->is_blacklisted->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_4ps->Visible) { // is_4ps ?>
        <td<?= $Page->is_4ps->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_4ps->viewAttributes() ?>>
<?= $Page->is_4ps->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
        <td<?= $Page->is_jobstart->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_jobstart->viewAttributes() ?>>
<?= $Page->is_jobstart->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->is_spes->Visible) { // is_spes ?>
        <td<?= $Page->is_spes->cellAttributes() ?>>
<span id="">
<span<?= $Page->is_spes->viewAttributes() ?>>
<?= $Page->is_spes->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
        <td<?= $Page->processed_by->cellAttributes() ?>>
<span id="">
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
        <td<?= $Page->upload_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
    </tr>
<?php
}
$Page->Recordset?->free();
?>
</tbody>
</table>
</div>
</div>
<div class="ew-buttons ew-desktop-buttons">
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
