<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$RegApplicantView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="view">
<form name="freg_applicantview" id="freg_applicantview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { reg_applicant: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var freg_applicantview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("freg_applicantview")
        .setPageId("view")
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
<?php } ?>
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="reg_applicant">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reg_applicant_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_reg_applicant_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->applicant_name->Visible) { // applicant_name ?>
    <tr id="r_applicant_name"<?= $Page->applicant_name->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reg_applicant_applicant_name"><?= $Page->applicant_name->caption() ?></span></td>
        <td data-name="applicant_name"<?= $Page->applicant_name->cellAttributes() ?>>
<span id="el_reg_applicant_applicant_name">
<span<?= $Page->applicant_name->viewAttributes() ?>>
<?= $Page->applicant_name->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Vacancies_name->Visible) { // Vacancies_name ?>
    <tr id="r_Vacancies_name"<?= $Page->Vacancies_name->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reg_applicant_Vacancies_name"><?= $Page->Vacancies_name->caption() ?></span></td>
        <td data-name="Vacancies_name"<?= $Page->Vacancies_name->cellAttributes() ?>>
<span id="el_reg_applicant_Vacancies_name">
<span<?= $Page->Vacancies_name->viewAttributes() ?>>
<?= $Page->Vacancies_name->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Resume_PDF->Visible) { // Resume_PDF ?>
    <tr id="r_Resume_PDF"<?= $Page->Resume_PDF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_reg_applicant_Resume_PDF"><?= $Page->Resume_PDF->caption() ?></span></td>
        <td data-name="Resume_PDF"<?= $Page->Resume_PDF->cellAttributes() ?>>
<span id="el_reg_applicant_Resume_PDF">
<span<?= $Page->Resume_PDF->viewAttributes() ?>>
<?= GetFileViewTag($Page->Resume_PDF, $Page->Resume_PDF->getViewValue(), false) ?>
</span>
</span>
</td>
    </tr>
<?php } ?>
</table>
</form>
</main>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
