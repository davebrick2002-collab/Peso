<?php

namespace PHPMaker2024\PESO_FINAL;

// Set up and run Grid object
$Grid = Container("Applicants2Grid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fapplicants2grid;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { applicants2: currentTable } });
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicants2grid")
        .setPageId("grid")
        .setFormKeyCountName("<?= $Grid->FormKeyCountName ?>")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["fname", [fields.fname.visible && fields.fname.required ? ew.Validators.required(fields.fname.caption) : null], fields.fname.isInvalid],
            ["mname", [fields.mname.visible && fields.mname.required ? ew.Validators.required(fields.mname.caption) : null], fields.mname.isInvalid],
            ["lname", [fields.lname.visible && fields.lname.required ? ew.Validators.required(fields.lname.caption) : null], fields.lname.isInvalid],
            ["suffix", [fields.suffix.visible && fields.suffix.required ? ew.Validators.required(fields.suffix.caption) : null], fields.suffix.isInvalid],
            ["birthday", [fields.birthday.visible && fields.birthday.required ? ew.Validators.required(fields.birthday.caption) : null, ew.Validators.datetime(fields.birthday.clientFormatPattern)], fields.birthday.isInvalid],
            ["civil", [fields.civil.visible && fields.civil.required ? ew.Validators.required(fields.civil.caption) : null], fields.civil.isInvalid],
            ["sex", [fields.sex.visible && fields.sex.required ? ew.Validators.required(fields.sex.caption) : null], fields.sex.isInvalid],
            ["city", [fields.city.visible && fields.city.required ? ew.Validators.required(fields.city.caption) : null], fields.city.isInvalid],
            ["barangay", [fields.barangay.visible && fields.barangay.required ? ew.Validators.required(fields.barangay.caption) : null], fields.barangay.isInvalid],
            ["street", [fields.street.visible && fields.street.required ? ew.Validators.required(fields.street.caption) : null], fields.street.isInvalid],
            ["phone", [fields.phone.visible && fields.phone.required ? ew.Validators.required(fields.phone.caption) : null], fields.phone.isInvalid],
            ["_email", [fields._email.visible && fields._email.required ? ew.Validators.required(fields._email.caption) : null], fields._email.isInvalid],
            ["is_working", [fields.is_working.visible && fields.is_working.required ? ew.Validators.required(fields.is_working.caption) : null], fields.is_working.isInvalid],
            ["is_student", [fields.is_student.visible && fields.is_student.required ? ew.Validators.required(fields.is_student.caption) : null], fields.is_student.isInvalid],
            ["is_overseas", [fields.is_overseas.visible && fields.is_overseas.required ? ew.Validators.required(fields.is_overseas.caption) : null], fields.is_overseas.isInvalid],
            ["is_available", [fields.is_available.visible && fields.is_available.required ? ew.Validators.required(fields.is_available.caption) : null], fields.is_available.isInvalid],
            ["is_shortlisted", [fields.is_shortlisted.visible && fields.is_shortlisted.required ? ew.Validators.required(fields.is_shortlisted.caption) : null], fields.is_shortlisted.isInvalid],
            ["is_blacklisted", [fields.is_blacklisted.visible && fields.is_blacklisted.required ? ew.Validators.required(fields.is_blacklisted.caption) : null], fields.is_blacklisted.isInvalid],
            ["is_4ps", [fields.is_4ps.visible && fields.is_4ps.required ? ew.Validators.required(fields.is_4ps.caption) : null], fields.is_4ps.isInvalid],
            ["is_jobstart", [fields.is_jobstart.visible && fields.is_jobstart.required ? ew.Validators.required(fields.is_jobstart.caption) : null], fields.is_jobstart.isInvalid],
            ["is_spes", [fields.is_spes.visible && fields.is_spes.required ? ew.Validators.required(fields.is_spes.caption) : null], fields.is_spes.isInvalid],
            ["processed_by", [fields.processed_by.visible && fields.processed_by.required ? ew.Validators.required(fields.processed_by.caption) : null], fields.processed_by.isInvalid],
            ["upload_id", [fields.upload_id.visible && fields.upload_id.required ? ew.Validators.required(fields.upload_id.caption) : null, ew.Validators.integer], fields.upload_id.isInvalid]
        ])

        // Check empty row
        .setEmptyRow(
            function (rowIndex) {
                let fobj = this.getForm(),
                    fields = [["fname",false],["mname",false],["lname",false],["suffix",false],["birthday",false],["civil",false],["sex",false],["city",false],["barangay",false],["street",false],["phone",false],["_email",false],["is_working",false],["is_student",false],["is_overseas",false],["is_available",false],["is_shortlisted",false],["is_blacklisted",false],["is_4ps",false],["is_jobstart",false],["is_spes",false],["upload_id",false]];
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
            "suffix": <?= $Grid->suffix->toClientList($Grid) ?>,
            "civil": <?= $Grid->civil->toClientList($Grid) ?>,
            "sex": <?= $Grid->sex->toClientList($Grid) ?>,
            "is_working": <?= $Grid->is_working->toClientList($Grid) ?>,
            "is_student": <?= $Grid->is_student->toClientList($Grid) ?>,
            "is_overseas": <?= $Grid->is_overseas->toClientList($Grid) ?>,
            "is_available": <?= $Grid->is_available->toClientList($Grid) ?>,
            "is_shortlisted": <?= $Grid->is_shortlisted->toClientList($Grid) ?>,
            "is_blacklisted": <?= $Grid->is_blacklisted->toClientList($Grid) ?>,
            "is_4ps": <?= $Grid->is_4ps->toClientList($Grid) ?>,
            "is_jobstart": <?= $Grid->is_jobstart->toClientList($Grid) ?>,
            "is_spes": <?= $Grid->is_spes->toClientList($Grid) ?>,
            "processed_by": <?= $Grid->processed_by->toClientList($Grid) ?>,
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
<div id="fapplicants2grid" class="ew-form ew-list-form">
<div id="gmp_applicants2" class="card-body ew-grid-middle-panel <?= $Grid->TableContainerClass ?>" style="<?= $Grid->TableContainerStyle ?>">
<table id="tbl_applicants2grid" class="<?= $Grid->TableClass ?>"><!-- .ew-table -->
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
        <th data-name="id" class="<?= $Grid->id->headerCellClass() ?>"><div id="elh_applicants2_id" class="applicants2_id"><?= $Grid->renderFieldHeader($Grid->id) ?></div></th>
<?php } ?>
<?php if ($Grid->fname->Visible) { // fname ?>
        <th data-name="fname" class="<?= $Grid->fname->headerCellClass() ?>"><div id="elh_applicants2_fname" class="applicants2_fname"><?= $Grid->renderFieldHeader($Grid->fname) ?></div></th>
<?php } ?>
<?php if ($Grid->mname->Visible) { // mname ?>
        <th data-name="mname" class="<?= $Grid->mname->headerCellClass() ?>"><div id="elh_applicants2_mname" class="applicants2_mname"><?= $Grid->renderFieldHeader($Grid->mname) ?></div></th>
<?php } ?>
<?php if ($Grid->lname->Visible) { // lname ?>
        <th data-name="lname" class="<?= $Grid->lname->headerCellClass() ?>"><div id="elh_applicants2_lname" class="applicants2_lname"><?= $Grid->renderFieldHeader($Grid->lname) ?></div></th>
<?php } ?>
<?php if ($Grid->suffix->Visible) { // suffix ?>
        <th data-name="suffix" class="<?= $Grid->suffix->headerCellClass() ?>"><div id="elh_applicants2_suffix" class="applicants2_suffix"><?= $Grid->renderFieldHeader($Grid->suffix) ?></div></th>
<?php } ?>
<?php if ($Grid->birthday->Visible) { // birthday ?>
        <th data-name="birthday" class="<?= $Grid->birthday->headerCellClass() ?>"><div id="elh_applicants2_birthday" class="applicants2_birthday"><?= $Grid->renderFieldHeader($Grid->birthday) ?></div></th>
<?php } ?>
<?php if ($Grid->civil->Visible) { // civil ?>
        <th data-name="civil" class="<?= $Grid->civil->headerCellClass() ?>"><div id="elh_applicants2_civil" class="applicants2_civil"><?= $Grid->renderFieldHeader($Grid->civil) ?></div></th>
<?php } ?>
<?php if ($Grid->sex->Visible) { // sex ?>
        <th data-name="sex" class="<?= $Grid->sex->headerCellClass() ?>"><div id="elh_applicants2_sex" class="applicants2_sex"><?= $Grid->renderFieldHeader($Grid->sex) ?></div></th>
<?php } ?>
<?php if ($Grid->city->Visible) { // city ?>
        <th data-name="city" class="<?= $Grid->city->headerCellClass() ?>"><div id="elh_applicants2_city" class="applicants2_city"><?= $Grid->renderFieldHeader($Grid->city) ?></div></th>
<?php } ?>
<?php if ($Grid->barangay->Visible) { // barangay ?>
        <th data-name="barangay" class="<?= $Grid->barangay->headerCellClass() ?>"><div id="elh_applicants2_barangay" class="applicants2_barangay"><?= $Grid->renderFieldHeader($Grid->barangay) ?></div></th>
<?php } ?>
<?php if ($Grid->street->Visible) { // street ?>
        <th data-name="street" class="<?= $Grid->street->headerCellClass() ?>"><div id="elh_applicants2_street" class="applicants2_street"><?= $Grid->renderFieldHeader($Grid->street) ?></div></th>
<?php } ?>
<?php if ($Grid->phone->Visible) { // phone ?>
        <th data-name="phone" class="<?= $Grid->phone->headerCellClass() ?>"><div id="elh_applicants2_phone" class="applicants2_phone"><?= $Grid->renderFieldHeader($Grid->phone) ?></div></th>
<?php } ?>
<?php if ($Grid->_email->Visible) { // email ?>
        <th data-name="_email" class="<?= $Grid->_email->headerCellClass() ?>"><div id="elh_applicants2__email" class="applicants2__email"><?= $Grid->renderFieldHeader($Grid->_email) ?></div></th>
<?php } ?>
<?php if ($Grid->is_working->Visible) { // is_working ?>
        <th data-name="is_working" class="<?= $Grid->is_working->headerCellClass() ?>"><div id="elh_applicants2_is_working" class="applicants2_is_working"><?= $Grid->renderFieldHeader($Grid->is_working) ?></div></th>
<?php } ?>
<?php if ($Grid->is_student->Visible) { // is_student ?>
        <th data-name="is_student" class="<?= $Grid->is_student->headerCellClass() ?>"><div id="elh_applicants2_is_student" class="applicants2_is_student"><?= $Grid->renderFieldHeader($Grid->is_student) ?></div></th>
<?php } ?>
<?php if ($Grid->is_overseas->Visible) { // is_overseas ?>
        <th data-name="is_overseas" class="<?= $Grid->is_overseas->headerCellClass() ?>"><div id="elh_applicants2_is_overseas" class="applicants2_is_overseas"><?= $Grid->renderFieldHeader($Grid->is_overseas) ?></div></th>
<?php } ?>
<?php if ($Grid->is_available->Visible) { // is_available ?>
        <th data-name="is_available" class="<?= $Grid->is_available->headerCellClass() ?>"><div id="elh_applicants2_is_available" class="applicants2_is_available"><?= $Grid->renderFieldHeader($Grid->is_available) ?></div></th>
<?php } ?>
<?php if ($Grid->is_shortlisted->Visible) { // is_shortlisted ?>
        <th data-name="is_shortlisted" class="<?= $Grid->is_shortlisted->headerCellClass() ?>"><div id="elh_applicants2_is_shortlisted" class="applicants2_is_shortlisted"><?= $Grid->renderFieldHeader($Grid->is_shortlisted) ?></div></th>
<?php } ?>
<?php if ($Grid->is_blacklisted->Visible) { // is_blacklisted ?>
        <th data-name="is_blacklisted" class="<?= $Grid->is_blacklisted->headerCellClass() ?>"><div id="elh_applicants2_is_blacklisted" class="applicants2_is_blacklisted"><?= $Grid->renderFieldHeader($Grid->is_blacklisted) ?></div></th>
<?php } ?>
<?php if ($Grid->is_4ps->Visible) { // is_4ps ?>
        <th data-name="is_4ps" class="<?= $Grid->is_4ps->headerCellClass() ?>"><div id="elh_applicants2_is_4ps" class="applicants2_is_4ps"><?= $Grid->renderFieldHeader($Grid->is_4ps) ?></div></th>
<?php } ?>
<?php if ($Grid->is_jobstart->Visible) { // is_jobstart ?>
        <th data-name="is_jobstart" class="<?= $Grid->is_jobstart->headerCellClass() ?>"><div id="elh_applicants2_is_jobstart" class="applicants2_is_jobstart"><?= $Grid->renderFieldHeader($Grid->is_jobstart) ?></div></th>
<?php } ?>
<?php if ($Grid->is_spes->Visible) { // is_spes ?>
        <th data-name="is_spes" class="<?= $Grid->is_spes->headerCellClass() ?>"><div id="elh_applicants2_is_spes" class="applicants2_is_spes"><?= $Grid->renderFieldHeader($Grid->is_spes) ?></div></th>
<?php } ?>
<?php if ($Grid->processed_by->Visible) { // processed_by ?>
        <th data-name="processed_by" class="<?= $Grid->processed_by->headerCellClass() ?>"><div id="elh_applicants2_processed_by" class="applicants2_processed_by"><?= $Grid->renderFieldHeader($Grid->processed_by) ?></div></th>
<?php } ?>
<?php if ($Grid->upload_id->Visible) { // upload_id ?>
        <th data-name="upload_id" class="<?= $Grid->upload_id->headerCellClass() ?>"><div id="elh_applicants2_upload_id" class="applicants2_upload_id"><?= $Grid->renderFieldHeader($Grid->upload_id) ?></div></th>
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
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_id" class="el_applicants2_id"></span>
<input type="hidden" data-table="applicants2" data-field="x_id" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_id" id="o<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_id" class="el_applicants2_id">
<span<?= $Grid->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Grid->id->getDisplayValue($Grid->id->EditValue))) ?>"></span>
<input type="hidden" data-table="applicants2" data-field="x_id" data-hidden="1" name="x<?= $Grid->RowIndex ?>_id" id="x<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->CurrentValue) ?>">
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_id" class="el_applicants2_id">
<span<?= $Grid->id->viewAttributes() ?>>
<?= $Grid->id->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_id" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_id" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_id" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_id" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } else { ?>
            <input type="hidden" data-table="applicants2" data-field="x_id" data-hidden="1" name="x<?= $Grid->RowIndex ?>_id" id="x<?= $Grid->RowIndex ?>_id" value="<?= HtmlEncode($Grid->id->CurrentValue) ?>">
    <?php } ?>
    <?php if ($Grid->fname->Visible) { // fname ?>
        <td data-name="fname"<?= $Grid->fname->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_fname" class="el_applicants2_fname">
<input type="<?= $Grid->fname->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_fname" id="x<?= $Grid->RowIndex ?>_fname" data-table="applicants2" data-field="x_fname" value="<?= $Grid->fname->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->fname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->fname->formatPattern()) ?>"<?= $Grid->fname->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->fname->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_fname" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_fname" id="o<?= $Grid->RowIndex ?>_fname" value="<?= HtmlEncode($Grid->fname->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_fname" class="el_applicants2_fname">
<input type="<?= $Grid->fname->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_fname" id="x<?= $Grid->RowIndex ?>_fname" data-table="applicants2" data-field="x_fname" value="<?= $Grid->fname->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->fname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->fname->formatPattern()) ?>"<?= $Grid->fname->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->fname->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_fname" class="el_applicants2_fname">
<span<?= $Grid->fname->viewAttributes() ?>>
<?= $Grid->fname->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_fname" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_fname" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_fname" value="<?= HtmlEncode($Grid->fname->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_fname" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_fname" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_fname" value="<?= HtmlEncode($Grid->fname->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->mname->Visible) { // mname ?>
        <td data-name="mname"<?= $Grid->mname->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_mname" class="el_applicants2_mname">
<input type="<?= $Grid->mname->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_mname" id="x<?= $Grid->RowIndex ?>_mname" data-table="applicants2" data-field="x_mname" value="<?= $Grid->mname->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->mname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->mname->formatPattern()) ?>"<?= $Grid->mname->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->mname->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_mname" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_mname" id="o<?= $Grid->RowIndex ?>_mname" value="<?= HtmlEncode($Grid->mname->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_mname" class="el_applicants2_mname">
<input type="<?= $Grid->mname->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_mname" id="x<?= $Grid->RowIndex ?>_mname" data-table="applicants2" data-field="x_mname" value="<?= $Grid->mname->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->mname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->mname->formatPattern()) ?>"<?= $Grid->mname->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->mname->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_mname" class="el_applicants2_mname">
<span<?= $Grid->mname->viewAttributes() ?>>
<?= $Grid->mname->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_mname" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_mname" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_mname" value="<?= HtmlEncode($Grid->mname->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_mname" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_mname" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_mname" value="<?= HtmlEncode($Grid->mname->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->lname->Visible) { // lname ?>
        <td data-name="lname"<?= $Grid->lname->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_lname" class="el_applicants2_lname">
<input type="<?= $Grid->lname->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_lname" id="x<?= $Grid->RowIndex ?>_lname" data-table="applicants2" data-field="x_lname" value="<?= $Grid->lname->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->lname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->lname->formatPattern()) ?>"<?= $Grid->lname->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->lname->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_lname" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_lname" id="o<?= $Grid->RowIndex ?>_lname" value="<?= HtmlEncode($Grid->lname->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_lname" class="el_applicants2_lname">
<input type="<?= $Grid->lname->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_lname" id="x<?= $Grid->RowIndex ?>_lname" data-table="applicants2" data-field="x_lname" value="<?= $Grid->lname->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->lname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->lname->formatPattern()) ?>"<?= $Grid->lname->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->lname->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_lname" class="el_applicants2_lname">
<span<?= $Grid->lname->viewAttributes() ?>>
<?= $Grid->lname->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_lname" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_lname" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_lname" value="<?= HtmlEncode($Grid->lname->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_lname" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_lname" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_lname" value="<?= HtmlEncode($Grid->lname->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->suffix->Visible) { // suffix ?>
        <td data-name="suffix"<?= $Grid->suffix->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_suffix" class="el_applicants2_suffix">
<?php
if (IsRTL()) {
    $Grid->suffix->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x<?= $Grid->RowIndex ?>_suffix" class="ew-auto-suggest">
    <input type="<?= $Grid->suffix->getInputTextType() ?>" class="form-control" name="sv_x<?= $Grid->RowIndex ?>_suffix" id="sv_x<?= $Grid->RowIndex ?>_suffix" value="<?= RemoveHtml($Grid->suffix->EditValue) ?>" autocomplete="off" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->suffix->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Grid->suffix->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->suffix->formatPattern()) ?>"<?= $Grid->suffix->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="applicants2" data-field="x_suffix" data-input="sv_x<?= $Grid->RowIndex ?>_suffix" data-value-separator="<?= $Grid->suffix->displayValueSeparatorAttribute() ?>" name="x<?= $Grid->RowIndex ?>_suffix" id="x<?= $Grid->RowIndex ?>_suffix" value="<?= HtmlEncode($Grid->suffix->CurrentValue) ?>"></selection-list>
<div class="invalid-feedback"><?= $Grid->suffix->getErrorMessage() ?></div>
<script>
loadjs.ready("fapplicants2grid", function() {
    fapplicants2grid.createAutoSuggest(Object.assign({"id":"x<?= $Grid->RowIndex ?>_suffix","forceSelect":false}, { lookupAllDisplayFields: <?= $Grid->suffix->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.applicants2.fields.suffix.autoSuggestOptions));
});
</script>
</span>
<input type="hidden" data-table="applicants2" data-field="x_suffix" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_suffix" id="o<?= $Grid->RowIndex ?>_suffix" value="<?= HtmlEncode($Grid->suffix->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_suffix" class="el_applicants2_suffix">
<?php
if (IsRTL()) {
    $Grid->suffix->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x<?= $Grid->RowIndex ?>_suffix" class="ew-auto-suggest">
    <input type="<?= $Grid->suffix->getInputTextType() ?>" class="form-control" name="sv_x<?= $Grid->RowIndex ?>_suffix" id="sv_x<?= $Grid->RowIndex ?>_suffix" value="<?= RemoveHtml($Grid->suffix->EditValue) ?>" autocomplete="off" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->suffix->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Grid->suffix->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->suffix->formatPattern()) ?>"<?= $Grid->suffix->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="applicants2" data-field="x_suffix" data-input="sv_x<?= $Grid->RowIndex ?>_suffix" data-value-separator="<?= $Grid->suffix->displayValueSeparatorAttribute() ?>" name="x<?= $Grid->RowIndex ?>_suffix" id="x<?= $Grid->RowIndex ?>_suffix" value="<?= HtmlEncode($Grid->suffix->CurrentValue) ?>"></selection-list>
<div class="invalid-feedback"><?= $Grid->suffix->getErrorMessage() ?></div>
<script>
loadjs.ready("fapplicants2grid", function() {
    fapplicants2grid.createAutoSuggest(Object.assign({"id":"x<?= $Grid->RowIndex ?>_suffix","forceSelect":false}, { lookupAllDisplayFields: <?= $Grid->suffix->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.applicants2.fields.suffix.autoSuggestOptions));
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_suffix" class="el_applicants2_suffix">
<span<?= $Grid->suffix->viewAttributes() ?>>
<?= $Grid->suffix->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_suffix" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_suffix" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_suffix" value="<?= HtmlEncode($Grid->suffix->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_suffix" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_suffix" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_suffix" value="<?= HtmlEncode($Grid->suffix->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->birthday->Visible) { // birthday ?>
        <td data-name="birthday"<?= $Grid->birthday->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_birthday" class="el_applicants2_birthday">
<input type="<?= $Grid->birthday->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_birthday" id="x<?= $Grid->RowIndex ?>_birthday" data-table="applicants2" data-field="x_birthday" value="<?= $Grid->birthday->EditValue ?>" placeholder="<?= HtmlEncode($Grid->birthday->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->birthday->formatPattern()) ?>"<?= $Grid->birthday->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->birthday->getErrorMessage() ?></div>
<?php if (!$Grid->birthday->ReadOnly && !$Grid->birthday->Disabled && !isset($Grid->birthday->EditAttrs["readonly"]) && !isset($Grid->birthday->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fapplicants2grid", "datetimepicker"], function () {
    let format = "<?= DateFormat(6) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem(),
                hourCycle: format.match(/H/) ? "h24" : "h12",
                format,
                ...ew.language.phrase("datetimepicker")
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fa-solid fa-chevron-right" : "fa-solid fa-chevron-left",
                    next: ew.IS_RTL ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right"
                },
                components: {
                    clock: !!format.match(/h/i) || !!format.match(/m/) || !!format.match(/s/i),
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i)
                },
                theme: ew.getPreferredTheme()
            }
        };
    ew.createDateTimePicker("fapplicants2grid", "x<?= $Grid->RowIndex ?>_birthday", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_birthday" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_birthday" id="o<?= $Grid->RowIndex ?>_birthday" value="<?= HtmlEncode($Grid->birthday->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_birthday" class="el_applicants2_birthday">
<input type="<?= $Grid->birthday->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_birthday" id="x<?= $Grid->RowIndex ?>_birthday" data-table="applicants2" data-field="x_birthday" value="<?= $Grid->birthday->EditValue ?>" placeholder="<?= HtmlEncode($Grid->birthday->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->birthday->formatPattern()) ?>"<?= $Grid->birthday->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->birthday->getErrorMessage() ?></div>
<?php if (!$Grid->birthday->ReadOnly && !$Grid->birthday->Disabled && !isset($Grid->birthday->EditAttrs["readonly"]) && !isset($Grid->birthday->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fapplicants2grid", "datetimepicker"], function () {
    let format = "<?= DateFormat(6) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem(),
                hourCycle: format.match(/H/) ? "h24" : "h12",
                format,
                ...ew.language.phrase("datetimepicker")
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fa-solid fa-chevron-right" : "fa-solid fa-chevron-left",
                    next: ew.IS_RTL ? "fa-solid fa-chevron-left" : "fa-solid fa-chevron-right"
                },
                components: {
                    clock: !!format.match(/h/i) || !!format.match(/m/) || !!format.match(/s/i),
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i)
                },
                theme: ew.getPreferredTheme()
            }
        };
    ew.createDateTimePicker("fapplicants2grid", "x<?= $Grid->RowIndex ?>_birthday", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_birthday" class="el_applicants2_birthday">
<span<?= $Grid->birthday->viewAttributes() ?>>
<?= $Grid->birthday->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_birthday" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_birthday" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_birthday" value="<?= HtmlEncode($Grid->birthday->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_birthday" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_birthday" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_birthday" value="<?= HtmlEncode($Grid->birthday->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->civil->Visible) { // civil ?>
        <td data-name="civil"<?= $Grid->civil->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_civil" class="el_applicants2_civil">
    <select
        id="x<?= $Grid->RowIndex ?>_civil"
        name="x<?= $Grid->RowIndex ?>_civil"
        class="form-select ew-select<?= $Grid->civil->isInvalidClass() ?>"
        <?php if (!$Grid->civil->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_civil"
        <?php } ?>
        data-table="applicants2"
        data-field="x_civil"
        data-value-separator="<?= $Grid->civil->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->civil->getPlaceHolder()) ?>"
        <?= $Grid->civil->editAttributes() ?>>
        <?= $Grid->civil->selectOptionListHtml("x{$Grid->RowIndex}_civil") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->civil->getErrorMessage() ?></div>
<?php if (!$Grid->civil->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_civil", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_civil" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.civil?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_civil", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_civil", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.civil.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_civil" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_civil" id="o<?= $Grid->RowIndex ?>_civil" value="<?= HtmlEncode($Grid->civil->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_civil" class="el_applicants2_civil">
    <select
        id="x<?= $Grid->RowIndex ?>_civil"
        name="x<?= $Grid->RowIndex ?>_civil"
        class="form-select ew-select<?= $Grid->civil->isInvalidClass() ?>"
        <?php if (!$Grid->civil->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_civil"
        <?php } ?>
        data-table="applicants2"
        data-field="x_civil"
        data-value-separator="<?= $Grid->civil->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->civil->getPlaceHolder()) ?>"
        <?= $Grid->civil->editAttributes() ?>>
        <?= $Grid->civil->selectOptionListHtml("x{$Grid->RowIndex}_civil") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->civil->getErrorMessage() ?></div>
<?php if (!$Grid->civil->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_civil", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_civil" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.civil?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_civil", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_civil", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.civil.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_civil" class="el_applicants2_civil">
<span<?= $Grid->civil->viewAttributes() ?>>
<?= $Grid->civil->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_civil" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_civil" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_civil" value="<?= HtmlEncode($Grid->civil->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_civil" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_civil" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_civil" value="<?= HtmlEncode($Grid->civil->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->sex->Visible) { // sex ?>
        <td data-name="sex"<?= $Grid->sex->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_sex" class="el_applicants2_sex">
    <select
        id="x<?= $Grid->RowIndex ?>_sex"
        name="x<?= $Grid->RowIndex ?>_sex"
        class="form-select ew-select<?= $Grid->sex->isInvalidClass() ?>"
        <?php if (!$Grid->sex->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_sex"
        <?php } ?>
        data-table="applicants2"
        data-field="x_sex"
        data-value-separator="<?= $Grid->sex->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->sex->getPlaceHolder()) ?>"
        <?= $Grid->sex->editAttributes() ?>>
        <?= $Grid->sex->selectOptionListHtml("x{$Grid->RowIndex}_sex") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->sex->getErrorMessage() ?></div>
<?php if (!$Grid->sex->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_sex", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_sex" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.sex?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_sex", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_sex", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.sex.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_sex" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_sex" id="o<?= $Grid->RowIndex ?>_sex" value="<?= HtmlEncode($Grid->sex->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_sex" class="el_applicants2_sex">
    <select
        id="x<?= $Grid->RowIndex ?>_sex"
        name="x<?= $Grid->RowIndex ?>_sex"
        class="form-select ew-select<?= $Grid->sex->isInvalidClass() ?>"
        <?php if (!$Grid->sex->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_sex"
        <?php } ?>
        data-table="applicants2"
        data-field="x_sex"
        data-value-separator="<?= $Grid->sex->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->sex->getPlaceHolder()) ?>"
        <?= $Grid->sex->editAttributes() ?>>
        <?= $Grid->sex->selectOptionListHtml("x{$Grid->RowIndex}_sex") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->sex->getErrorMessage() ?></div>
<?php if (!$Grid->sex->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_sex", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_sex" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.sex?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_sex", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_sex", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.sex.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_sex" class="el_applicants2_sex">
<span<?= $Grid->sex->viewAttributes() ?>>
<?= $Grid->sex->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_sex" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_sex" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_sex" value="<?= HtmlEncode($Grid->sex->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_sex" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_sex" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_sex" value="<?= HtmlEncode($Grid->sex->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->city->Visible) { // city ?>
        <td data-name="city"<?= $Grid->city->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_city" class="el_applicants2_city">
<input type="<?= $Grid->city->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_city" id="x<?= $Grid->RowIndex ?>_city" data-table="applicants2" data-field="x_city" value="<?= $Grid->city->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->city->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->city->formatPattern()) ?>"<?= $Grid->city->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->city->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_city" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_city" id="o<?= $Grid->RowIndex ?>_city" value="<?= HtmlEncode($Grid->city->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_city" class="el_applicants2_city">
<input type="<?= $Grid->city->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_city" id="x<?= $Grid->RowIndex ?>_city" data-table="applicants2" data-field="x_city" value="<?= $Grid->city->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->city->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->city->formatPattern()) ?>"<?= $Grid->city->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->city->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_city" class="el_applicants2_city">
<span<?= $Grid->city->viewAttributes() ?>>
<?= $Grid->city->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_city" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_city" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_city" value="<?= HtmlEncode($Grid->city->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_city" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_city" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_city" value="<?= HtmlEncode($Grid->city->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->barangay->Visible) { // barangay ?>
        <td data-name="barangay"<?= $Grid->barangay->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_barangay" class="el_applicants2_barangay">
<input type="<?= $Grid->barangay->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_barangay" id="x<?= $Grid->RowIndex ?>_barangay" data-table="applicants2" data-field="x_barangay" value="<?= $Grid->barangay->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->barangay->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->barangay->formatPattern()) ?>"<?= $Grid->barangay->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->barangay->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_barangay" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_barangay" id="o<?= $Grid->RowIndex ?>_barangay" value="<?= HtmlEncode($Grid->barangay->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_barangay" class="el_applicants2_barangay">
<input type="<?= $Grid->barangay->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_barangay" id="x<?= $Grid->RowIndex ?>_barangay" data-table="applicants2" data-field="x_barangay" value="<?= $Grid->barangay->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->barangay->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->barangay->formatPattern()) ?>"<?= $Grid->barangay->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->barangay->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_barangay" class="el_applicants2_barangay">
<span<?= $Grid->barangay->viewAttributes() ?>>
<?= $Grid->barangay->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_barangay" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_barangay" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_barangay" value="<?= HtmlEncode($Grid->barangay->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_barangay" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_barangay" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_barangay" value="<?= HtmlEncode($Grid->barangay->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->street->Visible) { // street ?>
        <td data-name="street"<?= $Grid->street->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_street" class="el_applicants2_street">
<input type="<?= $Grid->street->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_street" id="x<?= $Grid->RowIndex ?>_street" data-table="applicants2" data-field="x_street" value="<?= $Grid->street->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->street->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->street->formatPattern()) ?>"<?= $Grid->street->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->street->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_street" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_street" id="o<?= $Grid->RowIndex ?>_street" value="<?= HtmlEncode($Grid->street->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_street" class="el_applicants2_street">
<input type="<?= $Grid->street->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_street" id="x<?= $Grid->RowIndex ?>_street" data-table="applicants2" data-field="x_street" value="<?= $Grid->street->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->street->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->street->formatPattern()) ?>"<?= $Grid->street->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->street->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_street" class="el_applicants2_street">
<span<?= $Grid->street->viewAttributes() ?>>
<?= $Grid->street->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_street" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_street" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_street" value="<?= HtmlEncode($Grid->street->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_street" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_street" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_street" value="<?= HtmlEncode($Grid->street->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->phone->Visible) { // phone ?>
        <td data-name="phone"<?= $Grid->phone->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_phone" class="el_applicants2_phone">
<input type="<?= $Grid->phone->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_phone" id="x<?= $Grid->RowIndex ?>_phone" data-table="applicants2" data-field="x_phone" value="<?= $Grid->phone->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->phone->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->phone->formatPattern()) ?>"<?= $Grid->phone->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->phone->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_phone" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_phone" id="o<?= $Grid->RowIndex ?>_phone" value="<?= HtmlEncode($Grid->phone->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_phone" class="el_applicants2_phone">
<input type="<?= $Grid->phone->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_phone" id="x<?= $Grid->RowIndex ?>_phone" data-table="applicants2" data-field="x_phone" value="<?= $Grid->phone->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->phone->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->phone->formatPattern()) ?>"<?= $Grid->phone->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->phone->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_phone" class="el_applicants2_phone">
<span<?= $Grid->phone->viewAttributes() ?>>
<?= $Grid->phone->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_phone" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_phone" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_phone" value="<?= HtmlEncode($Grid->phone->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_phone" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_phone" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_phone" value="<?= HtmlEncode($Grid->phone->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->_email->Visible) { // email ?>
        <td data-name="_email"<?= $Grid->_email->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2__email" class="el_applicants2__email">
<input type="<?= $Grid->_email->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>__email" id="x<?= $Grid->RowIndex ?>__email" data-table="applicants2" data-field="x__email" value="<?= $Grid->_email->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->_email->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->_email->formatPattern()) ?>"<?= $Grid->_email->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->_email->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x__email" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>__email" id="o<?= $Grid->RowIndex ?>__email" value="<?= HtmlEncode($Grid->_email->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2__email" class="el_applicants2__email">
<input type="<?= $Grid->_email->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>__email" id="x<?= $Grid->RowIndex ?>__email" data-table="applicants2" data-field="x__email" value="<?= $Grid->_email->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Grid->_email->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->_email->formatPattern()) ?>"<?= $Grid->_email->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->_email->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2__email" class="el_applicants2__email">
<span<?= $Grid->_email->viewAttributes() ?>>
<?= $Grid->_email->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x__email" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>__email" id="fapplicants2grid$x<?= $Grid->RowIndex ?>__email" value="<?= HtmlEncode($Grid->_email->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x__email" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>__email" id="fapplicants2grid$o<?= $Grid->RowIndex ?>__email" value="<?= HtmlEncode($Grid->_email->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_working->Visible) { // is_working ?>
        <td data-name="is_working"<?= $Grid->is_working->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_working" class="el_applicants2_is_working">
    <select
        id="x<?= $Grid->RowIndex ?>_is_working"
        name="x<?= $Grid->RowIndex ?>_is_working"
        class="form-select ew-select<?= $Grid->is_working->isInvalidClass() ?>"
        <?php if (!$Grid->is_working->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_working"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_working"
        data-value-separator="<?= $Grid->is_working->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_working->getPlaceHolder()) ?>"
        <?= $Grid->is_working->editAttributes() ?>>
        <?= $Grid->is_working->selectOptionListHtml("x{$Grid->RowIndex}_is_working") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_working->getErrorMessage() ?></div>
<?php if (!$Grid->is_working->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_working", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_working" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_working?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_working", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_working", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_working.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_working" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_working" id="o<?= $Grid->RowIndex ?>_is_working" value="<?= HtmlEncode($Grid->is_working->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_working" class="el_applicants2_is_working">
    <select
        id="x<?= $Grid->RowIndex ?>_is_working"
        name="x<?= $Grid->RowIndex ?>_is_working"
        class="form-select ew-select<?= $Grid->is_working->isInvalidClass() ?>"
        <?php if (!$Grid->is_working->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_working"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_working"
        data-value-separator="<?= $Grid->is_working->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_working->getPlaceHolder()) ?>"
        <?= $Grid->is_working->editAttributes() ?>>
        <?= $Grid->is_working->selectOptionListHtml("x{$Grid->RowIndex}_is_working") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_working->getErrorMessage() ?></div>
<?php if (!$Grid->is_working->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_working", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_working" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_working?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_working", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_working", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_working.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_working" class="el_applicants2_is_working">
<span<?= $Grid->is_working->viewAttributes() ?>>
<?= $Grid->is_working->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_working" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_working" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_working" value="<?= HtmlEncode($Grid->is_working->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_working" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_working" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_working" value="<?= HtmlEncode($Grid->is_working->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_student->Visible) { // is_student ?>
        <td data-name="is_student"<?= $Grid->is_student->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_student" class="el_applicants2_is_student">
    <select
        id="x<?= $Grid->RowIndex ?>_is_student"
        name="x<?= $Grid->RowIndex ?>_is_student"
        class="form-select ew-select<?= $Grid->is_student->isInvalidClass() ?>"
        <?php if (!$Grid->is_student->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_student"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_student"
        data-value-separator="<?= $Grid->is_student->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_student->getPlaceHolder()) ?>"
        <?= $Grid->is_student->editAttributes() ?>>
        <?= $Grid->is_student->selectOptionListHtml("x{$Grid->RowIndex}_is_student") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_student->getErrorMessage() ?></div>
<?php if (!$Grid->is_student->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_student", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_student" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_student?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_student", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_student", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_student.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_student" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_student" id="o<?= $Grid->RowIndex ?>_is_student" value="<?= HtmlEncode($Grid->is_student->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_student" class="el_applicants2_is_student">
    <select
        id="x<?= $Grid->RowIndex ?>_is_student"
        name="x<?= $Grid->RowIndex ?>_is_student"
        class="form-select ew-select<?= $Grid->is_student->isInvalidClass() ?>"
        <?php if (!$Grid->is_student->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_student"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_student"
        data-value-separator="<?= $Grid->is_student->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_student->getPlaceHolder()) ?>"
        <?= $Grid->is_student->editAttributes() ?>>
        <?= $Grid->is_student->selectOptionListHtml("x{$Grid->RowIndex}_is_student") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_student->getErrorMessage() ?></div>
<?php if (!$Grid->is_student->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_student", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_student" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_student?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_student", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_student", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_student.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_student" class="el_applicants2_is_student">
<span<?= $Grid->is_student->viewAttributes() ?>>
<?= $Grid->is_student->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_student" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_student" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_student" value="<?= HtmlEncode($Grid->is_student->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_student" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_student" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_student" value="<?= HtmlEncode($Grid->is_student->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_overseas->Visible) { // is_overseas ?>
        <td data-name="is_overseas"<?= $Grid->is_overseas->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_overseas" class="el_applicants2_is_overseas">
    <select
        id="x<?= $Grid->RowIndex ?>_is_overseas"
        name="x<?= $Grid->RowIndex ?>_is_overseas"
        class="form-select ew-select<?= $Grid->is_overseas->isInvalidClass() ?>"
        <?php if (!$Grid->is_overseas->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_overseas"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_overseas"
        data-value-separator="<?= $Grid->is_overseas->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_overseas->getPlaceHolder()) ?>"
        <?= $Grid->is_overseas->editAttributes() ?>>
        <?= $Grid->is_overseas->selectOptionListHtml("x{$Grid->RowIndex}_is_overseas") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_overseas->getErrorMessage() ?></div>
<?php if (!$Grid->is_overseas->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_overseas", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_overseas" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_overseas?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_overseas", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_overseas", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_overseas.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_overseas" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_overseas" id="o<?= $Grid->RowIndex ?>_is_overseas" value="<?= HtmlEncode($Grid->is_overseas->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_overseas" class="el_applicants2_is_overseas">
    <select
        id="x<?= $Grid->RowIndex ?>_is_overseas"
        name="x<?= $Grid->RowIndex ?>_is_overseas"
        class="form-select ew-select<?= $Grid->is_overseas->isInvalidClass() ?>"
        <?php if (!$Grid->is_overseas->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_overseas"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_overseas"
        data-value-separator="<?= $Grid->is_overseas->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_overseas->getPlaceHolder()) ?>"
        <?= $Grid->is_overseas->editAttributes() ?>>
        <?= $Grid->is_overseas->selectOptionListHtml("x{$Grid->RowIndex}_is_overseas") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_overseas->getErrorMessage() ?></div>
<?php if (!$Grid->is_overseas->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_overseas", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_overseas" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_overseas?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_overseas", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_overseas", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_overseas.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_overseas" class="el_applicants2_is_overseas">
<span<?= $Grid->is_overseas->viewAttributes() ?>>
<?= $Grid->is_overseas->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_overseas" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_overseas" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_overseas" value="<?= HtmlEncode($Grid->is_overseas->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_overseas" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_overseas" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_overseas" value="<?= HtmlEncode($Grid->is_overseas->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_available->Visible) { // is_available ?>
        <td data-name="is_available"<?= $Grid->is_available->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_available" class="el_applicants2_is_available">
    <select
        id="x<?= $Grid->RowIndex ?>_is_available"
        name="x<?= $Grid->RowIndex ?>_is_available"
        class="form-select ew-select<?= $Grid->is_available->isInvalidClass() ?>"
        <?php if (!$Grid->is_available->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_available"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_available"
        data-value-separator="<?= $Grid->is_available->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_available->getPlaceHolder()) ?>"
        <?= $Grid->is_available->editAttributes() ?>>
        <?= $Grid->is_available->selectOptionListHtml("x{$Grid->RowIndex}_is_available") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_available->getErrorMessage() ?></div>
<?php if (!$Grid->is_available->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_available", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_available" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_available?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_available", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_available", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_available.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_available" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_available" id="o<?= $Grid->RowIndex ?>_is_available" value="<?= HtmlEncode($Grid->is_available->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_available" class="el_applicants2_is_available">
    <select
        id="x<?= $Grid->RowIndex ?>_is_available"
        name="x<?= $Grid->RowIndex ?>_is_available"
        class="form-select ew-select<?= $Grid->is_available->isInvalidClass() ?>"
        <?php if (!$Grid->is_available->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_available"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_available"
        data-value-separator="<?= $Grid->is_available->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_available->getPlaceHolder()) ?>"
        <?= $Grid->is_available->editAttributes() ?>>
        <?= $Grid->is_available->selectOptionListHtml("x{$Grid->RowIndex}_is_available") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_available->getErrorMessage() ?></div>
<?php if (!$Grid->is_available->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_available", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_available" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_available?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_available", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_available", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_available.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_available" class="el_applicants2_is_available">
<span<?= $Grid->is_available->viewAttributes() ?>>
<?= $Grid->is_available->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_available" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_available" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_available" value="<?= HtmlEncode($Grid->is_available->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_available" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_available" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_available" value="<?= HtmlEncode($Grid->is_available->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_shortlisted->Visible) { // is_shortlisted ?>
        <td data-name="is_shortlisted"<?= $Grid->is_shortlisted->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_shortlisted" class="el_applicants2_is_shortlisted">
    <select
        id="x<?= $Grid->RowIndex ?>_is_shortlisted"
        name="x<?= $Grid->RowIndex ?>_is_shortlisted"
        class="form-select ew-select<?= $Grid->is_shortlisted->isInvalidClass() ?>"
        <?php if (!$Grid->is_shortlisted->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_shortlisted"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_shortlisted"
        data-value-separator="<?= $Grid->is_shortlisted->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_shortlisted->getPlaceHolder()) ?>"
        <?= $Grid->is_shortlisted->editAttributes() ?>>
        <?= $Grid->is_shortlisted->selectOptionListHtml("x{$Grid->RowIndex}_is_shortlisted") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_shortlisted->getErrorMessage() ?></div>
<?php if (!$Grid->is_shortlisted->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_shortlisted", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_shortlisted" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_shortlisted?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_shortlisted", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_shortlisted", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_shortlisted.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_shortlisted" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_shortlisted" id="o<?= $Grid->RowIndex ?>_is_shortlisted" value="<?= HtmlEncode($Grid->is_shortlisted->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_shortlisted" class="el_applicants2_is_shortlisted">
    <select
        id="x<?= $Grid->RowIndex ?>_is_shortlisted"
        name="x<?= $Grid->RowIndex ?>_is_shortlisted"
        class="form-select ew-select<?= $Grid->is_shortlisted->isInvalidClass() ?>"
        <?php if (!$Grid->is_shortlisted->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_shortlisted"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_shortlisted"
        data-value-separator="<?= $Grid->is_shortlisted->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_shortlisted->getPlaceHolder()) ?>"
        <?= $Grid->is_shortlisted->editAttributes() ?>>
        <?= $Grid->is_shortlisted->selectOptionListHtml("x{$Grid->RowIndex}_is_shortlisted") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_shortlisted->getErrorMessage() ?></div>
<?php if (!$Grid->is_shortlisted->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_shortlisted", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_shortlisted" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_shortlisted?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_shortlisted", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_shortlisted", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_shortlisted.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_shortlisted" class="el_applicants2_is_shortlisted">
<span<?= $Grid->is_shortlisted->viewAttributes() ?>>
<?= $Grid->is_shortlisted->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_shortlisted" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_shortlisted" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_shortlisted" value="<?= HtmlEncode($Grid->is_shortlisted->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_shortlisted" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_shortlisted" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_shortlisted" value="<?= HtmlEncode($Grid->is_shortlisted->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_blacklisted->Visible) { // is_blacklisted ?>
        <td data-name="is_blacklisted"<?= $Grid->is_blacklisted->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_blacklisted" class="el_applicants2_is_blacklisted">
    <select
        id="x<?= $Grid->RowIndex ?>_is_blacklisted"
        name="x<?= $Grid->RowIndex ?>_is_blacklisted"
        class="form-select ew-select<?= $Grid->is_blacklisted->isInvalidClass() ?>"
        <?php if (!$Grid->is_blacklisted->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_blacklisted"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_blacklisted"
        data-value-separator="<?= $Grid->is_blacklisted->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_blacklisted->getPlaceHolder()) ?>"
        <?= $Grid->is_blacklisted->editAttributes() ?>>
        <?= $Grid->is_blacklisted->selectOptionListHtml("x{$Grid->RowIndex}_is_blacklisted") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_blacklisted->getErrorMessage() ?></div>
<?php if (!$Grid->is_blacklisted->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_blacklisted", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_blacklisted" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_blacklisted?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_blacklisted", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_blacklisted", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_blacklisted.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_blacklisted" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_blacklisted" id="o<?= $Grid->RowIndex ?>_is_blacklisted" value="<?= HtmlEncode($Grid->is_blacklisted->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_blacklisted" class="el_applicants2_is_blacklisted">
    <select
        id="x<?= $Grid->RowIndex ?>_is_blacklisted"
        name="x<?= $Grid->RowIndex ?>_is_blacklisted"
        class="form-select ew-select<?= $Grid->is_blacklisted->isInvalidClass() ?>"
        <?php if (!$Grid->is_blacklisted->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_blacklisted"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_blacklisted"
        data-value-separator="<?= $Grid->is_blacklisted->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_blacklisted->getPlaceHolder()) ?>"
        <?= $Grid->is_blacklisted->editAttributes() ?>>
        <?= $Grid->is_blacklisted->selectOptionListHtml("x{$Grid->RowIndex}_is_blacklisted") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_blacklisted->getErrorMessage() ?></div>
<?php if (!$Grid->is_blacklisted->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_blacklisted", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_blacklisted" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_blacklisted?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_blacklisted", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_blacklisted", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_blacklisted.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_blacklisted" class="el_applicants2_is_blacklisted">
<span<?= $Grid->is_blacklisted->viewAttributes() ?>>
<?= $Grid->is_blacklisted->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_blacklisted" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_blacklisted" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_blacklisted" value="<?= HtmlEncode($Grid->is_blacklisted->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_blacklisted" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_blacklisted" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_blacklisted" value="<?= HtmlEncode($Grid->is_blacklisted->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_4ps->Visible) { // is_4ps ?>
        <td data-name="is_4ps"<?= $Grid->is_4ps->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_4ps" class="el_applicants2_is_4ps">
    <select
        id="x<?= $Grid->RowIndex ?>_is_4ps"
        name="x<?= $Grid->RowIndex ?>_is_4ps"
        class="form-select ew-select<?= $Grid->is_4ps->isInvalidClass() ?>"
        <?php if (!$Grid->is_4ps->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_4ps"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_4ps"
        data-value-separator="<?= $Grid->is_4ps->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_4ps->getPlaceHolder()) ?>"
        <?= $Grid->is_4ps->editAttributes() ?>>
        <?= $Grid->is_4ps->selectOptionListHtml("x{$Grid->RowIndex}_is_4ps") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_4ps->getErrorMessage() ?></div>
<?php if (!$Grid->is_4ps->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_4ps", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_4ps" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_4ps?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_4ps", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_4ps", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_4ps.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_4ps" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_4ps" id="o<?= $Grid->RowIndex ?>_is_4ps" value="<?= HtmlEncode($Grid->is_4ps->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_4ps" class="el_applicants2_is_4ps">
    <select
        id="x<?= $Grid->RowIndex ?>_is_4ps"
        name="x<?= $Grid->RowIndex ?>_is_4ps"
        class="form-select ew-select<?= $Grid->is_4ps->isInvalidClass() ?>"
        <?php if (!$Grid->is_4ps->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_4ps"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_4ps"
        data-value-separator="<?= $Grid->is_4ps->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_4ps->getPlaceHolder()) ?>"
        <?= $Grid->is_4ps->editAttributes() ?>>
        <?= $Grid->is_4ps->selectOptionListHtml("x{$Grid->RowIndex}_is_4ps") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_4ps->getErrorMessage() ?></div>
<?php if (!$Grid->is_4ps->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_4ps", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_4ps" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_4ps?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_4ps", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_4ps", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_4ps.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_4ps" class="el_applicants2_is_4ps">
<span<?= $Grid->is_4ps->viewAttributes() ?>>
<?= $Grid->is_4ps->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_4ps" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_4ps" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_4ps" value="<?= HtmlEncode($Grid->is_4ps->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_4ps" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_4ps" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_4ps" value="<?= HtmlEncode($Grid->is_4ps->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_jobstart->Visible) { // is_jobstart ?>
        <td data-name="is_jobstart"<?= $Grid->is_jobstart->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_jobstart" class="el_applicants2_is_jobstart">
    <select
        id="x<?= $Grid->RowIndex ?>_is_jobstart"
        name="x<?= $Grid->RowIndex ?>_is_jobstart"
        class="form-select ew-select<?= $Grid->is_jobstart->isInvalidClass() ?>"
        <?php if (!$Grid->is_jobstart->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_jobstart"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_jobstart"
        data-value-separator="<?= $Grid->is_jobstart->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_jobstart->getPlaceHolder()) ?>"
        <?= $Grid->is_jobstart->editAttributes() ?>>
        <?= $Grid->is_jobstart->selectOptionListHtml("x{$Grid->RowIndex}_is_jobstart") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_jobstart->getErrorMessage() ?></div>
<?php if (!$Grid->is_jobstart->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_jobstart", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_jobstart" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_jobstart?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_jobstart", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_jobstart", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_jobstart.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_jobstart" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_jobstart" id="o<?= $Grid->RowIndex ?>_is_jobstart" value="<?= HtmlEncode($Grid->is_jobstart->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_jobstart" class="el_applicants2_is_jobstart">
    <select
        id="x<?= $Grid->RowIndex ?>_is_jobstart"
        name="x<?= $Grid->RowIndex ?>_is_jobstart"
        class="form-select ew-select<?= $Grid->is_jobstart->isInvalidClass() ?>"
        <?php if (!$Grid->is_jobstart->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_jobstart"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_jobstart"
        data-value-separator="<?= $Grid->is_jobstart->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_jobstart->getPlaceHolder()) ?>"
        <?= $Grid->is_jobstart->editAttributes() ?>>
        <?= $Grid->is_jobstart->selectOptionListHtml("x{$Grid->RowIndex}_is_jobstart") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_jobstart->getErrorMessage() ?></div>
<?php if (!$Grid->is_jobstart->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_jobstart", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_jobstart" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_jobstart?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_jobstart", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_jobstart", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_jobstart.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_jobstart" class="el_applicants2_is_jobstart">
<span<?= $Grid->is_jobstart->viewAttributes() ?>>
<?= $Grid->is_jobstart->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_jobstart" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_jobstart" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_jobstart" value="<?= HtmlEncode($Grid->is_jobstart->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_jobstart" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_jobstart" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_jobstart" value="<?= HtmlEncode($Grid->is_jobstart->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->is_spes->Visible) { // is_spes ?>
        <td data-name="is_spes"<?= $Grid->is_spes->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_spes" class="el_applicants2_is_spes">
    <select
        id="x<?= $Grid->RowIndex ?>_is_spes"
        name="x<?= $Grid->RowIndex ?>_is_spes"
        class="form-select ew-select<?= $Grid->is_spes->isInvalidClass() ?>"
        <?php if (!$Grid->is_spes->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_spes"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_spes"
        data-value-separator="<?= $Grid->is_spes->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_spes->getPlaceHolder()) ?>"
        <?= $Grid->is_spes->editAttributes() ?>>
        <?= $Grid->is_spes->selectOptionListHtml("x{$Grid->RowIndex}_is_spes") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_spes->getErrorMessage() ?></div>
<?php if (!$Grid->is_spes->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_spes", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_spes" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_spes?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_spes", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_spes", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_spes.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<input type="hidden" data-table="applicants2" data-field="x_is_spes" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_is_spes" id="o<?= $Grid->RowIndex ?>_is_spes" value="<?= HtmlEncode($Grid->is_spes->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_spes" class="el_applicants2_is_spes">
    <select
        id="x<?= $Grid->RowIndex ?>_is_spes"
        name="x<?= $Grid->RowIndex ?>_is_spes"
        class="form-select ew-select<?= $Grid->is_spes->isInvalidClass() ?>"
        <?php if (!$Grid->is_spes->IsNativeSelect) { ?>
        data-select2-id="fapplicants2grid_x<?= $Grid->RowIndex ?>_is_spes"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_spes"
        data-value-separator="<?= $Grid->is_spes->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->is_spes->getPlaceHolder()) ?>"
        <?= $Grid->is_spes->editAttributes() ?>>
        <?= $Grid->is_spes->selectOptionListHtml("x{$Grid->RowIndex}_is_spes") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->is_spes->getErrorMessage() ?></div>
<?php if (!$Grid->is_spes->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2grid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_is_spes", selectId: "fapplicants2grid_x<?= $Grid->RowIndex ?>_is_spes" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2grid.lists.is_spes?.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_is_spes", form: "fapplicants2grid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_is_spes", form: "fapplicants2grid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_spes.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_is_spes" class="el_applicants2_is_spes">
<span<?= $Grid->is_spes->viewAttributes() ?>>
<?= $Grid->is_spes->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_is_spes" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_spes" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_is_spes" value="<?= HtmlEncode($Grid->is_spes->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_is_spes" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_spes" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_is_spes" value="<?= HtmlEncode($Grid->is_spes->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->processed_by->Visible) { // processed_by ?>
        <td data-name="processed_by"<?= $Grid->processed_by->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<input type="hidden" data-table="applicants2" data-field="x_processed_by" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_processed_by" id="o<?= $Grid->RowIndex ?>_processed_by" value="<?= HtmlEncode($Grid->processed_by->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_processed_by" class="el_applicants2_processed_by">
<span<?= $Grid->processed_by->viewAttributes() ?>>
<?= $Grid->processed_by->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_processed_by" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_processed_by" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_processed_by" value="<?= HtmlEncode($Grid->processed_by->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_processed_by" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_processed_by" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_processed_by" value="<?= HtmlEncode($Grid->processed_by->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->upload_id->Visible) { // upload_id ?>
        <td data-name="upload_id"<?= $Grid->upload_id->cellAttributes() ?>>
<?php if ($Grid->RowType == RowType::ADD) { // Add record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_upload_id" class="el_applicants2_upload_id">
<input type="<?= $Grid->upload_id->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_upload_id" id="x<?= $Grid->RowIndex ?>_upload_id" data-table="applicants2" data-field="x_upload_id" value="<?= $Grid->upload_id->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->upload_id->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->upload_id->formatPattern()) ?>"<?= $Grid->upload_id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->upload_id->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="applicants2" data-field="x_upload_id" data-hidden="1" data-old name="o<?= $Grid->RowIndex ?>_upload_id" id="o<?= $Grid->RowIndex ?>_upload_id" value="<?= HtmlEncode($Grid->upload_id->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == RowType::EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_upload_id" class="el_applicants2_upload_id">
<input type="<?= $Grid->upload_id->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_upload_id" id="x<?= $Grid->RowIndex ?>_upload_id" data-table="applicants2" data-field="x_upload_id" value="<?= $Grid->upload_id->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Grid->upload_id->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Grid->upload_id->formatPattern()) ?>"<?= $Grid->upload_id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->upload_id->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == RowType::VIEW) { // View record ?>
<span id="el<?= $Grid->RowIndex == '$rowindex$' ? '$rowindex$' : $Grid->RowCount ?>_applicants2_upload_id" class="el_applicants2_upload_id">
<span<?= $Grid->upload_id->viewAttributes() ?>>
<?= $Grid->upload_id->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="applicants2" data-field="x_upload_id" data-hidden="1" name="fapplicants2grid$x<?= $Grid->RowIndex ?>_upload_id" id="fapplicants2grid$x<?= $Grid->RowIndex ?>_upload_id" value="<?= HtmlEncode($Grid->upload_id->FormValue) ?>">
<input type="hidden" data-table="applicants2" data-field="x_upload_id" data-hidden="1" data-old name="fapplicants2grid$o<?= $Grid->RowIndex ?>_upload_id" id="fapplicants2grid$o<?= $Grid->RowIndex ?>_upload_id" value="<?= HtmlEncode($Grid->upload_id->OldValue) ?>">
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
loadjs.ready(["fapplicants2grid","load"], () => fapplicants2grid.updateLists(<?= $Grid->RowIndex ?><?= $Grid->isAdd() || $Grid->isEdit() || $Grid->isCopy() || $Grid->RowIndex === '$rowindex$' ? ", true" : "" ?>));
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
<input type="hidden" name="detailpage" value="fapplicants2grid">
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
    ew.addEventHandlers("applicants2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
