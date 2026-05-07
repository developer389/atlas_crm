<div class="modal fade" id="appointmentModal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">    
                <?php
                $order_code = '';
                if (!empty($routing_code)) {
                     echo "Work Order Details for ".$routing_code[0]->manufacturing_order_code;
                }else{
                        echo "Work Order Details";
                    }
                ?>
				</h4>
			</div>
			<?php echo form_open(admin_url('manufacturing/add_routing_modal'), array('id' => 'add_routing')); ?>
			<div class="modal-body"> 
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Operation</th> 
                      <th>Date Planned Start</th>
                      <th>Work Center</th>
                      <th>Product</th>
                      <th>Qty</th>
                      <th>Unit</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php if (!empty($routing_code)) { ?>
                      <?php 
                        foreach ($routing_code as $index => $row) { ?>
                          <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo html_escape($row->operation_name); ?></td>
                            <td><?php echo _dt($row->date_planned_start); ?></td>
                            <td><?php echo html_escape($row->work_center_id); ?></td>
                            <td><?php echo html_escape($row->product_id); ?></td>
                            <td><?php echo html_escape($row->qty_production); ?></td>
                            <td><?php echo html_escape($row->unit_id); ?></td>
                            <td>
                              <span class="label label-<?php echo html_escape($row->status); ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $row->status)); ?>
                              </span>
                            </td>
                          </tr>
                      <?php } ?>
                  <?php } else { ?>
                      <tr>
                        <td colspan="8" class="text-center">No routing data available.</td>
                      </tr>
                  <?php } ?>
                </tbody>

                </table>
              </div>
            </div>

			<div class="modal-footer">
				<button type="button" class="btn btn-default close_btn" data-dismiss="modal"><?php echo _l('hr_close'); ?></button> 
			</div>

		</div>

		<?php echo form_close(); ?>
	</div>
</div>
</div>