<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Vacancies2Edit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fvacancies2edit" id="fvacancies2edit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { vacancies2: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fvacancies2edit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fvacancies2edit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["employer_id", [fields.employer_id.visible && fields.employer_id.required ? ew.Validators.required(fields.employer_id.caption) : null], fields.employer_id.isInvalid],
            ["job_title", [fields.job_title.visible && fields.job_title.required ? ew.Validators.required(fields.job_title.caption) : null], fields.job_title.isInvalid],
            ["slots", [fields.slots.visible && fields.slots.required ? ew.Validators.required(fields.slots.caption) : null, ew.Validators.integer], fields.slots.isInvalid],
            ["status", [fields.status.visible && fields.status.required ? ew.Validators.required(fields.status.caption) : null], fields.status.isInvalid],
            ["description", [fields.description.visible && fields.description.required ? ew.Validators.required(fields.description.caption) : null], fields.description.isInvalid],
            ["qualification", [fields.qualification.visible && fields.qualification.required ? ew.Validators.required(fields.qualification.caption) : null], fields.qualification.isInvalid],
            ["deadline", [fields.deadline.visible && fields.deadline.required ? ew.Validators.required(fields.deadline.caption) : null, ew.Validators.datetime(fields.deadline.clientFormatPattern)], fields.deadline.isInvalid],
            ["job_type", [fields.job_type.visible && fields.job_type.required ? ew.Validators.required(fields.job_type.caption) : null], fields.job_type.isInvalid]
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
            "employer_id": <?= $Page->employer_id->toClientList($Page) ?>,
            "status": <?= $Page->status->toClientList($Page) ?>,
            "job_type": <?= $Page->job_type->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="vacancies2">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_vacancies2_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_vacancies2_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="vacancies2" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->employer_id->Visible) { // employer_id ?>
    <div id="r_employer_id"<?= $Page->employer_id->rowAttributes() ?>>
        <label id="elh_vacancies2_employer_id" for="x_employer_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->employer_id->caption() ?><?= $Page->employer_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->employer_id->cellAttributes() ?>>
<span id="el_vacancies2_employer_id">
    <select
        id="x_employer_id"
        name="x_employer_id"
        class="form-select ew-select<?= $Page->employer_id->isInvalidClass() ?>"
        <?php if (!$Page->employer_id->IsNativeSelect) { ?>
        data-select2-id="fvacancies2edit_x_employer_id"
        <?php } ?>
        data-table="vacancies2"
        data-field="x_employer_id"
        data-value-separator="<?= $Page->employer_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->employer_id->getPlaceHolder()) ?>"
        <?= $Page->employer_id->editAttributes() ?>>
        <?= $Page->employer_id->selectOptionListHtml("x_employer_id") ?>
    </select>
    <?= $Page->employer_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->employer_id->getErrorMessage() ?></div>
<?= $Page->employer_id->Lookup->getParamTag($Page, "p_x_employer_id") ?>
<?php if (!$Page->employer_id->IsNativeSelect) { ?>
<script>
loadjs.ready("fvacancies2edit", function() {
    var options = { name: "x_employer_id", selectId: "fvacancies2edit_x_employer_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fvacancies2edit.lists.employer_id?.lookupOptions.length) {
        options.data = { id: "x_employer_id", form: "fvacancies2edit" };
    } else {
        options.ajax = { id: "x_employer_id", form: "fvacancies2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.vacancies2.fields.employer_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->job_title->Visible) { // job_title ?>
    <div id="r_job_title"<?= $Page->job_title->rowAttributes() ?>>
        <label id="elh_vacancies2_job_title" for="x_job_title" class="<?= $Page->LeftColumnClass ?>"><?= $Page->job_title->caption() ?><?= $Page->job_title->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->job_title->cellAttributes() ?>>
<span id="el_vacancies2_job_title">
<input type="<?= $Page->job_title->getInputTextType() ?>" name="x_job_title" id="x_job_title" data-table="vacancies2" data-field="x_job_title" value="<?= $Page->job_title->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->job_title->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->job_title->formatPattern()) ?>"<?= $Page->job_title->editAttributes() ?> aria-describedby="x_job_title_help">
<?= $Page->job_title->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->job_title->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->slots->Visible) { // slots ?>
    <div id="r_slots"<?= $Page->slots->rowAttributes() ?>>
        <label id="elh_vacancies2_slots" for="x_slots" class="<?= $Page->LeftColumnClass ?>"><?= $Page->slots->caption() ?><?= $Page->slots->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->slots->cellAttributes() ?>>
<span id="el_vacancies2_slots">
<input type="<?= $Page->slots->getInputTextType() ?>" name="x_slots" id="x_slots" data-table="vacancies2" data-field="x_slots" value="<?= $Page->slots->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->slots->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->slots->formatPattern()) ?>"<?= $Page->slots->editAttributes() ?> aria-describedby="x_slots_help">
<?= $Page->slots->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->slots->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
    <div id="r_status"<?= $Page->status->rowAttributes() ?>>
        <label id="elh_vacancies2_status" for="x_status" class="<?= $Page->LeftColumnClass ?>"><?= $Page->status->caption() ?><?= $Page->status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->status->cellAttributes() ?>>
<span id="el_vacancies2_status">
    <select
        id="x_status"
        name="x_status"
        class="form-select ew-select<?= $Page->status->isInvalidClass() ?>"
        <?php if (!$Page->status->IsNativeSelect) { ?>
        data-select2-id="fvacancies2edit_x_status"
        <?php } ?>
        data-table="vacancies2"
        data-field="x_status"
        data-value-separator="<?= $Page->status->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->status->getPlaceHolder()) ?>"
        <?= $Page->status->editAttributes() ?>>
        <?= $Page->status->selectOptionListHtml("x_status") ?>
    </select>
    <?= $Page->status->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->status->getErrorMessage() ?></div>
<?php if (!$Page->status->IsNativeSelect) { ?>
<script>
loadjs.ready("fvacancies2edit", function() {
    var options = { name: "x_status", selectId: "fvacancies2edit_x_status" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fvacancies2edit.lists.status?.lookupOptions.length) {
        options.data = { id: "x_status", form: "fvacancies2edit" };
    } else {
        options.ajax = { id: "x_status", form: "fvacancies2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.vacancies2.fields.status.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->description->Visible) { // description ?>
    <div id="r_description"<?= $Page->description->rowAttributes() ?>>
        <label id="elh_vacancies2_description" for="x_description" class="<?= $Page->LeftColumnClass ?>"><?= $Page->description->caption() ?><?= $Page->description->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->description->cellAttributes() ?>>
<span id="el_vacancies2_description">
<input type="<?= $Page->description->getInputTextType() ?>" name="x_description" id="x_description" data-table="vacancies2" data-field="x_description" value="<?= $Page->description->EditValue ?>" size="30" maxlength="65535" placeholder="<?= HtmlEncode($Page->description->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->description->formatPattern()) ?>"<?= $Page->description->editAttributes() ?> aria-describedby="x_description_help">
<?= $Page->description->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->description->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->qualification->Visible) { // qualification ?>
    <div id="r_qualification"<?= $Page->qualification->rowAttributes() ?>>
        <label id="elh_vacancies2_qualification" for="x_qualification" class="<?= $Page->LeftColumnClass ?>"><?= $Page->qualification->caption() ?><?= $Page->qualification->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->qualification->cellAttributes() ?>>
<span id="el_vacancies2_qualification">
<input type="<?= $Page->qualification->getInputTextType() ?>" name="x_qualification" id="x_qualification" data-table="vacancies2" data-field="x_qualification" value="<?= $Page->qualification->EditValue ?>" size="30" maxlength="65535" placeholder="<?= HtmlEncode($Page->qualification->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->qualification->formatPattern()) ?>"<?= $Page->qualification->editAttributes() ?> aria-describedby="x_qualification_help">
<?= $Page->qualification->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->qualification->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->deadline->Visible) { // deadline ?>
    <div id="r_deadline"<?= $Page->deadline->rowAttributes() ?>>
        <label id="elh_vacancies2_deadline" for="x_deadline" class="<?= $Page->LeftColumnClass ?>"><?= $Page->deadline->caption() ?><?= $Page->deadline->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->deadline->cellAttributes() ?>>
<span id="el_vacancies2_deadline">
<input type="<?= $Page->deadline->getInputTextType() ?>" name="x_deadline" id="x_deadline" data-table="vacancies2" data-field="x_deadline" value="<?= $Page->deadline->EditValue ?>" placeholder="<?= HtmlEncode($Page->deadline->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->deadline->formatPattern()) ?>"<?= $Page->deadline->editAttributes() ?> aria-describedby="x_deadline_help">
<?= $Page->deadline->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->deadline->getErrorMessage() ?></div>
<?php if (!$Page->deadline->ReadOnly && !$Page->deadline->Disabled && !isset($Page->deadline->EditAttrs["readonly"]) && !isset($Page->deadline->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fvacancies2edit", "datetimepicker"], function () {
    let format = "<?= DateFormat(0) ?>",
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
    ew.createDateTimePicker("fvacancies2edit", "x_deadline", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->job_type->Visible) { // job_type ?>
    <div id="r_job_type"<?= $Page->job_type->rowAttributes() ?>>
        <label id="elh_vacancies2_job_type" for="x_job_type" class="<?= $Page->LeftColumnClass ?>"><?= $Page->job_type->caption() ?><?= $Page->job_type->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->job_type->cellAttributes() ?>>
<span id="el_vacancies2_job_type">
    <select
        id="x_job_type"
        name="x_job_type"
        class="form-select ew-select<?= $Page->job_type->isInvalidClass() ?>"
        <?php if (!$Page->job_type->IsNativeSelect) { ?>
        data-select2-id="fvacancies2edit_x_job_type"
        <?php } ?>
        data-table="vacancies2"
        data-field="x_job_type"
        data-value-separator="<?= $Page->job_type->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->job_type->getPlaceHolder()) ?>"
        <?= $Page->job_type->editAttributes() ?>>
        <?= $Page->job_type->selectOptionListHtml("x_job_type") ?>
    </select>
    <?= $Page->job_type->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->job_type->getErrorMessage() ?></div>
<?php if (!$Page->job_type->IsNativeSelect) { ?>
<script>
loadjs.ready("fvacancies2edit", function() {
    var options = { name: "x_job_type", selectId: "fvacancies2edit_x_job_type" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fvacancies2edit.lists.job_type?.lookupOptions.length) {
        options.data = { id: "x_job_type", form: "fvacancies2edit" };
    } else {
        options.ajax = { id: "x_job_type", form: "fvacancies2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.vacancies2.fields.job_type.selectOptions);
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
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fvacancies2edit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fvacancies2edit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("vacancies2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
