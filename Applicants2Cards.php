<?php
namespace PHPMaker2024\PESO_FINAL;
?>
<?php if ($Page->ModalGridAdd && $Page->isGridAdd() || $Page->ModalGridEdit && $Page->isGridEdit() || $Page->ModalMultiEdit && $Page->isMultiEdit()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicants2: currentTable } });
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
<input type="hidden" name="t" value="applicants2">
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
        <div class="row applicants2_id">
            <div class="col col-sm-4 applicants2_id"><?= $Page->renderFieldHeader($Page->id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->fname->Visible) { // fname ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_fname">
            <div class="col col-sm-4 applicants2_fname"><?= $Page->renderFieldHeader($Page->fname) ?></div>
            <div class="col col-sm-8"><div<?= $Page->fname->cellAttributes() ?>>
<span<?= $Page->fname->viewAttributes() ?>>
<?= $Page->fname->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_fname">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->fname->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->fname->cellAttributes() ?>>
<span<?= $Page->fname->viewAttributes() ?>>
<?= $Page->fname->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->mname->Visible) { // mname ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_mname">
            <div class="col col-sm-4 applicants2_mname"><?= $Page->renderFieldHeader($Page->mname) ?></div>
            <div class="col col-sm-8"><div<?= $Page->mname->cellAttributes() ?>>
<span<?= $Page->mname->viewAttributes() ?>>
<?= $Page->mname->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_mname">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->mname->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->mname->cellAttributes() ?>>
<span<?= $Page->mname->viewAttributes() ?>>
<?= $Page->mname->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->lname->Visible) { // lname ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_lname">
            <div class="col col-sm-4 applicants2_lname"><?= $Page->renderFieldHeader($Page->lname) ?></div>
            <div class="col col-sm-8"><div<?= $Page->lname->cellAttributes() ?>>
<span<?= $Page->lname->viewAttributes() ?>>
<?= $Page->lname->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_lname">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->lname->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->lname->cellAttributes() ?>>
<span<?= $Page->lname->viewAttributes() ?>>
<?= $Page->lname->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->suffix->Visible) { // suffix ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_suffix">
            <div class="col col-sm-4 applicants2_suffix"><?= $Page->renderFieldHeader($Page->suffix) ?></div>
            <div class="col col-sm-8"><div<?= $Page->suffix->cellAttributes() ?>>
<span<?= $Page->suffix->viewAttributes() ?>>
<?= $Page->suffix->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_suffix">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->suffix->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->suffix->cellAttributes() ?>>
<span<?= $Page->suffix->viewAttributes() ?>>
<?= $Page->suffix->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->birthday->Visible) { // birthday ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_birthday">
            <div class="col col-sm-4 applicants2_birthday"><?= $Page->renderFieldHeader($Page->birthday) ?></div>
            <div class="col col-sm-8"><div<?= $Page->birthday->cellAttributes() ?>>
<span<?= $Page->birthday->viewAttributes() ?>>
<?= $Page->birthday->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_birthday">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->birthday->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->birthday->cellAttributes() ?>>
<span<?= $Page->birthday->viewAttributes() ?>>
<?= $Page->birthday->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->civil->Visible) { // civil ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_civil">
            <div class="col col-sm-4 applicants2_civil"><?= $Page->renderFieldHeader($Page->civil) ?></div>
            <div class="col col-sm-8"><div<?= $Page->civil->cellAttributes() ?>>
<span<?= $Page->civil->viewAttributes() ?>>
<?= $Page->civil->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_civil">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->civil->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->civil->cellAttributes() ?>>
<span<?= $Page->civil->viewAttributes() ?>>
<?= $Page->civil->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->sex->Visible) { // sex ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_sex">
            <div class="col col-sm-4 applicants2_sex"><?= $Page->renderFieldHeader($Page->sex) ?></div>
            <div class="col col-sm-8"><div<?= $Page->sex->cellAttributes() ?>>
<span<?= $Page->sex->viewAttributes() ?>>
<?= $Page->sex->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_sex">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->sex->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->sex->cellAttributes() ?>>
<span<?= $Page->sex->viewAttributes() ?>>
<?= $Page->sex->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->city->Visible) { // city ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_city">
            <div class="col col-sm-4 applicants2_city"><?= $Page->renderFieldHeader($Page->city) ?></div>
            <div class="col col-sm-8"><div<?= $Page->city->cellAttributes() ?>>
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_city">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->city->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->city->cellAttributes() ?>>
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->barangay->Visible) { // barangay ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_barangay">
            <div class="col col-sm-4 applicants2_barangay"><?= $Page->renderFieldHeader($Page->barangay) ?></div>
            <div class="col col-sm-8"><div<?= $Page->barangay->cellAttributes() ?>>
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_barangay">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->barangay->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->barangay->cellAttributes() ?>>
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->street->Visible) { // street ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_street">
            <div class="col col-sm-4 applicants2_street"><?= $Page->renderFieldHeader($Page->street) ?></div>
            <div class="col col-sm-8"><div<?= $Page->street->cellAttributes() ?>>
<span<?= $Page->street->viewAttributes() ?>>
<?= $Page->street->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_street">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->street->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->street->cellAttributes() ?>>
<span<?= $Page->street->viewAttributes() ?>>
<?= $Page->street->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->phone->Visible) { // phone ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_phone">
            <div class="col col-sm-4 applicants2_phone"><?= $Page->renderFieldHeader($Page->phone) ?></div>
            <div class="col col-sm-8"><div<?= $Page->phone->cellAttributes() ?>>
<span<?= $Page->phone->viewAttributes() ?>>
<?= $Page->phone->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_phone">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->phone->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->phone->cellAttributes() ?>>
<span<?= $Page->phone->viewAttributes() ?>>
<?= $Page->phone->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->_email->Visible) { // email ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2__email">
            <div class="col col-sm-4 applicants2__email"><?= $Page->renderFieldHeader($Page->_email) ?></div>
            <div class="col col-sm-8"><div<?= $Page->_email->cellAttributes() ?>>
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2__email">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->_email->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_email->cellAttributes() ?>>
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_working->Visible) { // is_working ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_working">
            <div class="col col-sm-4 applicants2_is_working"><?= $Page->renderFieldHeader($Page->is_working) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_working->cellAttributes() ?>>
<span<?= $Page->is_working->viewAttributes() ?>>
<?= $Page->is_working->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_working">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_working->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_working->cellAttributes() ?>>
<span<?= $Page->is_working->viewAttributes() ?>>
<?= $Page->is_working->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_student->Visible) { // is_student ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_student">
            <div class="col col-sm-4 applicants2_is_student"><?= $Page->renderFieldHeader($Page->is_student) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_student->cellAttributes() ?>>
<span<?= $Page->is_student->viewAttributes() ?>>
<?= $Page->is_student->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_student">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_student->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_student->cellAttributes() ?>>
<span<?= $Page->is_student->viewAttributes() ?>>
<?= $Page->is_student->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_overseas->Visible) { // is_overseas ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_overseas">
            <div class="col col-sm-4 applicants2_is_overseas"><?= $Page->renderFieldHeader($Page->is_overseas) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_overseas->cellAttributes() ?>>
<span<?= $Page->is_overseas->viewAttributes() ?>>
<?= $Page->is_overseas->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_overseas">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_overseas->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_overseas->cellAttributes() ?>>
<span<?= $Page->is_overseas->viewAttributes() ?>>
<?= $Page->is_overseas->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_available->Visible) { // is_available ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_available">
            <div class="col col-sm-4 applicants2_is_available"><?= $Page->renderFieldHeader($Page->is_available) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_available->cellAttributes() ?>>
<span<?= $Page->is_available->viewAttributes() ?>>
<?= $Page->is_available->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_available">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_available->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_available->cellAttributes() ?>>
<span<?= $Page->is_available->viewAttributes() ?>>
<?= $Page->is_available->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_shortlisted">
            <div class="col col-sm-4 applicants2_is_shortlisted"><?= $Page->renderFieldHeader($Page->is_shortlisted) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_shortlisted->cellAttributes() ?>>
<span<?= $Page->is_shortlisted->viewAttributes() ?>>
<?= $Page->is_shortlisted->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_shortlisted">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_shortlisted->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_shortlisted->cellAttributes() ?>>
<span<?= $Page->is_shortlisted->viewAttributes() ?>>
<?= $Page->is_shortlisted->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_blacklisted">
            <div class="col col-sm-4 applicants2_is_blacklisted"><?= $Page->renderFieldHeader($Page->is_blacklisted) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_blacklisted->cellAttributes() ?>>
<span<?= $Page->is_blacklisted->viewAttributes() ?>>
<?= $Page->is_blacklisted->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_blacklisted">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_blacklisted->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_blacklisted->cellAttributes() ?>>
<span<?= $Page->is_blacklisted->viewAttributes() ?>>
<?= $Page->is_blacklisted->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_4ps->Visible) { // is_4ps ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_4ps">
            <div class="col col-sm-4 applicants2_is_4ps"><?= $Page->renderFieldHeader($Page->is_4ps) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_4ps->cellAttributes() ?>>
<span<?= $Page->is_4ps->viewAttributes() ?>>
<?= $Page->is_4ps->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_4ps">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_4ps->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_4ps->cellAttributes() ?>>
<span<?= $Page->is_4ps->viewAttributes() ?>>
<?= $Page->is_4ps->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_jobstart">
            <div class="col col-sm-4 applicants2_is_jobstart"><?= $Page->renderFieldHeader($Page->is_jobstart) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_jobstart->cellAttributes() ?>>
<span<?= $Page->is_jobstart->viewAttributes() ?>>
<?= $Page->is_jobstart->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_jobstart">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_jobstart->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_jobstart->cellAttributes() ?>>
<span<?= $Page->is_jobstart->viewAttributes() ?>>
<?= $Page->is_jobstart->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->is_spes->Visible) { // is_spes ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_is_spes">
            <div class="col col-sm-4 applicants2_is_spes"><?= $Page->renderFieldHeader($Page->is_spes) ?></div>
            <div class="col col-sm-8"><div<?= $Page->is_spes->cellAttributes() ?>>
<span<?= $Page->is_spes->viewAttributes() ?>>
<?= $Page->is_spes->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_is_spes">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_spes->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_spes->cellAttributes() ?>>
<span<?= $Page->is_spes->viewAttributes() ?>>
<?= $Page->is_spes->getViewValue() ?></span>
</div></div>
        </div>
        <?php } ?>
    <?php } ?>
    <?php if ($Page->processed_by->Visible) { // processed_by ?>
        <?php if ($Page->RowType == RowType::VIEW) { // View record ?>
        <div class="row applicants2_processed_by">
            <div class="col col-sm-4 applicants2_processed_by"><?= $Page->renderFieldHeader($Page->processed_by) ?></div>
            <div class="col col-sm-8"><div<?= $Page->processed_by->cellAttributes() ?>>
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_processed_by">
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
        <div class="row applicants2_upload_id">
            <div class="col col-sm-4 applicants2_upload_id"><?= $Page->renderFieldHeader($Page->upload_id) ?></div>
            <div class="col col-sm-8"><div<?= $Page->upload_id->cellAttributes() ?>>
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
</div></div>
        </div>
        <?php } else { // Add/edit record ?>
        <div class="row applicants2_upload_id">
            <label class="<?= $Page->LeftColumnClass ?>"><?= $Page->upload_id->caption() ?></label>
            <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->upload_id->cellAttributes() ?>>
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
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
