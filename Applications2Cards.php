<?php
namespace PHPMaker2024\PESO_FINAL;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applications2: currentTable } });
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
<input type="hidden" name="t" value="applications2">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<?php if ($Page->getCurrentMasterTable() == "applicants2" && $Page->CurrentAction) { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="applicants2">
<input type="hidden" name="fk_id" value="<?= HtmlEncode($Page->applicant_id->getSessionValue()) ?>">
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
        <div class="row applications2_id">
            <div class="col col-sm-4 applications2_id"><?= $Page->renderFieldHeader($Page->id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applications2_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->application_code->Visible) { // application_code ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applications2_application_code">
            <div class="col col-sm-4 applications2_application_code"><?= $Page->renderFieldHeader($Page->application_code) ?></div>
            <div class="col col-sm-8"><div<?= $Page->application_code->cellAttributes() ?>>
<span<?= $Page->application_code->viewAttributes() ?>>
<?= $Page->application_code->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applications2_application_code">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->application_code->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->application_code->cellAttributes() ?>>
<span<?= $Page->application_code->viewAttributes() ?>>
<?= $Page->application_code->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->vacancy_id->Visible) { // vacancy_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applications2_vacancy_id">
            <div class="col col-sm-4 applications2_vacancy_id"><?= $Page->renderFieldHeader($Page->vacancy_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->vacancy_id->cellAttributes() ?>>
<span<?= $Page->vacancy_id->viewAttributes() ?>>
<?= $Page->vacancy_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applications2_vacancy_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->vacancy_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->vacancy_id->cellAttributes() ?>>
<span<?= $Page->vacancy_id->viewAttributes() ?>>
<?= $Page->vacancy_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applications2_applicant_id">
            <div class="col col-sm-4 applications2_applicant_id"><?= $Page->renderFieldHeader($Page->applicant_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->applicant_id->cellAttributes() ?>>
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applications2_applicant_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->applicant_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->applicant_id->cellAttributes() ?>>
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->processed_by->Visible) { // processed_by ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applications2_processed_by">
            <div class="col col-sm-4 applications2_processed_by"><?= $Page->renderFieldHeader($Page->processed_by) ?></div>
            <div class="col col-sm-8"><div<?= $Page->processed_by->cellAttributes() ?>>
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applications2_processed_by">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->processed_by->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->processed_by->cellAttributes() ?>>
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->status->Visible) { // status ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applications2_status">
            <div class="col col-sm-4 applications2_status"><?= $Page->renderFieldHeader($Page->status) ?></div>
            <div class="col col-sm-8"><div<?= $Page->status->cellAttributes() ?>>
<span<?= $Page->status->viewAttributes() ?>>
<?= $Page->status->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applications2_status">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->status->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->status->cellAttributes() ?>>
<span<?= $Page->status->viewAttributes() ?>>
<?= $Page->status->getViewValue() ?></span>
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
