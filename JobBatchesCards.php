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
<form name="<?= $Page->FormName ?>" id="<?= $Page->FormName ?>" class="ew-form ew-list-form ew-multi-column-form" action="<?= $Page->PageAction ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="job_batches">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div class="<?= $Page->getMultiColumnRowClass() ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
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
<?php
$Page->RowAttrs->appendClass($Page->getMultiColumnColClass());
?>
<div <?= $Page->rowAttributes() ?>>
<div class="<?= $Page->MultiColumnCardClass ?>">
    <?php if (StartsText("top", $Page->MultiColumnListOptionsPosition)) { ?>
    <div class="card-header">
        <div class="ew-multi-column-list-option ew-<?= $Page->MultiColumnListOptionsPosition ?>">
<?php
// Render list options (body, bottom)
$Page->ListOptions->Tag = "div";
$Page->ListOptions->render("body", $Page->MultiColumnListOptionsPosition, $Page->RowCount);
?>
        </div><!-- /.ew-multi-column-list-option -->
    </div>
    <?php } ?>
    <div class="card-body">
    <?php if ($Page->id->Visible) { // id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_id">
            <div class="col col-sm-4 job_batches_id"><?= $Page->renderFieldHeader($Page->id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->name->Visible) { // name ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_name">
            <div class="col col-sm-4 job_batches_name"><?= $Page->renderFieldHeader($Page->name) ?></div>
            <div class="col col-sm-8"><div<?= $Page->name->cellAttributes() ?>>
<span<?= $Page->name->viewAttributes() ?>>
<?= $Page->name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_name">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->name->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->name->cellAttributes() ?>>
<span<?= $Page->name->viewAttributes() ?>>
<?= $Page->name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->total_jobs->Visible) { // total_jobs ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_total_jobs">
            <div class="col col-sm-4 job_batches_total_jobs"><?= $Page->renderFieldHeader($Page->total_jobs) ?></div>
            <div class="col col-sm-8"><div<?= $Page->total_jobs->cellAttributes() ?>>
<span<?= $Page->total_jobs->viewAttributes() ?>>
<?= $Page->total_jobs->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_total_jobs">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->total_jobs->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->total_jobs->cellAttributes() ?>>
<span<?= $Page->total_jobs->viewAttributes() ?>>
<?= $Page->total_jobs->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->pending_jobs->Visible) { // pending_jobs ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_pending_jobs">
            <div class="col col-sm-4 job_batches_pending_jobs"><?= $Page->renderFieldHeader($Page->pending_jobs) ?></div>
            <div class="col col-sm-8"><div<?= $Page->pending_jobs->cellAttributes() ?>>
<span<?= $Page->pending_jobs->viewAttributes() ?>>
<?= $Page->pending_jobs->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_pending_jobs">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->pending_jobs->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->pending_jobs->cellAttributes() ?>>
<span<?= $Page->pending_jobs->viewAttributes() ?>>
<?= $Page->pending_jobs->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->failed_jobs->Visible) { // failed_jobs ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_failed_jobs">
            <div class="col col-sm-4 job_batches_failed_jobs"><?= $Page->renderFieldHeader($Page->failed_jobs) ?></div>
            <div class="col col-sm-8"><div<?= $Page->failed_jobs->cellAttributes() ?>>
<span<?= $Page->failed_jobs->viewAttributes() ?>>
<?= $Page->failed_jobs->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_failed_jobs">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->failed_jobs->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->failed_jobs->cellAttributes() ?>>
<span<?= $Page->failed_jobs->viewAttributes() ?>>
<?= $Page->failed_jobs->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->failed_job_ids->Visible) { // failed_job_ids ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_failed_job_ids">
            <div class="col col-sm-4 job_batches_failed_job_ids"><?= $Page->renderFieldHeader($Page->failed_job_ids) ?></div>
            <div class="col col-sm-8"><div<?= $Page->failed_job_ids->cellAttributes() ?>>
<span<?= $Page->failed_job_ids->viewAttributes() ?>>
<?= $Page->failed_job_ids->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_failed_job_ids">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->failed_job_ids->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->failed_job_ids->cellAttributes() ?>>
<span<?= $Page->failed_job_ids->viewAttributes() ?>>
<?= $Page->failed_job_ids->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->options->Visible) { // options ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_options">
            <div class="col col-sm-4 job_batches_options"><?= $Page->renderFieldHeader($Page->options) ?></div>
            <div class="col col-sm-8"><div<?= $Page->options->cellAttributes() ?>>
<span<?= $Page->options->viewAttributes() ?>>
<?= $Page->options->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_options">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->options->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->options->cellAttributes() ?>>
<span<?= $Page->options->viewAttributes() ?>>
<?= $Page->options->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->finished_at->Visible) { // finished_at ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row job_batches_finished_at">
            <div class="col col-sm-4 job_batches_finished_at"><?= $Page->renderFieldHeader($Page->finished_at) ?></div>
            <div class="col col-sm-8"><div<?= $Page->finished_at->cellAttributes() ?>>
<span<?= $Page->finished_at->viewAttributes() ?>>
<?= $Page->finished_at->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row job_batches_finished_at">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->finished_at->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->finished_at->cellAttributes() ?>>
<span<?= $Page->finished_at->viewAttributes() ?>>
<?= $Page->finished_at->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    </div><!-- /.card-body -->
<?php if (!$Page->isExport()) { ?>
    <?php if (StartsText("bottom", $Page->MultiColumnListOptionsPosition)) { ?>
    <div class="card-footer">
        <div class="ew-multi-column-list-option ew-<?= $Page->MultiColumnListOptionsPosition ?>">
<?php
// Render list options (body, bottom)
$Page->ListOptions->Tag = "div";
$Page->ListOptions->render("body", $Page->MultiColumnListOptionsPosition, $Page->RowCount);
?>
        </div><!-- /.ew-multi-column-list-option -->
    </div><!-- /.card-footer -->
    <?php } ?>
<?php } ?>
</div><!-- /.card -->
</div><!-- /.col-* -->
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
<?php } ?>
</div><!-- /.ew-multi-column-row -->
<?php if (!$Page->CurrentAction && !$Page->UseAjaxActions) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php
// Close result set
$Page->Recordset?->free();
?>
<?php if (!$Page->isExport()) { ?>
<div>
<?php if (!$Page->isGridAdd() && !($Page->isGridEdit() && $Page->ModalGridEdit) && !$Page->isMultiEdit()) { ?>
<?= $Page->Pager->render() ?>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body", "bottom") ?>
</div>
</div>
<?php } ?>
