<?php

namespace PHPMaker2024\PESO_FINAL;

// Table
$applicants2 = Container("applicants2");
$applicants2->TableClass = "table table-bordered table-hover table-sm ew-table ew-master-table";
?>
<?php if ($applicants2->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_applicants2master" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($applicants2->id->Visible) { // id ?>
        <tr id="r_id"<?= $applicants2->id->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->id->caption() ?></td>
            <td<?= $applicants2->id->cellAttributes() ?>>
<span id="el_applicants2_id">
<span<?= $applicants2->id->viewAttributes() ?>>
<?= $applicants2->id->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->fname->Visible) { // fname ?>
        <tr id="r_fname"<?= $applicants2->fname->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->fname->caption() ?></td>
            <td<?= $applicants2->fname->cellAttributes() ?>>
<span id="el_applicants2_fname">
<span<?= $applicants2->fname->viewAttributes() ?>>
<?= $applicants2->fname->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->mname->Visible) { // mname ?>
        <tr id="r_mname"<?= $applicants2->mname->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->mname->caption() ?></td>
            <td<?= $applicants2->mname->cellAttributes() ?>>
<span id="el_applicants2_mname">
<span<?= $applicants2->mname->viewAttributes() ?>>
<?= $applicants2->mname->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->lname->Visible) { // lname ?>
        <tr id="r_lname"<?= $applicants2->lname->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->lname->caption() ?></td>
            <td<?= $applicants2->lname->cellAttributes() ?>>
<span id="el_applicants2_lname">
<span<?= $applicants2->lname->viewAttributes() ?>>
<?= $applicants2->lname->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->suffix->Visible) { // suffix ?>
        <tr id="r_suffix"<?= $applicants2->suffix->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->suffix->caption() ?></td>
            <td<?= $applicants2->suffix->cellAttributes() ?>>
<span id="el_applicants2_suffix">
<span<?= $applicants2->suffix->viewAttributes() ?>>
<?= $applicants2->suffix->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->birthday->Visible) { // birthday ?>
        <tr id="r_birthday"<?= $applicants2->birthday->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->birthday->caption() ?></td>
            <td<?= $applicants2->birthday->cellAttributes() ?>>
<span id="el_applicants2_birthday">
<span<?= $applicants2->birthday->viewAttributes() ?>>
<?= $applicants2->birthday->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->civil->Visible) { // civil ?>
        <tr id="r_civil"<?= $applicants2->civil->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->civil->caption() ?></td>
            <td<?= $applicants2->civil->cellAttributes() ?>>
<span id="el_applicants2_civil">
<span<?= $applicants2->civil->viewAttributes() ?>>
<?= $applicants2->civil->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->sex->Visible) { // sex ?>
        <tr id="r_sex"<?= $applicants2->sex->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->sex->caption() ?></td>
            <td<?= $applicants2->sex->cellAttributes() ?>>
<span id="el_applicants2_sex">
<span<?= $applicants2->sex->viewAttributes() ?>>
<?= $applicants2->sex->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->city->Visible) { // city ?>
        <tr id="r_city"<?= $applicants2->city->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->city->caption() ?></td>
            <td<?= $applicants2->city->cellAttributes() ?>>
<span id="el_applicants2_city">
<span<?= $applicants2->city->viewAttributes() ?>>
<?= $applicants2->city->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->barangay->Visible) { // barangay ?>
        <tr id="r_barangay"<?= $applicants2->barangay->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->barangay->caption() ?></td>
            <td<?= $applicants2->barangay->cellAttributes() ?>>
<span id="el_applicants2_barangay">
<span<?= $applicants2->barangay->viewAttributes() ?>>
<?= $applicants2->barangay->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->street->Visible) { // street ?>
        <tr id="r_street"<?= $applicants2->street->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->street->caption() ?></td>
            <td<?= $applicants2->street->cellAttributes() ?>>
<span id="el_applicants2_street">
<span<?= $applicants2->street->viewAttributes() ?>>
<?= $applicants2->street->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->phone->Visible) { // phone ?>
        <tr id="r_phone"<?= $applicants2->phone->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->phone->caption() ?></td>
            <td<?= $applicants2->phone->cellAttributes() ?>>
<span id="el_applicants2_phone">
<span<?= $applicants2->phone->viewAttributes() ?>>
<?= $applicants2->phone->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->_email->Visible) { // email ?>
        <tr id="r__email"<?= $applicants2->_email->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->_email->caption() ?></td>
            <td<?= $applicants2->_email->cellAttributes() ?>>
<span id="el_applicants2__email">
<span<?= $applicants2->_email->viewAttributes() ?>>
<?= $applicants2->_email->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_working->Visible) { // is_working ?>
        <tr id="r_is_working"<?= $applicants2->is_working->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_working->caption() ?></td>
            <td<?= $applicants2->is_working->cellAttributes() ?>>
<span id="el_applicants2_is_working">
<span<?= $applicants2->is_working->viewAttributes() ?>>
<?= $applicants2->is_working->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_student->Visible) { // is_student ?>
        <tr id="r_is_student"<?= $applicants2->is_student->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_student->caption() ?></td>
            <td<?= $applicants2->is_student->cellAttributes() ?>>
<span id="el_applicants2_is_student">
<span<?= $applicants2->is_student->viewAttributes() ?>>
<?= $applicants2->is_student->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_overseas->Visible) { // is_overseas ?>
        <tr id="r_is_overseas"<?= $applicants2->is_overseas->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_overseas->caption() ?></td>
            <td<?= $applicants2->is_overseas->cellAttributes() ?>>
<span id="el_applicants2_is_overseas">
<span<?= $applicants2->is_overseas->viewAttributes() ?>>
<?= $applicants2->is_overseas->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_available->Visible) { // is_available ?>
        <tr id="r_is_available"<?= $applicants2->is_available->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_available->caption() ?></td>
            <td<?= $applicants2->is_available->cellAttributes() ?>>
<span id="el_applicants2_is_available">
<span<?= $applicants2->is_available->viewAttributes() ?>>
<?= $applicants2->is_available->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_shortlisted->Visible) { // is_shortlisted ?>
        <tr id="r_is_shortlisted"<?= $applicants2->is_shortlisted->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_shortlisted->caption() ?></td>
            <td<?= $applicants2->is_shortlisted->cellAttributes() ?>>
<span id="el_applicants2_is_shortlisted">
<span<?= $applicants2->is_shortlisted->viewAttributes() ?>>
<?= $applicants2->is_shortlisted->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_blacklisted->Visible) { // is_blacklisted ?>
        <tr id="r_is_blacklisted"<?= $applicants2->is_blacklisted->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_blacklisted->caption() ?></td>
            <td<?= $applicants2->is_blacklisted->cellAttributes() ?>>
<span id="el_applicants2_is_blacklisted">
<span<?= $applicants2->is_blacklisted->viewAttributes() ?>>
<?= $applicants2->is_blacklisted->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_4ps->Visible) { // is_4ps ?>
        <tr id="r_is_4ps"<?= $applicants2->is_4ps->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_4ps->caption() ?></td>
            <td<?= $applicants2->is_4ps->cellAttributes() ?>>
<span id="el_applicants2_is_4ps">
<span<?= $applicants2->is_4ps->viewAttributes() ?>>
<?= $applicants2->is_4ps->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_jobstart->Visible) { // is_jobstart ?>
        <tr id="r_is_jobstart"<?= $applicants2->is_jobstart->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_jobstart->caption() ?></td>
            <td<?= $applicants2->is_jobstart->cellAttributes() ?>>
<span id="el_applicants2_is_jobstart">
<span<?= $applicants2->is_jobstart->viewAttributes() ?>>
<?= $applicants2->is_jobstart->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->is_spes->Visible) { // is_spes ?>
        <tr id="r_is_spes"<?= $applicants2->is_spes->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->is_spes->caption() ?></td>
            <td<?= $applicants2->is_spes->cellAttributes() ?>>
<span id="el_applicants2_is_spes">
<span<?= $applicants2->is_spes->viewAttributes() ?>>
<?= $applicants2->is_spes->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->processed_by->Visible) { // processed_by ?>
        <tr id="r_processed_by"<?= $applicants2->processed_by->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->processed_by->caption() ?></td>
            <td<?= $applicants2->processed_by->cellAttributes() ?>>
<span id="el_applicants2_processed_by">
<span<?= $applicants2->processed_by->viewAttributes() ?>>
<?= $applicants2->processed_by->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($applicants2->upload_id->Visible) { // upload_id ?>
        <tr id="r_upload_id"<?= $applicants2->upload_id->rowAttributes() ?>>
            <td class="<?= $applicants2->TableLeftColumnClass ?>"><?= $applicants2->upload_id->caption() ?></td>
            <td<?= $applicants2->upload_id->cellAttributes() ?>>
<span id="el_applicants2_upload_id">
<span<?= $applicants2->upload_id->viewAttributes() ?>>
<?= $applicants2->upload_id->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
