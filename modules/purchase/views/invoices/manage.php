<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
  .table-table_pur_invoices tbody td:nth-child(2),
  .table-table_pur_invoices tbody td:nth-child(3) {
    white-space: nowrap;
  }

  .invoice-filter-dropdown-wrap .bootstrap-select {
    width: 100% !important;
  }

  .invoice-filter-dropdown-wrap .bootstrap-select .dropdown-menu {
    min-width: 360px;
  }
</style>
<div id="wrapper">
  <div class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body">
            <div class="row">
                     <div class="col-md-12">
                      <h4 class="no-margin font-bold"><i class="fa fa-clipboard" aria-hidden="true"></i> <?php echo _l($title); ?></h4>
                      <hr />
                     </div>
                    </div>
                    <div class="row">    
                          <div class="_buttons col-md-12">
                            <?php if (has_permission('purchase_invoices', '', 'create') || is_admin()) { ?>
                            <a href="<?php echo admin_url('purchase/pur_invoice'); ?>"class="btn btn-info d-none pull-left mright10 display-block">
                                <?php echo _l('new'); ?>
                            </a>
                            <?php } ?>
                            <a href="#" id="open-batch-payment-modal" class="btn btn-success pull-left mright10 display-block">
                                <i class="fa fa-money mright5"></i><?php echo _l('batch_payments'); ?>
                            </a>
                            <div class="col-md-2">
                                <?php echo render_date_input('from_date','','',array('placeholder' => _l('from_date') )); ?>
                            </div>
                            <div class="col-md-2">
                                <?php echo render_date_input('to_date','','',array('placeholder' => _l('to_date') )); ?>
                            </div>
                            <div class="col-md-2 d-none form-group">
                             
                              <select name="contract[]" id="contract" class="selectpicker" multiple="true"  data-live-search="true" data-width="100%" data-none-selected-text="<?php echo _l('contract'); ?>">
                                 <?php foreach($contracts as $ct){ ?>
                                  <option value="<?php echo pur_html_entity_decode($ct['id']); ?>" ><?php echo pur_html_entity_decode($ct['contract_number']); ?></option>
                                 <?php } ?>
                              </select>


                             </div>
                             <div class="col-md-3 form-group invoice-filter-dropdown-wrap">
                               <select name="pur_orders[]" id="pur_orders" class="selectpicker" multiple="true"  data-live-search="true" data-width="100%" data-none-selected-text="<?php echo _l('Bill No'); ?>">
                                 <?php foreach($pur_orders as $ct){ ?>
                                  <option value="<?php echo pur_html_entity_decode($ct['id']); ?>" <?php if($this->input->get('po') != null && $this->input->get('po') == $ct['id']){ echo 'selected'; } ?> ><?php echo pur_html_entity_decode($ct['billno']); ?></option>
                                 <?php } ?>
                              </select>
                             </div>
                             <div class="col-md-3 form-group invoice-filter-dropdown-wrap">
                                <?php echo render_select(
  'vendor_ft[]',
  $vendors,
  array('supplier_code','supplier_name'),
  '',
  '',
  array(
    'data-width'=>'100%',
    'data-none-selected-text'=>_l('Suppliers'),
    'multiple'=>true,
    'data-actions-box'=>true
  ),
  array(),
  'no-mbot',
  '',
  false
); ?>
                            </div>
                        </div>
                      </div>
                    
                    <?php 

                    $table_data = array(
                        _l('invoice_code'),
                        // _l('invoice_number'),
                        _l('Supplier'),
                        // _l('contract'),
                        _l('Bill No'),
                        _l('invoice_date'),
                        // _l('recurring_from'),
                        _l('invoice_amount'),
                        _l('tax_value'),
                        _l('total_included_tax'),
                        _l('payment_request_status'),
                        _l('payment_status'),
                        _l('transaction_id'),
                        _l('tag'),
                        );

                    $custom_fields = get_custom_fields('pur_invoice',array('show_on_table'=>1));
                    foreach($custom_fields as $field){
                     array_push($table_data,$field['name']);
                    }
                    
                    render_datatable($table_data,'table_pur_invoices'); ?>
            
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="batch-payment-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xxl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title"><?php echo _l('add_batch_payments'); ?></h4>
      </div>
      <?php echo form_open(admin_url('purchase/add_batch_invoice_payment'), array('id' => 'batch-payment-form')); ?>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-3">
            <?php echo render_date_input('date', 'payment_date', _d(date('Y-m-d'))); ?>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label for="batch-payment-mode"><?php echo _l('payment_mode'); ?></label>
              <select name="paymentmode" id="batch-payment-mode" class="selectpicker" data-width="100%" data-live-search="true" data-none-selected-text="-">
                <option value=""></option>
                <?php foreach($payment_modes as $mode){ ?>
                  <option value="<?php echo pur_html_entity_decode($mode['id']); ?>"><?php echo pur_html_entity_decode($mode['name']); ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <?php echo render_input('transactionid', 'payment_transaction_id'); ?>
          </div>
          <div class="col-md-3">
            <?php echo render_input('note', 'note'); ?>
          </div>
        </div>

        <div class="row mbot10">
          <div class="col-md-4">
            <?php echo render_select(
              'batch_vendors[]',
              isset($batch_vendors) ? $batch_vendors : [],
              array('supplier_code','supplier_name'),
              _l('Supplier'),
              '',
              array(
                'data-width'              => '100%',
                'data-none-selected-text' => _l('Suppliers'),
                'multiple'                => true,
                'data-actions-box'        => true,
                'data-live-search'        => true,
              ),
              array(),
              'no-mbot',
              '',
              false
            ); ?>
          </div>
          <div class="col-md-8">
            <div class="form-group mtop25">
            <a href="#" id="reload-batch-payment-list" class="btn btn-default btn-sm">
              <i class="fa fa-refresh mright5"></i><?php echo _l('reload'); ?>
            </a>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th class="text-center" width="40">
                  <input type="checkbox" id="batch-payment-select-all">
                </th>
                <th><?php echo _l('invoice_code'); ?></th>
                <th><?php echo _l('Supplier'); ?></th>
                <th><?php echo _l('Bill No'); ?></th>
                <th><?php echo _l('invoice_date'); ?></th>
                <th class="text-right"><?php echo _l('total'); ?></th>
                <th class="text-right"><?php echo _l('batch_payments_table_invoice_balance_due'); ?></th>
                <th><?php echo _l('batch_payments_table_amount_received_heading'); ?></th>
              </tr>
            </thead>
            <tbody id="batch-payment-invoice-list">
              <tr>
                <td colspan="8" class="text-center text-muted"><?php echo _l('no_data'); ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
        <button type="submit" class="btn btn-primary"><?php echo _l('apply'); ?></button>
      </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<?php init_tail(); ?>
</body>
</html>
