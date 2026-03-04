<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$JobBatchesDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { job_batches: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var fjob_batchesdelete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fjob_batchesdelete")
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
<form name="fjob_batchesdelete" id="fjob_batchesdelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="job_batches">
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
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_job_batches_id" class="job_batches_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->name->Visible) { // name ?>
        <th class="<?= $Page->name->headerCellClass() ?>"><span id="elh_job_batches_name" class="job_batches_name"><?= $Page->name->caption() ?></span></th>
<?php } ?>
<?php if ($Page->total_jobs->Visible) { // total_jobs ?>
        <th class="<?= $Page->total_jobs->headerCellClass() ?>"><span id="elh_job_batches_total_jobs" class="job_batches_total_jobs"><?= $Page->total_jobs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->pending_jobs->Visible) { // pending_jobs ?>
        <th class="<?= $Page->pending_jobs->headerCellClass() ?>"><span id="elh_job_batches_pending_jobs" class="job_batches_pending_jobs"><?= $Page->pending_jobs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->failed_jobs->Visible) { // failed_jobs ?>
        <th class="<?= $Page->failed_jobs->headerCellClass() ?>"><span id="elh_job_batches_failed_jobs" class="job_batches_failed_jobs"><?= $Page->failed_jobs->caption() ?></span></th>
<?php } ?>
<?php if ($Page->failed_job_ids->Visible) { // failed_job_ids ?>
        <th class="<?= $Page->failed_job_ids->headerCellClass() ?>"><span id="elh_job_batches_failed_job_ids" class="job_batches_failed_job_ids"><?= $Page->failed_job_ids->caption() ?></span></th>
<?php } ?>
<?php if ($Page->options->Visible) { // options ?>
        <th class="<?= $Page->options->headerCellClass() ?>"><span id="elh_job_batches_options" class="job_batches_options"><?= $Page->options->caption() ?></span></th>
<?php } ?>
<?php if ($Page->finished_at->Visible) { // finished_at ?>
        <th class="<?= $Page->finished_at->headerCellClass() ?>"><span id="elh_job_batches_finished_at" class="job_batches_finished_at"><?= $Page->finished_at->caption() ?></span></th>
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
<?php if ($Page->name->Visible) { // name ?>
        <td<?= $Page->name->cellAttributes() ?>>
<span id="">
<span<?= $Page->name->viewAttributes() ?>>
<?= $Page->name->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->total_jobs->Visible) { // total_jobs ?>
        <td<?= $Page->total_jobs->cellAttributes() ?>>
<span id="">
<span<?= $Page->total_jobs->viewAttributes() ?>>
<?= $Page->total_jobs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->pending_jobs->Visible) { // pending_jobs ?>
        <td<?= $Page->pending_jobs->cellAttributes() ?>>
<span id="">
<span<?= $Page->pending_jobs->viewAttributes() ?>>
<?= $Page->pending_jobs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->failed_jobs->Visible) { // failed_jobs ?>
        <td<?= $Page->failed_jobs->cellAttributes() ?>>
<span id="">
<span<?= $Page->failed_jobs->viewAttributes() ?>>
<?= $Page->failed_jobs->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->failed_job_ids->Visible) { // failed_job_ids ?>
        <td<?= $Page->failed_job_ids->cellAttributes() ?>>
<span id="">
<span<?= $Page->failed_job_ids->viewAttributes() ?>>
<?= $Page->failed_job_ids->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->options->Visible) { // options ?>
        <td<?= $Page->options->cellAttributes() ?>>
<span id="">
<span<?= $Page->options->viewAttributes() ?>>
<?= $Page->options->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->finished_at->Visible) { // finished_at ?>
        <td<?= $Page->finished_at->cellAttributes() ?>>
<span id="">
<span<?= $Page->finished_at->viewAttributes() ?>>
<?= $Page->finished_at->getViewValue() ?></span>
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
