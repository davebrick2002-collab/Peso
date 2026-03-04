<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Employers2Delete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { employers2: currentTable } });
var currentPageID = ew.PAGE_ID = "delete";
var currentForm;
var femployers2delete;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("femployers2delete")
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
<form name="femployers2delete" id="femployers2delete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="employers2">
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
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_employers2_id" class="employers2_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->industry_id->Visible) { // industry_id ?>
        <th class="<?= $Page->industry_id->headerCellClass() ?>"><span id="elh_employers2_industry_id" class="employers2_industry_id"><?= $Page->industry_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->business->Visible) { // business ?>
        <th class="<?= $Page->business->headerCellClass() ?>"><span id="elh_employers2_business" class="employers2_business"><?= $Page->business->caption() ?></span></th>
<?php } ?>
<?php if ($Page->trade->Visible) { // trade ?>
        <th class="<?= $Page->trade->headerCellClass() ?>"><span id="elh_employers2_trade" class="employers2_trade"><?= $Page->trade->caption() ?></span></th>
<?php } ?>
<?php if ($Page->office->Visible) { // office ?>
        <th class="<?= $Page->office->headerCellClass() ?>"><span id="elh_employers2_office" class="employers2_office"><?= $Page->office->caption() ?></span></th>
<?php } ?>
<?php if ($Page->tin->Visible) { // tin ?>
        <th class="<?= $Page->tin->headerCellClass() ?>"><span id="elh_employers2_tin" class="employers2_tin"><?= $Page->tin->caption() ?></span></th>
<?php } ?>
<?php if ($Page->type->Visible) { // type ?>
        <th class="<?= $Page->type->headerCellClass() ?>"><span id="elh_employers2_type" class="employers2_type"><?= $Page->type->caption() ?></span></th>
<?php } ?>
<?php if ($Page->address->Visible) { // address ?>
        <th class="<?= $Page->address->headerCellClass() ?>"><span id="elh_employers2_address" class="employers2_address"><?= $Page->address->caption() ?></span></th>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
        <th class="<?= $Page->barangay->headerCellClass() ?>"><span id="elh_employers2_barangay" class="employers2_barangay"><?= $Page->barangay->caption() ?></span></th>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
        <th class="<?= $Page->city->headerCellClass() ?>"><span id="elh_employers2_city" class="employers2_city"><?= $Page->city->caption() ?></span></th>
<?php } ?>
<?php if ($Page->province->Visible) { // province ?>
        <th class="<?= $Page->province->headerCellClass() ?>"><span id="elh_employers2_province" class="employers2_province"><?= $Page->province->caption() ?></span></th>
<?php } ?>
<?php if ($Page->region->Visible) { // region ?>
        <th class="<?= $Page->region->headerCellClass() ?>"><span id="elh_employers2_region" class="employers2_region"><?= $Page->region->caption() ?></span></th>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
        <th class="<?= $Page->processed_by->headerCellClass() ?>"><span id="elh_employers2_processed_by" class="employers2_processed_by"><?= $Page->processed_by->caption() ?></span></th>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
        <th class="<?= $Page->upload_id->headerCellClass() ?>"><span id="elh_employers2_upload_id" class="employers2_upload_id"><?= $Page->upload_id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->contact_person->Visible) { // contact_person ?>
        <th class="<?= $Page->contact_person->headerCellClass() ?>"><span id="elh_employers2_contact_person" class="employers2_contact_person"><?= $Page->contact_person->caption() ?></span></th>
<?php } ?>
<?php if ($Page->contact_phone->Visible) { // contact_phone ?>
        <th class="<?= $Page->contact_phone->headerCellClass() ?>"><span id="elh_employers2_contact_phone" class="employers2_contact_phone"><?= $Page->contact_phone->caption() ?></span></th>
<?php } ?>
<?php if ($Page->contact_email->Visible) { // contact_email ?>
        <th class="<?= $Page->contact_email->headerCellClass() ?>"><span id="elh_employers2_contact_email" class="employers2_contact_email"><?= $Page->contact_email->caption() ?></span></th>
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
<?php if ($Page->industry_id->Visible) { // industry_id ?>
        <td<?= $Page->industry_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->industry_id->viewAttributes() ?>>
<?= $Page->industry_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->business->Visible) { // business ?>
        <td<?= $Page->business->cellAttributes() ?>>
<span id="">
<span<?= $Page->business->viewAttributes() ?>>
<?= $Page->business->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->trade->Visible) { // trade ?>
        <td<?= $Page->trade->cellAttributes() ?>>
<span id="">
<span<?= $Page->trade->viewAttributes() ?>>
<?= $Page->trade->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->office->Visible) { // office ?>
        <td<?= $Page->office->cellAttributes() ?>>
<span id="">
<span<?= $Page->office->viewAttributes() ?>>
<?= $Page->office->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->tin->Visible) { // tin ?>
        <td<?= $Page->tin->cellAttributes() ?>>
<span id="">
<span<?= $Page->tin->viewAttributes() ?>>
<?= $Page->tin->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->type->Visible) { // type ?>
        <td<?= $Page->type->cellAttributes() ?>>
<span id="">
<span<?= $Page->type->viewAttributes() ?>>
<?= $Page->type->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->address->Visible) { // address ?>
        <td<?= $Page->address->cellAttributes() ?>>
<span id="">
<span<?= $Page->address->viewAttributes() ?>>
<?= $Page->address->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
        <td<?= $Page->barangay->cellAttributes() ?>>
<span id="">
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
        <td<?= $Page->city->cellAttributes() ?>>
<span id="">
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->province->Visible) { // province ?>
        <td<?= $Page->province->cellAttributes() ?>>
<span id="">
<span<?= $Page->province->viewAttributes() ?>>
<?= $Page->province->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->region->Visible) { // region ?>
        <td<?= $Page->region->cellAttributes() ?>>
<span id="">
<span<?= $Page->region->viewAttributes() ?>>
<?= $Page->region->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
        <td<?= $Page->processed_by->cellAttributes() ?>>
<span id="">
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
        <td<?= $Page->upload_id->cellAttributes() ?>>
<span id="">
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->contact_person->Visible) { // contact_person ?>
        <td<?= $Page->contact_person->cellAttributes() ?>>
<span id="">
<span<?= $Page->contact_person->viewAttributes() ?>>
<?= $Page->contact_person->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->contact_phone->Visible) { // contact_phone ?>
        <td<?= $Page->contact_phone->cellAttributes() ?>>
<span id="">
<span<?= $Page->contact_phone->viewAttributes() ?>>
<?= $Page->contact_phone->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->contact_email->Visible) { // contact_email ?>
        <td<?= $Page->contact_email->cellAttributes() ?>>
<span id="">
<span<?= $Page->contact_email->viewAttributes() ?>>
<?= $Page->contact_email->getViewValue() ?></span>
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
