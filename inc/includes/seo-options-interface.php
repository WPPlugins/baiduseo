<?php

 
class seo_Options_Framework_Interface {

	/**
	 * Generates the tabs that are used in the options menu
	 */
	static function optionsframework_tabs() {
		$counter = 0;
		$options = & seo_Options_Framework::_optionsframework_options();
		$menu = '';

		foreach ( $options as $value ) {
			// Heading for Navigation
			if ( $value['type'] == "heading" ) {
				$counter++;
				$class = '';
				$class = ! empty( $value['id'] ) ? $value['id'] : $value['name'];
				$class = preg_replace( '/[^a-zA-Z0-9._\-]/', '', strtolower($class) ) . '-tab';
				$menu .= '<a id="options-group-'.  $counter . '-tab" class="nav-tab ' . $class .'" title="' . esc_attr( $value['name'] ) . '" href="' . esc_attr( '#options-group-'.  $counter ) . '">' . esc_html( $value['name'] ) . '</a>';
			}
		}

		return $menu;
	}

	/**
	 * Generates the options fields that are used in the form.
	 */
	static function optionsframework_fields($option_name) {

		global $allowedtags;
		//$optionsframework_settings = get_option( 'optionsframework' );

		// Gets the unique option id
		/*if ( isset( $optionsframework_settings['id'] ) ) {
			$option_name = $optionsframework_settings['id'];
		}
		else {
			$option_name = 'optionsframework';
		};*/

		$settings = get_option($option_name);
		$options = & seo_Options_Framework::_optionsframework_options();

		$counter = 0;
		$menu = '';
		foreach ( $options as $value ) {

			$val = '';
			$select_value = '';
			$output = '';

			// Wrap all options
			if ( ( $value['type'] != "heading" ) && ( $value['type'] != "info" ) ) {

				// Keep all ids lowercase with no spaces
				$value['id'] = preg_replace('/[^a-zA-Z0-9._\-]/', '', strtolower($value['id']) );

				$id = 'section-' . $value['id'];

				$class = 'section';
				if ( isset( $value['type'] ) ) {
					$class .= ' section-' . $value['type'];
				}
				if ( isset( $value['class'] ) ) {
					$class .= ' ' . $value['class'];
				}

				$output .= '<div id="' . esc_attr( $id ) .'" class="' . esc_attr( $class ) . '">'."\n";
				if ( isset( $value['name'] ) ) {
					$output .= '<h4 class="heading">' . esc_html( $value['name'] ) . '</h4>' . "\n";
				}
				if ( $value['type'] != 'editor' ) {
					$output .= '<div class="option">' . "\n" . '<div class="controls">' . "\n";
				}
				else {
					$output .= '<div class="option">' . "\n" . '<div>' . "\n";
				}
			}


			// Set default value to $val
			if ( isset( $value['std'] ) ) {
				$val = $value['std'];
			}

			// If the option is already saved, override $val
			if ( ( $value['type'] != 'heading' ) && ( $value['type'] != 'info') ) {
				if ( isset( $settings[($value['id'])]) ) {
					$val = $settings[($value['id'])];
					// Striping slashes of non-array options
					if ( !is_array($val) ) {
						$val = stripslashes( $val );
					}
				}
			}

			// If there is a description save it for labels
			$explain_value = '';
			if ( isset( $value['desc'] ) ) {
				$explain_value = $value['desc'];
			}

			if ( has_filter( 'optionsframework_' . $value['type'] ) ) {
				$output .= apply_filters( 'optionsframework_' . $value['type'], $option_name, $value, $val );
			}


			switch ( $value['type'] ) {

			// Basic text input
			case 'text':
				$output .= '<input id="' . esc_attr( $value['id'] ) . '" class="of-input" name="' . esc_attr( $option_name . '[' . $value['id'] . ']' ) . '" type="text" value="' . esc_attr( $val ) . '" />';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Password input
			case 'password':
				$output .= '<input id="' . esc_attr( $value['id'] ) . '" class="of-input" name="' . esc_attr( $option_name . '[' . $value['id'] . ']' ) . '" type="password" value="' . esc_attr( $val ) . '" />';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Textarea
			case 'textarea':
				$rows = '8';

				if ( isset( $value['settings']['rows'] ) ) {
					$custom_rows = $value['settings']['rows'];
					if ( is_numeric( $custom_rows ) ) {
						$rows = $custom_rows;
					}
				}

				$val = stripslashes( $val );
				$output .= '<textarea id="' . esc_attr( $value['id'] ) . '" class="of-input" name="' . esc_attr( $option_name . '[' . $value['id'] . ']' ) . '" rows="' . $rows . '">' . esc_textarea( $val ) . '</textarea>';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Select Box
			case 'select':
				$output .= '<select class="of-input" name="' . esc_attr( $option_name . '[' . $value['id'] . ']' ) . '" id="' . esc_attr( $value['id'] ) . '">';

				foreach ($value['options'] as $key => $option ) {
					$output .= '<option'. selected( $val, $key, false ) .' value="' . esc_attr( $key ) . '">' . esc_html( $option ) . '</option>';
				}
				$output .= '</select>';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;


			// Radio Box
			case "radio":
				$name = $value['att'] .'['. $value['id'] .']';
				
				foreach ($value['options'] as $key => $option) {
					$id = $option_name . '-' . $value['id'] .'-'. $key;
					$output .= '<input class="of-input of-radio" type="radio" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="'. esc_attr( $key ) . '" '.checked( $val, $key, false) .' /><label for="' . esc_attr( $id ) . '">' . esc_html( $option ) . '</label>';
				}
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Image Selectors
			case "images":
				$name = $option_name .'['. $value['id'] .']';
				foreach ( $value['options'] as $key => $option ) {
					$selected = '';
					if ( $val != '' && ($val == $key) ) {
						$selected = ' of-radio-img-selected';
					}
					$output .= '<input type="radio" id="' . esc_attr( $value['id'] .'_'. $key) . '" class="of-radio-img-radio" value="' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" '. checked( $val, $key, false ) .' />';
					$output .= '<div class="of-radio-img-label">' . esc_html( $key ) . '</div>';
					$output .= '<img src="' . esc_url( $option ) . '" alt="' . $option .'" class="of-radio-img-img' . $selected .'" onclick="document.getElementById(\''. esc_attr($value['id'] .'_'. $key) .'\').checked=true;" />';
				}
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Checkbox
			case "checkbox":
				$output .= '<input id="' . esc_attr( $value['id'] ) . '" class="checkbox of-input" type="checkbox" name="' . esc_attr( $option_name . '[' . $value['id'] . ']' ) . '" '. checked( $val, 1, false) .' />';
				$output .= '<label class="explain" for="' . esc_attr( $value['id'] ) . '">' . wp_kses( $explain_value, $allowedtags) . '</label>';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Multicheck
			case "multicheck":
				foreach ($value['options'] as $key => $option) {
					$checked = '';
					$label = $option;
					$option = preg_replace('/[^a-zA-Z0-9._\-]/', '', strtolower($key));

					$id = $option_name . '-' . $value['id'] . '-'. $option;
					$name = $option_name . '[' . $value['id'] . '][' . $option .']';

					if ( isset($val[$option]) ) {
						$checked = checked($val[$option], 1, false);
					}

					$output .= '<input id="' . esc_attr( $id ) . '" class="checkbox of-input" type="checkbox" name="' . esc_attr( $name ) . '" ' . $checked . ' /><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
				}
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Multimenu
			case "multimenu":
				$all_taxonomies = get_taxonomies(array('meta_box_cb'=>'post_categories_meta_box'),'objects');
				foreach ($all_taxonomies as $tk => $tax) {
					if(!empty($tax->object_type)){
						$tax_post_type[$tax->name] = $tax->object_type[0];
						$taxonomies[] = $tax->name;
					}
				}
				$arg = array(
				       'child_of'      => 0,
				       'parent'        => '',
				       'orderby'       => 'name',
				       'order'         => 'ASC',
				       'hide_empty'    => 1,
				       'hierarchical'  => 1,
				       'exclude'       => '',
				       'include'       => '',
				       'number'        => '',
				       'taxonomy'      => $taxonomies,
				       'pad_counts'    => false 
			          );
			    $categories = get_categories($arg);
			    //print_r($categories);
				if(empty($val))
					$val = array();
				//print_r($val);
    			$menu_event = qqoq_menu_event();
				foreach ($value['options'] as $key => $option) {
					$output .= '<div class="qqoq_wechat_input">';

					$output .= '<div class="qqoq_wechat_input_l div_parent">';
					$output .= '<label>';
					$output .= $option['name'];
					$output .= '<input class="of-input" name="' . esc_attr( $option_name . '[' . $option['id'] . '][name]' ) . '" type="text" value="' . esc_attr( $val[$key]['name'] ) . '" />';
					$output .= '</label>';

					$output .= '<label>';
					$output .= '菜单事件';
					$output .= '<select class="qqoq_wechat_input_select" name="' . esc_attr( $option_name . '[' . $option['id'] . '][event]' ) . '">';
						$output .= '<option value="">选择菜单事件</option>';
						if(is_array($menu_event) && !empty($menu_event)){
							foreach ($menu_event as $mkey => $mval) {
								$output .= '<option '.selected($val[$key]['event'], $mkey, false).' value="'.$mkey.'">'.$mval['name'].'</option>';
							}
						}
					$output .= '</select>';
					$output .= '</label>';

					//URL
					if($val[$key]['event'] == 'url')
						$display = 'style="display:block;"';
					else
						$display = 'style="display:none;"';
					$output .= '<label class="qqoq_wechat_input_url" '.$display.'>';
					$output .= '链接URL（必须包含http://）';
					$output .= '<input class="of-input" name="' . esc_attr( $option_name . '[' . $option['id'] . '][url]' ) . '" type="text" value="' . esc_attr( $val[$key]['url'] ) . '" />';
					$output .= '</label>';

					//category
					if($val[$key]['event'] == 'category')
						$display_cat = 'style="display:block;"';
					else
						$display_cat = 'style="display:none;"';
					$output .= '<label class="qqoq_wechat_input_category" '.$display_cat.'>';
					$output .= '文章分类';
					$output .= '<select class="w_category_select" name="' . esc_attr( $option_name . '[' . $option['id'] . '][category]' ) . '">';
						$output .= '<option value="">选择文章分类</option>';
						if(is_array($categories) && !empty($categories)){
							foreach ($categories as $ckey => $cval) {
								$output .= '<option data-tax="'.$cval->taxonomy.'" data-type="'.$tax_post_type[$cval->taxonomy].'" '.selected($val[$key]['category'], $cval->term_id, false).' value="'.$cval->term_id.'">'.$cval->name.'</option>';
							}
						}
					$output .= '</select>';	
					$output .= '<input class="w_post_type" type="hidden" name="' . esc_attr( $option_name . '[' . $option['id'] . '][post_type]' ) . '" value="'.$val[$key]['post_type'].'">';
					$output .= '<input class="w_taxonomy" type="hidden" name="' . esc_attr( $option_name . '[' . $option['id'] . '][taxonomy]' ) . '" value="'.$val[$key]['taxonomy'].'">';
					$output .= '</label>';
					//多客服
					if($val[$key]['event'] == 'service')
						$display_kf = 'style="display:block;"';
					else
						$display_kf = 'style="display:none;"';
					$output .= '<label class="qqoq_wechat_input_service" '.$display_kf.'>';
					$output .= '接入客服';
						$output .= '<select class="w_category_select" name="' . esc_attr( $option_name . '[' . $option['id'] . '][service]' ) . '">';
							$output .= '<option value="">自动接入随机客服</option>';
							$weObj = new Wechat(qqoq_wechat_options());
							$kf_list = $weObj->getCustomServiceKFlist();
							if(!empty($kf_list) && isset($kf_list['kf_list'])){
								foreach ($kf_list['kf_list'] as $kf_k => $kf_v) {
									$output .= '<option '.selected($val[$key]['service'], $kf_v["kf_id"], false).' value="'.$kf_v["kf_id"].'">'.$kf_v["kf_nick"].'</option>';
								}
							}
						$output .= '</select>';
					$output .= '</label>';

					$output .= '</div>';

					$output .= '<div class="qqoq_wechat_input_b" data-id="'.$option['id'].'">';
						$output .= '<div class="qqoq_wechat_input_b_a"><a href="javascript:;" class="add_sub_menu">+增加子菜单</a></div>';
						//START
						if(isset($val[$key]['submenu']) && !empty($val[$key]['submenu'])){
							$tt = 0;
							foreach ($val[$key]['submenu'] as $subv) {
								$output .= '<div class="qqoq_wechat_input_b_b div_parent">';

									$output .= '<a class="remove-image" href="javascript:;">删除</a>';
									$output .= '<label class="w189">';
									$output .= '子菜单名称';
									$output .= '<input class="of-input" name="' . esc_attr( $option_name . '[' . $option['id'] . '][submenu]['.$tt.'][name]' ) . '" type="text" value="' . esc_attr( $subv['name'] ) . '" />';
									$output .= '</label>';

									$output .= '<label>';
									$output .= '菜单事件';
									$output .= '<select class="qqoq_wechat_input_select" name="' . esc_attr( $option_name . '[' . $option['id'] . '][submenu]['.$tt.'][event]' ) . '">';
										$output .= '<option value="">选择菜单事件</option>';
										if(is_array($menu_event) && !empty($menu_event)){
											foreach ($menu_event as $mkey1 => $mval1) {
												$output .= '<option '.selected($subv['event'], $mkey1, false).' value="'.$mkey1.'">'.$mval1['name'].'</option>';
											}
										}
									$output .= '</select>';
									$output .= '</label>';
									if($subv['event'] == 'url')
										$display1 = 'style="display:block;"';
									else
										$display1 = 'style="display:none;"';
									$output .= '<label class="qqoq_wechat_input_url" '.$display1.'>';
									$output .= '链接URL（必须包含http://）';
									$output .= '<input class="of-input" name="' . esc_attr( $option_name . '[' . $option['id'] . '][submenu]['.$tt.'][url]' ) . '" type="text" value="' . esc_attr( $subv['url'] ) . '" />';
									$output .= '</label>';

									//category
									if($subv['event'] == 'category')
										$display_cat1 = 'style="display:block;"';
									else
										$display_cat1 = 'style="display:none;"';
									$output .= '<label class="qqoq_wechat_input_category" '.$display_cat1.'>';
									$output .= '文章分类';
									$output .= '<select class="w_category_select" name="' . esc_attr( $option_name . '[' . $option['id'] . '][submenu]['.$tt.'][category]' ) . '">';
										$output .= '<option value="">选择文章分类</option>';
										if(is_array($categories) && !empty($categories)){
											foreach ($categories as $ckey => $cval1) {
												$output .= '<option data-tax="'.$cval1->taxonomy.'" data-type="'.$tax_post_type[$cval1->taxonomy].'" '.selected($subv['category'], $cval1->term_id, false).' value="'.$cval1->term_id.'">'.$cval1->name.'</option>';
											}
										}
									$output .= '</select>';	
									$output .= '<input class="w_post_type" type="hidden" name="' . esc_attr( $option_name . '[' . $option['id'] . '][submenu]['.$tt.'][post_type]' ) . '" value="'.$subv['post_type'].'">';
									$output .= '<input class="w_taxonomy" type="hidden" name="' . esc_attr( $option_name . '[' . $option['id'] . '][submenu]['.$tt.'][taxonomy]' ) . '" value="'.$subv['taxonomy'].'">';
									$output .= '</label>';

									//多客服
									if($subv['event'] == 'service')
										$display_kf1 = 'style="display:block;"';
									else
										$display_kf1 = 'style="display:none;"';
									$output .= '<label class="qqoq_wechat_input_service" '.$display_kf1.'>';
									$output .= '接入客服';
										$output .= '<select class="w_category_select" name="' . esc_attr( $option_name . '[' . $option['id'] . '][submenu]['.$tt.'][service]' ) . '">';
											$output .= '<option value="">自动接入随机客服</option>';
											if(!empty($kf_list) && isset($kf_list['kf_list'])){
												foreach ($kf_list['kf_list'] as $kf_k1 => $kf_v1) {
													$output .= '<option '.selected($subv['service'], $kf_v1["kf_id"], false).' value="'.$kf_v1["kf_id"].'">'.$kf_v1["kf_nick"].'</option>';
												}
											}
										$output .= '</select>';
									$output .= '</label>';

								$output .= '</div>';
								$tt++;
							}
						}
						//END
					$output .= '</div>';

					$output .= '</div>';

				}
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Color picker
			case "color":
				$default_color = '';
				if ( isset($value['std']) ) {
					if ( $val !=  $value['std'] )
						$default_color = ' data-default-color="' .$value['std'] . '" ';
				}
				$output .= '<input name="' . esc_attr( $option_name . '[' . $value['id'] . ']' ) . '" id="' . esc_attr( $value['id'] ) . '" class="of-color"  type="text" value="' . esc_attr( $val ) . '"' . $default_color .' />';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Uploader
			case "upload":
				$output .= QQOQ_Options_Framework_Media_Uploader::optionsframework_uploader( $value['id'], $val, null );
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Typography
			case 'typography':

				unset( $font_size, $font_style, $font_face, $font_color );

				$typography_defaults = array(
					'size' => '',
					'face' => '',
					'style' => '',
					'color' => ''
				);

				$typography_stored = wp_parse_args( $val, $typography_defaults );

				$typography_options = array(
					'sizes' => qqoq_recognized_font_sizes(),
					'faces' => qqoq_recognized_font_faces(),
					'styles' => qqoq_recognized_font_styles(),
					'color' => true
				);

				if ( isset( $value['options'] ) ) {
					$typography_options = wp_parse_args( $value['options'], $typography_options );
				}

				// Font Size
				if ( $typography_options['sizes'] ) {
					$font_size = '<select class="of-typography of-typography-size" name="' . esc_attr( $option_name . '[' . $value['id'] . '][size]' ) . '" id="' . esc_attr( $value['id'] . '_size' ) . '">';
					$sizes = $typography_options['sizes'];
					foreach ( $sizes as $i ) {
						$size = $i . 'px';
						$font_size .= '<option value="' . esc_attr( $size ) . '" ' . selected( $typography_stored['size'], $size, false ) . '>' . esc_html( $size ) . '</option>';
					}
					$font_size .= '</select>';
				}

				// Font Face
				if ( $typography_options['faces'] ) {
					$font_face = '<select class="of-typography of-typography-face" name="' . esc_attr( $option_name . '[' . $value['id'] . '][face]' ) . '" id="' . esc_attr( $value['id'] . '_face' ) . '">';
					$faces = $typography_options['faces'];
					foreach ( $faces as $key => $face ) {
						$font_face .= '<option value="' . esc_attr( $key ) . '" ' . selected( $typography_stored['face'], $key, false ) . '>' . esc_html( $face ) . '</option>';
					}
					$font_face .= '</select>';
				}

				// Font Styles
				if ( $typography_options['styles'] ) {
					$font_style = '<select class="of-typography of-typography-style" name="'.$option_name.'['.$value['id'].'][style]" id="'. $value['id'].'_style">';
					$styles = $typography_options['styles'];
					foreach ( $styles as $key => $style ) {
						$font_style .= '<option value="' . esc_attr( $key ) . '" ' . selected( $typography_stored['style'], $key, false ) . '>'. $style .'</option>';
					}
					$font_style .= '</select>';
				}

				// Font Color
				if ( $typography_options['color'] ) {
					$default_color = '';
					if ( isset($value['std']['color']) ) {
						if ( $val !=  $value['std']['color'] )
							$default_color = ' data-default-color="' .$value['std']['color'] . '" ';
					}
					$font_color = '<input name="' . esc_attr( $option_name . '[' . $value['id'] . '][color]' ) . '" id="' . esc_attr( $value['id'] . '_color' ) . '" class="of-color of-typography-color  type="text" value="' . esc_attr( $typography_stored['color'] ) . '"' . $default_color .' />';
				}

				// Allow modification/injection of typography fields
				$typography_fields = compact( 'font_size', 'font_face', 'font_style', 'font_color' );
				$typography_fields = apply_filters( 'qqoq_typography_fields', $typography_fields, $typography_stored, $option_name, $value );
				$output .= implode( '', $typography_fields );
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Background
			case 'background':

				$background = $val;

				// Background Color
				$default_color = '';
				if ( isset( $value['std']['color'] ) ) {
					if ( $val !=  $value['std']['color'] )
						$default_color = ' data-default-color="' .$value['std']['color'] . '" ';
				}
				$output .= '<input name="' . esc_attr( $option_name . '[' . $value['id'] . '][color]' ) . '" id="' . esc_attr( $value['id'] . '_color' ) . '" class="of-color of-background-color"  type="text" value="' . esc_attr( $background['color'] ) . '"' . $default_color .' />';

				// Background Image
				if ( !isset($background['image']) ) {
					$background['image'] = '';
				}

				$output .= QQOQ_Options_Framework_Media_Uploader::optionsframework_uploader( $value['id'], $background['image'], null, esc_attr( $option_name . '[' . $value['id'] . '][image]' ) );

				$class = 'of-background-properties';
				if ( '' == $background['image'] ) {
					$class .= ' hide';
				}
				$output .= '<div class="' . esc_attr( $class ) . '">';

				// Background Repeat
				$output .= '<select class="of-background of-background-repeat" name="' . esc_attr( $option_name . '[' . $value['id'] . '][repeat]'  ) . '" id="' . esc_attr( $value['id'] . '_repeat' ) . '">';
				$repeats = qqoq_recognized_background_repeat();

				foreach ($repeats as $key => $repeat) {
					$output .= '<option value="' . esc_attr( $key ) . '" ' . selected( $background['repeat'], $key, false ) . '>'. esc_html( $repeat ) . '</option>';
				}
				$output .= '</select>';

				// Background Position
				$output .= '<select class="of-background of-background-position" name="' . esc_attr( $option_name . '[' . $value['id'] . '][position]' ) . '" id="' . esc_attr( $value['id'] . '_position' ) . '">';
				$positions = qqoq_recognized_background_position();

				foreach ($positions as $key=>$position) {
					$output .= '<option value="' . esc_attr( $key ) . '" ' . selected( $background['position'], $key, false ) . '>'. esc_html( $position ) . '</option>';
				}
				$output .= '</select>';

				// Background Attachment
				$output .= '<select class="of-background of-background-attachment" name="' . esc_attr( $option_name . '[' . $value['id'] . '][attachment]' ) . '" id="' . esc_attr( $value['id'] . '_attachment' ) . '">';
				$attachments = qqoq_recognized_background_attachment();

				foreach ($attachments as $key => $attachment) {
					$output .= '<option value="' . esc_attr( $key ) . '" ' . selected( $background['attachment'], $key, false ) . '>' . esc_html( $attachment ) . '</option>';
				}
				$output .= '</select>';
				$output .= '</div>';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Editor
			case 'editor':
				$output .= '<div class="explain">' . wp_kses( $explain_value, $allowedtags ) . '</div>'."\n";
				echo $output;
				$textarea_name = esc_attr( $option_name . '[' . $value['id'] . ']' );
				$default_editor_settings = array(
					'textarea_name' => $textarea_name,
					'media_buttons' => false,
					'tinymce' => array( 'plugins' => 'wordpress' )
				);
				$editor_settings = array();
				if ( isset( $value['settings'] ) ) {
					$editor_settings = $value['settings'];
				}
				$editor_settings = array_merge( $default_editor_settings, $editor_settings );
				wp_editor( $val, $value['id'], $editor_settings );
				$output = '';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Info
			case "info":
				$id = '';
				$class = 'section';
				if ( isset( $value['id'] ) ) {
					$id = 'id="' . esc_attr( $value['id'] ) . '" ';
				}
				if ( isset( $value['type'] ) ) {
					$class .= ' section-' . $value['type'];
				}
				if ( isset( $value['class'] ) ) {
					$class .= ' ' . $value['class'];
				}

				$output .= '<div ' . $id . 'class="' . esc_attr( $class ) . '">' . "\n";
				if ( isset($value['name']) ) {
					if(isset($value['a_add'])&& ($value['a_add']==1)){
					$output .= '<h4 class="heading">' .  $value['name']  . '</h4>' . "\n";

					}else{
					$output .= '<h4 class="heading">' . esc_html( $value['name'] ) . '</h4>' . "\n";

					}
				}
				if ( isset( $value['desc'] ) ) {
					$output .= $value['desc'] . "\n";
				}
				$output .= '</div>' . "\n";
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;

			// Heading for Navigation
			case "heading":
				$counter++;
				if ( $counter >= 2 ) {
					$output .= '</div>'."\n";
				}
				$class = '';
				$class = ! empty( $value['id'] ) ? $value['id'] : $value['name'];
				$class = preg_replace('/[^a-zA-Z0-9._\-]/', '', strtolower($class) );
				$output .= '<div id="options-group-' . $counter . '" class="group ' . $class . '">';

				$output .= '<h3>' . esc_html( $value['name'] ) . '</h3>' . "\n";
				$output .='<form action="" method="post">';
				$output .=settings_fields( $option_name ); 
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;
			case 'table_two':

				$output.='<div style="width:45%;float:left"><h2>已收录</h2><table border="1" cellpadding="0" cellspacing="0" >
							<tr>
								<th>序号</th>
								<th>链接</th>
							
								<th>发布时间</th>
							</tr>';
				$nums =0;
				foreach($value['key'] as $key=>$val){
					$nums++;
					$output.='<tr>
							<td>'.$nums.'</td>
						<td><a href="'.get_permalink(get_post($val['ID'])).'" target="_blank">'.get_permalink(get_post($val['ID'])).'</a></td>
						
						<td>'.$val['post_date_gmt'].'</td>
					</tr>';
				}
				$output.='</table>';
			
				$output .= "<div>
					<ul class='pagenate'>";
					for($i=1;$i<=$value['count'];$i++){
						if($i==$value['page']){
							$output .="<li class='active'>{$i}</li>";

						}else{
							$output .="<li><a href='".admin_url( 'admin.php?page=seo&ysl_page='.($i-1) )."'>{$i}</a></li>";

						}
					}

					$output .= "</ul></div><style>
						.pagenate li{
							float:left;
							border:1px solid #ccc;
							padding:10px 20px
						}
						.pagenate li.active{
							background:#00a0d2;
							color:#fff;
						}
					</style></div>";
						$output.='<div style="width:45%;float:left;margin-right:20px"><h2>未收录</h2><table border="1" cellpadding="0" cellspacing="0" >
							<tr>
								<th>序号</th>
								<th>链接</th>
								<th>发布时间</th>
							</tr>';
				$num =0;
				foreach($value['keys'] as $key=>$val){
					$num++;
					$output.='<tr>
						<td>'.$num.'</td>
						<td><a href="'.get_permalink(get_post($val['ID'])).'" target="_blank">'.get_permalink(get_post($val['ID'])).'</a></td>
						
						<td>'.$val['post_date_gmt'].'</td>
					</tr>';
				}
				$output.='</table>';
				$output .= "<div>
					<ul class='pagenate'>";
					for($i=1;$i<=$value['count_wsl'];$i++){
						if($i==$value['page_wsl']){
							$output .="<li class='active'>{$i}</li>";

						}else{
							$output .="<li><a href='".admin_url( 'admin.php?page=seo&wsl_page='.($i-1) )."'>{$i}</a></li>";

						}
					}

					$output .= "</ul></div><style>
						.pagenate li{
							float:left;
							border:1px solid #ccc;
							padding:10px 20px
						}
						.pagenate li.active{
							background:#00a0d2;
							color:#fff;
						}
					</style></div>";
				break;
			case 'table':

				$output.='<table border="1" cellpadding="0" cellspacing="0" width="500" >
							<tr>
								<th>推送时间</th>
								<th>推送链接</th>
							</tr>';

				foreach($value['key'] as $key=>$val){
					$output.='<tr>
						<td style="padding:5px 10px">'.$val['time'].'</td>
						<td>'.$val['link'].'</td>
					</tr>';
				}
				$output.='</table>';
				$output .= "<div>
					<ul class='pagenate'>";
					for($i=1;$i<=$value['count'];$i++){
						if($i==$value['page']){
							$output .="<li class='active'>{$i}</li>";

						}else{
							$output .="<li><a href='".admin_url( 'admin.php?page=seo&day_page='.($i-1) )."'>{$i}</a></li>";

						}
					}

					$output .= "</ul></div><style>
						.pagenate li{
							float:left;
							border:1px solid #ccc;
							padding:10px 20px
						}
						.pagenate li.active{
							background:#00a0d2;
							color:#fff;
						}
					</style>";
				break;
			case 'btn':
				$output .='<div style="height:80px;border-top:1px solid #000;line-height:80px;border-bottom:1px solid #000;"><a style="border:1px solid #ccc;padding:5px 10px;" href="'.$value['href'].'" class="'.$value['class_name'].'">'.$value['std'].'</a></div>';
				break;
			case 'btn1':
				$output .='<div style="height:80px;border-top:1px solid #000;line-height:80px;border-bottom:1px solid #000;">';
				foreach($value['std'] as $key=>$val){
					$output .='<a style="border:1px solid #ccc;padding:5px 10px;margin-right:10px" href="'.$value['href'][$key].'" class="'.$value['class_name'][$key].'">'.$val.'</a>';
				}
				$output .='</div>';
				break;
			case 'hidden':
				$output .= '<input id="' . esc_attr( $value['id'] ) . '" class="of-input" name="' . esc_attr( $option_name . '[' . $value['id'] . ']' ) . '" type="hidden" value="' . esc_attr( $val ) . '" />';
				if($value['form'] == 'end'){
					$output .= '<div id="optionsframework-submit">
					<input type="submit" class="button-primary" name="update" value="保存选项"/>
					<div class="clear"></div>
				</div>
				</form>	';
				}
				break;
			case 'js':
				$output .=$value['script'];
				break;
			case 'div':
				$output .='<div style="width:'.$value['width'].';min-height:'.$value['min-height'].';border:'.$value['border'].';display:'.$value['display'].'" class="'.$value['class_name'].'"></div>';
				break;		
			}

			if ( ( $value['type'] != "heading" ) && ( $value['type'] != "info" ) ) {
				$output .= '</div>';
				if ( ( $value['type'] != "checkbox" ) && ( $value['type'] != "editor" ) ) {
					$output .= '<div class="explain">' . wp_kses( $explain_value, $allowedtags) . '</div>'."\n";
				}
				$output .= '</div></div>'."\n";
			}

			echo $output;
		}

		// Outputs closing div if there tabs
	    if ( seo_Options_Framework_Interface::optionsframework_tabs() != '' ) {
			echo '</div>';
		}
	}

}