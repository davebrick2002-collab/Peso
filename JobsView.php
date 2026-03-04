<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$JobsView = &$Page;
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
<form name="fjobsview" id="fjobsview" class="ew-form ew-view-form overlay-wrapper" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { jobs: currentTable } });
var currentPageID = ew.PAGE_ID = "view";
var currentForm;
var fjobsview;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fjobsview")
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
<input type="hidden" name="t" value="jobs">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="<?= $Page->TableClass ?>">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_jobs_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_jobs_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->queue->Visible) { // queue ?>
    <tr id="r_queue"<?= $Page->queue->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_jobs_queue"><?= $Page->queue->caption() ?></span></td>
        <td data-name="queue"<?= $Page->queue->cellAttributes() ?>>
<span id="el_jobs_queue">
<span<?= $Page->queue->viewAttributes() ?>>
<?= $Page->queue->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->payload->Visible) { // payload ?>
    <tr id="r_payload"<?= $Page->payload->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_jobs_payload"><?= $Page->payload->caption() ?></span></td>
        <td data-name="payload"<?= $Page->payload->cellAttributes() ?>>
<span id="el_jobs_payload">
<span<?= $Page->payload->viewAttributes() ?>>
<?= $Page->payload->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->attempts->Visible) { // attempts ?>
    <tr id="r_attempts"<?= $Page->attempts->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_jobs_attempts"><?= $Page->attempts->caption() ?></span></td>
        <td data-name="attempts"<?= $Page->attempts->cellAttributes() ?>>
<span id="el_jobs_attempts">
<span<?= $Page->attempts->viewAttributes() ?>>
<?= $Page->attempts->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->reserved_at->Visible) { // reserved_at ?>
    <tr id="r_reserved_at"<?= $Page->reserved_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_jobs_reserved_at"><?= $Page->reserved_at->caption() ?></span></td>
        <td data-name="reserved_at"<?= $Page->reserved_at->cellAttributes() ?>>
<span id="el_jobs_reserved_at">
<span<?= $Page->reserved_at->viewAttributes() ?>>
<?= $Page->reserved_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->available_at->Visible) { // available_at ?>
    <tr id="r_available_at"<?= $Page->available_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_jobs_available_at"><?= $Page->available_at->caption() ?></span></td>
        <td data-name="available_at"<?= $Page->available_at->cellAttributes() ?>>
<span id="el_jobs_available_at">
<span<?= $Page->available_at->viewAttributes() ?>>
<?= $Page->available_at->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->created_at->Visible) { // created_at ?>
    <tr id="r_created_at"<?= $Page->created_at->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_jobs_created_at"><?= $Page->created_at->caption() ?></span></td>
        <td data-name="created_at"<?= $Page->created_at->cellAttributes() ?>>
<span id="el_jobs_created_at">
<span<?= $Page->created_at->viewAttributes() ?>>
<?= $Page->created_at->getViewValue() ?></span>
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
