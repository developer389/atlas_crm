<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<ul class="nav navbar-pills navbar-pills-flat nav-tabs nav-stacked customer-tabs" role="tablist">
   <?php
      $vendor_identifier = trim((string) ($client->vendor_code ?? ''));
      if ($vendor_identifier === '') {
        $vendor_identifier = (string) $client->userid;
      }
      $i = 0;
      foreach($tab as $group){
        $label = isset($group['label']) && trim((string) $group['label']) !== '' ? $group['label'] : $group['name'];
        ?>
        <li<?php if($i == 0){echo " class='active'"; } ?>>
        <a href="<?php echo admin_url('purchase/vendor/'.rawurlencode($vendor_identifier).'?group='.$group['name']); ?>" data-group="<?php echo pur_html_entity_decode($group['name']); ?>">
         <?php echo pur_html_entity_decode($group['icon']).' '._l($label); ?></a>
        </li>
        <?php $i++; } ?>
</ul>
