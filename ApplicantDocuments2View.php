<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$ApplicantDocuments2View = &$Page;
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
<form name="fapplicant_documents2view" id="fapplicant_documents2view" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { applicant_documents2: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fapplicant_documents2view;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fapplicant_documents2view")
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
<input type="hidden" name="t" value="applicant_documents2">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->applicant_id->Visible) { // applicant_id ?>
    <tr id="r_applicant_id"<?= $Page->applicant_id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicant_documents2_applicant_id"><?= $Page->applicant_id->caption() ?></span></td>
        <td data-name="applicant_id"<?= $Page->applicant_id->cellAttributes() ?>>
<span id="el_applicant_documents2_applicant_id">
<span<?= $Page->applicant_id->viewAttributes() ?>>
<?= $Page->applicant_id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->file_path->Visible) { // file_path ?>
    <tr id="r_file_path"<?= $Page->file_path->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicant_documents2_file_path"><?= $Page->file_path->caption() ?></span></td>
        <td data-name="file_path"<?= $Page->file_path->cellAttributes() ?>>
<span id="el_applicant_documents2_file_path">
<span<?= $Page->file_path->viewAttributes() ?>>
<?= GetFileViewTag($Page->file_path, $Page->file_path->getViewValue(), false) ?>
</span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->uploaded_at->Visible) { // uploaded_at ?>
    <tr id="r_uploaded_at"<?= $Page->uploaded_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicant_documents2_uploaded_at"><?= $Page->uploaded_at->caption() ?></span></td>
        <td data-name="uploaded_at"<?= $Page->uploaded_at->cellAttributes() ?>>
<span id="el_applicant_documents2_uploaded_at">
<span<?= $Page->uploaded_at->viewAttributes() ?>>
<?= $Page->uploaded_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->employer_name->Visible) { // employer_name ?>
    <tr id="r_employer_name"<?= $Page->employer_name->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicant_documents2_employer_name"><?= $Page->employer_name->caption() ?></span></td>
        <td data-name="employer_name"<?= $Page->employer_name->cellAttributes() ?>>
<span id="el_applicant_documents2_employer_name">
<span<?= $Page->employer_name->viewAttributes() ?>>
<?= $Page->employer_name->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->vacancy_name->Visible) { // vacancy_name ?>
    <tr id="r_vacancy_name"<?= $Page->vacancy_name->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_applicant_documents2_vacancy_name"><?= $Page->vacancy_name->caption() ?></span></td>
        <td data-name="vacancy_name"<?= $Page->vacancy_name->cellAttributes() ?>>
<span id="el_applicant_documents2_vacancy_name">
<span<?= $Page->vacancy_name->viewAttributes() ?>>
<?= $Page->vacancy_name->getViewValue() ?></span>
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
