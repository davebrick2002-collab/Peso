<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Vacancies2Delete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { vacancies2: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fvacancies2delete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fvacancies2delete")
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
<form name="fvacancies2delete" id="fvacancies2delete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="vacancies2">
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
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_vacancies2_id" class="vacancies2_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->employer_id->Visible) { // employer_id ?>
        <th class="<?= $Page->employer_id->headerCellClass() ?>"><span id="elh_vacancies2_employer_id" class="vacancies2_employer_id"><?= $Page->employer_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->job_title->Visible) { // job_title ?>
        <th class="<?= $Page->job_title->headerCellClass() ?>"><span id="elh_vacancies2_job_title" class="vacancies2_job_title"><?= $Page->job_title->caption() ?></span></th>
<?php } ?>
<?php if ($Page->slots->Visible) { // slots ?>
        <th class="<?= $Page->slots->headerCellClass() ?>"><span id="elh_vacancies2_slots" class="vacancies2_slots"><?= $Page->slots->caption() ?></span></th>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
        <th class="<?= $Page->status->headerCellClass() ?>"><span id="elh_vacancies2_status" class="vacancies2_status"><?= $Page->status->caption() ?></span></th>
<?php } ?>
<?php if ($Page->description->Visible) { // description ?>
        <th class="<?= $Page->description->headerCellClass() ?>"><span id="elh_vacancies2_description" class="vacancies2_description"><?= $Page->description->caption() ?></span></th>
<?php } ?>
<?php if ($Page->qualification->Visible) { // qualification ?>
        <th class="<?= $Page->qualification->headerCellClass() ?>"><span id="elh_vacancies2_qualification" class="vacancies2_qualification"><?= $Page->qualification->caption() ?></span></th>
<?php } ?>
<?php if ($Page->deadline->Visible) { // deadline ?>
        <th class="<?= $Page->deadline->headerCellClass() ?>"><span id="elh_vacancies2_deadline" class="vacancies2_deadline"><?= $Page->deadline->caption() ?></span></th>
<?php } ?>
<?php if ($Page->job_type->Visible) { // job_type ?>
        <th class="<?= $Page->job_type->headerCellClass() ?>"><span id="elh_vacancies2_job_type" class="vacancies2_job_type"><?= $Page->job_type->caption() ?></span></th>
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
<?php if ($Page->employer_id->Visible) { // employer_id ?>
        <td<?= $Page->employer_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->employer_id->viewAttributes() ?>>
<?= $Page->employer_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->job_title->Visible) { // job_title ?>
        <td<?= $Page->job_title->cellAttributes() ?>>
<span id="">
<span<?= $Page->job_title->viewAttributes() ?>>
<?= $Page->job_title->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->slots->Visible) { // slots ?>
        <td<?= $Page->slots->cellAttributes() ?>>
<span id="">
<span<?= $Page->slots->viewAttributes() ?>>
<?= $Page->slots->getViewValue() ?></span>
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
<?php if ($Page->description->Visible) { // description ?>
        <td<?= $Page->description->cellAttributes() ?>>
<span id="">
<span<?= $Page->description->viewAttributes() ?>>
<?= $Page->description->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->qualification->Visible) { // qualification ?>
        <td<?= $Page->qualification->cellAttributes() ?>>
<span id="">
<span<?= $Page->qualification->viewAttributes() ?>>
<?= $Page->qualification->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->deadline->Visible) { // deadline ?>
        <td<?= $Page->deadline->cellAttributes() ?>>
<span id="">
<span<?= $Page->deadline->viewAttributes() ?>>
<?= $Page->deadline->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->job_type->Visible) { // job_type ?>
        <td<?= $Page->job_type->cellAttributes() ?>>
<span id="">
<span<?= $Page->job_type->viewAttributes() ?>>
<?= $Page->job_type->getViewValue() ?></span>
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
