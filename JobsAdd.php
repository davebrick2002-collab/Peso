<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$JobsAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { jobs: currentTable } });
var currentPageID = ew.PAGE_ID = "add";
var currentForm;
var fjobsadd;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fjobsadd")
        .setPageId("add")

        // Add fields
        .setFields([
            ["queue", [fields.queue.visible && fields.queue.required ? ew.Validators.required(fields.queue.caption) : null], fields.queue.isInvalid],
            ["payload", [fields.payload.visible && fields.payload.required ? ew.Validators.required(fields.payload.caption) : null], fields.payload.isInvalid],
            ["attempts", [fields.attempts.visible && fields.attempts.required ? ew.Validators.required(fields.attempts.caption) : null, ew.Validators.integer], fields.attempts.isInvalid],
            ["reserved_at", [fields.reserved_at.visible && fields.reserved_at.required ? ew.Validators.required(fields.reserved_at.caption) : null, ew.Validators.integer], fields.reserved_at.isInvalid]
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
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fjobsadd" id="fjobsadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="jobs">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->queue->Visible) { // queue ?>
    <div id="r_queue"<?= $Page->queue->rowAttributes() ?>>
        <label id="elh_jobs_queue" for="x_queue" class="<?= $Page->LeftColumnClass ?>"><?= $Page->queue->caption() ?><?= $Page->queue->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->queue->cellAttributes() ?>>
<span id="el_jobs_queue">
<input type="<?= $Page->queue->getInputTextType() ?>" name="x_queue" id="x_queue" data-table="jobs" data-field="x_queue" value="<?= $Page->queue->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->queue->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->queue->formatPattern()) ?>"<?= $Page->queue->editAttributes() ?> aria-describedby="x_queue_help">
<?= $Page->queue->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->queue->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->payload->Visible) { // payload ?>
    <div id="r_payload"<?= $Page->payload->rowAttributes() ?>>
        <label id="elh_jobs_payload" for="x_payload" class="<?= $Page->LeftColumnClass ?>"><?= $Page->payload->caption() ?><?= $Page->payload->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->payload->cellAttributes() ?>>
<span id="el_jobs_payload">
<textarea data-table="jobs" data-field="x_payload" name="x_payload" id="x_payload" cols="35" rows="4" placeholder="<?= HtmlEncode($Page->payload->getPlaceHolder()) ?>"<?= $Page->payload->editAttributes() ?> aria-describedby="x_payload_help"><?= $Page->payload->EditValue ?></textarea>
<?= $Page->payload->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->payload->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->attempts->Visible) { // attempts ?>
    <div id="r_attempts"<?= $Page->attempts->rowAttributes() ?>>
        <label id="elh_jobs_attempts" for="x_attempts" class="<?= $Page->LeftColumnClass ?>"><?= $Page->attempts->caption() ?><?= $Page->attempts->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->attempts->cellAttributes() ?>>
<span id="el_jobs_attempts">
<input type="<?= $Page->attempts->getInputTextType() ?>" name="x_attempts" id="x_attempts" data-table="jobs" data-field="x_attempts" value="<?= $Page->attempts->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->attempts->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->attempts->formatPattern()) ?>"<?= $Page->attempts->editAttributes() ?> aria-describedby="x_attempts_help">
<?= $Page->attempts->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->attempts->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->reserved_at->Visible) { // reserved_at ?>
    <div id="r_reserved_at"<?= $Page->reserved_at->rowAttributes() ?>>
        <label id="elh_jobs_reserved_at" for="x_reserved_at" class="<?= $Page->LeftColumnClass ?>"><?= $Page->reserved_at->caption() ?><?= $Page->reserved_at->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->reserved_at->cellAttributes() ?>>
<span id="el_jobs_reserved_at">
<input type="<?= $Page->reserved_at->getInputTextType() ?>" name="x_reserved_at" id="x_reserved_at" data-table="jobs" data-field="x_reserved_at" value="<?= $Page->reserved_at->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->reserved_at->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->reserved_at->formatPattern()) ?>"<?= $Page->reserved_at->editAttributes() ?> aria-describedby="x_reserved_at_help">
<?= $Page->reserved_at->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->reserved_at->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fjobsadd"><?= $Language->phrase("AddBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fjobsadd" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
    </div><!-- /buttons offset -->
<?= $Page->IsModal ? "</template>" : "</div>" ?><!-- /buttons .row -->
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("jobs");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
