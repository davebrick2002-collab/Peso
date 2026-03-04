<?php
namespace PHPMaker2024\PESO_FINAL;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { employers2: currentTable } });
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
<input type="hidden" name="t" value="employers2">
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
        <div class="row employers2_id">
            <div class="col col-sm-4 employers2_id"><?= $Page->renderFieldHeader($Page->id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->industry_id->Visible) { // industry_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_industry_id">
            <div class="col col-sm-4 employers2_industry_id"><?= $Page->renderFieldHeader($Page->industry_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->industry_id->cellAttributes() ?>>
<span<?= $Page->industry_id->viewAttributes() ?>>
<?= $Page->industry_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_industry_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->industry_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->industry_id->cellAttributes() ?>>
<span<?= $Page->industry_id->viewAttributes() ?>>
<?= $Page->industry_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->business->Visible) { // business ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_business">
            <div class="col col-sm-4 employers2_business"><?= $Page->renderFieldHeader($Page->business) ?></div>
            <div class="col col-sm-8"><div<?= $Page->business->cellAttributes() ?>>
<span<?= $Page->business->viewAttributes() ?>>
<?= $Page->business->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_business">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->business->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->business->cellAttributes() ?>>
<span<?= $Page->business->viewAttributes() ?>>
<?= $Page->business->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->trade->Visible) { // trade ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_trade">
            <div class="col col-sm-4 employers2_trade"><?= $Page->renderFieldHeader($Page->trade) ?></div>
            <div class="col col-sm-8"><div<?= $Page->trade->cellAttributes() ?>>
<span<?= $Page->trade->viewAttributes() ?>>
<?= $Page->trade->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_trade">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->trade->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->trade->cellAttributes() ?>>
<span<?= $Page->trade->viewAttributes() ?>>
<?= $Page->trade->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->office->Visible) { // office ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_office">
            <div class="col col-sm-4 employers2_office"><?= $Page->renderFieldHeader($Page->office) ?></div>
            <div class="col col-sm-8"><div<?= $Page->office->cellAttributes() ?>>
<span<?= $Page->office->viewAttributes() ?>>
<?= $Page->office->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_office">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->office->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->office->cellAttributes() ?>>
<span<?= $Page->office->viewAttributes() ?>>
<?= $Page->office->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->tin->Visible) { // tin ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_tin">
            <div class="col col-sm-4 employers2_tin"><?= $Page->renderFieldHeader($Page->tin) ?></div>
            <div class="col col-sm-8"><div<?= $Page->tin->cellAttributes() ?>>
<span<?= $Page->tin->viewAttributes() ?>>
<?= $Page->tin->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_tin">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->tin->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->tin->cellAttributes() ?>>
<span<?= $Page->tin->viewAttributes() ?>>
<?= $Page->tin->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->type->Visible) { // type ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_type">
            <div class="col col-sm-4 employers2_type"><?= $Page->renderFieldHeader($Page->type) ?></div>
            <div class="col col-sm-8"><div<?= $Page->type->cellAttributes() ?>>
<span<?= $Page->type->viewAttributes() ?>>
<?= $Page->type->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_type">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->type->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->type->cellAttributes() ?>>
<span<?= $Page->type->viewAttributes() ?>>
<?= $Page->type->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->address->Visible) { // address ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_address">
            <div class="col col-sm-4 employers2_address"><?= $Page->renderFieldHeader($Page->address) ?></div>
            <div class="col col-sm-8"><div<?= $Page->address->cellAttributes() ?>>
<span<?= $Page->address->viewAttributes() ?>>
<?= $Page->address->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_address">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->address->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->address->cellAttributes() ?>>
<span<?= $Page->address->viewAttributes() ?>>
<?= $Page->address->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->barangay->Visible) { // barangay ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_barangay">
            <div class="col col-sm-4 employers2_barangay"><?= $Page->renderFieldHeader($Page->barangay) ?></div>
            <div class="col col-sm-8"><div<?= $Page->barangay->cellAttributes() ?>>
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_barangay">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->barangay->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->barangay->cellAttributes() ?>>
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->city->Visible) { // city ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_city">
            <div class="col col-sm-4 employers2_city"><?= $Page->renderFieldHeader($Page->city) ?></div>
            <div class="col col-sm-8"><div<?= $Page->city->cellAttributes() ?>>
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_city">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->city->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->city->cellAttributes() ?>>
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->province->Visible) { // province ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_province">
            <div class="col col-sm-4 employers2_province"><?= $Page->renderFieldHeader($Page->province) ?></div>
            <div class="col col-sm-8"><div<?= $Page->province->cellAttributes() ?>>
<span<?= $Page->province->viewAttributes() ?>>
<?= $Page->province->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_province">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->province->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->province->cellAttributes() ?>>
<span<?= $Page->province->viewAttributes() ?>>
<?= $Page->province->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->region->Visible) { // region ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_region">
            <div class="col col-sm-4 employers2_region"><?= $Page->renderFieldHeader($Page->region) ?></div>
            <div class="col col-sm-8"><div<?= $Page->region->cellAttributes() ?>>
<span<?= $Page->region->viewAttributes() ?>>
<?= $Page->region->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_region">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->region->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->region->cellAttributes() ?>>
<span<?= $Page->region->viewAttributes() ?>>
<?= $Page->region->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->processed_by->Visible) { // processed_by ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_processed_by">
            <div class="col col-sm-4 employers2_processed_by"><?= $Page->renderFieldHeader($Page->processed_by) ?></div>
            <div class="col col-sm-8"><div<?= $Page->processed_by->cellAttributes() ?>>
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_processed_by">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->processed_by->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->processed_by->cellAttributes() ?>>
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->upload_id->Visible) { // upload_id ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_upload_id">
            <div class="col col-sm-4 employers2_upload_id"><?= $Page->renderFieldHeader($Page->upload_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->upload_id->cellAttributes() ?>>
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_upload_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->upload_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->upload_id->cellAttributes() ?>>
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->contact_person->Visible) { // contact_person ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_contact_person">
            <div class="col col-sm-4 employers2_contact_person"><?= $Page->renderFieldHeader($Page->contact_person) ?></div>
            <div class="col col-sm-8"><div<?= $Page->contact_person->cellAttributes() ?>>
<span<?= $Page->contact_person->viewAttributes() ?>>
<?= $Page->contact_person->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_contact_person">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->contact_person->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->contact_person->cellAttributes() ?>>
<span<?= $Page->contact_person->viewAttributes() ?>>
<?= $Page->contact_person->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->contact_phone->Visible) { // contact_phone ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_contact_phone">
            <div class="col col-sm-4 employers2_contact_phone"><?= $Page->renderFieldHeader($Page->contact_phone) ?></div>
            <div class="col col-sm-8"><div<?= $Page->contact_phone->cellAttributes() ?>>
<span<?= $Page->contact_phone->viewAttributes() ?>>
<?= $Page->contact_phone->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_contact_phone">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->contact_phone->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->contact_phone->cellAttributes() ?>>
<span<?= $Page->contact_phone->viewAttributes() ?>>
<?= $Page->contact_phone->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->contact_email->Visible) { // contact_email ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row employers2_contact_email">
            <div class="col col-sm-4 employers2_contact_email"><?= $Page->renderFieldHeader($Page->contact_email) ?></div>
            <div class="col col-sm-8"><div<?= $Page->contact_email->cellAttributes() ?>>
<span<?= $Page->contact_email->viewAttributes() ?>>
<?= $Page->contact_email->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row employers2_contact_email">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->contact_email->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->contact_email->cellAttributes() ?>>
<span<?= $Page->contact_email->viewAttributes() ?>>
<?= $Page->contact_email->getViewValue() ?></span>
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
