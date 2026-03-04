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
<div class="card ew-card ew-grid<?= $Page->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Page->TableGridClass ?>">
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
<div id="gmp_applicant_documents2" class="card-body ew-grid-middle-panel <?= $Page->TableContainerClass ?>" style="<?= $Page->TableContainerStyle ?>">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit() || $Page->isMultiEdit()) { ?>
<table id="tbl_applicant_documents2list" class="<?= $Page->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <th data-name="applicant_id" class="<?= $Page->applicant_id->headerCellClass() ?>"><div id="elh_applicant_documents2_applicant_id" class="applicant_documents2_applicant_id"><?= $Page->renderFieldHeader($Page->applicant_id) ?></div></th>
<?php } ?>
<?php if ($Page->file_path->Visible) { // file_path ?>
        <th data-name="file_path" class="<?= $Page->file_path->headerCellClass() ?>"><div id="elh_applicant_documents2_file_path" class="applicant_documents2_file_path"><?= $Page->renderFieldHeader($Page->file_path) ?></div></th>
<?php } ?>
<?php if ($Page->uploaded_at->Visible) { // uploaded_at ?>
        <th data-name="uploaded_at" class="<?= $Page->uploaded_at->headerCellClass() ?>"><div id="elh_applicant_documents2_uploaded_at" class="applicant_documents2_uploaded_at"><?= $Page->renderFieldHeader($Page->uploaded_at) ?></div></th>
<?php } ?>
<?php if ($Page->employer_name->Visible) { // employer_name ?>
        <th data-name="employer_name" class="<?= $Page->employer_name->headerCellClass() ?>"><div id="elh_applicant_documents2_employer_name" class="applicant_documents2_employer_name"><?= $Page->renderFieldHeader($Page->employer_name) ?></div></th>
<?php } ?>
<?php if ($Page->vacancy_name->Visible) { // vacancy_name ?>
        <th data-name="vacancy_name" class="<?= $Page->vacancy_name->headerCellClass() ?>"><div id="elh_applicant_documents2_vacancy_name" class="applicant_documents2_vacancy_name"><?= $Page->renderFieldHeader($Page->vacancy_name) ?></div></th>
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
    <?php if ($Page->applicant_id->Visible) { // applicant_id ?>
        <td data-name="applicant_id"<?= $Page->applicant_id->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicant_documents2_applicant_id" class="el_applicant_documents2_applicant_id">
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->file_path->Visible) { // file_path ?>
        <td data-name="file_path"<?= $Page->file_path->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicant_documents2_file_path" class="el_applicant_documents2_file_path">
<span<?= $Page->file_path->viewAttributes() ?>>
<?= GetFileViewTag($Page->file_path, $Page->file_path->getViewValue(), false) ?>
</span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->uploaded_at->Visible) { // uploaded_at ?>
        <td data-name="uploaded_at"<?= $Page->uploaded_at->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicant_documents2_uploaded_at" class="el_applicant_documents2_uploaded_at">
<span<?= $Page->uploaded_at->viewAttributes() ?>>
<?= $Page->uploaded_at->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->employer_name->Visible) { // employer_name ?>
        <td data-name="employer_name"<?= $Page->employer_name->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicant_documents2_employer_name" class="el_applicant_documents2_employer_name">
<span<?= $Page->employer_name->viewAttributes() ?>>
<?= $Page->employer_name->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->vacancy_name->Visible) { // vacancy_name ?>
        <td data-name="vacancy_name"<?= $Page->vacancy_name->cellAttributes() ?>>
<span id="el<?= $Page->RowIndex == '$rowindex$' ? '$rowindex$' : $Page->RowCount ?>_applicant_documents2_vacancy_name" class="el_applicant_documents2_vacancy_name">
<span<?= $Page->vacancy_name->viewAttributes() ?>>
<?= $Page->vacancy_name->getViewValue() ?></span>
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
