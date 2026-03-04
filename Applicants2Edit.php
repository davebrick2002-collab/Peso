<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Applicants2Edit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fapplicants2edit" id="fapplicants2edit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicants2: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fapplicants2edit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicants2edit")
        .setPageId("edit")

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

        // Form_CustomValidate
        .setCustomValidate(
            function (fobj) { // DO NOT CHANGE THIS LINE! (except for adding "async" keyword)!
                    // Your custom validation code in JAVASCRIPT here, return false if invalid.
                    return true;
                }
        )

        // Use JavaScript validation or not
        .setValidateRequired(ew.CLIENT_VALIDATE)

        // Multi-Page
        .setMultiPage(true)

        // Dynamic selection lists
        .setLists({
            "suffix": <?= $Page->suffix->toClientList($Page) ?>,
            "civil": <?= $Page->civil->toClientList($Page) ?>,
            "sex": <?= $Page->sex->toClientList($Page) ?>,
            "is_working": <?= $Page->is_working->toClientList($Page) ?>,
            "is_student": <?= $Page->is_student->toClientList($Page) ?>,
            "is_overseas": <?= $Page->is_overseas->toClientList($Page) ?>,
            "is_available": <?= $Page->is_available->toClientList($Page) ?>,
            "is_shortlisted": <?= $Page->is_shortlisted->toClientList($Page) ?>,
            "is_blacklisted": <?= $Page->is_blacklisted->toClientList($Page) ?>,
            "is_4ps": <?= $Page->is_4ps->toClientList($Page) ?>,
            "is_jobstart": <?= $Page->is_jobstart->toClientList($Page) ?>,
            "is_spes": <?= $Page->is_spes->toClientList($Page) ?>,
            "processed_by": <?= $Page->processed_by->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="applicants2">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-multi-page"><!-- multi-page -->
<div class="ew-nav<?= $Page->MultiPages->containerClasses() ?>" id="pages_Applicants2Edit"><!-- multi-page tabs -->
    <ul class="<?= $Page->MultiPages->navClasses() ?>" role="tablist">
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(1) ?>" data-bs-target="#tab_applicants21" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_applicants21" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(1)) ?>"><?= $Page->pageCaption(1) ?></button></li>
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(2) ?>" data-bs-target="#tab_applicants22" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_applicants22" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(2)) ?>"><?= $Page->pageCaption(2) ?></button></li>
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(3) ?>" data-bs-target="#tab_applicants23" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_applicants23" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(3)) ?>"><?= $Page->pageCaption(3) ?></button></li>
    </ul>
    <div class="<?= $Page->MultiPages->tabContentClasses() ?>"><!-- multi-page tabs .tab-content -->
        <div class="<?= $Page->MultiPages->tabPaneClasses(1) ?>" id="tab_applicants21" role="tabpanel"><!-- multi-page .tab-pane -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_applicants2_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_applicants2_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="applicants2" data-field="x_id" data-hidden="1" data-page="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->fname->Visible) { // fname ?>
    <div id="r_fname"<?= $Page->fname->rowAttributes() ?>>
        <label id="elh_applicants2_fname" for="x_fname" class="<?= $Page->LeftColumnClass ?>"><?= $Page->fname->caption() ?><?= $Page->fname->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->fname->cellAttributes() ?>>
<span id="el_applicants2_fname">
<input type="<?= $Page->fname->getInputTextType() ?>" name="x_fname" id="x_fname" data-table="applicants2" data-field="x_fname" value="<?= $Page->fname->EditValue ?>" data-page="1" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->fname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->fname->formatPattern()) ?>"<?= $Page->fname->editAttributes() ?> aria-describedby="x_fname_help">
<?= $Page->fname->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->fname->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->mname->Visible) { // mname ?>
    <div id="r_mname"<?= $Page->mname->rowAttributes() ?>>
        <label id="elh_applicants2_mname" for="x_mname" class="<?= $Page->LeftColumnClass ?>"><?= $Page->mname->caption() ?><?= $Page->mname->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->mname->cellAttributes() ?>>
<span id="el_applicants2_mname">
<input type="<?= $Page->mname->getInputTextType() ?>" name="x_mname" id="x_mname" data-table="applicants2" data-field="x_mname" value="<?= $Page->mname->EditValue ?>" data-page="1" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->mname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->mname->formatPattern()) ?>"<?= $Page->mname->editAttributes() ?> aria-describedby="x_mname_help">
<?= $Page->mname->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->mname->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->lname->Visible) { // lname ?>
    <div id="r_lname"<?= $Page->lname->rowAttributes() ?>>
        <label id="elh_applicants2_lname" for="x_lname" class="<?= $Page->LeftColumnClass ?>"><?= $Page->lname->caption() ?><?= $Page->lname->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->lname->cellAttributes() ?>>
<span id="el_applicants2_lname">
<input type="<?= $Page->lname->getInputTextType() ?>" name="x_lname" id="x_lname" data-table="applicants2" data-field="x_lname" value="<?= $Page->lname->EditValue ?>" data-page="1" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->lname->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->lname->formatPattern()) ?>"<?= $Page->lname->editAttributes() ?> aria-describedby="x_lname_help">
<?= $Page->lname->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->lname->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->suffix->Visible) { // suffix ?>
    <div id="r_suffix"<?= $Page->suffix->rowAttributes() ?>>
        <label id="elh_applicants2_suffix" class="<?= $Page->LeftColumnClass ?>"><?= $Page->suffix->caption() ?><?= $Page->suffix->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->suffix->cellAttributes() ?>>
<span id="el_applicants2_suffix">
<?php
if (IsRTL()) {
    $Page->suffix->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_suffix" class="ew-auto-suggest">
    <input type="<?= $Page->suffix->getInputTextType() ?>" class="form-control" name="sv_x_suffix" id="sv_x_suffix" value="<?= RemoveHtml($Page->suffix->EditValue) ?>" autocomplete="off" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->suffix->getPlaceHolder()) ?>" data-placeholder="<?= HtmlEncode($Page->suffix->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->suffix->formatPattern()) ?>"<?= $Page->suffix->editAttributes() ?> aria-describedby="x_suffix_help">
</span>
<selection-list hidden class="form-control" data-table="applicants2" data-field="x_suffix" data-input="sv_x_suffix" data-page="1" data-value-separator="<?= $Page->suffix->displayValueSeparatorAttribute() ?>" name="x_suffix" id="x_suffix" value="<?= HtmlEncode($Page->suffix->CurrentValue) ?>"></selection-list>
<?= $Page->suffix->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->suffix->getErrorMessage() ?></div>
<script>
loadjs.ready("fapplicants2edit", function() {
    fapplicants2edit.createAutoSuggest(Object.assign({"id":"x_suffix","forceSelect":false}, { lookupAllDisplayFields: <?= $Page->suffix->Lookup->LookupAllDisplayFields ? "true" : "false" ?> }, ew.vars.tables.applicants2.fields.suffix.autoSuggestOptions));
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->birthday->Visible) { // birthday ?>
    <div id="r_birthday"<?= $Page->birthday->rowAttributes() ?>>
        <label id="elh_applicants2_birthday" for="x_birthday" class="<?= $Page->LeftColumnClass ?>"><?= $Page->birthday->caption() ?><?= $Page->birthday->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->birthday->cellAttributes() ?>>
<span id="el_applicants2_birthday">
<input type="<?= $Page->birthday->getInputTextType() ?>" name="x_birthday" id="x_birthday" data-table="applicants2" data-field="x_birthday" value="<?= $Page->birthday->EditValue ?>" data-page="1" placeholder="<?= HtmlEncode($Page->birthday->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->birthday->formatPattern()) ?>"<?= $Page->birthday->editAttributes() ?> aria-describedby="x_birthday_help">
<?= $Page->birthday->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->birthday->getErrorMessage() ?></div>
<?php if (!$Page->birthday->ReadOnly && !$Page->birthday->Disabled && !isset($Page->birthday->EditAttrs["readonly"]) && !isset($Page->birthday->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fapplicants2edit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fapplicants2edit", "x_birthday", ew.deepAssign({"useCurrent":false,"display":{"sideBySide":false}}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->civil->Visible) { // civil ?>
    <div id="r_civil"<?= $Page->civil->rowAttributes() ?>>
        <label id="elh_applicants2_civil" for="x_civil" class="<?= $Page->LeftColumnClass ?>"><?= $Page->civil->caption() ?><?= $Page->civil->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->civil->cellAttributes() ?>>
<span id="el_applicants2_civil">
    <select
        id="x_civil"
        name="x_civil"
        class="form-select ew-select<?= $Page->civil->isInvalidClass() ?>"
        <?php if (!$Page->civil->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_civil"
        <?php } ?>
        data-table="applicants2"
        data-field="x_civil"
        data-page="1"
        data-value-separator="<?= $Page->civil->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->civil->getPlaceHolder()) ?>"
        <?= $Page->civil->editAttributes() ?>>
        <?= $Page->civil->selectOptionListHtml("x_civil") ?>
    </select>
    <?= $Page->civil->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->civil->getErrorMessage() ?></div>
<?php if (!$Page->civil->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_civil", selectId: "fapplicants2edit_x_civil" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.civil?.lookupOptions.length) {
        options.data = { id: "x_civil", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_civil", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.civil.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->sex->Visible) { // sex ?>
    <div id="r_sex"<?= $Page->sex->rowAttributes() ?>>
        <label id="elh_applicants2_sex" for="x_sex" class="<?= $Page->LeftColumnClass ?>"><?= $Page->sex->caption() ?><?= $Page->sex->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->sex->cellAttributes() ?>>
<span id="el_applicants2_sex">
    <select
        id="x_sex"
        name="x_sex"
        class="form-select ew-select<?= $Page->sex->isInvalidClass() ?>"
        <?php if (!$Page->sex->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_sex"
        <?php } ?>
        data-table="applicants2"
        data-field="x_sex"
        data-page="1"
        data-value-separator="<?= $Page->sex->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->sex->getPlaceHolder()) ?>"
        <?= $Page->sex->editAttributes() ?>>
        <?= $Page->sex->selectOptionListHtml("x_sex") ?>
    </select>
    <?= $Page->sex->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->sex->getErrorMessage() ?></div>
<?php if (!$Page->sex->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_sex", selectId: "fapplicants2edit_x_sex" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.sex?.lookupOptions.length) {
        options.data = { id: "x_sex", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_sex", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.sex.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
    <div id="r_upload_id"<?= $Page->upload_id->rowAttributes() ?>>
        <label id="elh_applicants2_upload_id" for="x_upload_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->upload_id->caption() ?><?= $Page->upload_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->upload_id->cellAttributes() ?>>
<span id="el_applicants2_upload_id">
<input type="<?= $Page->upload_id->getInputTextType() ?>" name="x_upload_id" id="x_upload_id" data-table="applicants2" data-field="x_upload_id" value="<?= $Page->upload_id->EditValue ?>" data-page="1" size="30" placeholder="<?= HtmlEncode($Page->upload_id->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->upload_id->formatPattern()) ?>"<?= $Page->upload_id->editAttributes() ?> aria-describedby="x_upload_id_help">
<?= $Page->upload_id->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->upload_id->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
        </div><!-- /multi-page .tab-pane -->
        <div class="<?= $Page->MultiPages->tabPaneClasses(2) ?>" id="tab_applicants22" role="tabpanel"><!-- multi-page .tab-pane -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->city->Visible) { // city ?>
    <div id="r_city"<?= $Page->city->rowAttributes() ?>>
        <label id="elh_applicants2_city" for="x_city" class="<?= $Page->LeftColumnClass ?>"><?= $Page->city->caption() ?><?= $Page->city->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->city->cellAttributes() ?>>
<span id="el_applicants2_city">
<input type="<?= $Page->city->getInputTextType() ?>" name="x_city" id="x_city" data-table="applicants2" data-field="x_city" value="<?= $Page->city->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->city->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->city->formatPattern()) ?>"<?= $Page->city->editAttributes() ?> aria-describedby="x_city_help">
<?= $Page->city->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->city->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
    <div id="r_barangay"<?= $Page->barangay->rowAttributes() ?>>
        <label id="elh_applicants2_barangay" for="x_barangay" class="<?= $Page->LeftColumnClass ?>"><?= $Page->barangay->caption() ?><?= $Page->barangay->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->barangay->cellAttributes() ?>>
<span id="el_applicants2_barangay">
<input type="<?= $Page->barangay->getInputTextType() ?>" name="x_barangay" id="x_barangay" data-table="applicants2" data-field="x_barangay" value="<?= $Page->barangay->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->barangay->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->barangay->formatPattern()) ?>"<?= $Page->barangay->editAttributes() ?> aria-describedby="x_barangay_help">
<?= $Page->barangay->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->barangay->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->street->Visible) { // street ?>
    <div id="r_street"<?= $Page->street->rowAttributes() ?>>
        <label id="elh_applicants2_street" for="x_street" class="<?= $Page->LeftColumnClass ?>"><?= $Page->street->caption() ?><?= $Page->street->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->street->cellAttributes() ?>>
<span id="el_applicants2_street">
<input type="<?= $Page->street->getInputTextType() ?>" name="x_street" id="x_street" data-table="applicants2" data-field="x_street" value="<?= $Page->street->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->street->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->street->formatPattern()) ?>"<?= $Page->street->editAttributes() ?> aria-describedby="x_street_help">
<?= $Page->street->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->street->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->phone->Visible) { // phone ?>
    <div id="r_phone"<?= $Page->phone->rowAttributes() ?>>
        <label id="elh_applicants2_phone" for="x_phone" class="<?= $Page->LeftColumnClass ?>"><?= $Page->phone->caption() ?><?= $Page->phone->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->phone->cellAttributes() ?>>
<span id="el_applicants2_phone">
<input type="<?= $Page->phone->getInputTextType() ?>" name="x_phone" id="x_phone" data-table="applicants2" data-field="x_phone" value="<?= $Page->phone->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->phone->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->phone->formatPattern()) ?>"<?= $Page->phone->editAttributes() ?> aria-describedby="x_phone_help">
<?= $Page->phone->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->phone->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
    <div id="r__email"<?= $Page->_email->rowAttributes() ?>>
        <label id="elh_applicants2__email" for="x__email" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_email->caption() ?><?= $Page->_email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_email->cellAttributes() ?>>
<span id="el_applicants2__email">
<input type="<?= $Page->_email->getInputTextType() ?>" name="x__email" id="x__email" data-table="applicants2" data-field="x__email" value="<?= $Page->_email->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->_email->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->_email->formatPattern()) ?>"<?= $Page->_email->editAttributes() ?> aria-describedby="x__email_help">
<?= $Page->_email->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->_email->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
        </div><!-- /multi-page .tab-pane -->
        <div class="<?= $Page->MultiPages->tabPaneClasses(3) ?>" id="tab_applicants23" role="tabpanel"><!-- multi-page .tab-pane -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->is_working->Visible) { // is_working ?>
    <div id="r_is_working"<?= $Page->is_working->rowAttributes() ?>>
        <label id="elh_applicants2_is_working" for="x_is_working" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_working->caption() ?><?= $Page->is_working->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_working->cellAttributes() ?>>
<span id="el_applicants2_is_working">
    <select
        id="x_is_working"
        name="x_is_working"
        class="form-select ew-select<?= $Page->is_working->isInvalidClass() ?>"
        <?php if (!$Page->is_working->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_working"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_working"
        data-page="3"
        data-value-separator="<?= $Page->is_working->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_working->getPlaceHolder()) ?>"
        <?= $Page->is_working->editAttributes() ?>>
        <?= $Page->is_working->selectOptionListHtml("x_is_working") ?>
    </select>
    <?= $Page->is_working->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_working->getErrorMessage() ?></div>
<?php if (!$Page->is_working->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_working", selectId: "fapplicants2edit_x_is_working" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_working?.lookupOptions.length) {
        options.data = { id: "x_is_working", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_working", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_working.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_student->Visible) { // is_student ?>
    <div id="r_is_student"<?= $Page->is_student->rowAttributes() ?>>
        <label id="elh_applicants2_is_student" for="x_is_student" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_student->caption() ?><?= $Page->is_student->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_student->cellAttributes() ?>>
<span id="el_applicants2_is_student">
    <select
        id="x_is_student"
        name="x_is_student"
        class="form-select ew-select<?= $Page->is_student->isInvalidClass() ?>"
        <?php if (!$Page->is_student->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_student"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_student"
        data-page="3"
        data-value-separator="<?= $Page->is_student->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_student->getPlaceHolder()) ?>"
        <?= $Page->is_student->editAttributes() ?>>
        <?= $Page->is_student->selectOptionListHtml("x_is_student") ?>
    </select>
    <?= $Page->is_student->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_student->getErrorMessage() ?></div>
<?php if (!$Page->is_student->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_student", selectId: "fapplicants2edit_x_is_student" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_student?.lookupOptions.length) {
        options.data = { id: "x_is_student", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_student", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_student.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_overseas->Visible) { // is_overseas ?>
    <div id="r_is_overseas"<?= $Page->is_overseas->rowAttributes() ?>>
        <label id="elh_applicants2_is_overseas" for="x_is_overseas" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_overseas->caption() ?><?= $Page->is_overseas->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_overseas->cellAttributes() ?>>
<span id="el_applicants2_is_overseas">
    <select
        id="x_is_overseas"
        name="x_is_overseas"
        class="form-select ew-select<?= $Page->is_overseas->isInvalidClass() ?>"
        <?php if (!$Page->is_overseas->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_overseas"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_overseas"
        data-page="3"
        data-value-separator="<?= $Page->is_overseas->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_overseas->getPlaceHolder()) ?>"
        <?= $Page->is_overseas->editAttributes() ?>>
        <?= $Page->is_overseas->selectOptionListHtml("x_is_overseas") ?>
    </select>
    <?= $Page->is_overseas->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_overseas->getErrorMessage() ?></div>
<?php if (!$Page->is_overseas->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_overseas", selectId: "fapplicants2edit_x_is_overseas" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_overseas?.lookupOptions.length) {
        options.data = { id: "x_is_overseas", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_overseas", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_overseas.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_available->Visible) { // is_available ?>
    <div id="r_is_available"<?= $Page->is_available->rowAttributes() ?>>
        <label id="elh_applicants2_is_available" for="x_is_available" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_available->caption() ?><?= $Page->is_available->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_available->cellAttributes() ?>>
<span id="el_applicants2_is_available">
    <select
        id="x_is_available"
        name="x_is_available"
        class="form-select ew-select<?= $Page->is_available->isInvalidClass() ?>"
        <?php if (!$Page->is_available->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_available"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_available"
        data-page="3"
        data-value-separator="<?= $Page->is_available->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_available->getPlaceHolder()) ?>"
        <?= $Page->is_available->editAttributes() ?>>
        <?= $Page->is_available->selectOptionListHtml("x_is_available") ?>
    </select>
    <?= $Page->is_available->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_available->getErrorMessage() ?></div>
<?php if (!$Page->is_available->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_available", selectId: "fapplicants2edit_x_is_available" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_available?.lookupOptions.length) {
        options.data = { id: "x_is_available", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_available", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_available.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_shortlisted->Visible) { // is_shortlisted ?>
    <div id="r_is_shortlisted"<?= $Page->is_shortlisted->rowAttributes() ?>>
        <label id="elh_applicants2_is_shortlisted" for="x_is_shortlisted" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_shortlisted->caption() ?><?= $Page->is_shortlisted->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_shortlisted->cellAttributes() ?>>
<span id="el_applicants2_is_shortlisted">
    <select
        id="x_is_shortlisted"
        name="x_is_shortlisted"
        class="form-select ew-select<?= $Page->is_shortlisted->isInvalidClass() ?>"
        <?php if (!$Page->is_shortlisted->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_shortlisted"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_shortlisted"
        data-page="3"
        data-value-separator="<?= $Page->is_shortlisted->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_shortlisted->getPlaceHolder()) ?>"
        <?= $Page->is_shortlisted->editAttributes() ?>>
        <?= $Page->is_shortlisted->selectOptionListHtml("x_is_shortlisted") ?>
    </select>
    <?= $Page->is_shortlisted->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_shortlisted->getErrorMessage() ?></div>
<?php if (!$Page->is_shortlisted->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_shortlisted", selectId: "fapplicants2edit_x_is_shortlisted" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_shortlisted?.lookupOptions.length) {
        options.data = { id: "x_is_shortlisted", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_shortlisted", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_shortlisted.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_blacklisted->Visible) { // is_blacklisted ?>
    <div id="r_is_blacklisted"<?= $Page->is_blacklisted->rowAttributes() ?>>
        <label id="elh_applicants2_is_blacklisted" for="x_is_blacklisted" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_blacklisted->caption() ?><?= $Page->is_blacklisted->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_blacklisted->cellAttributes() ?>>
<span id="el_applicants2_is_blacklisted">
    <select
        id="x_is_blacklisted"
        name="x_is_blacklisted"
        class="form-select ew-select<?= $Page->is_blacklisted->isInvalidClass() ?>"
        <?php if (!$Page->is_blacklisted->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_blacklisted"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_blacklisted"
        data-page="3"
        data-value-separator="<?= $Page->is_blacklisted->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_blacklisted->getPlaceHolder()) ?>"
        <?= $Page->is_blacklisted->editAttributes() ?>>
        <?= $Page->is_blacklisted->selectOptionListHtml("x_is_blacklisted") ?>
    </select>
    <?= $Page->is_blacklisted->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_blacklisted->getErrorMessage() ?></div>
<?php if (!$Page->is_blacklisted->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_blacklisted", selectId: "fapplicants2edit_x_is_blacklisted" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_blacklisted?.lookupOptions.length) {
        options.data = { id: "x_is_blacklisted", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_blacklisted", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_blacklisted.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_4ps->Visible) { // is_4ps ?>
    <div id="r_is_4ps"<?= $Page->is_4ps->rowAttributes() ?>>
        <label id="elh_applicants2_is_4ps" for="x_is_4ps" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_4ps->caption() ?><?= $Page->is_4ps->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_4ps->cellAttributes() ?>>
<span id="el_applicants2_is_4ps">
    <select
        id="x_is_4ps"
        name="x_is_4ps"
        class="form-select ew-select<?= $Page->is_4ps->isInvalidClass() ?>"
        <?php if (!$Page->is_4ps->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_4ps"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_4ps"
        data-page="3"
        data-value-separator="<?= $Page->is_4ps->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_4ps->getPlaceHolder()) ?>"
        <?= $Page->is_4ps->editAttributes() ?>>
        <?= $Page->is_4ps->selectOptionListHtml("x_is_4ps") ?>
    </select>
    <?= $Page->is_4ps->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_4ps->getErrorMessage() ?></div>
<?php if (!$Page->is_4ps->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_4ps", selectId: "fapplicants2edit_x_is_4ps" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_4ps?.lookupOptions.length) {
        options.data = { id: "x_is_4ps", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_4ps", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_4ps.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_jobstart->Visible) { // is_jobstart ?>
    <div id="r_is_jobstart"<?= $Page->is_jobstart->rowAttributes() ?>>
        <label id="elh_applicants2_is_jobstart" for="x_is_jobstart" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_jobstart->caption() ?><?= $Page->is_jobstart->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_jobstart->cellAttributes() ?>>
<span id="el_applicants2_is_jobstart">
    <select
        id="x_is_jobstart"
        name="x_is_jobstart"
        class="form-select ew-select<?= $Page->is_jobstart->isInvalidClass() ?>"
        <?php if (!$Page->is_jobstart->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_jobstart"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_jobstart"
        data-page="3"
        data-value-separator="<?= $Page->is_jobstart->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_jobstart->getPlaceHolder()) ?>"
        <?= $Page->is_jobstart->editAttributes() ?>>
        <?= $Page->is_jobstart->selectOptionListHtml("x_is_jobstart") ?>
    </select>
    <?= $Page->is_jobstart->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_jobstart->getErrorMessage() ?></div>
<?php if (!$Page->is_jobstart->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_jobstart", selectId: "fapplicants2edit_x_is_jobstart" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_jobstart?.lookupOptions.length) {
        options.data = { id: "x_is_jobstart", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_jobstart", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_jobstart.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->is_spes->Visible) { // is_spes ?>
    <div id="r_is_spes"<?= $Page->is_spes->rowAttributes() ?>>
        <label id="elh_applicants2_is_spes" for="x_is_spes" class="<?= $Page->LeftColumnClass ?>"><?= $Page->is_spes->caption() ?><?= $Page->is_spes->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->is_spes->cellAttributes() ?>>
<span id="el_applicants2_is_spes">
    <select
        id="x_is_spes"
        name="x_is_spes"
        class="form-select ew-select<?= $Page->is_spes->isInvalidClass() ?>"
        <?php if (!$Page->is_spes->IsNativeSelect) { ?>
        data-select2-id="fapplicants2edit_x_is_spes"
        <?php } ?>
        data-table="applicants2"
        data-field="x_is_spes"
        data-page="3"
        data-value-separator="<?= $Page->is_spes->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->is_spes->getPlaceHolder()) ?>"
        <?= $Page->is_spes->editAttributes() ?>>
        <?= $Page->is_spes->selectOptionListHtml("x_is_spes") ?>
    </select>
    <?= $Page->is_spes->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->is_spes->getErrorMessage() ?></div>
<?php if (!$Page->is_spes->IsNativeSelect) { ?>
<script>
loadjs.ready("fapplicants2edit", function() {
    var options = { name: "x_is_spes", selectId: "fapplicants2edit_x_is_spes" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fapplicants2edit.lists.is_spes?.lookupOptions.length) {
        options.data = { id: "x_is_spes", form: "fapplicants2edit" };
    } else {
        options.ajax = { id: "x_is_spes", form: "fapplicants2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.applicants2.fields.is_spes.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
        </div><!-- /multi-page .tab-pane -->
    </div><!-- /multi-page tabs .tab-content -->
</div><!-- /multi-page tabs -->
</div><!-- /multi-page -->
<?php
    if (in_array("applicant_documents2", explode(",", $Page->getCurrentDetailTable())) && $applicant_documents2->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("applicant_documents2", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "ApplicantDocuments2Grid.php" ?>
<?php } ?>
<?php
    if (in_array("applications2", explode(",", $Page->getCurrentDetailTable())) && $applications2->DetailEdit) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("applications2", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "Applications2Grid.php" ?>
<?php } ?>
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fapplicants2edit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fapplicants2edit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("applicants2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
