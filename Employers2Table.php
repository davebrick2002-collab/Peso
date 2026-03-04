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
<div class="card ew-card ew-grid<?= $Page->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Page->TableGridClass ?>">
<form name="<?= $Page->FormName ?>" id="<?= $Page->FormName ?>" class="ew-form ew-list-form ew-multi-column-form" action="<?= $Page->PageAction ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="employers2">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_employers2" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_employers2list" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
        <th data-name="id" class="<?= $Page->id->headerCellClass() ?>"><div id="elh_employers2_id" class="employers2_id"><?= $Page->renderFieldHeader($Page->id) ?></div></th>
<?php } ?>
<?php if ($Page->industry_id->Visible) { // industry_id ?>
        <th data-name="industry_id" class="<?= $Page->industry_id->headerCellClass() ?>"><div id="elh_employers2_industry_id" class="employers2_industry_id"><?= $Page->renderFieldHeader($Page->industry_id) ?></div></th>
<?php } ?>
<?php if ($Page->business->Visible) { // business ?>
        <th data-name="business" class="<?= $Page->business->headerCellClass() ?>"><div id="elh_employers2_business" class="employers2_business"><?= $Page->renderFieldHeader($Page->business) ?></div></th>
<?php } ?>
<?php if ($Page->trade->Visible) { // trade ?>
        <th data-name="trade" class="<?= $Page->trade->headerCellClass() ?>"><div id="elh_employers2_trade" class="employers2_trade"><?= $Page->renderFieldHeader($Page->trade) ?></div></th>
<?php } ?>
<?php if ($Page->office->Visible) { // office ?>
        <th data-name="office" class="<?= $Page->office->headerCellClass() ?>"><div id="elh_employers2_office" class="employers2_office"><?= $Page->renderFieldHeader($Page->office) ?></div></th>
<?php } ?>
<?php if ($Page->tin->Visible) { // tin ?>
        <th data-name="tin" class="<?= $Page->tin->headerCellClass() ?>"><div id="elh_employers2_tin" class="employers2_tin"><?= $Page->renderFieldHeader($Page->tin) ?></div></th>
<?php } ?>
<?php if ($Page->type->Visible) { // type ?>
        <th data-name="type" class="<?= $Page->type->headerCellClass() ?>"><div id="elh_employers2_type" class="employers2_type"><?= $Page->renderFieldHeader($Page->type) ?></div></th>
<?php } ?>
<?php if ($Page->address->Visible) { // address ?>
        <th data-name="address" class="<?= $Page->address->headerCellClass() ?>"><div id="elh_employers2_address" class="employers2_address"><?= $Page->renderFieldHeader($Page->address) ?></div></th>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
        <th data-name="barangay" class="<?= $Page->barangay->headerCellClass() ?>"><div id="elh_employers2_barangay" class="employers2_barangay"><?= $Page->renderFieldHeader($Page->barangay) ?></div></th>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
        <th data-name="city" class="<?= $Page->city->headerCellClass() ?>"><div id="elh_employers2_city" class="employers2_city"><?= $Page->renderFieldHeader($Page->city) ?></div></th>
<?php } ?>
<?php if ($Page->province->Visible) { // province ?>
        <th data-name="province" class="<?= $Page->province->headerCellClass() ?>"><div id="elh_employers2_province" class="employers2_province"><?= $Page->renderFieldHeader($Page->province) ?></div></th>
<?php } ?>
<?php if ($Page->region->Visible) { // region ?>
        <th data-name="region" class="<?= $Page->region->headerCellClass() ?>"><div id="elh_employers2_region" class="employers2_region"><?= $Page->renderFieldHeader($Page->region) ?></div></th>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
        <th data-name="processed_by" class="<?= $Page->processed_by->headerCellClass() ?>"><div id="elh_employers2_processed_by" class="employers2_processed_by"><?= $Page->renderFieldHeader($Page->processed_by) ?></div></th>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
        <th data-name="upload_id" class="<?= $Page->upload_id->headerCellClass() ?>"><div id="elh_employers2_upload_id" class="employers2_upload_id"><?= $Page->renderFieldHeader($Page->upload_id) ?></div></th>
<?php } ?>
<?php if ($Page->contact_person->Visible) { // contact_person ?>
        <th data-name="contact_person" class="<?= $Page->contact_person->headerCellClass() ?>"><div id="elh_employers2_contact_person" class="employers2_contact_person"><?= $Page->renderFieldHeader($Page->contact_person) ?></div></th>
<?php } ?>
<?php if ($Page->contact_phone->Visible) { // contact_phone ?>
        <th data-name="contact_phone" class="<?= $Page->contact_phone->headerCellClass() ?>"><div id="elh_employers2_contact_phone" class="employers2_contact_phone"><?= $Page->renderFieldHeader($Page->contact_phone) ?></div></th>
<?php } ?>
<?php if ($Page->contact_email->Visible) { // contact_email ?>
        <th data-name="contact_email" class="<?= $Page->contact_email->headerCellClass() ?>"><div id="elh_employers2_contact_email" class="employers2_contact_email"><?= $Page->renderFieldHeader($Page->contact_email) ?></div></th>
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
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_id" class="el_employers2_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->industry_id->Visible) { // industry_id ?>
        <td data-name="industry_id"<?= $Page->industry_id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_industry_id" class="el_employers2_industry_id">
<span<?= $Page->industry_id->viewAttributes() ?>>
<?= $Page->industry_id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->business->Visible) { // business ?>
        <td data-name="business"<?= $Page->business->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_business" class="el_employers2_business">
<span<?= $Page->business->viewAttributes() ?>>
<?= $Page->business->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->trade->Visible) { // trade ?>
        <td data-name="trade"<?= $Page->trade->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_trade" class="el_employers2_trade">
<span<?= $Page->trade->viewAttributes() ?>>
<?= $Page->trade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->office->Visible) { // office ?>
        <td data-name="office"<?= $Page->office->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_office" class="el_employers2_office">
<span<?= $Page->office->viewAttributes() ?>>
<?= $Page->office->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->tin->Visible) { // tin ?>
        <td data-name="tin"<?= $Page->tin->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_tin" class="el_employers2_tin">
<span<?= $Page->tin->viewAttributes() ?>>
<?= $Page->tin->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->type->Visible) { // type ?>
        <td data-name="type"<?= $Page->type->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_type" class="el_employers2_type">
<span<?= $Page->type->viewAttributes() ?>>
<?= $Page->type->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->address->Visible) { // address ?>
        <td data-name="address"<?= $Page->address->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_address" class="el_employers2_address">
<span<?= $Page->address->viewAttributes() ?>>
<?= $Page->address->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->barangay->Visible) { // barangay ?>
        <td data-name="barangay"<?= $Page->barangay->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_barangay" class="el_employers2_barangay">
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->city->Visible) { // city ?>
        <td data-name="city"<?= $Page->city->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_city" class="el_employers2_city">
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->province->Visible) { // province ?>
        <td data-name="province"<?= $Page->province->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_province" class="el_employers2_province">
<span<?= $Page->province->viewAttributes() ?>>
<?= $Page->province->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->region->Visible) { // region ?>
        <td data-name="region"<?= $Page->region->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_region" class="el_employers2_region">
<span<?= $Page->region->viewAttributes() ?>>
<?= $Page->region->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->processed_by->Visible) { // processed_by ?>
        <td data-name="processed_by"<?= $Page->processed_by->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_processed_by" class="el_employers2_processed_by">
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->upload_id->Visible) { // upload_id ?>
        <td data-name="upload_id"<?= $Page->upload_id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_upload_id" class="el_employers2_upload_id">
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->contact_person->Visible) { // contact_person ?>
        <td data-name="contact_person"<?= $Page->contact_person->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_contact_person" class="el_employers2_contact_person">
<span<?= $Page->contact_person->viewAttributes() ?>>
<?= $Page->contact_person->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->contact_phone->Visible) { // contact_phone ?>
        <td data-name="contact_phone"<?= $Page->contact_phone->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_contact_phone" class="el_employers2_contact_phone">
<span<?= $Page->contact_phone->viewAttributes() ?>>
<?= $Page->contact_phone->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->contact_email->Visible) { // contact_email ?>
        <td data-name="contact_email"<?= $Page->contact_email->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_employers2_contact_email" class="el_employers2_contact_email">
<span<?= $Page->contact_email->viewAttributes() ?>>
<?= $Page->contact_email->getViewValue() ?></span>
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
