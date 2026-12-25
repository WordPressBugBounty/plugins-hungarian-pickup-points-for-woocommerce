<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

//Per-parcel fields for multi-parcel labels, one template for each carrier that supports it(see VP_Woo_Pont_Labels::get_parcel_fields())
$parcel_fields = $this->get_parcel_fields($order);
if(empty($parcel_fields)) {
	return;
}

$parcel_packaging_types = get_option('vp_woo_pont_packagings');
$parcel_package_size = $this->get_package_size($order);
$parcel_currency_symbol = get_woocommerce_currency_symbol($order->get_currency());

?>
<li class="vp-woo-pont-parcels" style="display:none" data-total-weight="<?php echo esc_attr(VP_Woo_Pont_Helpers::get_package_weight_in_gramms($order)); ?>" data-total-value="<?php echo esc_attr($order->get_total()); ?>">
	<label><?php esc_html_e('Packages', 'vp-woo-pont'); ?></label>
	<ul class="vp-woo-pont-parcels-list"></ul>

	<?php foreach ($parcel_fields as $parcel_carrier => $parcel_settings): ?>
		<?php
		$fields = isset($parcel_settings['fields']) ? (array) $parcel_settings['fields'] : array('weight');
		$weight_unit = (isset($parcel_settings['weight_unit']) && $parcel_settings['weight_unit'] == 'kg') ? 'kg' : 'g';
		$js_settings = array(
			'min_count' => isset($parcel_settings['min_count']) ? max(1, intval($parcel_settings['min_count'])) : 2,
			'fields' => array_values($fields),
			'weight_unit' => $weight_unit,
			'replaces' => isset($parcel_settings['replaces']) ? array_values((array) $parcel_settings['replaces']) : array(),
			'default_size' => (!empty($parcel_settings['default_size'])) ? $parcel_package_size : array(),
		);
		?>
		<template class="vp-woo-pont-parcel-template" data-provider="<?php echo esc_attr($parcel_carrier); ?>" data-settings="<?php echo esc_attr(wp_json_encode($js_settings)); ?>">
			<li class="vp-woo-pont-parcel">
				<?php /* translators: %d: number of the parcel, 1, 2, 3... */ ?>
				<strong class="vp-woo-pont-parcel-title" data-title="<?php echo esc_attr__('%d. package', 'vp-woo-pont'); ?>"></strong>

				<div class="vp-woo-pont-parcel-main-fields">
					<?php if(in_array('weight', $fields)): ?>
						<div class="vp-woo-pont-parcel-unit">
							<input type="text" data-parcel-field="weight" inputmode="decimal" placeholder="<?php esc_attr_e('Weight', 'vp-woo-pont'); ?>" title="<?php esc_attr_e('Weight', 'vp-woo-pont'); ?>" value="" />
							<span><?php echo esc_html($weight_unit); ?></span>
						</div>
					<?php endif; ?>

					<?php if(in_array('value', $fields)): ?>
						<div class="vp-woo-pont-parcel-unit">
							<input type="text" data-parcel-field="value" inputmode="decimal" placeholder="<?php esc_attr_e('Value', 'vp-woo-pont'); ?>" title="<?php esc_attr_e('Value', 'vp-woo-pont'); ?>" value="" />
							<span><?php echo esc_html($parcel_currency_symbol); ?></span>
						</div>
					<?php endif; ?>

					<?php if(in_array('type', $fields) && !empty($parcel_settings['types'])): ?>
						<div class="vp-woo-pont-parcel-unit">
							<select data-parcel-field="type" title="<?php esc_attr_e('Package type', 'vp-woo-pont'); ?>">
								<?php foreach ($parcel_settings['types'] as $type_id => $type_name): ?>
									<option value="<?php echo esc_attr($type_id); ?>" <?php selected((string) $type_id, isset($parcel_settings['default_type']) ? (string) $parcel_settings['default_type'] : ''); ?>><?php echo esc_html($type_name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					<?php endif; ?>
				</div>

				<?php if(in_array('contents', $fields)): ?>
					<div class="vp-woo-pont-parcel-unit">
						<input type="text" data-parcel-field="contents" placeholder="<?php esc_attr_e('Package contents', 'vp-woo-pont'); ?>" value="<?php echo esc_attr(isset($parcel_settings['default_contents']) ? $parcel_settings['default_contents'] : ''); ?>" />
					</div>
				<?php endif; ?>

				<?php if(in_array('size', $fields)): ?>
					<div class="vp-woo-pont-parcel-package-size">
						<?php
						$dimensions = array(
							'length' => array(__('Length', 'vp-woo-pont'), _x('L', 'Package length, short', 'vp-woo-pont')),
							'width' => array(__('Width', 'vp-woo-pont'), _x('W', 'Package width, short', 'vp-woo-pont')),
							'height' => array(__('Height', 'vp-woo-pont'), _x('H', 'Package height, short', 'vp-woo-pont')),
						);
						?>
						<?php foreach ($dimensions as $dimension => $dimension_labels): ?>
							<div class="vp-woo-pont-parcel-unit">
								<input type="text" data-parcel-field="<?php echo esc_attr($dimension); ?>" inputmode="numeric" placeholder="<?php echo esc_attr($dimension_labels[1]); ?>" title="<?php echo esc_attr($dimension_labels[0]); ?>" value="" />
								<span>cm</span>
							</div>
						<?php endforeach; ?>
						<?php if($parcel_packaging_types): ?>
							<a href="#" class="vp-woo-pont-parcel-boxes-btn" title="<?php esc_attr_e('Csomagolás', 'vp-woo-pont'); ?>">
								<span class="dashicons dashicons-archive"></span>
							</a>
						<?php endif; ?>
					</div>
					<?php if($parcel_packaging_types): ?>
						<ul class="vp-woo-pont-parcel-packaging-types" style="display: none;">
							<?php foreach ( $parcel_packaging_types as $packaging_type ): ?>
								<li>
									<label>
										<input type="radio" data-length="<?php echo esc_attr($packaging_type['length']); ?>" data-width="<?php echo esc_attr($packaging_type['width']); ?>" data-height="<?php echo esc_attr($packaging_type['height']); ?>" value="<?php echo esc_attr($packaging_type['sku']); ?>">
										<?php echo esc_html($packaging_type['name']); ?>
										<small><?php echo esc_html($packaging_type['length']); ?>x<?php echo esc_html($packaging_type['width']); ?>x<?php echo esc_html($packaging_type['height']); ?>cm</small>
									</label>
								</li>
							<?php endforeach; ?>
							<li>
								<label>
									<input type="radio" value="custom">
									<?php esc_html_e('Custom packaging', 'vp-woo-pont'); ?>
								</label>
							</li>
						</ul>
					<?php endif; ?>
				<?php endif; ?>

				<?php if(in_array('services', $fields) && !empty($parcel_settings['services'])): ?>
					<ul class="vp-woo-pont-parcel-services">
						<?php foreach ($parcel_settings['services'] as $service_id => $service): ?>
							<li>
								<label>
									<input type="checkbox" data-parcel-field="services" value="<?php echo esc_attr($service_id); ?>" <?php checked(in_array($service_id, isset($parcel_settings['default_services']) ? (array) $parcel_settings['default_services'] : array())); ?> />
									<span><?php echo esc_html__($service, 'vp-woo-pont'); // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- Translates the service labels. ?></span>
								</label>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</li>
		</template>
	<?php endforeach; ?>
</li>
