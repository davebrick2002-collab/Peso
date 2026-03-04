<?php

namespace PHPMaker2024\PESO_FINAL;

// Set up and run Grid object
$Grid = Container("ApplicantDocuments2Grid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fapplicant_documents2grid;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { applicant_documents2: currentTable } });
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicant_documents2grid")
        .setPageId("grid")
        .setFormKeyCountName("<?= $Grid->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["applicant_id", [fields.applicant_id.visible && fields.applicant_id.required ? ew.Validators.required(fields.applicant_id.caption) : null], fields.applicant_id.isInvalid],
            ["file_path", [fields.file_path.visible && fields.file_path.required ? ew.Validators.fileRequired(fields.file_path.caption) : null], fields.file_path.isInvalid],
            ["uploaded_at", [fields.uploaded_at.visible && fields.uploaded_at.required ? ew.Validators.required(fields.uploaded_at.caption) : null], fields.uploaded_at.isInvalid],
            ["employer_name", [fields.employer_name.visible && fields.employer_name.required ? ew.Validators.required(fields.employer_name.caption) : null], fields.employer_name.isInvalid],
            ["vacancy_name", [fields.vacancy_name.visible && fields.vacancy_name.required ? ew.Validators.required(fields.vacancy_name.caption) : null], fields.vacancy_name.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["applicant_id",false],["file_path",false],["employer_name",false],["vacancy_name",false]];
                if (fields.some(field => ew.valueChanged(fobj, rowIndex, ...field)))
                    return false;
                return true;
            }
        )

        // Form_CustomValidate
        .setCustomValidate(
            function (fobj) { // DO NOT CHANGE THIS LINE! (except for adding "async" keyword)!
                    // Your custom validation code in JAVASCRIPT here, return false if invalid.
                    return true;
                }
        )

        // Use JavaScript validation or not
        .setValidateRequired(ew.CLIENT_VALIDATE)

        // Dynamic selection lists
        .setLists({
            "applicant_id": <?= $Grid->applicant_id->toClientList($Grid) ?>,
            "employer_name": <?= $Grid->employer_name->toClientList($Grid) ?>,
            "vacancy_name": <?= $Grid->vacancy_name->toClientList($Grid) ?>,
        })
        .build();
    window[form.id] = form;
    loadjs.done(form.id);
});
</script>
<?php } ?>
<main class="list">
<div id="ew-header-options">
<?php $Grid->HeaderOptions?->render("body") ?>
</div>
<div id="ew-list">
<?php if ($Grid->TotalRecords > 0 || $Grid->CurrentAction) { ?>
<div class="card ew-card ew-grid<?= $Grid->isAddOrEdit() ? " ew-grid-add-edit" : "" ?> <?= $Grid->TableGridClass ?>">
<div id="fapplicant_documents2grid" class="ew-form ew-list-form">
<div id="gmp_applicant_documents2" class="card-body ew-grid-middle-panel <?= $Grid->TableContainerClass ?>" style="<?= $Grid->TableContainerStyle ?>">
<table id="tbl_applicant_documents2grid" class="<?= $Grid->TableClass ?>"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Grid->RowType = RowType::HEADER;

// Render list options
$Grid->renderListOptions();

// Render list options (header, left)
$Grid->ListOptions->render("header", "left");
?>
<?php if ($Grid->applicant_id->Visible) { // applicant_id ?>
        <th data-name="applicant_id" class="<?= $Grid->applicant_id->headerCellClass() ?>"><div id="elh_applicant_documents2_applicant_id" class="applicant_documents2_applicant_id"><?= $Grid->renderFieldHeader($Grid->applicant_id) ?></div></th>
<?php } ?>
<?php if ($Grid->file_path->Visible) { // file_path ?>
        <th data-name="file_path" class="<?= $Grid->file_path->headerCellClass() ?>"><div id="elh_applicant_documents2_file_path" class="applicant_documents2_file_path"><?= $Grid->renderFieldHeader($Grid->file_path) ?></div></th>
<?php } ?>
<?php if ($Grid->uploaded_at->Visible) { // uploaded_at ?>
        <th data-name="uploaded_at" class="<?= $Grid->uploaded_at->headerCellClass() ?>"><div id="elh_applicant_documents2_uploaded_at" class="applicant_documents2_uploaded_at"><?= $Grid->renderFieldHeader($Grid->uploaded_at) ?></div></th>
<?php } ?>
<?php if ($Grid->employer_name->Visible) { // employer_name ?>
        <th data-name="employer_name" class="<?= $Grid->employer_name->headerCellClass() ?>"><div id="elh_applicant_documents2_employer_name" class="applicant_documents2_employer_name"><?= $Grid->renderFieldHeader($Grid->employer_name) ?></div></th>
<?php } ?>
<?php if ($Grid->vacancy_name->Visible) { // vacancy_name ?>
        <th data-name="vacancy_name" class="<?= $Grid->vacancy_name->headerCellClass() ?>"><div id="elh_applicant_documents2_vacancy_name" class="applicant_documents2_vacancy_name"><?= $Grid->renderFieldHeader($Grid->vacancy_name) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Grid->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody data-page="<?= $Grid->getPageNumber() ?>">
<?php
$Grid->setupGrid();
$isInlineAddOrCopy = ($Grid->isCopy() || $Grid->isAdd());
while ($Grid->RecordCount < $Grid->StopRecord || $Grid->RowIndex === '$rowindex$' || $isInlineAddOrCopy && $Grid->RowIndex == 0) {
    if (
        $Grid->CurrentRow !== false &&
        $Grid->RowIndex !== '$rowindex$' &&
        (!$Grid->isGridAdd() || $Grid->CurrentMode == "copy") &&
        !($isInlineAddOrCopy && $Grid->RowIndex == 0)
    ) {
        $Grid->fetch();
    }
    $Grid->RecordCount++;
    if ($Grid->RecordCount >= $Grid->StartRecord) {
        $Grid->setupRow();

        // Skip 1) delete row / empty row for confirm page, 2) hidden row
        if (
            $Grid->RowAction != "delete" &&
            $Grid->RowAction != "insertdelete" &&
            !($Grid->RowAction == "insert" && $Grid->isConfirm() && $Grid->emptyRow()) &&
            $Grid->RowAction != "hide"
        ) {
?>
    <tr <?= $Grid->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Grid->ListOptions->render("body", "left", $Grid->RowCount);
?>
    <?php if ($Grid->applicant_id->Visible) { // applicant_id ?>
        <td data-name="applicant_id"<?= $Grid->applicant_id->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<?php if ($Grid->applicant_id->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_applicant_id" class="el_applicant_documents2_applicant_id">
<span<?= $Grid->applicant_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->applicant_id->getDisplayValue($Grid->applicant_id->ViewValue) ?></span></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_applicant_id" name="x<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_applicant_id" class="el_applicant_documents2_applicant_id">
    <select
        id="x<?= $Grid->RowIndex ?>_applicant_id"
        name="x<?= $Grid->RowIndex ?>_applicant_id"
        class="form-select ew-select<?= $Grid->applicant_id->isInvalidClass() ?>"
        <?php if (!$Grid->applicant_id->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_applicant_id"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_applicant_id"
        data-value-separator="<?= $Grid->applicant_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->applicant_id->getPlaceHolder()) ?>"
        <?= $Grid->applicant_id->editAttributes() ?>>
        <?= $Grid->applicant_id->selectOptionListHtml("x{$Grid->RowIndex}_applicant_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->applicant_id->getErrorMessage() ?></div>
<?= $Grid->applicant_id->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_applicant_id") ?>
<?php if (!$Grid->applicant_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_applicant_id", selectId: "fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_applicant_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2grid.lists.applicant_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplicant_documents2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplicant_documents2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.applicant_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<input type="hidden" data-table="applicant_documents2" data-field="x_applicant_id" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_applicant_id" id="o<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<?php if ($Grid->applicant_id->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_applicant_id" class="el_applicant_documents2_applicant_id">
<span<?= $Grid->applicant_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->applicant_id->getDisplayValue($Grid->applicant_id->ViewValue) ?></span></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_applicant_id" name="x<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_applicant_id" class="el_applicant_documents2_applicant_id">
    <select
        id="x<?= $Grid->RowIndex ?>_applicant_id"
        name="x<?= $Grid->RowIndex ?>_applicant_id"
        class="form-select ew-select<?= $Grid->applicant_id->isInvalidClass() ?>"
        <?php if (!$Grid->applicant_id->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_applicant_id"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_applicant_id"
        data-value-separator="<?= $Grid->applicant_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->applicant_id->getPlaceHolder()) ?>"
        <?= $Grid->applicant_id->editAttributes() ?>>
        <?= $Grid->applicant_id->selectOptionListHtml("x{$Grid->RowIndex}_applicant_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->applicant_id->getErrorMessage() ?></div>
<?= $Grid->applicant_id->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_applicant_id") ?>
<?php if (!$Grid->applicant_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_applicant_id", selectId: "fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_applicant_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2grid.lists.applicant_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplicant_documents2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplicant_documents2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.applicant_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_applicant_id" class="el_applicant_documents2_applicant_id">
<span<?= $Grid->applicant_id->viewAttributes() ?>>
<?= $Grid->applicant_id->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicant_documents2" data-field="x_applicant_id" data-hidden="1" name="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_applicant_id" id="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->FormValue) ?>">
<input type="hidden" data-table="applicant_documents2" data-field="x_applicant_id" data-hidden="1" data-old name="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_applicant_id" id="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->file_path->Visible) { // file_path ?>
        <td data-name="file_path"<?= $Grid->file_path->cellAttributes() ?>>
<?php if ($Grid->RowAction == "insert") { // Add record ?>
<?php if (!$Grid->isConfirm()) { ?>
<span id="el<?= $Grid->RowIndex ?>_applicant_documents2_file_path" class="el_applicant_documents2_file_path">
<div id="fd_x<?= $Grid->RowIndex ?>_file_path" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_file_path"
        name="x<?= $Grid->RowIndex ?>_file_path"
        class="form-control ew-file-input"
        title="<?= $Grid->file_path->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="applicant_documents2"
        data-field="x_file_path"
        data-size="255"
        data-accept-file-types="<?= $Grid->file_path->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->file_path->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->file_path->ImageCropper ? 0 : 1 ?>"
        <?= ($Grid->file_path->ReadOnly || $Grid->file_path->Disabled) ? " disabled" : "" ?>
        <?= $Grid->file_path->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <div class="invalid-feedback"><?= $Grid->file_path->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_file_path" id= "fn_x<?= $Grid->RowIndex ?>_file_path" value="<?= $Grid->file_path->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_file_path" id= "fa_x<?= $Grid->RowIndex ?>_file_path" value="0">
<table id="ft_x<?= $Grid->RowIndex ?>_file_path" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex ?>_applicant_documents2_file_path" class="el_applicant_documents2_file_path">
<div id="fd_x<?= $Grid->RowIndex ?>_file_path">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_file_path"
        name="x<?= $Grid->RowIndex ?>_file_path"
        class="form-control ew-file-input d-none"
        title="<?= $Grid->file_path->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="applicant_documents2"
        data-field="x_file_path"
        data-size="255"
        data-accept-file-types="<?= $Grid->file_path->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->file_path->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->file_path->ImageCropper ? 0 : 1 ?>"
        <?= $Grid->file_path->editAttributes() ?>
    >
    <div class="invalid-feedback"><?= $Grid->file_path->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_file_path" id= "fn_x<?= $Grid->RowIndex ?>_file_path" value="<?= $Grid->file_path->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_file_path" id= "fa_x<?= $Grid->RowIndex ?>_file_path" value="0">
<table id="ft_x<?= $Grid->RowIndex ?>_file_path" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } ?>
<input type="hidden" data-table="applicant_documents2" data-field="x_file_path" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_file_path" id="o<?= $Grid->RowIndex ?>_file_path" value="<?= HtmlEncode($Grid->file_path->OldValue) ?>">
<?php } elseif ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_file_path" class="el_applicant_documents2_file_path">
<span<?= $Grid->file_path->viewAttributes() ?>>
<?= GetFileViewTag($Grid->file_path, $Grid->file_path->getViewValue(), false) ?>
</span>
</span>
<?php } else  { // Edit record ?>
<?php if (!$Grid->isConfirm()) { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_file_path" class="el_applicant_documents2_file_path">
<div id="fd_x<?= $Grid->RowIndex ?>_file_path" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_file_path"
        name="x<?= $Grid->RowIndex ?>_file_path"
        class="form-control ew-file-input"
        title="<?= $Grid->file_path->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="applicant_documents2"
        data-field="x_file_path"
        data-size="255"
        data-accept-file-types="<?= $Grid->file_path->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->file_path->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->file_path->ImageCropper ? 0 : 1 ?>"
        <?= ($Grid->file_path->ReadOnly || $Grid->file_path->Disabled) ? " disabled" : "" ?>
        <?= $Grid->file_path->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <div class="invalid-feedback"><?= $Grid->file_path->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_file_path" id= "fn_x<?= $Grid->RowIndex ?>_file_path" value="<?= $Grid->file_path->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_file_path" id= "fa_x<?= $Grid->RowIndex ?>_file_path" value="<?= (Post("fa_x<?= $Grid->RowIndex ?>_file_path") == "0") ? "0" : "1" ?>">
<table id="ft_x<?= $Grid->RowIndex ?>_file_path" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_file_path" class="el_applicant_documents2_file_path">
<div id="fd_x<?= $Grid->RowIndex ?>_file_path">
    <input
        type="file"
        id="x<?= $Grid->RowIndex ?>_file_path"
        name="x<?= $Grid->RowIndex ?>_file_path"
        class="form-control ew-file-input d-none"
        title="<?= $Grid->file_path->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="applicant_documents2"
        data-field="x_file_path"
        data-size="255"
        data-accept-file-types="<?= $Grid->file_path->acceptFileTypes() ?>"
        data-max-file-size="<?= $Grid->file_path->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Grid->file_path->ImageCropper ? 0 : 1 ?>"
        <?= $Grid->file_path->editAttributes() ?>
    >
    <div class="invalid-feedback"><?= $Grid->file_path->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x<?= $Grid->RowIndex ?>_file_path" id= "fn_x<?= $Grid->RowIndex ?>_file_path" value="<?= $Grid->file_path->Upload->FileName ?>">
<input type="hidden" name="fa_x<?= $Grid->RowIndex ?>_file_path" id= "fa_x<?= $Grid->RowIndex ?>_file_path" value="<?= (Post("fa_x<?= $Grid->RowIndex ?>_file_path") == "0") ? "0" : "1" ?>">
<table id="ft_x<?= $Grid->RowIndex ?>_file_path" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->uploaded_at->Visible) { // uploaded_at ?>
        <td data-name="uploaded_at"<?= $Grid->uploaded_at->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<input type="hidden" data-table="applicant_documents2" data-field="x_uploaded_at" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_uploaded_at" id="o<?= $Grid->RowIndex ?>_uploaded_at" value="<?= HtmlEncode($Grid->uploaded_at->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_uploaded_at" class="el_applicant_documents2_uploaded_at">
<span<?= $Grid->uploaded_at->viewAttributes() ?>>
<?= $Grid->uploaded_at->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicant_documents2" data-field="x_uploaded_at" data-hidden="1" name="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_uploaded_at" id="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_uploaded_at" value="<?= HtmlEncode($Grid->uploaded_at->FormValue) ?>">
<input type="hidden" data-table="applicant_documents2" data-field="x_uploaded_at" data-hidden="1" data-old name="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_uploaded_at" id="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_uploaded_at" value="<?= HtmlEncode($Grid->uploaded_at->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->employer_name->Visible) { // employer_name ?>
        <td data-name="employer_name"<?= $Grid->employer_name->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_employer_name" class="el_applicant_documents2_employer_name">
    <select
        id="x<?= $Grid->RowIndex ?>_employer_name"
        name="x<?= $Grid->RowIndex ?>_employer_name"
        class="form-select ew-select<?= $Grid->employer_name->isInvalidClass() ?>"
        <?php if (!$Grid->employer_name->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_employer_name"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_employer_name"
        data-value-separator="<?= $Grid->employer_name->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->employer_name->getPlaceHolder()) ?>"
        <?= $Grid->employer_name->editAttributes() ?>>
        <?= $Grid->employer_name->selectOptionListHtml("x{$Grid->RowIndex}_employer_name") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->employer_name->getErrorMessage() ?></div>
<?= $Grid->employer_name->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_employer_name") ?>
<?php if (!$Grid->employer_name->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_employer_name", selectId: "fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_employer_name" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2grid.lists.employer_name?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_employer_name", form: "fapplicant_documents2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_employer_name", form: "fapplicant_documents2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.employer_name.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicant_documents2" data-field="x_employer_name" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_employer_name" id="o<?= $Grid->RowIndex ?>_employer_name" value="<?= HtmlEncode($Grid->employer_name->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_employer_name" class="el_applicant_documents2_employer_name">
    <select
        id="x<?= $Grid->RowIndex ?>_employer_name"
        name="x<?= $Grid->RowIndex ?>_employer_name"
        class="form-select ew-select<?= $Grid->employer_name->isInvalidClass() ?>"
        <?php if (!$Grid->employer_name->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_employer_name"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_employer_name"
        data-value-separator="<?= $Grid->employer_name->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->employer_name->getPlaceHolder()) ?>"
        <?= $Grid->employer_name->editAttributes() ?>>
        <?= $Grid->employer_name->selectOptionListHtml("x{$Grid->RowIndex}_employer_name") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->employer_name->getErrorMessage() ?></div>
<?= $Grid->employer_name->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_employer_name") ?>
<?php if (!$Grid->employer_name->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_employer_name", selectId: "fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_employer_name" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2grid.lists.employer_name?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_employer_name", form: "fapplicant_documents2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_employer_name", form: "fapplicant_documents2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.employer_name.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_employer_name" class="el_applicant_documents2_employer_name">
<span<?= $Grid->employer_name->viewAttributes() ?>>
<?= $Grid->employer_name->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicant_documents2" data-field="x_employer_name" data-hidden="1" name="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_employer_name" id="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_employer_name" value="<?= HtmlEncode($Grid->employer_name->FormValue) ?>">
<input type="hidden" data-table="applicant_documents2" data-field="x_employer_name" data-hidden="1" data-old name="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_employer_name" id="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_employer_name" value="<?= HtmlEncode($Grid->employer_name->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->vacancy_name->Visible) { // vacancy_name ?>
        <td data-name="vacancy_name"<?= $Grid->vacancy_name->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_vacancy_name" class="el_applicant_documents2_vacancy_name">
    <select
        id="x<?= $Grid->RowIndex ?>_vacancy_name"
        name="x<?= $Grid->RowIndex ?>_vacancy_name"
        class="form-select ew-select<?= $Grid->vacancy_name->isInvalidClass() ?>"
        <?php if (!$Grid->vacancy_name->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_vacancy_name"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_vacancy_name"
        data-value-separator="<?= $Grid->vacancy_name->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->vacancy_name->getPlaceHolder()) ?>"
        <?= $Grid->vacancy_name->editAttributes() ?>>
        <?= $Grid->vacancy_name->selectOptionListHtml("x{$Grid->RowIndex}_vacancy_name") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->vacancy_name->getErrorMessage() ?></div>
<?= $Grid->vacancy_name->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_vacancy_name") ?>
<?php if (!$Grid->vacancy_name->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_vacancy_name", selectId: "fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_vacancy_name" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2grid.lists.vacancy_name?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_vacancy_name", form: "fapplicant_documents2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_vacancy_name", form: "fapplicant_documents2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.vacancy_name.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicant_documents2" data-field="x_vacancy_name" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_vacancy_name" id="o<?= $Grid->RowIndex ?>_vacancy_name" value="<?= HtmlEncode($Grid->vacancy_name->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_vacancy_name" class="el_applicant_documents2_vacancy_name">
    <select
        id="x<?= $Grid->RowIndex ?>_vacancy_name"
        name="x<?= $Grid->RowIndex ?>_vacancy_name"
        class="form-select ew-select<?= $Grid->vacancy_name->isInvalidClass() ?>"
        <?php if (!$Grid->vacancy_name->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_vacancy_name"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_vacancy_name"
        data-value-separator="<?= $Grid->vacancy_name->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->vacancy_name->getPlaceHolder()) ?>"
        <?= $Grid->vacancy_name->editAttributes() ?>>
        <?= $Grid->vacancy_name->selectOptionListHtml("x{$Grid->RowIndex}_vacancy_name") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->vacancy_name->getErrorMessage() ?></div>
<?= $Grid->vacancy_name->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_vacancy_name") ?>
<?php if (!$Grid->vacancy_name->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_vacancy_name", selectId: "fapplicant_documents2grid_x<?= $Grid->RowIndex ?>_vacancy_name" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2grid.lists.vacancy_name?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_vacancy_name", form: "fapplicant_documents2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_vacancy_name", form: "fapplicant_documents2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.vacancy_name.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicant_documents2_vacancy_name" class="el_applicant_documents2_vacancy_name">
<span<?= $Grid->vacancy_name->viewAttributes() ?>>
<?= $Grid->vacancy_name->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicant_documents2" data-field="x_vacancy_name" data-hidden="1" name="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_vacancy_name" id="fapplicant_documents2grid$x<?= $Grid->RowIndex ?>_vacancy_name" value="<?= HtmlEncode($Grid->vacancy_name->FormValue) ?>">
<input type="hidden" data-table="applicant_documents2" data-field="x_vacancy_name" data-hidden="1" data-old name="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_vacancy_name" id="fapplicant_documents2grid$o<?= $Grid->RowIndex ?>_vacancy_name" value="<?= HtmlEncode($Grid->vacancy_name->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Grid->ListOptions->render("body", "right", $Grid->RowCount);
?>
    </tr>
<?php if ($Grid->RowType == RowType::ADD || $Grid->RowType == RowType::EDIT) { ?>
<script data-rowindex="<?= $Grid->RowIndex ?>">
loadjs.ready(["fapplicant_documents2grid","load"], () => fapplicant_documents2grid.updateLists(<?= $Grid->RowIndex ?><?= $Grid->isAdd() || $Grid->isEdit() || $Grid->isCopy() || $Grid->RowIndex === '$rowindex$' ? ", true" : "" ?>));
</script>
<?php } ?>
<?php
    }
    } // End delete row checking

    // Reset for template row
    if ($Grid->RowIndex === '$rowindex$') {
        $Grid->RowIndex = 0;
    }
    // Reset inline add/copy row
    if (($Grid->isCopy() || $Grid->isAdd()) && $Grid->RowIndex == 0) {
        $Grid->RowIndex = 1;
    }
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php if ($Grid->CurrentMode == "add" || $Grid->CurrentMode == "copy") { ?>
<input type="hidden" name="<?= $Grid->FormKeyCountName ?>" id="<?= $Grid->FormKeyCountName ?>" value="<?= $Grid->KeyCount ?>">
<?= $Grid->MultiSelectKey ?>
<?php } ?>
<?php if ($Grid->CurrentMode == "edit") { ?>
<input type="hidden" name="<?= $Grid->FormKeyCountName ?>" id="<?= $Grid->FormKeyCountName ?>" value="<?= $Grid->KeyCount ?>">
<?= $Grid->MultiSelectKey ?>
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if ($Grid->CurrentMode == "") { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
<input type="hidden" name="detailpage" value="fapplicant_documents2grid">
</div><!-- /.ew-list-form -->
<?php
// Close result set
$Grid->Recordset?->free();
?>
<?php if ($Grid->ShowOtherOptions) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php $Grid->OtherOptions->render("body", "bottom") ?>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } else { ?>
<div class="ew-list-other-options">
<?php $Grid->OtherOptions->render("body") ?>
</div>
<?php } ?>
</div>
<div id="ew-footer-options">
<?php $Grid->FooterOptions?->render("body") ?>
</div>
</main>
<?php if (!$Grid->isExport()) { ?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("applicant_documents2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
