<?php
namespace PHPMaker2024\PESO_FINAL;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { reg_applicant: currentTable } });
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
<input type="hidden" name="t" value="reg_applicant">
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
        <div class="row reg_applicant_id">
            <div class="col col-sm-4 reg_applicant_id"><?= $Page->renderFieldHeader($Page->id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row reg_applicant_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->applicant_name->Visible) { // applicant_name ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row reg_applicant_applicant_name">
            <div class="col col-sm-4 reg_applicant_applicant_name"><?= $Page->renderFieldHeader($Page->applicant_name) ?></div>
            <div class="col col-sm-8"><div<?= $Page->applicant_name->cellAttributes() ?>>
<span<?= $Page->applicant_name->viewAttributes() ?>>
<?= $Page->applicant_name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row reg_applicant_applicant_name">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->applicant_name->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->applicant_name->cellAttributes() ?>>
<span<?= $Page->applicant_name->viewAttributes() ?>>
<?= $Page->applicant_name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->Vacancies_name->Visible) { // Vacancies_name ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row reg_applicant_Vacancies_name">
            <div class="col col-sm-4 reg_applicant_Vacancies_name"><?= $Page->renderFieldHeader($Page->Vacancies_name) ?></div>
            <div class="col col-sm-8"><div<?= $Page->Vacancies_name->cellAttributes() ?>>
<span<?= $Page->Vacancies_name->viewAttributes() ?>>
<?= $Page->Vacancies_name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row reg_applicant_Vacancies_name">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->Vacancies_name->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Vacancies_name->cellAttributes() ?>>
<span<?= $Page->Vacancies_name->viewAttributes() ?>>
<?= $Page->Vacancies_name->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->Resume_PDF->Visible) { // Resume_PDF ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row reg_applicant_Resume_PDF">
            <div class="col col-sm-4 reg_applicant_Resume_PDF"><?= $Page->renderFieldHeader($Page->Resume_PDF) ?></div>
            <div class="col col-sm-8"><div<?= $Page->Resume_PDF->cellAttributes() ?>>
<span<?= $Page->Resume_PDF->viewAttributes() ?>>
<?= GetFileViewTag($Page->Resume_PDF, $Page->Resume_PDF->getViewValue(), false) ?>
</span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row reg_applicant_Resume_PDF">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->Resume_PDF->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Resume_PDF->cellAttributes() ?>>
<span<?= $Page->Resume_PDF->viewAttributes() ?>>
<?= GetFileViewTag($Page->Resume_PDF, $Page->Resume_PDF->getViewValue(), false) ?>
</span>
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
