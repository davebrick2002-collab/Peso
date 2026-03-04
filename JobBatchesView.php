<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$JobBatchesView = &$Page;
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
<form name="fjob_batchesview" id="fjob_batchesview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { job_batches: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fjob_batchesview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fjob_batchesview")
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
<input type="hidden" name="t" value="job_batches">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_job_batches_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->name->Visible) { // name ?>
    <tr id="r_name"<?= $Page->name->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_name"><?= $Page->name->caption() ?></span></td>
        <td data-name="name"<?= $Page->name->cellAttributes() ?>>
<span id="el_job_batches_name">
<span<?= $Page->name->viewAttributes() ?>>
<?= $Page->name->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->total_jobs->Visible) { // total_jobs ?>
    <tr id="r_total_jobs"<?= $Page->total_jobs->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_total_jobs"><?= $Page->total_jobs->caption() ?></span></td>
        <td data-name="total_jobs"<?= $Page->total_jobs->cellAttributes() ?>>
<span id="el_job_batches_total_jobs">
<span<?= $Page->total_jobs->viewAttributes() ?>>
<?= $Page->total_jobs->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->pending_jobs->Visible) { // pending_jobs ?>
    <tr id="r_pending_jobs"<?= $Page->pending_jobs->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_pending_jobs"><?= $Page->pending_jobs->caption() ?></span></td>
        <td data-name="pending_jobs"<?= $Page->pending_jobs->cellAttributes() ?>>
<span id="el_job_batches_pending_jobs">
<span<?= $Page->pending_jobs->viewAttributes() ?>>
<?= $Page->pending_jobs->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->failed_jobs->Visible) { // failed_jobs ?>
    <tr id="r_failed_jobs"<?= $Page->failed_jobs->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_failed_jobs"><?= $Page->failed_jobs->caption() ?></span></td>
        <td data-name="failed_jobs"<?= $Page->failed_jobs->cellAttributes() ?>>
<span id="el_job_batches_failed_jobs">
<span<?= $Page->failed_jobs->viewAttributes() ?>>
<?= $Page->failed_jobs->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->failed_job_ids->Visible) { // failed_job_ids ?>
    <tr id="r_failed_job_ids"<?= $Page->failed_job_ids->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_failed_job_ids"><?= $Page->failed_job_ids->caption() ?></span></td>
        <td data-name="failed_job_ids"<?= $Page->failed_job_ids->cellAttributes() ?>>
<span id="el_job_batches_failed_job_ids">
<span<?= $Page->failed_job_ids->viewAttributes() ?>>
<?= $Page->failed_job_ids->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->options->Visible) { // options ?>
    <tr id="r_options"<?= $Page->options->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_options"><?= $Page->options->caption() ?></span></td>
        <td data-name="options"<?= $Page->options->cellAttributes() ?>>
<span id="el_job_batches_options">
<span<?= $Page->options->viewAttributes() ?>>
<?= $Page->options->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->cancelled_at->Visible) { // cancelled_at ?>
    <tr id="r_cancelled_at"<?= $Page->cancelled_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_cancelled_at"><?= $Page->cancelled_at->caption() ?></span></td>
        <td data-name="cancelled_at"<?= $Page->cancelled_at->cellAttributes() ?>>
<span id="el_job_batches_cancelled_at">
<span<?= $Page->cancelled_at->viewAttributes() ?>>
<?= $Page->cancelled_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->created_at->Visible) { // created_at ?>
    <tr id="r_created_at"<?= $Page->created_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_created_at"><?= $Page->created_at->caption() ?></span></td>
        <td data-name="created_at"<?= $Page->created_at->cellAttributes() ?>>
<span id="el_job_batches_created_at">
<span<?= $Page->created_at->viewAttributes() ?>>
<?= $Page->created_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->finished_at->Visible) { // finished_at ?>
    <tr id="r_finished_at"<?= $Page->finished_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_job_batches_finished_at"><?= $Page->finished_at->caption() ?></span></td>
        <td data-name="finished_at"<?= $Page->finished_at->cellAttributes() ?>>
<span id="el_job_batches_finished_at">
<span<?= $Page->finished_at->viewAttributes() ?>>
<?= $Page->finished_at->getViewValue() ?></span>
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
