<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$JobsDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { jobs: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fjobsdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fjobsdelete")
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
<form name="fjobsdelete" id="fjobsdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="jobs">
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
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_jobs_id" class="jobs_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->queue->Visible) { // queue ?>
        <th class="<?= $Page->queue->headerCellClass() ?>"><span id="elh_jobs_queue" class="jobs_queue"><?= $Page->queue->caption() ?></span></th>
<?php } ?>
<?php if ($Page->payload->Visible) { // payload ?>
        <th class="<?= $Page->payload->headerCellClass() ?>"><span id="elh_jobs_payload" class="jobs_payload"><?= $Page->payload->caption() ?></span></th>
<?php } ?>
<?php if ($Page->attempts->Visible) { // attempts ?>
        <th class="<?= $Page->attempts->headerCellClass() ?>"><span id="elh_jobs_attempts" class="jobs_attempts"><?= $Page->attempts->caption() ?></span></th>
<?php } ?>
<?php if ($Page->reserved_at->Visible) { // reserved_at ?>
        <th class="<?= $Page->reserved_at->headerCellClass() ?>"><span id="elh_jobs_reserved_at" class="jobs_reserved_at"><?= $Page->reserved_at->caption() ?></span></th>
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
<?php if ($Page->queue->Visible) { // queue ?>
        <td<?= $Page->queue->cellAttributes() ?>>
<span id="">
<span<?= $Page->queue->viewAttributes() ?>>
<?= $Page->queue->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->payload->Visible) { // payload ?>
        <td<?= $Page->payload->cellAttributes() ?>>
<span id="">
<span<?= $Page->payload->viewAttributes() ?>>
<?= $Page->payload->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->attempts->Visible) { // attempts ?>
        <td<?= $Page->attempts->cellAttributes() ?>>
<span id="">
<span<?= $Page->attempts->viewAttributes() ?>>
<?= $Page->attempts->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->reserved_at->Visible) { // reserved_at ?>
        <td<?= $Page->reserved_at->cellAttributes() ?>>
<span id="">
<span<?= $Page->reserved_at->viewAttributes() ?>>
<?= $Page->reserved_at->getViewValue() ?></span>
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
