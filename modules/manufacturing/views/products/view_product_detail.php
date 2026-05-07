<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
	<div class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">               
						<div class="clearfix"></div>
						<h4>
							<?php echo new_html_entity_decode($commodity_item->description); ?>/
                            <?php 
                            echo isset($commodity_item->staff_id) ?   get_staff_full_name($commodity_item->staff_id, '') : ''; 
                            ?>
                        </h4>

						<hr class="hr-panel-heading" /> 
						<div class="clearfix"></div> 
						<div class="col-md-12">

							<div class="row col-md-12">

								<h4 class="h4-color"><?php echo _l('general_infor'); ?></h4>
								<hr class="hr-color">



								<div class="col-md-7 panel-padding">
									<table class="table border table-striped table-margintop">
										<tbody>

											<tr class="project-overview">
												<td class="bold"><?php echo _l('product_name'); ?></td>
												<td><?php echo new_html_entity_decode($commodity_item->description) ; ?></td>
											</tr>
											<tr class="project-overview">
												<td class="bold"><?php echo _l('product_code'); ?></td>
												<td><?php

												if($commodity_item->product_type == 'storable_product'){
													echo _l('mrp_storable_product') ;

												}elseif($commodity_item->product_type == 'mrp_consumable'){
													echo _l('mrp_consumable') ;
												}else{
													echo _l('mrp_service') ;
												}
												?></td>
											</tr>
											<tr class="project-overview">
												<td class="bold"><?php echo _l('product_type'); ?></td>
												<td><?php echo get_wh_group_name(new_html_entity_decode($commodity_item->group_id)) != null ? get_wh_group_name(new_html_entity_decode($commodity_item->group_id))->name : '' ; ?></td>
											</tr>
											<tr class="project-overview">
												<td class="bold"><?php echo _l('barcode'); ?></td>
												<td><?php echo new_html_entity_decode($commodity_item->commodity_barcode) ; ?></td>
											</tr>
											<tr class="project-overview">
												<td class="bold"><?php echo _l('sku_code'); ?></td>
												<td><?php echo new_html_entity_decode($commodity_item->sku_code) ; ?></td>
											</tr>

										</tbody>
									</table>
								</div>

								<div class="gallery">
									<div class="wrapper-masonry">
										<div id="masonry" class="masonry-layout columns-3">
											<?php if(isset($commodity_file) && count($commodity_file) > 0){ ?>
												<?php foreach ($commodity_file as $key => $value) { ?>

													<?php if(file_exists('modules/warehouse/uploads/item_img/' .$value["rel_id"].'/'.$value["file_name"])){ ?>
														<a  class="images_w_table" href="<?php echo site_url('modules/warehouse/uploads/item_img/'.$value["rel_id"].'/'.$value["file_name"]); ?>"><img class="images_w_table" src="<?php echo site_url('modules/warehouse/uploads/item_img/'.$value["rel_id"].'/'.$value["file_name"]); ?>" alt="<?php echo new_html_entity_decode($value['file_name']) ?>"/></a>

													<?php }elseif(file_exists('modules/purchase/uploads/item_img/' . $value["rel_id"] . '/' . $value["file_name"])) { ?>
														<a  class="images_w_table" href="<?php echo site_url('modules/purchase/uploads/item_img/'.$value["rel_id"].'/'.$value["file_name"]); ?>"><img class="images_w_table" src="<?php echo site_url('modules/purchase/uploads/item_img/'.$value["rel_id"].'/'.$value["file_name"]); ?>" alt="<?php echo new_html_entity_decode($value['file_name']) ?>"/></a>


													<?php }elseif(file_exists('modules/manufacturing/uploads/products/' . $value["rel_id"] . '/' . $value["file_name"])){ ?>
														<a  class="images_w_table" href="<?php echo site_url('modules/manufacturing/uploads/products/'.$value["rel_id"].'/'.$value["file_name"]); ?>"><img class="images_w_table" src="<?php echo site_url('modules/manufacturing/uploads/products/'.$value["rel_id"].'/'.$value["file_name"]); ?>" alt="<?php echo new_html_entity_decode($value['file_name']) ?>"/></a>

													<?php }else{ ?>
														<a  href="<?php echo site_url('modules/manufacturing/uploads/null_image.jpg'); ?>"><img class="images_w_table" src="<?php echo site_url('modules/manufacturing/uploads/null_image.jpg'); ?>" alt="null_image.jpg"/></a>
													<?php } ?>


												<?php } ?>
											<?php }else{ ?>

												<a  href="<?php echo site_url('modules/warehouse/uploads/nul_image.jpg'); ?>"><img class="images_w_table" src="<?php echo site_url('modules/warehouse/uploads/nul_image.jpg'); ?>" alt="nul_image.jpg"/></a>

											<?php } ?>
											<div class="clear"></div>
										</div>
									</div>
								</div>
								<br>
							</div>



							<h4 class="h4-color"><?php echo _l('infor_detail'); ?></h4>
<hr class="hr-color">

<div class="col-md-6 panel-padding">
    <table class="table border table-striped table-margintop">
        <tbody>

            <tr class="project-overview">
                <td class="bold"><?php echo _l('Price per piece (excl. tax)'); ?></td>
                <td>
                    <?php echo isset($commodity_item->rate) ? app_format_money((float)$commodity_item->rate, '') : ''; ?>
                </td>
            </tr>

        </tbody>
    </table>
</div>

<div class="col-md-6 panel-padding">
    <table class="table table-striped table-margintop">
        <tbody>

            <tr class="project-overview">
                <td class="bold"><?php echo _l('Sales Price per carton (excl. tax)'); ?></td>
                <td>
                    <?php 
                        echo (isset($commodity_item->purchase_price) && $commodity_item->purchase_price !== '' 
                            ? app_format_money((float)$commodity_item->purchase_price, '') 
                            : '');
                    ?>
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold"><?php echo _l('Number of pieces per carton'); ?></td>
                <td>
                    <?php 
                        echo (isset($commodity_item->no_of_carton) && $commodity_item->no_of_carton !== '' 
                            ? new_html_entity_decode($commodity_item->no_of_carton) 
                            : '');
                    ?>
                </td>
            </tr>

            <!-- <tr class="project-overview">
                <td class="bold"><?php echo _l('mrp_cost'); ?></td>
                <td>
                    <?php 
                        echo isset($commodity_item->purchase_price) 
                            ? app_format_money((float)$commodity_item->purchase_price, '') 
                            : '';
                    ?>
                </td>
            </tr> -->

        </tbody>
    </table>
</div>

							
								

							<h4 class="h4-color"><?php echo _l('Specification'); ?></h4>
<hr class="hr-color">

<div class="col-md-6 panel-padding">
    <table class="table border table-striped table-margintop">
        <tbody>

            <tr class="project-overview">
                <td class="bold">Carton quantity</td>
                <td>
                    <input type="text" class="form-control" name="carton_quantity" readonly
                           value="<?php echo isset($commodity_item->carton_quantity) ? new_html_entity_decode($commodity_item->carton_quantity) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Sleeves per carton</td>
                <td>
                    <input type="text" class="form-control" name="sleeves_per_carton" readonly
                           value="<?php echo isset($commodity_item->sleeves_per_carton) ? new_html_entity_decode($commodity_item->sleeves_per_carton) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Units per sleeve</td>
                <td>
                    <input type="text" class="form-control" name="units_per_sleeve" readonly
                           value="<?php echo isset($commodity_item->units_per_sleeve) ? new_html_entity_decode($commodity_item->units_per_sleeve) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Carton Size LxWxH (cm)</td>
                <td>
                    <input type="text" class="form-control" name="carton_size" readonly
                           value="<?php echo isset($commodity_item->carton_size) ? new_html_entity_decode($commodity_item->carton_size) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Carton gross weight (kg)</td>
                <td>
                    <input type="text" class="form-control" name="carton_gross_weight" readonly
                           value="<?php echo isset($commodity_item->carton_gross_weight) ? new_html_entity_decode($commodity_item->carton_gross_weight) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Carton barcode</td>
                <td>
                    <input type="text" class="form-control" name="carton_barcode" readonly
                           value="<?php echo isset($commodity_item->carton_barcode) ? new_html_entity_decode($commodity_item->carton_barcode) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Raw Material</td>
                <td>
                    <input type="text" class="form-control" name="raw_material" readonly
                           value="<?php echo isset($commodity_item->raw_material) ? new_html_entity_decode($commodity_item->raw_material) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Laminate / Lining coating</td>
                <td>
                    <input type="text" class="form-control" name="lining_coating" readonly
                           value="<?php echo isset($commodity_item->lining_coating) ? new_html_entity_decode($commodity_item->lining_coating) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Window Material</td>
                <td>
                    <input type="text" class="form-control" name="window_material" readonly
                           value="<?php echo isset($commodity_item->window_material) ? new_html_entity_decode($commodity_item->window_material) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Printing Type</td>
                <td>
                    <input type="text" class="form-control" name="printing_type" readonly
                           value="<?php echo isset($commodity_item->printing_type) ? new_html_entity_decode($commodity_item->printing_type) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Inks</td>
                <td>
                    <input type="text" class="form-control" name="inks" readonly
                           value="<?php echo isset($commodity_item->inks) ? new_html_entity_decode($commodity_item->inks) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Dimensions top LxW (mm)</td>
                <td>
                    <input type="text" class="form-control" name="dimensions_top" readonly
                           value="<?php echo isset($commodity_item->dimensions_top) ? new_html_entity_decode($commodity_item->dimensions_top) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Dimensions base LxW (mm)</td>
                <td>
                    <input type="text" class="form-control" name="dimensions_base" readonly
                           value="<?php echo isset($commodity_item->dimensions_base) ? new_html_entity_decode($commodity_item->dimensions_base) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Product Depth</td>
                <td>
                    <input type="text" class="form-control" name="product_depth" readonly
                           value="<?php echo isset($commodity_item->product_depth) ? new_html_entity_decode($commodity_item->product_depth) : ''; ?>">
                </td>
            </tr>

        </tbody>
    </table>
</div>

<!-- RIGHT SIDE -->
<div class="col-md-6 panel-padding">
    <table class="table table-striped table-margintop">
        <tbody>

            <tr class="project-overview">
                <td class="bold">Product weight (g)</td>
                <td>
                    <input type="text" class="form-control" name="product_weight" readonly
                           value="<?php echo isset($commodity_item->product_weight) ? new_html_entity_decode($commodity_item->product_weight) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Thickness</td>
                <td>
                    <input type="text" class="form-control" name="thickness" readonly
                           value="<?php echo isset($commodity_item->thickness) ? new_html_entity_decode($commodity_item->thickness) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Use</td>
                <td>
                    <input type="text" class="form-control" name="use_type" readonly
                           value="<?php echo isset($commodity_item->use_type) ? new_html_entity_decode($commodity_item->use_type) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Manufactured in</td>
                <td>
                    <input type="text" class="form-control" name="manufactured_in" readonly
                           value="<?php echo isset($commodity_item->manufactured_in) ? new_html_entity_decode($commodity_item->manufactured_in) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Customise</td>
                <td>
                    <input type="text" class="form-control" name="customise" readonly
                           value="<?php echo isset($commodity_item->customise) ? new_html_entity_decode($commodity_item->customise) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">MOQ custom</td>
                <td>
                    <input type="text" class="form-control" name="moq_custom" readonly
                           value="<?php echo isset($commodity_item->moq_custom) ? new_html_entity_decode($commodity_item->moq_custom) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Mould fees</td>
                <td>
                    <input type="text" class="form-control" name="mould_fees" readonly
                           value="<?php echo isset($commodity_item->mould_fees) ? new_html_entity_decode($commodity_item->mould_fees) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Environmental certified</td>
                <td>
                    <input type="text" class="form-control" name="environment_certified" readonly
                           value="<?php echo isset($commodity_item->environment_certified) ? new_html_entity_decode($commodity_item->environment_certified) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Facility Quality Systems</td>
                <td>
                    <input type="text" class="form-control" name="facility_quality_systems" readonly
                           value="<?php echo isset($commodity_item->facility_quality_systems) ? new_html_entity_decode($commodity_item->facility_quality_systems) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Factory food safety certified</td>
                <td>
                    <input type="text" class="form-control" name="factory_food_safety" readonly
                           value="<?php echo isset($commodity_item->factory_food_safety) ? new_html_entity_decode($commodity_item->factory_food_safety) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Corporate social accreditation</td>
                <td>
                    <input type="text" class="form-control" name="corporate_social_accreditation" readonly
                           value="<?php echo isset($commodity_item->corporate_social_accreditation) ? new_html_entity_decode($commodity_item->corporate_social_accreditation) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Home compostable</td>
                <td>
                    <input type="text" class="form-control" name="home_compostable" readonly
                           value="<?php echo isset($commodity_item->home_compostable) ? new_html_entity_decode($commodity_item->home_compostable) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Industrial compostable</td>
                <td>
                    <input type="text" class="form-control" name="industrial_compostable" readonly
                           value="<?php echo isset($commodity_item->industrial_compostable) ? new_html_entity_decode($commodity_item->industrial_compostable) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Recyclable</td>
                <td>
                    <input type="text" class="form-control" name="recyclable" readonly
                           value="<?php echo isset($commodity_item->recyclable) ? new_html_entity_decode($commodity_item->recyclable) : ''; ?>">
                </td>
            </tr>

            <tr class="project-overview">
                <td class="bold">Barrier Property</td>
                <td>
                    <input type="text" class="form-control" name="barrier_property" readonly
                           value="<?php echo isset($commodity_item->barrier_property) ? new_html_entity_decode($commodity_item->barrier_property) : ''; ?>">
                </td>
            </tr>

        </tbody>
    </table>
</div>


							<div class=" row ">
								<div class="col-md-12">
									<h4 class="h4-color"><?php echo _l('internal_notes'); ?></h4>
									<hr class="hr-color">
									<h5><?php echo new_html_entity_decode($commodity_item->long_description) ; ?></h5>

								</div>

							</div>

							<div class="horizontal-scrollable-tabs preview-tabs-top">
								<div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
								<div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
								<div class="horizontal-tabs">
									<ul class="nav nav-tabs nav-tabs-horizontal mbot15" role="tablist">

										<li role="presentation" class="active">
											<a href="#child_items" aria-controls="child_items" role="tab" id="tab_child_items" data-toggle="tab">
												<?php echo _l('sub_items') ?>
											</a>
										</li>  

									</ul>
								</div>
							</div>

							<div class="tab-content col-md-12">

								<!-- child item -->
								<div role="tabpanel" class="tab-pane active" id="child_items">
									<div class="row">
										<div class="col-md-12">
											<div class="col-md-4 ">
												<?php if (has_permission('manufacturing', '', 'create') || is_admin() || has_permission('manufacturing', '', 'edit') ) { ?>

													<a href="#" id="dowload_items"  class="btn btn-warning pull-left  mr-4 button-margin-r-b hide"><?php echo _l('dowload_items'); ?></a>

												<?php } ?>
											</div>

										</div>  
										<div class="col-md-12">

											<!-- view/manage -->            
											<div class="modal bulk_actions" id="table_commodity_list_bulk_actions" tabindex="-1" role="dialog">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
														</div>
														<div class="modal-body">
															<?php if(has_permission('manufacturing','','delete') || is_admin()){ ?>
																<div class="checkbox checkbox-danger">
																	<input type="checkbox" name="mass_delete" id="mass_delete">
																	<label for="mass_delete"><?php echo _l('mass_delete'); ?></label>
																</div>
																
															<?php } ?>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>

															<?php if(has_permission('manufacturing','','delete') || is_admin()){ ?>
																<a href="#" class="btn btn-info" onclick="warehouse_delete_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
															<?php } ?>
														</div>
													</div>
													
												</div>
												
											</div>

											<!-- update multiple item -->

											<div class="modal export_item" id="table_commodity_list_export_item" tabindex="-1" role="dialog">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title"><?php echo _l('export_item'); ?></h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
														</div>
														<div class="modal-body">
															<?php if(has_permission('manufacturing','','create') || is_admin()){ ?>
																<div class="checkbox checkbox-danger">
																	<input type="checkbox" name="mass_delete" id="mass_delete">
																	<label for="mass_delete"><?php echo _l('mass_delete'); ?></label>
																</div>
																
															<?php } ?>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>

															<?php if(has_permission('manufacturing','','create') || is_admin()){ ?>
																<a href="#" class="btn btn-info" onclick="warehouse_delete_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
															<?php } ?>
														</div>
													</div>
													
												</div>
												
											</div>

											<!-- print barcode -->      
											<?php echo form_open_multipart(admin_url('warehouse/item_print_barcode'), array('id'=>'item_print_barcode')); ?>      
											<div class="modal bulk_actions" id="table_commodity_list_print_barcode" tabindex="-1" role="dialog">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h4 class="modal-title"><?php echo _l('print_barcode'); ?></h4>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
														</div>
														<div class="modal-body">
															<?php if(has_permission('manufacturing','','create') || is_admin()){ ?>

																<div class="row">
																	<div class="col-md-6">
																		<div class="form-group">
																			<div class="radio radio-primary radio-inline" >
																				<input onchange="print_barcode_option(this); return false" type="radio" id="y_opt_1_" name="select_item" value="0" checked >
																				<label for="y_opt_1_"><?php echo _l('select_all'); ?></label>
																			</div>
																		</div>
																	</div>

																	<div class="col-md-6">
																		<div class="form-group">
																			<div class="radio radio-primary radio-inline" >
																				<input onchange="print_barcode_option(this); return false" type="radio" id="y_opt_2_" name="select_item" value="1" >
																				<label for="y_opt_2_"><?php echo _l('select_item'); ?></label>
																			</div>
																		</div>
																	</div>
																</div>     

																<div class="row display-select-item hide ">
																	<div class=" col-md-12">
																		<div class="form-group">
																			<select name="item_select_print_barcode[]" id="item_select_print_barcode" class="selectpicker" data-live-search="true" multiple="true" data-width="100%" data-none-selected-text="<?php echo _l('select_item_print_barcode'); ?>">

																				<?php foreach($commodity_filter as $commodity) { ?>
																					<option value="<?php echo new_html_entity_decode($commodity['id']); ?>"><?php echo new_html_entity_decode($commodity['description']); ?></option>
																				<?php } ?>
																			</select>
																		</div>
																	</div>
																</div>
																
															<?php } ?>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>

															<?php if(has_permission('manufacturing','','create') || is_admin()){ ?>

																<button type="submit" class="btn btn-info" ><?php echo _l('confirm'); ?></button>
															<?php } ?>
														</div>
													</div>
												</div>
											</div>
											<?php echo form_close(); ?>


											<a href="#"  onclick="staff_bulk_actions(); return false;" data-toggle="modal" data-table=".table-table_commodity_list" data-target="#leads_bulk_actions" class=" hide bulk-actions-btn table-btn"><?php echo _l('bulk_actions'); ?></a>


											<a href="#"  onclick="print_barcode_bulk_actions(); return false;" data-toggle="modal" data-table=".table-table_commodity_list" data-target="#print_barcode_item" class=" hide print_barcode-bulk-actions-btn table-btn"><?php echo _l('print_barcode'); ?></a>


											<?php 
											$table_data = array(
												'<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="table_commodity_list"><label></label></div>',
												_l('_images'),
												_l('product_name'),
												_l('barcode'),
												_l('rate'),
												_l('mrp_cost'),
												_l('product_category'),
												_l('product_type'),
												_l('quantity_on_hand'),
												_l('unit_name'),                      
											);

											$cf = get_custom_fields('items',array('show_on_table'=>1));
											foreach($cf as $custom_field) {
												array_push($table_data,$custom_field['name']);
											}

											render_datatable($table_data,'table_commodity_list',
												array('customizable-table'),
												array(
													'proposal_sm' => 'proposal_sm',
													'id'=>'table-table_commodity_list',
													'data-last-order-identifier'=>'table_commodity_list',
													'data-default-order'=>get_table_last_order('table_commodity_list'),
												)); ?>
											</div>
										</div>
									</div>

								</div>                                    

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php echo form_close(); ?>

	<!-- add one commodity list sibar end -->  


	<?php echo form_hidden('commodity_id'); ?>
	<?php echo form_hidden('parent_item_filter', 'false'); ?>


	<?php init_tail(); ?>
	<?php require 'modules/manufacturing/assets/js/products/sub_commodity_list_js.php';?>

</body>
</html>

