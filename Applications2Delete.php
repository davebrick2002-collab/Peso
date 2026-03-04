<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Applications2Delete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applications2: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fapplications2delete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplications2delete")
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
<form name="fapplications2delete" id="fapplications2delete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="applications2">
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
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_applications2_id" class="applications2_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->application_code->Visible) { // application_code ?>
        <th class="<?= $Page->application_code->headerCellClass() ?>"><span id="elh_applications2_application_code" class="applications2_application_code"><?= $Page->application_code->caption() ?></span></th>
<?php } ?>
<?php if ($Page->vacancy_id->Visible) { // vacancy_id ?>
        <th class="<?= $Page->vacancy_id->headerCellClass() ?>"><span id="elh_applications2_vacancy_id" class="applications2_vacancy_id"><?= $Page->vacancy_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <th class="<?= $Page->applicant_id->headerCellClass() ?>"><span id="elh_applications2_applicant_id" class="applications2_applicant_id"><?= $Page->applicant_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
        <th class="<?= $Page->processed_by->headerCellClass() ?>"><span id="elh_applications2_processed_by" class="applications2_processed_by"><?= $Page->processed_by->caption() ?></span></th>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
        <th class="<?= $Page->status->headerCellClass() ?>"><span id="elh_applications2_status" class="applications2_status"><?= $Page->status->caption() ?></span></th>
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
<?php if ($Page->application_code->Visible) { // application_code ?>
        <td<?= $Page->application_code->cellAttributes() ?>>
<span id="">
<span<?= $Page->application_code->viewAttributes() ?>>
<?= $Page->application_code->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->vacancy_id->Visible) { // vacancy_id ?>
        <td<?= $Page->vacancy_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->vacancy_id->viewAttributes() ?>>
<?= $Page->vacancy_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <td<?= $Page->applicant_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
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
<?php if ($Page->status->Visible) { // status ?>
        <td<?= $Page->status->cellAttributes() ?>>
<span id="">
<span<?= $Page->status->viewAttributes() ?>>
<?= $Page->status->getViewValue() ?></span>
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
