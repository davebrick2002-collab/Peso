<?php

namespace PHPMaker2024\PESO_FINAL;

// Page object
$JobBatchesEdit = &$Page;
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<main class="edit">
<form name="fjob_batchesedit" id="fjob_batchesedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" novalidate autocomplete="off">
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { job_batches: currentTable } });
var currentPageID = ew.PAGE_ID = "edit";
var currentForm;
var fjob_batchesedit;
loadjs.ready(["wrapper", "head"], function () {
    let $ = jQuery;
    let fields = currentTable.fields;

    // Form object
    let form = new ew.FormBuilder()
        .setId("fjob_batchesedit")
        .setPageId("edit")

        // Add fields
        .setFields([
            ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
            ["name", [fields.name.visible && fields.name.required ? ew.Validators.required(fields.name.caption) : null], fields.name.isInvalid],
            ["total_jobs", [fields.total_jobs.visible && fields.total_jobs.required ? ew.Validators.required(fields.total_jobs.caption) : null, ew.Validators.integer], fields.total_jobs.isInvalid],
            ["pending_jobs", [fields.pending_jobs.visible && fields.pending_jobs.required ? ew.Validators.required(fields.pending_jobs.caption) : null, ew.Validators.integer], fields.pending_jobs.isInvalid],
            ["failed_jobs", [fields.failed_jobs.visible && fields.failed_jobs.required ? ew.Validators.required(fields.failed_jobs.caption) : null, ew.Validators.integer], fields.failed_jobs.isInvalid],
            ["failed_job_ids", [fields.failed_job_ids.visible && fields.failed_job_ids.required ? ew.Validators.required(fields.failed_job_ids.caption) : null], fields.failed_job_ids.isInvalid],
            ["options", [fields.options.visible && fields.options.required ? ew.Validators.required(fields.options.caption) : null], fields.options.isInvalid],
            ["finished_at", [fields.finished_at.visible && fields.finished_at.required ? ew.Validators.required(fields.finished_at.caption) : null, ew.Validators.integer], fields.finished_at.isInvalid]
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
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="job_batches">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<?php if (IsJsonResponse()) { ?>
<input type="hidden" name="json" value="1">
<?php } ?>
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_job_batches_id" for="x_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_job_batches_id">
<input type="<?= $Page->id->getInputTextType() ?>" name="x_id" id="x_id" data-table="job_batches" data-field="x_id" value="<?= $Page->id->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->id->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->id->formatPattern()) ?>"<?= $Page->id->editAttributes() ?> aria-describedby="x_id_help">
<?= $Page->id->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->id->getErrorMessage() ?></div>
<input type="hidden" data-table="job_batches" data-field="x_id" data-hidden="1" data-old name="o_id" id="o_id" value="<?= HtmlEncode($Page->id->OldValue ?? $Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->name->Visible) { // name ?>
    <div id="r_name"<?= $Page->name->rowAttributes() ?>>
        <label id="elh_job_batches_name" for="x_name" class="<?= $Page->LeftColumnClass ?>"><?= $Page->name->caption() ?><?= $Page->name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->name->cellAttributes() ?>>
<span id="el_job_batches_name">
<input type="<?= $Page->name->getInputTextType() ?>" name="x_name" id="x_name" data-table="job_batches" data-field="x_name" value="<?= $Page->name->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->name->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->name->formatPattern()) ?>"<?= $Page->name->editAttributes() ?> aria-describedby="x_name_help">
<?= $Page->name->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->name->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->total_jobs->Visible) { // total_jobs ?>
    <div id="r_total_jobs"<?= $Page->total_jobs->rowAttributes() ?>>
        <label id="elh_job_batches_total_jobs" for="x_total_jobs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->total_jobs->caption() ?><?= $Page->total_jobs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->total_jobs->cellAttributes() ?>>
<span id="el_job_batches_total_jobs">
<input type="<?= $Page->total_jobs->getInputTextType() ?>" name="x_total_jobs" id="x_total_jobs" data-table="job_batches" data-field="x_total_jobs" value="<?= $Page->total_jobs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->total_jobs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->total_jobs->formatPattern()) ?>"<?= $Page->total_jobs->editAttributes() ?> aria-describedby="x_total_jobs_help">
<?= $Page->total_jobs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->total_jobs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->pending_jobs->Visible) { // pending_jobs ?>
    <div id="r_pending_jobs"<?= $Page->pending_jobs->rowAttributes() ?>>
        <label id="elh_job_batches_pending_jobs" for="x_pending_jobs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->pending_jobs->caption() ?><?= $Page->pending_jobs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->pending_jobs->cellAttributes() ?>>
<span id="el_job_batches_pending_jobs">
<input type="<?= $Page->pending_jobs->getInputTextType() ?>" name="x_pending_jobs" id="x_pending_jobs" data-table="job_batches" data-field="x_pending_jobs" value="<?= $Page->pending_jobs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->pending_jobs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->pending_jobs->formatPattern()) ?>"<?= $Page->pending_jobs->editAttributes() ?> aria-describedby="x_pending_jobs_help">
<?= $Page->pending_jobs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->pending_jobs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->failed_jobs->Visible) { // failed_jobs ?>
    <div id="r_failed_jobs"<?= $Page->failed_jobs->rowAttributes() ?>>
        <label id="elh_job_batches_failed_jobs" for="x_failed_jobs" class="<?= $Page->LeftColumnClass ?>"><?= $Page->failed_jobs->caption() ?><?= $Page->failed_jobs->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->failed_jobs->cellAttributes() ?>>
<span id="el_job_batches_failed_jobs">
<input type="<?= $Page->failed_jobs->getInputTextType() ?>" name="x_failed_jobs" id="x_failed_jobs" data-table="job_batches" data-field="x_failed_jobs" value="<?= $Page->failed_jobs->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->failed_jobs->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->failed_jobs->formatPattern()) ?>"<?= $Page->failed_jobs->editAttributes() ?> aria-describedby="x_failed_jobs_help">
<?= $Page->failed_jobs->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->failed_jobs->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->failed_job_ids->Visible) { // failed_job_ids ?>
    <div id="r_failed_job_ids"<?= $Page->failed_job_ids->rowAttributes() ?>>
        <label id="elh_job_batches_failed_job_ids" for="x_failed_job_ids" class="<?= $Page->LeftColumnClass ?>"><?= $Page->failed_job_ids->caption() ?><?= $Page->failed_job_ids->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->failed_job_ids->cellAttributes() ?>>
<span id="el_job_batches_failed_job_ids">
<textarea data-table="job_batches" data-field="x_failed_job_ids" name="x_failed_job_ids" id="x_failed_job_ids" cols="35" rows="4" placeholder="<?= HtmlEncode($Page->failed_job_ids->getPlaceHolder()) ?>"<?= $Page->failed_job_ids->editAttributes() ?> aria-describedby="x_failed_job_ids_help"><?= $Page->failed_job_ids->EditValue ?></textarea>
<?= $Page->failed_job_ids->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->failed_job_ids->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->options->Visible) { // options ?>
    <div id="r_options"<?= $Page->options->rowAttributes() ?>>
        <label id="elh_job_batches_options" for="x_options" class="<?= $Page->LeftColumnClass ?>"><?= $Page->options->caption() ?><?= $Page->options->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->options->cellAttributes() ?>>
<span id="el_job_batches_options">
<textarea data-table="job_batches" data-field="x_options" name="x_options" id="x_options" cols="35" rows="4" placeholder="<?= HtmlEncode($Page->options->getPlaceHolder()) ?>"<?= $Page->options->editAttributes() ?> aria-describedby="x_options_help"><?= $Page->options->EditValue ?></textarea>
<?= $Page->options->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->options->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->finished_at->Visible) { // finished_at ?>
    <div id="r_finished_at"<?= $Page->finished_at->rowAttributes() ?>>
        <label id="elh_job_batches_finished_at" for="x_finished_at" class="<?= $Page->LeftColumnClass ?>"><?= $Page->finished_at->caption() ?><?= $Page->finished_at->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->finished_at->cellAttributes() ?>>
<span id="el_job_batches_finished_at">
<input type="<?= $Page->finished_at->getInputTextType() ?>" name="x_finished_at" id="x_finished_at" data-table="job_batches" data-field="x_finished_at" value="<?= $Page->finished_at->EditValue ?>" size="30" placeholder="<?= HtmlEncode($Page->finished_at->getPlaceHolder()) ?>" data-format-pattern="<?= HtmlEncode($Page->finished_at->formatPattern()) ?>"<?= $Page->finished_at->editAttributes() ?> aria-describedby="x_finished_at_help">
<?= $Page->finished_at->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->finished_at->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?= $Page->IsModal ? '<template class="ew-modal-buttons">' : '<div class="row ew-buttons">' ?><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" form="fjob_batchesedit"><?= $Language->phrase("SaveBtn") ?></button>
<?php if (IsJsonResponse()) { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-bs-dismiss="modal"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" form="fjob_batchesedit" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("job_batches");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
