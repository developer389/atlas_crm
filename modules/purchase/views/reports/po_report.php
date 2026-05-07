<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
   #list_po_report .table-po-report th,
   #list_po_report .table-po-report td {
      white-space: nowrap;
   }
</style>
<div id="list_po_report" class="hide">
   <div class="row">
      <div class="col-md-3">
         <div class="form-group">
            <?php echo render_date_input('po_report_from_date', 'from_date'); ?>
         </div>
      </div>
      <div class="col-md-3">
         <div class="form-group">
            <?php echo render_date_input('po_report_to_date', 'to_date'); ?>
         </div>
      </div>
      <div class="col-md-4">
         <div class="form-group">
            <?php echo render_select(
               'po_report_supplier_codes[]',
               isset($suppliers) ? $suppliers : [],
               ['supplier_code', 'supplier_name'],
               _l('Supplier'),
               '',
               [
                  'multiple' => true,
                  'data-actions-box' => true,
                  'data-live-search' => true,
                  'data-width' => '100%',
               ],
               [],
               'no-mbot',
               '',
               false
            ); ?>
         </div>
      </div>
      <div class="clearfix"></div>
   </div>
<table class="table table-po-report scroll-responsive">
   <thead>
      <tr>
         <th><?php echo _l('invoice_no'); ?></th>
         <!-- <th><?php echo _l('contract'); ?></th>
         <th><?php echo _l('pur_order'); ?></th>
         <th><?php echo _l('supplier'); ?></th> -->
         <th><?php echo _l('invoice_date'); ?></th>
         <th><?php echo _l('payment_status'); ?></th>
         <!-- <th><?php echo _l('invoice_amount'); ?></th>
         <th><?php echo _l('tax_value'); ?></th> -->
         <th><?php echo _l('Credited'); ?></th>
         <th>Debited</th>
         <th>Balance</th>
         <th><?php echo _l('payment_transaction_id'); ?></th>
         <th><?php echo _l('payments_table_date_heading'); ?></th>
      </tr>
   </thead>
   <tbody></tbody>
   <tfoot>
      <tr>
         <td></td>
         <!-- <td></td>
         <td></td>
         <td></td> -->
         <td></td>
         <td></td>
         <!-- <td class="total_value"></td>
         <td class="total_tax"></td> -->
         <td class="total"></td>
         <td class="total_debited"></td>
         <td class="total_balance"></td>
         <td></td>
         <td></td>
      </tr>
   </tfoot>
</table>
</div>
