<?php
namespace PHPMaker2024\PESO_FINAL;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicant_documents2: currentTable } });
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
<input type="hidden" name="t" value="applicant_documents2">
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
    <?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicant_documents2_applicant_id">
            <div class="col col-sm-4 applicant_documents2_applicant_id"><?= $Page->renderFieldHeader($Page->applicant_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->applicant_id->cellAttributes() ?>>
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicant_documents2_applicant_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->applicant_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->applicant_id->cellAttributes() ?>>
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->file_path->Visible) { // file_path ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicant_documents2_file_path">
            <div class="col col-sm-4 applicant_documents2_file_path"><?= $Page->renderFieldHeader($Page->file_path) ?></div>
            <div class="col col-sm-8"><div<?= $Page->file_path->cellAttributes() ?>>
<span<?= $Page->file_path->viewAttributes() ?>>
<?= GetFileViewTag($Page->file_path, $Page->file_path->getViewValue(), false) ?>
</span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicant_documents2_file_path">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->file_path->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->file_path->cellAttributes() ?>>
<span<?= $Page->file_path->viewAttributes() ?>>
<?= GetFileViewTag($Page->file_path, $Page->file_path->getViewValue(), false) ?>
</span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->uploaded_at->Visible) { // uploaded_at ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicant_documents2_uploaded_at">
            <div class="col col-sm-4 applicant_documents2_uploaded_at"><?= $Page->renderFieldHeader($Page->uploaded_at) ?></div>
            <div class="col col-sm-8"><div<?= $Page->uploaded_at->cellAttributes() ?>>
<span<?= $Page->uploaded_at->viewAttributes() ?>>
<?= $Page->uploaded_at->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicant_documents2_uploaded_at">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->uploaded_at->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->uploaded_at->cellAttributes() ?>>
<span<?= $Page->uploaded_at->viewAttributes() ?>>
<?= $Page->uploaded_at->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->employer_name->Visible) { // employer_name ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicant_documents2_employer_name">
            <div class="col col-sm-4 applicant_documents2_employer_name"><?= $Page->renderFieldHeader($Page->employer_name) ?></div>
            <div class="col col-sm-8"><div<?= $Page->employer_name->cellAttributes() ?>>
<span<?= $Page->employer_name->viewAttributes() ?>>
<?= $Page->employer_name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicant_documents2_employer_name">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->employer_name->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->employer_name->cellAttributes() ?>>
<span<?= $Page->employer_name->viewAttributes() ?>>
<?= $Page->employer_name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->vacancy_name->Visible) { // vacancy_name ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicant_documents2_vacancy_name">
            <div class="col col-sm-4 applicant_documents2_vacancy_name"><?= $Page->renderFieldHeader($Page->vacancy_name) ?></div>
            <div class="col col-sm-8"><div<?= $Page->vacancy_name->cellAttributes() ?>>
<span<?= $Page->vacancy_name->viewAttributes() ?>>
<?= $Page->vacancy_name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicant_documents2_vacancy_name">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->vacancy_name->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->vacancy_name->cellAttributes() ?>>
<span<?= $Page->vacancy_name->viewAttributes() ?>>
<?= $Page->vacancy_name->getViewValue() ?></span>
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
