<?php
namespace PHPMaker2024\PESO_FINAL;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { job_batches: currentTable } });
var currentPageID = ew.PAGE_ID = "list";
var currentForm;
var <?= $Page->FormName ?>;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("<?= $Page->FormName ?>")
        .setPageId("list")
        .setSubmitWithFetch(<?= $Page->UseAjaxActions ? "true" : "false" ?>)
        .setFormKeyCountName("<?= $Page->FormKeyCountName ?>")
        .build();
    window[form.id] = form;
    currentForm = form;
    loadjs.done(form.id);
});
</script>
<?php } ?>
<div class="card ew-card ew-grid<?= $Page->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Page->TableGridClass ?>">
<form name="<?= $Page->FormName ?>" id="<?= $Page->FormName ?>" class="ew-form ew-list-form ew-multi-column-form" action="<?= $Page->PageAction ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="job_batches">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_job_batches" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_job_batcheslist" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Page->RowType = RowType::HEADER;

// Render list options
$Page->renderListOptions();

// Render list options (header, left)
$Page->ListOptions->render("header", "left");
?>
<?php if ($Page->id->Visible) { // id ?>
        <th data-name="id" class="<?= $Page->id->headerCellClass() ?>"><div id="elh_job_batches_id" class="job_batches_id"><?= $Page->renderFieldHeader($Page->id) ?></div></th>
<?php } ?>
<?php if ($Page->name->Visible) { // name ?>
        <th data-name="name" class="<?= $Page->name->headerCellClass() ?>"><div id="elh_job_batches_name" class="job_batches_name"><?= $Page->renderFieldHeader($Page->name) ?></div></th>
<?php } ?>
<?php if ($Page->total_jobs->Visible) { // total_jobs ?>
        <th data-name="total_jobs" class="<?= $Page->total_jobs->headerCellClass() ?>"><div id="elh_job_batches_total_jobs" class="job_batches_total_jobs"><?= $Page->renderFieldHeader($Page->total_jobs) ?></div></th>
<?php } ?>
<?php if ($Page->pending_jobs->Visible) { // pending_jobs ?>
        <th data-name="pending_jobs" class="<?= $Page->pending_jobs->headerCellClass() ?>"><div id="elh_job_batches_pending_jobs" class="job_batches_pending_jobs"><?= $Page->renderFieldHeader($Page->pending_jobs) ?></div></th>
<?php } ?>
<?php if ($Page->failed_jobs->Visible) { // failed_jobs ?>
        <th data-name="failed_jobs" class="<?= $Page->failed_jobs->headerCellClass() ?>"><div id="elh_job_batches_failed_jobs" class="job_batches_failed_jobs"><?= $Page->renderFieldHeader($Page->failed_jobs) ?></div></th>
<?php } ?>
<?php if ($Page->failed_job_ids->Visible) { // failed_job_ids ?>
        <th data-name="failed_job_ids" class="<?= $Page->failed_job_ids->headerCellClass() ?>"><div id="elh_job_batches_failed_job_ids" class="job_batches_failed_job_ids"><?= $Page->renderFieldHeader($Page->failed_job_ids) ?></div></th>
<?php } ?>
<?php if ($Page->options->Visible) { // options ?>
        <th data-name="options" class="<?= $Page->options->headerCellClass() ?>"><div id="elh_job_batches_options" class="job_batches_options"><?= $Page->renderFieldHeader($Page->options) ?></div></th>
<?php } ?>
<?php if ($Page->finished_at->Visible) { // finished_at ?>
        <th data-name="finished_at" class="<?= $Page->finished_at->headerCellClass() ?>"><div id="elh_job_batches_finished_at" class="job_batches_finished_at"><?= $Page->renderFieldHeader($Page->finished_at) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Page->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody data-page="<?= $Page->getPageNumber() ?>">
<?php
$Page->setupGrid();
$isInlineAddOrCopy = ($Page->isCopy() || $Page->isAdd());
while ($Page->RecordCount < $Page->StopRecord || $Page->RowIndex === '$rowindex$' || $isInlineAddOrCopy && $Page->RowIndex == 0) {
    if (
        $Page->CurrentRow !== false &&
        $Page->RowIndex !== '$rowindex$' &&
        (!$Page->isGridAdd() || $Page->CurrentMode == "copy") &&
        !($isInlineAddOrCopy && $Page->RowIndex == 0)
    ) {
        $Page->fetch();
    }
    $Page->RecordCount++;
    if ($Page->RecordCount >= $Page->StartRecord) {
        $Page->setupRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->id->Visible) { // id ?>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_id" class="el_job_batches_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->name->Visible) { // name ?>
        <td data-name="name"<?= $Page->name->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_name" class="el_job_batches_name">
<span<?= $Page->name->viewAttributes() ?>>
<?= $Page->name->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->total_jobs->Visible) { // total_jobs ?>
        <td data-name="total_jobs"<?= $Page->total_jobs->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_total_jobs" class="el_job_batches_total_jobs">
<span<?= $Page->total_jobs->viewAttributes() ?>>
<?= $Page->total_jobs->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->pending_jobs->Visible) { // pending_jobs ?>
        <td data-name="pending_jobs"<?= $Page->pending_jobs->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_pending_jobs" class="el_job_batches_pending_jobs">
<span<?= $Page->pending_jobs->viewAttributes() ?>>
<?= $Page->pending_jobs->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->failed_jobs->Visible) { // failed_jobs ?>
        <td data-name="failed_jobs"<?= $Page->failed_jobs->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_failed_jobs" class="el_job_batches_failed_jobs">
<span<?= $Page->failed_jobs->viewAttributes() ?>>
<?= $Page->failed_jobs->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->failed_job_ids->Visible) { // failed_job_ids ?>
        <td data-name="failed_job_ids"<?= $Page->failed_job_ids->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_failed_job_ids" class="el_job_batches_failed_job_ids">
<span<?= $Page->failed_job_ids->viewAttributes() ?>>
<?= $Page->failed_job_ids->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->options->Visible) { // options ?>
        <td data-name="options"<?= $Page->options->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_options" class="el_job_batches_options">
<span<?= $Page->options->viewAttributes() ?>>
<?= $Page->options->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->finished_at->Visible) { // finished_at ?>
        <td data-name="finished_at"<?= $Page->finished_at->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_job_batches_finished_at" class="el_job_batches_finished_at">
<span<?= $Page->finished_at->viewAttributes() ?>>
<?= $Page->finished_at->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php
    }

    // Reset for template row
    if ($Page->RowIndex === '$rowindex$') {
        $Page->RowIndex = 0;
    }
    // Reset inline add/copy row
    if (($Page->isCopy() || $Page->isAdd()) && $Page->RowIndex == 0) {
        $Page->RowIndex = 1;
    }
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$Page->CurrentAction && !$Page->UseAjaxActions) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php
// Close result set
$Page->Recordset?->free();
?>
<?php if (!$Page->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$Page->isGridAdd() && !($Page->isGridEdit() && $Page->ModalGridEdit) && !$Page->isMultiEdit()) { ?>
<?= $Page->Pager->render() ?>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body", "bottom") ?>
</div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
