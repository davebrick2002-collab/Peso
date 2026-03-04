<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$Employers2Edit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="femployers2edit" id="femployers2edit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { employers2: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var femployers2edit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("femployers2edit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null, ew.Validators.integer], fields.id.isInvalid],
            ["industry_id", [fields.industry_id.visible && fields.industry_id.required ? ew.Validators.required(fields.industry_id.caption) : null], fields.industry_id.isInvalid],
            ["business", [fields.business.visible && fields.business.required ? ew.Validators.required(fields.business.caption) : null], fields.business.isInvalid],
            ["trade", [fields.trade.visible && fields.trade.required ? ew.Validators.required(fields.trade.caption) : null], fields.trade.isInvalid],
            ["office", [fields.office.visible && fields.office.required ? ew.Validators.required(fields.office.caption) : null, ew.Validators.integer], fields.office.isInvalid],
            ["tin", [fields.tin.visible && fields.tin.required ? ew.Validators.required(fields.tin.caption) : null], fields.tin.isInvalid],
            ["type", [fields.type.visible && fields.type.required ? ew.Validators.required(fields.type.caption) : null, ew.Validators.integer], fields.type.isInvalid],
            ["address", [fields.address.visible && fields.address.required ? ew.Validators.required(fields.address.caption) : null], fields.address.isInvalid],
            ["barangay", [fields.barangay.visible && fields.barangay.required ? ew.Validators.required(fields.barangay.caption) : null], fields.barangay.isInvalid],
            ["city", [fields.city.visible && fields.city.required ? ew.Validators.required(fields.city.caption) : null], fields.city.isInvalid],
            ["province", [fields.province.visible && fields.province.required ? ew.Validators.required(fields.province.caption) : null], fields.province.isInvalid],
            ["region", [fields.region.visible && fields.region.required ? ew.Validators.required(fields.region.caption) : null], fields.region.isInvalid],
            ["processed_by", [fields.processed_by.visible && fields.processed_by.required ? ew.Validators.required(fields.processed_by.caption) : null], fields.processed_by.isInvalid],
            ["upload_id", [fields.upload_id.visible && fields.upload_id.required ? ew.Validators.required(fields.upload_id.caption) : null, ew.Validators.integer], fields.upload_id.isInvalid],
            ["contact_person", [fields.contact_person.visible && fields.contact_person.required ? ew.Validators.required(fields.contact_person.caption) : null], fields.contact_person.isInvalid],
            ["contact_phone", [fields.contact_phone.visible && fields.contact_phone.required ? ew.Validators.required(fields.contact_phone.caption) : null], fields.contact_phone.isInvalid],
            ["contact_email", [fields.contact_email.visible && fields.contact_email.required ? ew.Validators.required(fields.contact_email.caption) : null], fields.contact_email.isInvalid]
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
            "industry_id": <?= $Page->industry_id->toClientList($Page) ?>,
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
<input type="hidden" name="t" value="employers2">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-multi-page"><!-- multi-page -->
<div class="ew-nav<?= $Page->MultiPages->containerClasses() ?>" id="pages_Employers2Edit"><!-- multi-page tabs -->
    <ul class="<?= $Page->MultiPages->navClasses() ?>" role="tablist">
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(1) ?>" data-bs-target="#tab_employers21" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_employers21" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(1)) ?>"><?= $Page->pageCaption(1) ?></button></li>
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(2) ?>" data-bs-target="#tab_employers22" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_employers22" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(2)) ?>"><?= $Page->pageCaption(2) ?></button></li>
        <li class="nav-item"><button class="<?= $Page->MultiPages->navLinkClasses(3) ?>" data-bs-target="#tab_employers23" data-bs-toggle="tab" type="button" role="tab" aria-controls="tab_employers23" aria-selected="<?= JsonEncode($Page->MultiPages->isActive(3)) ?>"><?= $Page->pageCaption(3) ?></button></li>
    </ul>
    <div class="<?= $Page->MultiPages->tabContentClasses() ?>"><!-- multi-page tabs .tab-content -->
        <div class="<?= $Page->MultiPages->tabPaneClasses(1) ?>" id="tab_employers21" role="tabpanel"><!-- multi-page .tab-pane -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->industry_id->Visible) { // industry_id ?>
    <div id="r_industry_id"<?= $Page->industry_id->rowAttributes() ?>>
        <label id="elh_employers2_industry_id" for="x_industry_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->industry_id->caption() ?><?= $Page->industry_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->industry_id->cellAttributes() ?>>
<span id="el_employers2_industry_id">
    <select
        id="x_industry_id"
        name="x_industry_id"
        class="form-select ew-select<?= $Page->industry_id->isInvalidClass() ?>"
        <?php if (!$Page->industry_id->IsNativeSelect) { ?>
        data-select2-id="femployers2edit_x_industry_id"
        <?php } ?>
        data-table="employers2"
        data-field="x_industry_id"
        data-page="1"
        data-value-separator="<?= $Page->industry_id->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->industry_id->getPlaceHolder()) ?>"
        <?= $Page->industry_id->editAttributes() ?>>
        <?= $Page->industry_id->selectOptionListHtml("x_industry_id") ?>
    </select>
    <?= $Page->industry_id->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->industry_id->getErrorMessage() ?></div>
<?= $Page->industry_id->Lookup->getParamTag($Page, "p_x_industry_id") ?>
<?php if (!$Page->industry_id->IsNativeSelect) { ?>
<script>
loadjs.ready("femployers2edit", function() {
    var options = { name: "x_industry_id", selectId: "femployers2edit_x_industry_id" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    if (!el)
        return;
    options.closeOnSelect = !options.multiple;
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (femployers2edit.lists.industry_id?.lookupOptions.length) {
        options.data = { id: "x_industry_id", form: "femployers2edit" };
    } else {
        options.ajax = { id: "x_industry_id", form: "femployers2edit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumInputLength = ew.selectMinimumInputLength;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.employers2.fields.industry_id.selectOptions);
    ew.createSelect(options);
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->business->Visible) { // business ?>
    <div id="r_business"<?= $Page->business->rowAttributes() ?>>
        <label id="elh_employers2_business" for="x_business" class="<?= $Page->LeftColumnClass ?>"><?= $Page->business->caption() ?><?= $Page->business->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->business->cellAttributes() ?>>
<span id="el_employers2_business">
<input type="<?= $Page->business->getInputTextType() ?>" name="x_business" id="x_business" data-table="employers2" data-field="x_business" value="<?= $Page->business->EditValue ?>" data-page="1" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->business->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->business->formatPattern()) ?>"<?= $Page->business->editAttributes() ?> aria-describedby="x_business_help">
<?= $Page->business->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->business->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->trade->Visible) { // trade ?>
    <div id="r_trade"<?= $Page->trade->rowAttributes() ?>>
        <label id="elh_employers2_trade" for="x_trade" class="<?= $Page->LeftColumnClass ?>"><?= $Page->trade->caption() ?><?= $Page->trade->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->trade->cellAttributes() ?>>
<span id="el_employers2_trade">
<input type="<?= $Page->trade->getInputTextType() ?>" name="x_trade" id="x_trade" data-table="employers2" data-field="x_trade" value="<?= $Page->trade->EditValue ?>" data-page="1" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->trade->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->trade->formatPattern()) ?>"<?= $Page->trade->editAttributes() ?> aria-describedby="x_trade_help">
<?= $Page->trade->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->trade->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->office->Visible) { // office ?>
    <div id="r_office"<?= $Page->office->rowAttributes() ?>>
        <label id="elh_employers2_office" for="x_office" class="<?= $Page->LeftColumnClass ?>"><?= $Page->office->caption() ?><?= $Page->office->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->office->cellAttributes() ?>>
<span id="el_employers2_office">
<input type="<?= $Page->office->getInputTextType() ?>" name="x_office" id="x_office" data-table="employers2" data-field="x_office" value="<?= $Page->office->EditValue ?>" data-page="1" size="30" placeholder="<?= HtmlEncode($Page->office->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->office->formatPattern()) ?>"<?= $Page->office->editAttributes() ?> aria-describedby="x_office_help">
<?= $Page->office->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->office->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->tin->Visible) { // tin ?>
    <div id="r_tin"<?= $Page->tin->rowAttributes() ?>>
        <label id="elh_employers2_tin" for="x_tin" class="<?= $Page->LeftColumnClass ?>"><?= $Page->tin->caption() ?><?= $Page->tin->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->tin->cellAttributes() ?>>
<span id="el_employers2_tin">
<input type="<?= $Page->tin->getInputTextType() ?>" name="x_tin" id="x_tin" data-table="employers2" data-field="x_tin" value="<?= $Page->tin->EditValue ?>" data-page="1" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->tin->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->tin->formatPattern()) ?>"<?= $Page->tin->editAttributes() ?> aria-describedby="x_tin_help">
<?= $Page->tin->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->tin->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->type->Visible) { // type ?>
    <div id="r_type"<?= $Page->type->rowAttributes() ?>>
        <label id="elh_employers2_type" for="x_type" class="<?= $Page->LeftColumnClass ?>"><?= $Page->type->caption() ?><?= $Page->type->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->type->cellAttributes() ?>>
<span id="el_employers2_type">
<input type="<?= $Page->type->getInputTextType() ?>" name="x_type" id="x_type" data-table="employers2" data-field="x_type" value="<?= $Page->type->EditValue ?>" data-page="1" size="30" placeholder="<?= HtmlEncode($Page->type->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->type->formatPattern()) ?>"<?= $Page->type->editAttributes() ?> aria-describedby="x_type_help">
<?= $Page->type->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->type->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->upload_id->Visible) { // upload_id ?>
    <div id="r_upload_id"<?= $Page->upload_id->rowAttributes() ?>>
        <label id="elh_employers2_upload_id" for="x_upload_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->upload_id->caption() ?><?= $Page->upload_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->upload_id->cellAttributes() ?>>
<span id="el_employers2_upload_id">
<input type="<?= $Page->upload_id->getInputTextType() ?>" name="x_upload_id" id="x_upload_id" data-table="employers2" data-field="x_upload_id" value="<?= $Page->upload_id->EditValue ?>" data-page="1" size="30" placeholder="<?= HtmlEncode($Page->upload_id->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->upload_id->formatPattern()) ?>"<?= $Page->upload_id->editAttributes() ?> aria-describedby="x_upload_id_help">
<?= $Page->upload_id->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->upload_id->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
        </div><!-- /multi-page .tab-pane -->
        <div class="<?= $Page->MultiPages->tabPaneClasses(2) ?>" id="tab_employers22" role="tabpanel"><!-- multi-page .tab-pane -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_employers2_id" for="x_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_employers2_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="employers2" data-field="x_id" data-hidden="1" data-page="2" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->address->Visible) { // address ?>
    <div id="r_address"<?= $Page->address->rowAttributes() ?>>
        <label id="elh_employers2_address" for="x_address" class="<?= $Page->LeftColumnClass ?>"><?= $Page->address->caption() ?><?= $Page->address->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->address->cellAttributes() ?>>
<span id="el_employers2_address">
<input type="<?= $Page->address->getInputTextType() ?>" name="x_address" id="x_address" data-table="employers2" data-field="x_address" value="<?= $Page->address->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->address->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->address->formatPattern()) ?>"<?= $Page->address->editAttributes() ?> aria-describedby="x_address_help">
<?= $Page->address->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->address->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->barangay->Visible) { // barangay ?>
    <div id="r_barangay"<?= $Page->barangay->rowAttributes() ?>>
        <label id="elh_employers2_barangay" for="x_barangay" class="<?= $Page->LeftColumnClass ?>"><?= $Page->barangay->caption() ?><?= $Page->barangay->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->barangay->cellAttributes() ?>>
<span id="el_employers2_barangay">
<input type="<?= $Page->barangay->getInputTextType() ?>" name="x_barangay" id="x_barangay" data-table="employers2" data-field="x_barangay" value="<?= $Page->barangay->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->barangay->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->barangay->formatPattern()) ?>"<?= $Page->barangay->editAttributes() ?> aria-describedby="x_barangay_help">
<?= $Page->barangay->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->barangay->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->city->Visible) { // city ?>
    <div id="r_city"<?= $Page->city->rowAttributes() ?>>
        <label id="elh_employers2_city" for="x_city" class="<?= $Page->LeftColumnClass ?>"><?= $Page->city->caption() ?><?= $Page->city->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->city->cellAttributes() ?>>
<span id="el_employers2_city">
<input type="<?= $Page->city->getInputTextType() ?>" name="x_city" id="x_city" data-table="employers2" data-field="x_city" value="<?= $Page->city->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->city->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->city->formatPattern()) ?>"<?= $Page->city->editAttributes() ?> aria-describedby="x_city_help">
<?= $Page->city->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->city->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->province->Visible) { // province ?>
    <div id="r_province"<?= $Page->province->rowAttributes() ?>>
        <label id="elh_employers2_province" for="x_province" class="<?= $Page->LeftColumnClass ?>"><?= $Page->province->caption() ?><?= $Page->province->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->province->cellAttributes() ?>>
<span id="el_employers2_province">
<input type="<?= $Page->province->getInputTextType() ?>" name="x_province" id="x_province" data-table="employers2" data-field="x_province" value="<?= $Page->province->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->province->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->province->formatPattern()) ?>"<?= $Page->province->editAttributes() ?> aria-describedby="x_province_help">
<?= $Page->province->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->province->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->region->Visible) { // region ?>
    <div id="r_region"<?= $Page->region->rowAttributes() ?>>
        <label id="elh_employers2_region" for="x_region" class="<?= $Page->LeftColumnClass ?>"><?= $Page->region->caption() ?><?= $Page->region->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->region->cellAttributes() ?>>
<span id="el_employers2_region">
<input type="<?= $Page->region->getInputTextType() ?>" name="x_region" id="x_region" data-table="employers2" data-field="x_region" value="<?= $Page->region->EditValue ?>" data-page="2" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->region->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->region->formatPattern()) ?>"<?= $Page->region->editAttributes() ?> aria-describedby="x_region_help">
<?= $Page->region->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->region->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
        </div><!-- /multi-page .tab-pane -->
        <div class="<?= $Page->MultiPages->tabPaneClasses(3) ?>" id="tab_employers23" role="tabpanel"><!-- multi-page .tab-pane -->
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->contact_person->Visible) { // contact_person ?>
    <div id="r_contact_person"<?= $Page->contact_person->rowAttributes() ?>>
        <label id="elh_employers2_contact_person" for="x_contact_person" class="<?= $Page->LeftColumnClass ?>"><?= $Page->contact_person->caption() ?><?= $Page->contact_person->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->contact_person->cellAttributes() ?>>
<span id="el_employers2_contact_person">
<input type="<?= $Page->contact_person->getInputTextType() ?>" name="x_contact_person" id="x_contact_person" data-table="employers2" data-field="x_contact_person" value="<?= $Page->contact_person->EditValue ?>" data-page="3" size="30" maxlength="150" placeholder="<?= HtmlEncode($Page->contact_person->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->contact_person->formatPattern()) ?>"<?= $Page->contact_person->editAttributes() ?> aria-describedby="x_contact_person_help">
<?= $Page->contact_person->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->contact_person->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->contact_phone->Visible) { // contact_phone ?>
    <div id="r_contact_phone"<?= $Page->contact_phone->rowAttributes() ?>>
        <label id="elh_employers2_contact_phone" for="x_contact_phone" class="<?= $Page->LeftColumnClass ?>"><?= $Page->contact_phone->caption() ?><?= $Page->contact_phone->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->contact_phone->cellAttributes() ?>>
<span id="el_employers2_contact_phone">
<input type="<?= $Page->contact_phone->getInputTextType() ?>" name="x_contact_phone" id="x_contact_phone" data-table="employers2" data-field="x_contact_phone" value="<?= $Page->contact_phone->EditValue ?>" data-page="3" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->contact_phone->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->contact_phone->formatPattern()) ?>"<?= $Page->contact_phone->editAttributes() ?> aria-describedby="x_contact_phone_help">
<?= $Page->contact_phone->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->contact_phone->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->contact_email->Visible) { // contact_email ?>
    <div id="r_contact_email"<?= $Page->contact_email->rowAttributes() ?>>
        <label id="elh_employers2_contact_email" for="x_contact_email" class="<?= $Page->LeftColumnClass ?>"><?= $Page->contact_email->caption() ?><?= $Page->contact_email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->contact_email->cellAttributes() ?>>
<span id="el_employers2_contact_email">
<input type="<?= $Page->contact_email->getInputTextType() ?>" name="x_contact_email" id="x_contact_email" data-table="employers2" data-field="x_contact_email" value="<?= $Page->contact_email->EditValue ?>" data-page="3" size="30" maxlength="150" placeholder="<?= HtmlEncode($Page->contact_email->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->contact_email->formatPattern()) ?>"<?= $Page->contact_email->editAttributes() ?> aria-describedby="x_contact_email_help">
<?= $Page->contact_email->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->contact_email->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
        </div><!-- /multi-page .tab-pane -->
    </div><!-- /multi-page tabs .tab-content -->
</div><!-- /multi-page tabs -->
</div><!-- /multi-page -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="femployers2edit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="femployers2edit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("employers2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
