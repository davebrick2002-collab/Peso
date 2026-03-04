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
<div class="card ew-card ew-grid<?= $Page->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Page->TableGridClass ?>">
<form name="<?= $Page->FormName ?>" id="<?= $Page->FormName ?>" class="ew-form ew-list-form ew-multi-column-form" action="<?= $Page->PageAction ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="applicants2">
<?php if ($Page->IsModal) { ?>
<input type="hidden" name="modal" value="1">
<?php } ?>
<div id="gmp_applicants2" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_applicants2list" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
        <th data-name="id" class="<?= $Page->id->headerCellClass() ?>"><div id="elh_applicants2_id" class="applicants2_id"><?= $Page->renderFieldHeader($Page->id) ?></div></th>
<?php } ?>
<?php if ($Page->fname->Visible) { // fname ?>
        <th data-name="fname" class="<?= $Page->fname->headerCellClass() ?>"><div id="elh_applicants2_fname" class="applicants2_fname"><?= $Page->renderFieldHeader($Page->fname) ?></div></th>
<?php } ?>
<?php if ($Page->mname->Visible) { // mname ?>
        <th data-name="mname" class="<?= $Page->mname->headerCellClass() ?>"><div id="elh_applicants2_mname" class="applicants2_mname"><?= $Page->renderFieldHeader($Page->mname) ?></div></th>
<?php } ?>
<?php if ($Page->lname->Visible) { // lname ?>
        <th data-name="lname" class="<?= $Page->lname->headerCellClass() ?>"><div id="elh_applicants2_lname" class="applicants2_lname"><?= $Page->renderFieldHeader($Page->lname) ?></div></th>
<?php } ?>
<?php if ($Page->suffix->Visible) { // suffix ?>
        <th data-name="suffix" class="<?= $Page->suffix->headerCellClass() ?>"><div id="elh_applicants2_suffix" class="applicants2_suffix"><?= $Page->renderFieldHeader($Page->suffix) ?></div></th>
<?php } ?>
<?php if ($Page->birthday->Visible) { // birthday ?>
        <th data-name="birthday" class="<?= $Page->birthday->headerCellClass() ?>"><div id="elh_applicants2_birthday" class="applicants2_birthday"><?= $Page->renderFieldHeader($Page->birthday) ?></div></th>
<?php } ?>
<?php if ($Page->civil->Visible) { // civil ?>
        <th data-name="civil" class="<?= $Page->civil->headerCellClass() ?>"><div id="elh_applicants2_civil" class="applicants2_civil"><?= $Page->renderFieldHeader($Page->civil) ?></div></th>
<?php } ?>
<?php if ($Page->sex->Visible) { // sex ?>
        <th data-name="sex" class="<?= $Page->sex->headerCellClass() ?>"><div id="elh_applicants2_sex" class="applicants2_sex"><?= $Page->renderFieldHeader($Page->sex) ?></div></th>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
        <th data-name="city" class="<?= $Page->city->headerCellClass() ?>"><div id="elh_applicants2_city" class="applicants2_city"><?= $Page->renderFieldHeader($Page->city) ?></div></th>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
        <th data-name="barangay" class="<?= $Page->barangay->headerCellClass() ?>"><div id="elh_applicants2_barangay" class="applicants2_barangay"><?= $Page->renderFieldHeader($Page->barangay) ?></div></th>
<?php } ?>
<?php if ($Page->street->Visible) { // street ?>
        <th data-name="street" class="<?= $Page->street->headerCellClass() ?>"><div id="elh_applicants2_street" class="applicants2_street"><?= $Page->renderFieldHeader($Page->street) ?></div></th>
<?php } ?>
<?php if ($Page->phone->Visible) { // phone ?>
        <th data-name="phone" class="<?= $Page->phone->headerCellClass() ?>"><div id="elh_applicants2_phone" class="applicants2_phone"><?= $Page->renderFieldHeader($Page->phone) ?></div></th>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
        <th data-name="_email" class="<?= $Page->_email->headerCellClass() ?>"><div id="elh_applicants2__email" class="applicants2__email"><?= $Page->renderFieldHeader($Page->_email) ?></div></th>
<?php } ?>
<?php if ($Page->is_working->Visible) { // is_working ?>
        <th data-name="is_working" class="<?= $Page->is_working->headerCellClass() ?>"><div id="elh_applicants2_is_working" class="applicants2_is_working"><?= $Page->renderFieldHeader($Page->is_working) ?></div></th>
<?php } ?>
<?php if ($Page->is_student->Visible) { // is_student ?>
        <th data-name="is_student" class="<?= $Page->is_student->headerCellClass() ?>"><div id="elh_applicants2_is_student" class="applicants2_is_student"><?= $Page->renderFieldHeader($Page->is_student) ?></div></th>
<?php } ?>
<?php if ($Page->is_overseas->Visible) { // is_overseas ?>
        <th data-name="is_overseas" class="<?= $Page->is_overseas->headerCellClass() ?>"><div id="elh_applicants2_is_overseas" class="applicants2_is_overseas"><?= $Page->renderFieldHeader($Page->is_overseas) ?></div></th>
<?php } ?>
<?php if ($Page->is_available->Visible) { // is_available ?>
        <th data-name="is_available" class="<?= $Page->is_available->headerCellClass() ?>"><div id="elh_applicants2_is_available" class="applicants2_is_available"><?= $Page->renderFieldHeader($Page->is_available) ?></div></th>
<?php } ?>
<?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
        <th data-name="is_shortlisted" class="<?= $Page->is_shortlisted->headerCellClass() ?>"><div id="elh_applicants2_is_shortlisted" class="applicants2_is_shortlisted"><?= $Page->renderFieldHeader($Page->is_shortlisted) ?></div></th>
<?php } ?>
<?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
        <th data-name="is_blacklisted" class="<?= $Page->is_blacklisted->headerCellClass() ?>"><div id="elh_applicants2_is_blacklisted" class="applicants2_is_blacklisted"><?= $Page->renderFieldHeader($Page->is_blacklisted) ?></div></th>
<?php } ?>
<?php if ($Page->is_4ps->Visible) { // is_4ps ?>
        <th data-name="is_4ps" class="<?= $Page->is_4ps->headerCellClass() ?>"><div id="elh_applicants2_is_4ps" class="applicants2_is_4ps"><?= $Page->renderFieldHeader($Page->is_4ps) ?></div></th>
<?php } ?>
<?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
        <th data-name="is_jobstart" class="<?= $Page->is_jobstart->headerCellClass() ?>"><div id="elh_applicants2_is_jobstart" class="applicants2_is_jobstart"><?= $Page->renderFieldHeader($Page->is_jobstart) ?></div></th>
<?php } ?>
<?php if ($Page->is_spes->Visible) { // is_spes ?>
        <th data-name="is_spes" class="<?= $Page->is_spes->headerCellClass() ?>"><div id="elh_applicants2_is_spes" class="applicants2_is_spes"><?= $Page->renderFieldHeader($Page->is_spes) ?></div></th>
<?php } ?>
<?php if ($Page->processed_by->Visible) { // processed_by ?>
        <th data-name="processed_by" class="<?= $Page->processed_by->headerCellClass() ?>"><div id="elh_applicants2_processed_by" class="applicants2_processed_by"><?= $Page->renderFieldHeader($Page->processed_by) ?></div></th>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
        <th data-name="upload_id" class="<?= $Page->upload_id->headerCellClass() ?>"><div id="elh_applicants2_upload_id" class="applicants2_upload_id"><?= $Page->renderFieldHeader($Page->upload_id) ?></div></th>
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
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_id" class="el_applicants2_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->fname->Visible) { // fname ?>
        <td data-name="fname"<?= $Page->fname->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_fname" class="el_applicants2_fname">
<span<?= $Page->fname->viewAttributes() ?>>
<?= $Page->fname->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->mname->Visible) { // mname ?>
        <td data-name="mname"<?= $Page->mname->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_mname" class="el_applicants2_mname">
<span<?= $Page->mname->viewAttributes() ?>>
<?= $Page->mname->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lname->Visible) { // lname ?>
        <td data-name="lname"<?= $Page->lname->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_lname" class="el_applicants2_lname">
<span<?= $Page->lname->viewAttributes() ?>>
<?= $Page->lname->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->suffix->Visible) { // suffix ?>
        <td data-name="suffix"<?= $Page->suffix->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_suffix" class="el_applicants2_suffix">
<span<?= $Page->suffix->viewAttributes() ?>>
<?= $Page->suffix->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->birthday->Visible) { // birthday ?>
        <td data-name="birthday"<?= $Page->birthday->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_birthday" class="el_applicants2_birthday">
<span<?= $Page->birthday->viewAttributes() ?>>
<?= $Page->birthday->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->civil->Visible) { // civil ?>
        <td data-name="civil"<?= $Page->civil->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_civil" class="el_applicants2_civil">
<span<?= $Page->civil->viewAttributes() ?>>
<?= $Page->civil->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->sex->Visible) { // sex ?>
        <td data-name="sex"<?= $Page->sex->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_sex" class="el_applicants2_sex">
<span<?= $Page->sex->viewAttributes() ?>>
<?= $Page->sex->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->city->Visible) { // city ?>
        <td data-name="city"<?= $Page->city->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_city" class="el_applicants2_city">
<span<?= $Page->city->viewAttributes() ?>>
<?= $Page->city->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->barangay->Visible) { // barangay ?>
        <td data-name="barangay"<?= $Page->barangay->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_barangay" class="el_applicants2_barangay">
<span<?= $Page->barangay->viewAttributes() ?>>
<?= $Page->barangay->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->street->Visible) { // street ?>
        <td data-name="street"<?= $Page->street->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_street" class="el_applicants2_street">
<span<?= $Page->street->viewAttributes() ?>>
<?= $Page->street->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->phone->Visible) { // phone ?>
        <td data-name="phone"<?= $Page->phone->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_phone" class="el_applicants2_phone">
<span<?= $Page->phone->viewAttributes() ?>>
<?= $Page->phone->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->_email->Visible) { // email ?>
        <td data-name="_email"<?= $Page->_email->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2__email" class="el_applicants2__email">
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_working->Visible) { // is_working ?>
        <td data-name="is_working"<?= $Page->is_working->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_working" class="el_applicants2_is_working">
<span<?= $Page->is_working->viewAttributes() ?>>
<?= $Page->is_working->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_student->Visible) { // is_student ?>
        <td data-name="is_student"<?= $Page->is_student->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_student" class="el_applicants2_is_student">
<span<?= $Page->is_student->viewAttributes() ?>>
<?= $Page->is_student->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_overseas->Visible) { // is_overseas ?>
        <td data-name="is_overseas"<?= $Page->is_overseas->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_overseas" class="el_applicants2_is_overseas">
<span<?= $Page->is_overseas->viewAttributes() ?>>
<?= $Page->is_overseas->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_available->Visible) { // is_available ?>
        <td data-name="is_available"<?= $Page->is_available->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_available" class="el_applicants2_is_available">
<span<?= $Page->is_available->viewAttributes() ?>>
<?= $Page->is_available->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
        <td data-name="is_shortlisted"<?= $Page->is_shortlisted->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_shortlisted" class="el_applicants2_is_shortlisted">
<span<?= $Page->is_shortlisted->viewAttributes() ?>>
<?= $Page->is_shortlisted->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
        <td data-name="is_blacklisted"<?= $Page->is_blacklisted->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_blacklisted" class="el_applicants2_is_blacklisted">
<span<?= $Page->is_blacklisted->viewAttributes() ?>>
<?= $Page->is_blacklisted->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_4ps->Visible) { // is_4ps ?>
        <td data-name="is_4ps"<?= $Page->is_4ps->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_4ps" class="el_applicants2_is_4ps">
<span<?= $Page->is_4ps->viewAttributes() ?>>
<?= $Page->is_4ps->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
        <td data-name="is_jobstart"<?= $Page->is_jobstart->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_jobstart" class="el_applicants2_is_jobstart">
<span<?= $Page->is_jobstart->viewAttributes() ?>>
<?= $Page->is_jobstart->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->is_spes->Visible) { // is_spes ?>
        <td data-name="is_spes"<?= $Page->is_spes->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_is_spes" class="el_applicants2_is_spes">
<span<?= $Page->is_spes->viewAttributes() ?>>
<?= $Page->is_spes->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->processed_by->Visible) { // processed_by ?>
        <td data-name="processed_by"<?= $Page->processed_by->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_processed_by" class="el_applicants2_processed_by">
<span<?= $Page->processed_by->viewAttributes() ?>>
<?= $Page->processed_by->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->upload_id->Visible) { // upload_id ?>
        <td data-name="upload_id"<?= $Page->upload_id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicants2_upload_id" class="el_applicants2_upload_id">
<span<?= $Page->upload_id->viewAttributes() ?>>
<?= $Page->upload_id->getViewValue() ?></span>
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
