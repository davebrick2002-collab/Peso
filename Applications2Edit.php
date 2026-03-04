<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Applications2Edit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fapplications2edit" id="fapplications2edit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applications2: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fapplications2edit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplications2edit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["application_code", [fields.application_code.visible && fields.application_code.required ? ew.Validators.required(fields.application_code.caption) : null], fields.application_code.isInvalid],
            ["vacancy_id", [fields.vacancy_id.visible && fields.vacancy_id.required ? ew.Validators.required(fields.vacancy_id.caption) : null], fields.vacancy_id.isInvalid],
            ["applicant_id", [fields.applicant_id.visible && fields.applicant_id.required ? ew.Validators.required(fields.applicant_id.caption) : null], fields.applicant_id.isInvalid],
            ["processed_by", [fields.processed_by.visible && fields.processed_by.required ? ew.Validators.required(fields.processed_by.caption) : null], fields.processed_by.isInvalid],
            ["status", [fields.status.visible && fields.status.required ? ew.Validators.required(fields.status.caption) : null], fields.status.isInvalid]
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
            "vacancy_id": <?= $Page->vacancy_id->toClientList($Page) ?>,
            "applicant_id": <?= $Page->applicant_id->toClientList($Page) ?>,
            "processed_by": <?= $Page->processed_by->toClientList($Page) ?>,
            "status": <?= $Page->status->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="applications2">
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
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_applications2_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_applications2_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="applications2" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->application_code->Visible) { // application_code ?>
    <div id="r_application_code"<?= $Page->application_code->rowAttributes() ?>>
        <label id="elh_applications2_application_code" for="x_application_code" class="<?= $Page->LeftColumnClass ?>"><?= $Page->application_code->caption() ?><?= $Page->application_code->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->application_code->cellAttributes() ?>>
<span id="el_applications2_application_code">
<input type="<?= $Page->application_code->getInputTextType() ?>" name="x_application_code" id="x_application_code" data-table="applications2" data-field="x_application_code" value="<?= $Page->application_code->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->application_code->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->application_code->formatPattern()) ?>"<?= $Page->application_code->editAttributes() ?> aria-describedby="x_application_code_help">
<?= $Page->application_code->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->application_code->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->vacancy_id->Visible) { // vacancy_id ?>
    <div id="r_vacancy_id"<?= $Page->vacancy_id->rowAttributes() ?>>
        <label id="elh_applications2_vacancy_id" for="x_vacancy_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->vacancy_id->caption() ?><?= $Page->vacancy_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->vacancy_id->cellAttributes() ?>>
<span id="el_applications2_vacancy_id">
    <select
        id="x_vacancy_id"
        name="x_vacancy_id"
        class="form-select ew-select<?= $Page->vacancy_id->isInvalidClass() ?>"
        <?php if (!$Page->vacancy_id->IsNativeSelect) { ?>
        data-select2-id="fapplications2edit_x_vacancy_id"
        <?php } ?>
        data-table="applications2"
        data-field="x_vacancy_id"
        data-value-separator="<?= $Page->vacancy_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->vacancy_id->getPlaceHolder()) ?>"
        <?= $Page->vacancy_id->editAttributes() ?>>
        <?= $Page->vacancy_id->selectOptionListHtml("x_vacancy_id") ?>
    </select>
    <?= $Page->vacancy_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->vacancy_id->getErrorMessage() ?></div>
<?= $Page->vacancy_id->Lookup->getParamTag($Page, "p_x_vacancy_id") ?>
<?php if (!$Page->vacancy_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplications2edit", function() {
    var options = { name: "x_vacancy_id", selectId: "fapplications2edit_x_vacancy_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2edit.lists.vacancy_id?.lookupOptions.length) {
        options.data = { id: "x_vacancy_id", form: "fapplications2edit" };
    } else {
        options.ajax = { id: "x_vacancy_id", form: "fapplications2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.vacancy_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
    <div id="r_applicant_id"<?= $Page->applicant_id->rowAttributes() ?>>
        <label id="elh_applications2_applicant_id" for="x_applicant_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->applicant_id->caption() ?><?= $Page->applicant_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->applicant_id->cellAttributes() ?>>
<?php if ($Page->applicant_id->getSessionValue() != "") { ?>
<span id="el_applications2_applicant_id">
<span<?= $Page->applicant_id->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->applicant_id->getDisplayValue($Page->applicant_id->ViewValue) ?></span></span>
<input type="hidden" id="x_applicant_id" name="x_applicant_id" value="<?= HtmlEncode($Page->applicant_id->CurrentValue) ?>" data-hidden="1">
</span>
<?php } else { ?>
<span id="el_applications2_applicant_id">
    <select
        id="x_applicant_id"
        name="x_applicant_id"
        class="form-select ew-select<?= $Page->applicant_id->isInvalidClass() ?>"
        <?php if (!$Page->applicant_id->IsNativeSelect) { ?>
        data-select2-id="fapplications2edit_x_applicant_id"
        <?php } ?>
        data-table="applications2"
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
loadjs.ready("fapplications2edit", function() {
    var options = { name: "x_applicant_id", selectId: "fapplications2edit_x_applicant_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2edit.lists.applicant_id?.lookupOptions.length) {
        options.data = { id: "x_applicant_id", form: "fapplications2edit" };
    } else {
        options.ajax = { id: "x_applicant_id", form: "fapplications2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.applicant_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
    <div id="r_status"<?= $Page->status->rowAttributes() ?>>
        <label id="elh_applications2_status" for="x_status" class="<?= $Page->LeftColumnClass ?>"><?= $Page->status->caption() ?><?= $Page->status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->status->cellAttributes() ?>>
<span id="el_applications2_status">
    <select
        id="x_status"
        name="x_status"
        class="form-select ew-select<?= $Page->status->isInvalidClass() ?>"
        <?php if (!$Page->status->IsNativeSelect) { ?>
        data-select2-id="fapplications2edit_x_status"
        <?php } ?>
        data-table="applications2"
        data-field="x_status"
        data-value-separator="<?= $Page->status->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->status->getPlaceHolder()) ?>"
        <?= $Page->status->editAttributes() ?>>
        <?= $Page->status->selectOptionListHtml("x_status") ?>
    </select>
    <?= $Page->status->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->status->getErrorMessage() ?></div>
<?= $Page->status->Lookup->getParamTag($Page, "p_x_status") ?>
<?php if (!$Page->status->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplications2edit", function() {
    var options = { name: "x_status", selectId: "fapplications2edit_x_status" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplications2edit.lists.status?.lookupOptions.length) {
        options.data = { id: "x_status", form: "fapplications2edit" };
    } else {
        options.ajax = { id: "x_status", form: "fapplications2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applications2.fields.status.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fapplications2edit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fapplications2edit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("applications2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
