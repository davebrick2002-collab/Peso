<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$RegApplicantEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="freg_applicantedit" id="freg_applicantedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { reg_applicant: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var freg_applicantedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("freg_applicantedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["applicant_name", [fields.applicant_name.visible && fields.applicant_name.required ? ew.Validators.required(fields.applicant_name.caption) : null], fields.applicant_name.isInvalid],
            ["Vacancies_name", [fields.Vacancies_name.visible && fields.Vacancies_name.required ? ew.Validators.required(fields.Vacancies_name.caption) : null], fields.Vacancies_name.isInvalid],
            ["Resume_PDF", [fields.Resume_PDF.visible && fields.Resume_PDF.required ? ew.Validators.fileRequired(fields.Resume_PDF.caption) : null], fields.Resume_PDF.isInvalid]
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
            "applicant_name": <?= $Page->applicant_name->toClientList($Page) ?>,
            "Vacancies_name": <?= $Page->Vacancies_name->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="reg_applicant">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_reg_applicant_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_reg_applicant_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="reg_applicant" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Vacancies_name->Visible) { // Vacancies_name ?>
    <div id="r_Vacancies_name"<?= $Page->Vacancies_name->rowAttributes() ?>>
        <label id="elh_reg_applicant_Vacancies_name" for="x_Vacancies_name" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Vacancies_name->caption() ?><?= $Page->Vacancies_name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Vacancies_name->cellAttributes() ?>>
<span id="el_reg_applicant_Vacancies_name">
    <select
        id="x_Vacancies_name"
        name="x_Vacancies_name"
        class="form-select ew-select<?= $Page->Vacancies_name->isInvalidClass() ?>"
        <?php if (!$Page->Vacancies_name->IsNativeSelect) { ?>
        data-select2-id="freg_applicantedit_x_Vacancies_name"
        <?php } ?>
        data-table="reg_applicant"
        data-field="x_Vacancies_name"
        data-value-separator="<?= $Page->Vacancies_name->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->Vacancies_name->getPlaceHolder()) ?>"
        <?= $Page->Vacancies_name->editAttributes() ?>>
        <?= $Page->Vacancies_name->selectOptionListHtml("x_Vacancies_name") ?>
    </select>
    <?= $Page->Vacancies_name->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Vacancies_name->getErrorMessage() ?></div>
<?= $Page->Vacancies_name->Lookup->getParamTag($Page, "p_x_Vacancies_name") ?>
<?php if (!$Page->Vacancies_name->IsNativeSelect) { ?>
<script>
loadjs.ready("freg_applicantedit", function() {
    var options = { name: "x_Vacancies_name", selectId: "freg_applicantedit_x_Vacancies_name" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (freg_applicantedit.lists.Vacancies_name?.lookupOptions.length) {
        options.data = { id: "x_Vacancies_name", form: "freg_applicantedit" };
    } else {
        options.ajax = { id: "x_Vacancies_name", form: "freg_applicantedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.reg_applicant.fields.Vacancies_name.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->Resume_PDF->Visible) { // Resume_PDF ?>
    <div id="r_Resume_PDF"<?= $Page->Resume_PDF->rowAttributes() ?>>
        <label id="elh_reg_applicant_Resume_PDF" class="<?= $Page->LeftColumnClass ?>"><?= $Page->Resume_PDF->caption() ?><?= $Page->Resume_PDF->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->Resume_PDF->cellAttributes() ?>>
<span id="el_reg_applicant_Resume_PDF">
<div id="fd_x_Resume_PDF" class="fileinput-button ew-file-drop-zone">
    <input
        type="file"
        id="x_Resume_PDF"
        name="x_Resume_PDF"
        class="form-control ew-file-input"
        title="<?= $Page->Resume_PDF->title() ?>"
        lang="<?= CurrentLanguageID() ?>"
        data-table="reg_applicant"
        data-field="x_Resume_PDF"
        data-size="255"
        data-accept-file-types="<?= $Page->Resume_PDF->acceptFileTypes() ?>"
        data-max-file-size="<?= $Page->Resume_PDF->UploadMaxFileSize ?>"
        data-max-number-of-files="null"
        data-disable-image-crop="<?= $Page->Resume_PDF->ImageCropper ? 0 : 1 ?>"
        aria-describedby="x_Resume_PDF_help"
        <?= ($Page->Resume_PDF->ReadOnly || $Page->Resume_PDF->Disabled) ? " disabled" : "" ?>
        <?= $Page->Resume_PDF->editAttributes() ?>
    >
    <div class="text-body-secondary ew-file-text"><?= $Language->phrase("ChooseFile") ?></div>
    <?= $Page->Resume_PDF->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->Resume_PDF->getErrorMessage() ?></div>
</div>
<input type="hidden" name="fn_x_Resume_PDF" id= "fn_x_Resume_PDF" value="<?= $Page->Resume_PDF->Upload->FileName ?>">
<input type="hidden" name="fa_x_Resume_PDF" id= "fa_x_Resume_PDF" value="<?= (Post("fa_x_Resume_PDF") == "0") ? "0" : "1" ?>">
<table id="ft_x_Resume_PDF" class="table table-sm float-start ew-upload-table"><tbody class="files"></tbody></table>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="freg_applicantedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="freg_applicantedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("reg_applicant");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
