<?php
namespace PHPMaker2024\PESO_FINAL;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { vacancies2: currentTable } });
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
<input type="hidden" name="t" value="vacancies2">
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
        <div class="row vacancies2_id">
            <div class="col col-sm-4 vacancies2_id"><?= $Page->renderFieldHeader($Page->id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->employer_id->Visible) { // employer_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_employer_id">
            <div class="col col-sm-4 vacancies2_employer_id"><?= $Page->renderFieldHeader($Page->employer_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->employer_id->cellAttributes() ?>>
<span<?= $Page->employer_id->viewAttributes() ?>>
<?= $Page->employer_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_employer_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->employer_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->employer_id->cellAttributes() ?>>
<span<?= $Page->employer_id->viewAttributes() ?>>
<?= $Page->employer_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->job_title->Visible) { // job_title ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_job_title">
            <div class="col col-sm-4 vacancies2_job_title"><?= $Page->renderFieldHeader($Page->job_title) ?></div>
            <div class="col col-sm-8"><div<?= $Page->job_title->cellAttributes() ?>>
<span<?= $Page->job_title->viewAttributes() ?>>
<?= $Page->job_title->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_job_title">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->job_title->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->job_title->cellAttributes() ?>>
<span<?= $Page->job_title->viewAttributes() ?>>
<?= $Page->job_title->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->slots->Visible) { // slots ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_slots">
            <div class="col col-sm-4 vacancies2_slots"><?= $Page->renderFieldHeader($Page->slots) ?></div>
            <div class="col col-sm-8"><div<?= $Page->slots->cellAttributes() ?>>
<span<?= $Page->slots->viewAttributes() ?>>
<?= $Page->slots->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_slots">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->slots->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->slots->cellAttributes() ?>>
<span<?= $Page->slots->viewAttributes() ?>>
<?= $Page->slots->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->status->Visible) { // status ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_status">
            <div class="col col-sm-4 vacancies2_status"><?= $Page->renderFieldHeader($Page->status) ?></div>
            <div class="col col-sm-8"><div<?= $Page->status->cellAttributes() ?>>
<span<?= $Page->status->viewAttributes() ?>>
<?= $Page->status->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_status">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->status->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->status->cellAttributes() ?>>
<span<?= $Page->status->viewAttributes() ?>>
<?= $Page->status->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->description->Visible) { // description ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_description">
            <div class="col col-sm-4 vacancies2_description"><?= $Page->renderFieldHeader($Page->description) ?></div>
            <div class="col col-sm-8"><div<?= $Page->description->cellAttributes() ?>>
<span<?= $Page->description->viewAttributes() ?>>
<?= $Page->description->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_description">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->description->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->description->cellAttributes() ?>>
<span<?= $Page->description->viewAttributes() ?>>
<?= $Page->description->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->qualification->Visible) { // qualification ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_qualification">
            <div class="col col-sm-4 vacancies2_qualification"><?= $Page->renderFieldHeader($Page->qualification) ?></div>
            <div class="col col-sm-8"><div<?= $Page->qualification->cellAttributes() ?>>
<span<?= $Page->qualification->viewAttributes() ?>>
<?= $Page->qualification->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_qualification">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->qualification->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->qualification->cellAttributes() ?>>
<span<?= $Page->qualification->viewAttributes() ?>>
<?= $Page->qualification->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->deadline->Visible) { // deadline ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_deadline">
            <div class="col col-sm-4 vacancies2_deadline"><?= $Page->renderFieldHeader($Page->deadline) ?></div>
            <div class="col col-sm-8"><div<?= $Page->deadline->cellAttributes() ?>>
<span<?= $Page->deadline->viewAttributes() ?>>
<?= $Page->deadline->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_deadline">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->deadline->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->deadline->cellAttributes() ?>>
<span<?= $Page->deadline->viewAttributes() ?>>
<?= $Page->deadline->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->job_type->Visible) { // job_type ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row vacancies2_job_type">
            <div class="col col-sm-4 vacancies2_job_type"><?= $Page->renderFieldHeader($Page->job_type) ?></div>
            <div class="col col-sm-8"><div<?= $Page->job_type->cellAttributes() ?>>
<span<?= $Page->job_type->viewAttributes() ?>>
<?= $Page->job_type->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row vacancies2_job_type">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->job_type->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->job_type->cellAttributes() ?>>
<span<?= $Page->job_type->viewAttributes() ?>>
<?= $Page->job_type->getViewValue() ?></span>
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
