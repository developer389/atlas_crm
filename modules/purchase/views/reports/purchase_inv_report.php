<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
   #list_purchase_inv_report .table-purchase-inv-report th,
   #list_purchase_inv_report .table-purchase-inv-report td {
      white-space: nowrap;
   }
</style>
<div id="list_purchase_inv_report" class="hide">
   <div class="row">
      <div class="col-md-4">
         <div class="form-group">
            
         </div>
      </div>
      <div class="clearfix"></div>
   </div>
<table class="table table-purchase-inv-report scroll-responsive">
   <thead>
      <tr>
         <th><?php echo _l('invoice_no'); ?></th>
         <th><?php echo _l('Party'); ?></th>
         <th><?php echo _l('invoice_date'); ?></th>
         <th><?php echo _l('Bill No'); ?></th>
         <th>Bill Date</th>
         <th><?php echo _l('payment_status'); ?></th>
         <th>Party Bill No</th>
         <th>Party Bill Date</th>
         <th><?php echo _l('invoice_amount'); ?></th>
         <th><?php echo _l('tax_value'); ?></th>
         <th><?php echo _l('total_included_tax'); ?></th>
         <th>Bill Amount</th>
         <th>Unit</th>
         <th>Department</th>
      </tr>
   </thead>
   <tbody></tbody>
   <tfoot>
      <tr>
         <td></td>
         <td></td>
         <td></td>
         <td></td>
         <td></td>
         <td></td>
         <td></td>
         <td></td>
         <td class="total_value"></td>
         <td class="total_tax"></td>
         <td class="total"></td>
         <td class="total_debited"></td>
         <td></td>
         <td></td>
      </tr>
   </tfoot>
</table>
</div>
