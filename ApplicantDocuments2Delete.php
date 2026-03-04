<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$ApplicantDocuments2Delete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicant_documents2: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fapplicant_documents2delete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicant_documents2delete")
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
<form name="fapplicant_documents2delete" id="fapplicant_documents2delete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="applicant_documents2">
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
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <th class="<?= $Page->applicant_id->headerCellClass() ?>"><span id="elh_applicant_documents2_applicant_id" class="applicant_documents2_applicant_id"><?= $Page->applicant_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->file_path->Visible) { // file_path ?>
        <th class="<?= $Page->file_path->headerCellClass() ?>"><span id="elh_applicant_documents2_file_path" class="applicant_documents2_file_path"><?= $Page->file_path->caption() ?></span></th>
<?php } ?>
<?php if ($Page->uploaded_at->Visible) { // uploaded_at ?>
        <th class="<?= $Page->uploaded_at->headerCellClass() ?>"><span id="elh_applicant_documents2_uploaded_at" class="applicant_documents2_uploaded_at"><?= $Page->uploaded_at->caption() ?></span></th>
<?php } ?>
<?php if ($Page->employer_name->Visible) { // employer_name ?>
        <th class="<?= $Page->employer_name->headerCellClass() ?>"><span id="elh_applicant_documents2_employer_name" class="applicant_documents2_employer_name"><?= $Page->employer_name->caption() ?></span></th>
<?php } ?>
<?php if ($Page->vacancy_name->Visible) { // vacancy_name ?>
        <th class="<?= $Page->vacancy_name->headerCellClass() ?>"><span id="elh_applicant_documents2_vacancy_name" class="applicant_documents2_vacancy_name"><?= $Page->vacancy_name->caption() ?></span></th>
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
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <td<?= $Page->applicant_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->file_path->Visible) { // file_path ?>
        <td<?= $Page->file_path->cellAttributes() ?>>
<span id="">
<span<?= $Page->file_path->viewAttributes() ?>>
<?= GetFileViewTag($Page->file_path, $Page->file_path->getViewValue(), false) ?>
</span>
</span>
</td>
<?php } ?>
<?php if ($Page->uploaded_at->Visible) { // uploaded_at ?>
        <td<?= $Page->uploaded_at->cellAttributes() ?>>
<span id="">
<span<?= $Page->uploaded_at->viewAttributes() ?>>
<?= $Page->uploaded_at->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->employer_name->Visible) { // employer_name ?>
        <td<?= $Page->employer_name->cellAttributes() ?>>
<span id="">
<span<?= $Page->employer_name->viewAttributes() ?>>
<?= $Page->employer_name->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->vacancy_name->Visible) { // vacancy_name ?>
        <td<?= $Page->vacancy_name->cellAttributes() ?>>
<span id="">
<span<?= $Page->vacancy_name->viewAttributes() ?>>
<?= $Page->vacancy_name->getViewValue() ?></span>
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
