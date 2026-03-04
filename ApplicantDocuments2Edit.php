<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$ApplicantDocuments2Edit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fapplicant_documents2edit" id="fapplicant_documents2edit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicant_documents2: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fapplicant_documents2edit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicant_documents2edit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["applicant_id", [fields.applicant_id.visible && fields.applicant_id.required ? ew.Validators.required(fields.applicant_id.caption) : null], fields.applicant_id.isInvalid],
            ["file_path", [fields.file_path.visible && fields.file_path.required ? ew.Validators.fileRequired(fields.file_path.caption) : null], fields.file_path.isInvalid],
            ["employer_name", [fields.employer_name.visible && fields.employer_name.required ? ew.Validators.required(fields.employer_name.caption) : null], fields.employer_name.isInvalid],
            ["vacancy_name", [fields.vacancy_name.visible && fields.vacancy_name.required ? ew.Validators.required(fields.vacancy_name.caption) : null], fields.vacancy_name.isInvalid]
        ])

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
            "applicant_id": <?= $Page->applicant_id->toClientList($Page) ?>,
            "employer_name": <?= $Page->employer_name->toClientList($Page) ?>,
            "vacancy_name": <?= $Page->vacancy_name->toClientList($Page) ?>,
        })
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
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="applicant_documents2">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<?php if ($Page->getCurrentMasterTable() == "applicants2") { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="applicants2">
<input type="hidden" name="fk_id" value="<?= HtmlEncode($Page->applicant_id->getSessionValue()) ?>">
<?php } ?>
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
    <div id="r_applicant_id"<?= $Page->applicant_id->rowAttributes() ?>>
        <label id="elh_applicant_documents2_applicant_id" for="x_applicant_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->applicant_id->caption() ?><?= $Page->applicant_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->applicant_id->cellAttributes() ?>>
<?php if ($Page->applicant_id->getSessionValue() != "") { ?>
<span id="el_applicant_documents2_applicant_id">
<span<?= $Page->applicant_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->applicant_id->getDisplayValue($Page->applicant_id->ViewValue) ?></span></span>
<input type="hidden" id="x_applicant_id" name="x_applicant_id" value="<?= HtmlEncode($Page->applicant_id->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el_applicant_documents2_applicant_id">
    <select
        id="x_applicant_id"
        name="x_applicant_id"
        class="form-select ew-select<?= $Page->applicant_id->isInvalidClass() ?>"
        <?php if (!$Page->applicant_id->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2edit_x_applicant_id"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_applicant_id"
        data-value-separator="<?= $Page->applicant_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->applicant_id->getPlaceHolder()) ?>"
        <?= $Page->applicant_id->editAttributes() ?>>
        <?= $Page->applicant_id->selectOptionListHtml("x_applicant_id") ?>
    </select>
    <?= $Page->applicant_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->applicant_id->getErrorMessage() ?></div>
<?= $Page->applicant_id->Lookup->getParamTag($Page, "p_x_applicant_id") ?>
<?php if (!$Page->applicant_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2edit", function() {
    var options = { name: "x_applicant_id", selectId: "fapplicant_documents2edit_x_applicant_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2edit.lists.applicant_id?.lookupOptions.length) {
        options.data = { id: "x_applicant_id", form: "fapplicant_documents2edit" };
    } else {
        options.ajax = { id: "x_applicant_id", form: "fapplicant_documents2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.applicant_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->file_path->Visible) { // file_path ?>
    <div id="r_file_path"<?= $Page->file_path->rowAttributes() ?>>
        <label id="elh_applicant_documents2_file_path" class="<?= $Page->LeftColumnClass ?>"><?= $Page->file_path->caption() ?><?= $Page->file_path->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->file_path->cellAttributes() ?>>
<span id="el_applicant_documents2_file_path">
<div id="fd_x_file_path" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x_file_path"
        name="x_file_path"
        class="form-control ew-file-input"
        title="<?= $Page->file_path->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="applicant_documents2"
        data-field="x_file_path"
        data-size="255"
        data-accept-file-types="<?= $Page->file_path->acceptFileTypes() ?>"
        data-max-file-size="<?= $Page->file_path->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Page->file_path->ImageCropper ? 0 : 1 ?>"
        aria-describedby="x_file_path_help"
        <?= ($Page->file_path->ReadOnly || $Page->file_path->Disabled) ? " disabled" : "" ?>
        <?= $Page->file_path->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <?= $Page->file_path->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->file_path->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x_file_path" id= "fn_x_file_path" value="<?= $Page->file_path->Upload->FileName ?>">
<input type="hidden" name="fa_x_file_path" id= "fa_x_file_path" value="<?= (Post("fa_x_file_path") == "0") ? "0" : "1" ?>">
<table id="ft_x_file_path" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->employer_name->Visible) { // employer_name ?>
    <div id="r_employer_name"<?= $Page->employer_name->rowAttributes() ?>>
        <label id="elh_applicant_documents2_employer_name" for="x_employer_name" class="<?= $Page->LeftColumnClass ?>"><?= $Page->employer_name->caption() ?><?= $Page->employer_name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->employer_name->cellAttributes() ?>>
<span id="el_applicant_documents2_employer_name">
    <select
        id="x_employer_name"
        name="x_employer_name"
        class="form-select ew-select<?= $Page->employer_name->isInvalidClass() ?>"
        <?php if (!$Page->employer_name->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2edit_x_employer_name"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_employer_name"
        data-value-separator="<?= $Page->employer_name->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->employer_name->getPlaceHolder()) ?>"
        <?= $Page->employer_name->editAttributes() ?>>
        <?= $Page->employer_name->selectOptionListHtml("x_employer_name") ?>
    </select>
    <?= $Page->employer_name->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->employer_name->getErrorMessage() ?></div>
<?= $Page->employer_name->Lookup->getParamTag($Page, "p_x_employer_name") ?>
<?php if (!$Page->employer_name->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2edit", function() {
    var options = { name: "x_employer_name", selectId: "fapplicant_documents2edit_x_employer_name" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2edit.lists.employer_name?.lookupOptions.length) {
        options.data = { id: "x_employer_name", form: "fapplicant_documents2edit" };
    } else {
        options.ajax = { id: "x_employer_name", form: "fapplicant_documents2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.employer_name.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->vacancy_name->Visible) { // vacancy_name ?>
    <div id="r_vacancy_name"<?= $Page->vacancy_name->rowAttributes() ?>>
        <label id="elh_applicant_documents2_vacancy_name" for="x_vacancy_name" class="<?= $Page->LeftColumnClass ?>"><?= $Page->vacancy_name->caption() ?><?= $Page->vacancy_name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->vacancy_name->cellAttributes() ?>>
<span id="el_applicant_documents2_vacancy_name">
    <select
        id="x_vacancy_name"
        name="x_vacancy_name"
        class="form-select ew-select<?= $Page->vacancy_name->isInvalidClass() ?>"
        <?php if (!$Page->vacancy_name->IsNativeSelect) { ?>
        data-select2-id="fapplicant_documents2edit_x_vacancy_name"
        <?php } ?>
        data-table="applicant_documents2"
        data-field="x_vacancy_name"
        data-value-separator="<?= $Page->vacancy_name->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->vacancy_name->getPlaceHolder()) ?>"
        <?= $Page->vacancy_name->editAttributes() ?>>
        <?= $Page->vacancy_name->selectOptionListHtml("x_vacancy_name") ?>
    </select>
    <?= $Page->vacancy_name->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->vacancy_name->getErrorMessage() ?></div>
<?= $Page->vacancy_name->Lookup->getParamTag($Page, "p_x_vacancy_name") ?>
<?php if (!$Page->vacancy_name->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicant_documents2edit", function() {
    var options = { name: "x_vacancy_name", selectId: "fapplicant_documents2edit_x_vacancy_name" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicant_documents2edit.lists.vacancy_name?.lookupOptions.length) {
        options.data = { id: "x_vacancy_name", form: "fapplicant_documents2edit" };
    } else {
        options.ajax = { id: "x_vacancy_name", form: "fapplicant_documents2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicant_documents2.fields.vacancy_name.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
    <input type="hidden" data-table="applicant_documents2" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fapplicant_documents2edit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fapplicant_documents2edit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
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
