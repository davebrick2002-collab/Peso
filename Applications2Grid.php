<?php

namespace PHPMaker2024\PESO_FINAL;

// Set up and run Grid object
$Grid = Container("Applications2Grid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fapplications2grid;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { applications2: currentTable } });
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplications2grid")
        .setPageId("grid")
        .setFormKeyCountName("<?= $Grid->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["application_code", [fields.application_code.visible && fields.application_code.required ? ew.Validators.required(fields.application_code.caption) : null], fields.application_code.isInvalid],
            ["vacancy_id", [fields.vacancy_id.visible && fields.vacancy_id.required ? ew.Validators.required(fields.vacancy_id.caption) : null], fields.vacancy_id.isInvalid],
            ["applicant_id", [fields.applicant_id.visible && fields.applicant_id.required ? ew.Validators.required(fields.applicant_id.caption) : null], fields.applicant_id.isInvalid],
            ["processed_by", [fields.processed_by.visible && fields.processed_by.required ? ew.Validators.required(fields.processed_by.caption) : null], fields.processed_by.isInvalid],
            ["status", [fields.status.visible && fields.status.required ? ew.Validators.required(fields.status.caption) : null], fields.status.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["application_code",false],["vacancy_id",false],["applicant_id",false],["status",false]];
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
            "vacancy_id": <?= $Grid->vacancy_id->toClientList($Grid) ?>,
            "applicant_id": <?= $Grid->applicant_id->toClientList($Grid) ?>,
            "processed_by": <?= $Grid->processed_by->toClientList($Grid) ?>,
            "status": <?= $Grid->status->toClientList($Grid) ?>,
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
<div id="fapplications2grid" class="ew-form ew-list-form">
<div id="gmp_applications2" class="card-body ew-grid-middle-panel <?= $Grid->TableContainerClass ?>" style="<?= $Grid->TableContainerStyle ?>">
<table id="tbl_applications2grid" class="<?= $Grid->TableClass ?>"><!-- .ew-table -->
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
<?php if ($Grid->id->Visible) { // id ?>
        <th data-name="id" class="<?= $Grid->id->headerCellClass() ?>"><div id="elh_applications2_id" class="applications2_id"><?= $Grid->renderFieldHeader($Grid->id) ?></div></th>
<?php } ?>
<?php if ($Grid->application_code->Visible) { // application_code ?>
        <th data-name="application_code" class="<?= $Grid->application_code->headerCellClass() ?>"><div id="elh_applications2_application_code" class="applications2_application_code"><?= $Grid->renderFieldHeader($Grid->application_code) ?></div></th>
<?php } ?>
<?php if ($Grid->vacancy_id->Visible) { // vacancy_id ?>
        <th data-name="vacancy_id" class="<?= $Grid->vacancy_id->headerCellClass() ?>"><div id="elh_applications2_vacancy_id" class="applications2_vacancy_id"><?= $Grid->renderFieldHeader($Grid->vacancy_id) ?></div></th>
<?php } ?>
<?php if ($Grid->applicant_id->Visible) { // applicant_id ?>
        <th data-name="applicant_id" class="<?= $Grid->applicant_id->headerCellClass() ?>"><div id="elh_applications2_applicant_id" class="applications2_applicant_id"><?= $Grid->renderFieldHeader($Grid->applicant_id) ?></div></th>
<?php } ?>
<?php if ($Grid->processed_by->Visible) { // processed_by ?>
        <th data-name="processed_by" class="<?= $Grid->processed_by->headerCellClass() ?>"><div id="elh_applications2_processed_by" class="applications2_processed_by"><?= $Grid->renderFieldHeader($Grid->processed_by) ?></div></th>
<?php } ?>
<?php if ($Grid->status->Visible) { // status ?>
        <th data-name="status" class="<?= $Grid->status->headerCellClass() ?>"><div id="elh_applications2_status" class="applications2_status"><?= $Grid->renderFieldHeader($Grid->status) ?></div></th>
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
    <?php if ($Grid->id->Visible) { // id ?>
        <td data-name="id"<?= $Grid->id->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_id" class="el_applications2_id"></span>
<input type="hidden" data-table="applications2" data-field="x_id" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_id" id="o<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_id" class="el_applications2_id">
<span<?= $Grid->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Grid->id->getDisplayValue($Grid->id->EditValue))) ?>"></span>
<input type="hidden" data-table="applications2" data-field="x_id" data-hidden="1" name="x<?= $Grid->RowIndex ?>_id" id="x<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->CurrentValue) ?>">
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_id" class="el_applications2_id">
<span<?= $Grid->id->viewAttributes() ?>>
<?= $Grid->id->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applications2" data-field="x_id" data-hidden="1" name="fapplications2grid$x<?= $Grid->RowIndex ?>_id" id="fapplications2grid$x<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->FormValue) ?>">
<input type="hidden" data-table="applications2" data-field="x_id" data-hidden="1" data-old name="fapplications2grid$o<?= $Grid->RowIndex ?>_id" id="fapplications2grid$o<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } else { ?>
            <input type="hidden" data-table="applications2" data-field="x_id" data-hidden="1" name="x<?= $Grid->RowIndex ?>_id" id="x<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->CurrentValue) ?>">
    <?php } ?>
    <?php if ($Grid->application_code->Visible) { // application_code ?>
        <td data-name="application_code"<?= $Grid->application_code->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_application_code" class="el_applications2_application_code">
<input type="<?= $Grid->application_code->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_application_code" id="x<?= $Grid->RowIndex ?>_application_code" data-table="applications2" data-field="x_application_code" value="<?= $Grid->application_code->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->application_code->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->application_code->formatPattern()) ?>"<?= $Grid->application_code->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->application_code->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applications2" data-field="x_application_code" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_application_code" id="o<?= $Grid->RowIndex ?>_application_code" value="<?= HtmlEncode($Grid->application_code->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_application_code" class="el_applications2_application_code">
<input type="<?= $Grid->application_code->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_application_code" id="x<?= $Grid->RowIndex ?>_application_code" data-table="applications2" data-field="x_application_code" value="<?= $Grid->application_code->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->application_code->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->application_code->formatPattern()) ?>"<?= $Grid->application_code->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->application_code->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_application_code" class="el_applications2_application_code">
<span<?= $Grid->application_code->viewAttributes() ?>>
<?= $Grid->application_code->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applications2" data-field="x_application_code" data-hidden="1" name="fapplications2grid$x<?= $Grid->RowIndex ?>_application_code" id="fapplications2grid$x<?= $Grid->RowIndex ?>_application_code" value="<?= HtmlEncode($Grid->application_code->FormValue) ?>">
<input type="hidden" data-table="applications2" data-field="x_application_code" data-hidden="1" data-old name="fapplications2grid$o<?= $Grid->RowIndex ?>_application_code" id="fapplications2grid$o<?= $Grid->RowIndex ?>_application_code" value="<?= HtmlEncode($Grid->application_code->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->vacancy_id->Visible) { // vacancy_id ?>
        <td data-name="vacancy_id"<?= $Grid->vacancy_id->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_vacancy_id" class="el_applications2_vacancy_id">
    <select
        id="x<?= $Grid->RowIndex ?>_vacancy_id"
        name="x<?= $Grid->RowIndex ?>_vacancy_id"
        class="form-select ew-select<?= $Grid->vacancy_id->isInvalidClass() ?>"
        <?php if (!$Grid->vacancy_id->IsNativeSelect) { ?>
        data-select2-id="fapplications2grid_x<?= $Grid->RowIndex ?>_vacancy_id"
        <?php } ?>
        data-table="applications2"
        data-field="x_vacancy_id"
        data-value-separator="<?= $Grid->vacancy_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->vacancy_id->getPlaceHolder()) ?>"
        <?= $Grid->vacancy_id->editAttributes() ?>>
        <?= $Grid->vacancy_id->selectOptionListHtml("x{$Grid->RowIndex}_vacancy_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->vacancy_id->getErrorMessage() ?></div>
<?= $Grid->vacancy_id->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_vacancy_id") ?>
<?php if (!$Grid->vacancy_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplications2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_vacancy_id", selectId: "fapplications2grid_x<?= $Grid->RowIndex ?>_vacancy_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2grid.lists.vacancy_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_vacancy_id", form: "fapplications2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_vacancy_id", form: "fapplications2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.vacancy_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applications2" data-field="x_vacancy_id" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_vacancy_id" id="o<?= $Grid->RowIndex ?>_vacancy_id" value="<?= HtmlEncode($Grid->vacancy_id->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_vacancy_id" class="el_applications2_vacancy_id">
    <select
        id="x<?= $Grid->RowIndex ?>_vacancy_id"
        name="x<?= $Grid->RowIndex ?>_vacancy_id"
        class="form-select ew-select<?= $Grid->vacancy_id->isInvalidClass() ?>"
        <?php if (!$Grid->vacancy_id->IsNativeSelect) { ?>
        data-select2-id="fapplications2grid_x<?= $Grid->RowIndex ?>_vacancy_id"
        <?php } ?>
        data-table="applications2"
        data-field="x_vacancy_id"
        data-value-separator="<?= $Grid->vacancy_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->vacancy_id->getPlaceHolder()) ?>"
        <?= $Grid->vacancy_id->editAttributes() ?>>
        <?= $Grid->vacancy_id->selectOptionListHtml("x{$Grid->RowIndex}_vacancy_id") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->vacancy_id->getErrorMessage() ?></div>
<?= $Grid->vacancy_id->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_vacancy_id") ?>
<?php if (!$Grid->vacancy_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplications2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_vacancy_id", selectId: "fapplications2grid_x<?= $Grid->RowIndex ?>_vacancy_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2grid.lists.vacancy_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_vacancy_id", form: "fapplications2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_vacancy_id", form: "fapplications2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.vacancy_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_vacancy_id" class="el_applications2_vacancy_id">
<span<?= $Grid->vacancy_id->viewAttributes() ?>>
<?= $Grid->vacancy_id->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applications2" data-field="x_vacancy_id" data-hidden="1" name="fapplications2grid$x<?= $Grid->RowIndex ?>_vacancy_id" id="fapplications2grid$x<?= $Grid->RowIndex ?>_vacancy_id" value="<?= HtmlEncode($Grid->vacancy_id->FormValue) ?>">
<input type="hidden" data-table="applications2" data-field="x_vacancy_id" data-hidden="1" data-old name="fapplications2grid$o<?= $Grid->RowIndex ?>_vacancy_id" id="fapplications2grid$o<?= $Grid->RowIndex ?>_vacancy_id" value="<?= HtmlEncode($Grid->vacancy_id->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->applicant_id->Visible) { // applicant_id ?>
        <td data-name="applicant_id"<?= $Grid->applicant_id->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<?php if ($Grid->applicant_id->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_applicant_id" class="el_applications2_applicant_id">
<span<?= $Grid->applicant_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->applicant_id->getDisplayValue($Grid->applicant_id->ViewValue) ?></span></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_applicant_id" name="x<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_applicant_id" class="el_applications2_applicant_id">
    <select
        id="x<?= $Grid->RowIndex ?>_applicant_id"
        name="x<?= $Grid->RowIndex ?>_applicant_id"
        class="form-select ew-select<?= $Grid->applicant_id->isInvalidClass() ?>"
        <?php if (!$Grid->applicant_id->IsNativeSelect) { ?>
        data-select2-id="fapplications2grid_x<?= $Grid->RowIndex ?>_applicant_id"
        <?php } ?>
        data-table="applications2"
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
loadjs.ready("fapplications2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_applicant_id", selectId: "fapplications2grid_x<?= $Grid->RowIndex ?>_applicant_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2grid.lists.applicant_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplications2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplications2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.applicant_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<input type="hidden" data-table="applications2" data-field="x_applicant_id" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_applicant_id" id="o<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<?php if ($Grid->applicant_id->getSessionValue() != "") { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_applicant_id" class="el_applications2_applicant_id">
<span<?= $Grid->applicant_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->applicant_id->getDisplayValue($Grid->applicant_id->ViewValue) ?></span></span>
<input type="hidden" id="x<?= $Grid->RowIndex ?>_applicant_id" name="x<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_applicant_id" class="el_applications2_applicant_id">
    <select
        id="x<?= $Grid->RowIndex ?>_applicant_id"
        name="x<?= $Grid->RowIndex ?>_applicant_id"
        class="form-select ew-select<?= $Grid->applicant_id->isInvalidClass() ?>"
        <?php if (!$Grid->applicant_id->IsNativeSelect) { ?>
        data-select2-id="fapplications2grid_x<?= $Grid->RowIndex ?>_applicant_id"
        <?php } ?>
        data-table="applications2"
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
loadjs.ready("fapplications2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_applicant_id", selectId: "fapplications2grid_x<?= $Grid->RowIndex ?>_applicant_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2grid.lists.applicant_id?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplications2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_applicant_id", form: "fapplications2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.applicant_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_applicant_id" class="el_applications2_applicant_id">
<span<?= $Grid->applicant_id->viewAttributes() ?>>
<?= $Grid->applicant_id->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applications2" data-field="x_applicant_id" data-hidden="1" name="fapplications2grid$x<?= $Grid->RowIndex ?>_applicant_id" id="fapplications2grid$x<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->FormValue) ?>">
<input type="hidden" data-table="applications2" data-field="x_applicant_id" data-hidden="1" data-old name="fapplications2grid$o<?= $Grid->RowIndex ?>_applicant_id" id="fapplications2grid$o<?= $Grid->RowIndex ?>_applicant_id" value="<?= HtmlEncode($Grid->applicant_id->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->processed_by->Visible) { // processed_by ?>
        <td data-name="processed_by"<?= $Grid->processed_by->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<input type="hidden" data-table="applications2" data-field="x_processed_by" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_processed_by" id="o<?= $Grid->RowIndex ?>_processed_by" value="<?= HtmlEncode($Grid->processed_by->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_processed_by" class="el_applications2_processed_by">
<span<?= $Grid->processed_by->viewAttributes() ?>>
<?= $Grid->processed_by->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applications2" data-field="x_processed_by" data-hidden="1" name="fapplications2grid$x<?= $Grid->RowIndex ?>_processed_by" id="fapplications2grid$x<?= $Grid->RowIndex ?>_processed_by" value="<?= HtmlEncode($Grid->processed_by->FormValue) ?>">
<input type="hidden" data-table="applications2" data-field="x_processed_by" data-hidden="1" data-old name="fapplications2grid$o<?= $Grid->RowIndex ?>_processed_by" id="fapplications2grid$o<?= $Grid->RowIndex ?>_processed_by" value="<?= HtmlEncode($Grid->processed_by->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->status->Visible) { // status ?>
        <td data-name="status"<?= $Grid->status->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_status" class="el_applications2_status">
    <select
        id="x<?= $Grid->RowIndex ?>_status"
        name="x<?= $Grid->RowIndex ?>_status"
        class="form-select ew-select<?= $Grid->status->isInvalidClass() ?>"
        <?php if (!$Grid->status->IsNativeSelect) { ?>
        data-select2-id="fapplications2grid_x<?= $Grid->RowIndex ?>_status"
        <?php } ?>
        data-table="applications2"
        data-field="x_status"
        data-value-separator="<?= $Grid->status->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->status->getPlaceHolder()) ?>"
        <?= $Grid->status->editAttributes() ?>>
        <?= $Grid->status->selectOptionListHtml("x{$Grid->RowIndex}_status") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->status->getErrorMessage() ?></div>
<?= $Grid->status->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_status") ?>
<?php if (!$Grid->status->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplications2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_status", selectId: "fapplications2grid_x<?= $Grid->RowIndex ?>_status" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2grid.lists.status?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_status", form: "fapplications2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_status", form: "fapplications2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.status.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applications2" data-field="x_status" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_status" id="o<?= $Grid->RowIndex ?>_status" value="<?= HtmlEncode($Grid->status->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_status" class="el_applications2_status">
    <select
        id="x<?= $Grid->RowIndex ?>_status"
        name="x<?= $Grid->RowIndex ?>_status"
        class="form-select ew-select<?= $Grid->status->isInvalidClass() ?>"
        <?php if (!$Grid->status->IsNativeSelect) { ?>
        data-select2-id="fapplications2grid_x<?= $Grid->RowIndex ?>_status"
        <?php } ?>
        data-table="applications2"
        data-field="x_status"
        data-value-separator="<?= $Grid->status->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->status->getPlaceHolder()) ?>"
        <?= $Grid->status->editAttributes() ?>>
        <?= $Grid->status->selectOptionListHtml("x{$Grid->RowIndex}_status") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->status->getErrorMessage() ?></div>
<?= $Grid->status->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_status") ?>
<?php if (!$Grid->status->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplications2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_status", selectId: "fapplications2grid_x<?= $Grid->RowIndex ?>_status" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2grid.lists.status?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_status", form: "fapplications2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_status", form: "fapplications2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.status.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applications2_status" class="el_applications2_status">
<span<?= $Grid->status->viewAttributes() ?>>
<?= $Grid->status->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applications2" data-field="x_status" data-hidden="1" name="fapplications2grid$x<?= $Grid->RowIndex ?>_status" id="fapplications2grid$x<?= $Grid->RowIndex ?>_status" value="<?= HtmlEncode($Grid->status->FormValue) ?>">
<input type="hidden" data-table="applications2" data-field="x_status" data-hidden="1" data-old name="fapplications2grid$o<?= $Grid->RowIndex ?>_status" id="fapplications2grid$o<?= $Grid->RowIndex ?>_status" value="<?= HtmlEncode($Grid->status->OldValue) ?>">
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
loadjs.ready(["fapplications2grid","load"], () => fapplications2grid.updateLists(<?= $Grid->RowIndex ?><?= $Grid->isAdd() || $Grid->isEdit() || $Grid->isCopy() || $Grid->RowIndex === '$rowindex$' ? ", true" : "" ?>));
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
<input type="hidden" name="detailpage" value="fapplications2grid">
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
    ew.addEventHandlers("applications2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
