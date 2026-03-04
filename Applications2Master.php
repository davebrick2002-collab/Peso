<?php

namespace PHPMaker2024\PESO_FINAL;

// Table
$applications2 = Container("applications2");
$applications2->TableClass = "table table-bordered table-hover table-sm ew-table ew-master-table";
?>
<?php if ($applications2->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_applications2master" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($applications2->id->Visible) { // id ?>
        <tr id="r_id"<?= $applications2->id->rowAttributes() ?>>
            <td class="<?= $applications2->TableLeftColumnClass ?>"><?= $applications2->id->caption() ?></td>
            <td<?= $applications2->id->cellAttributes() ?>>
<span id="el_applications2_id">
<span<?= $applications2->id->viewAttributes() ?>>
<?= $applications2->id->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applications2->application_code->Visible) { // application_code ?>
        <tr id="r_application_code"<?= $applications2->application_code->rowAttributes() ?>>
            <td class="<?= $applications2->TableLeftColumnClass ?>"><?= $applications2->application_code->caption() ?></td>
            <td<?= $applications2->application_code->cellAttributes() ?>>
<span id="el_applications2_application_code">
<span<?= $applications2->application_code->viewAttributes() ?>>
<?= $applications2->application_code->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applications2->vacancy_id->Visible) { // vacancy_id ?>
        <tr id="r_vacancy_id"<?= $applications2->vacancy_id->rowAttributes() ?>>
            <td class="<?= $applications2->TableLeftColumnClass ?>"><?= $applications2->vacancy_id->caption() ?></td>
            <td<?= $applications2->vacancy_id->cellAttributes() ?>>
<span id="el_applications2_vacancy_id">
<span<?= $applications2->vacancy_id->viewAttributes() ?>>
<?= $applications2->vacancy_id->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applications2->applicant_id->Visible) { // applicant_id ?>
        <tr id="r_applicant_id"<?= $applications2->applicant_id->rowAttributes() ?>>
            <td class="<?= $applications2->TableLeftColumnClass ?>"><?= $applications2->applicant_id->caption() ?></td>
            <td<?= $applications2->applicant_id->cellAttributes() ?>>
<span id="el_applications2_applicant_id">
<span<?= $applications2->applicant_id->viewAttributes() ?>>
<?= $applications2->applicant_id->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applications2->processed_by->Visible) { // processed_by ?>
        <tr id="r_processed_by"<?= $applications2->processed_by->rowAttributes() ?>>
            <td class="<?= $applications2->TableLeftColumnClass ?>"><?= $applications2->processed_by->caption() ?></td>
            <td<?= $applications2->processed_by->cellAttributes() ?>>
<span id="el_applications2_processed_by">
<span<?= $applications2->processed_by->viewAttributes() ?>>
<?= $applications2->processed_by->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applications2->status->Visible) { // status ?>
        <tr id="r_status"<?= $applications2->status->rowAttributes() ?>>
            <td class="<?= $applications2->TableLeftColumnClass ?>"><?= $applications2->status->caption() ?></td>
            <td<?= $applications2->status->cellAttributes() ?>>
<span id="el_applications2_status">
<span<?= $applications2->status->viewAttributes() ?>>
<?= $applications2->status->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
