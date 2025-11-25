<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
if (session_status() === PHP_SESSION_NONE) {
  //  session_start();
}


require_once plugin_dir_path( dirname(__FILE__) ) . 'forms/inc/form-data-insert.php';

/**
 * Shortcode to display a multi-step form for SEO professionals.
 *
 * @return string HTML output of the multi-step form.
 */
function prof_multi_step_form_shortcode() {
	ob_start();

	$steps = [
		1 => 'prof-about.php',
		2 => 'prof-expertise.php',
		3 => 'prof-worktype.php',
		4 => 'prof-review.php'
	];
	$step_titles = [
		1 => 'About you',
		2 => 'Your SEO Expertise',
		3 => 'Work Mode',
		4 => 'Review & Publish'
	];

	$current_step = isset($_POST['step']) ? (int) $_POST['step'] : 1;
	$total_steps = count($steps);

	if ( ! array_key_exists( $current_step, $steps ) ) {
		$current_step = 1;
	}

	$step_file = plugin_dir_path(__FILE__) . 'templates/' . $steps[$current_step];
	?>
	<div id="loader">
		<div class="spin-loader"></div>
	</div>
	<div id="multiStepWrapper">
		<div class="container">
		<div class="step-header">
			<?php foreach ($step_titles as $step => $label): ?>
				<?php
					$classes = 'step-tab';
					if ($step == $current_step) $classes .= ' active';
					elseif ($step < $current_step) $classes .= ' completed';
				?>
				<div class="<?= $classes ?>">
					<div class="step-tab-inner">
						<span class="step-count"><?php if ($step < $current_step): ?>
							<img src="<?= plugin_dir_url(dirname(__FILE__)) . 'assets/images/checkmark.svg'; ?>" alt="Completed" class="step-check">
						<?php endif; ?><?= $step ?></span>
						<span class="step-label"><?= $label ?></span>
						
					</div>
				</div>
			<?php endforeach; ?>
		</div>
			<div class="registration-wrapper">
				<div class="reg-left">
					<img src="<?= plugin_dir_url( dirname( __FILE__ ) ) . 'assets/images/registration-img.png'; ?>" alt="registration Professionals" class="reg-image">
				</div>
				<div class="reg-form">
					<form id="multiStepForm" method="post" enctype="multipart/form-data">
						<input type="hidden" name="action" value="prof_next_step">
						<input type="hidden" name="step" value="<?= $current_step?>">
						<div class="form-step-content">
							<?php include $step_file; ?>
						</div>

						<div class="form-actions">
						<div class="step-indicator">Step <?= $current_step ?> of <?= count($steps) ?></div>
							<?php if ($current_step > 1): ?>
								<a href="#" class="button back-button" data-step="<?= $current_step - 1 ?>">Back</a>
							<?php endif; ?>
							<?php if ($current_step < $total_steps): ?>
								<button type="submit" class="button primary">
								Next
								<svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none"><path d="M0.48346 6.00684L11.5817 5.98569M11.5817 5.98569L7.31568 1.12286M11.5817 5.98569L7.36763 10.4808" stroke="#F2F3E8" stroke-width="0.923077"></path></svg>	
								</button>
							<?php else: ?>
								<button type="submit" class="button primary">Submit</button>
							<?php endif; ?>
						</div>
					</form>
					<div class="success_message" style="display:none;"></div>
				</div>
			</div>
		</div>
	</div>
	<script>
		jQuery(document).ready(function($) {
			$(document).on('submit', '#multiStepForm', function(e) {
				e.preventDefault();
				$('#loader').css('display', 'flex');
				let form = $(this);
				let valid = true;
				
                 let firstInvalid = null;
				let currentStep = parseInt(form.find('[name="step"]').val());

				form.find('[data-require="required"]').each(function() {
					if (!$(this).val().trim()) {
						$(this).addClass('error');
						$('#loader').hide();
						valid = false;
					} else {
						$(this).removeClass('error');
					}
				});
				
				 const maxFileSize = 500 * 1024; // 500KB

                form.find('[data-require="required"]').each(function() {
                    let fieldType = $(this).data('type');
                    let fieldName = $(this).data('name');

                    // Default validation for normal fields (text, email, file, select, textarea)
                    if (!fieldType) {
                        if (!$(this).val() || !$(this).val().trim()) {
                            $(this).addClass('error');
                            $('#loader').hide();
                            valid = false;
                            if (!firstInvalid) firstInvalid = $(this);
                        } else {
                            $(this).removeClass('error');
                        }
                    }
                
                    // Radio group validation
                    if (fieldType === 'radio') {
                        if ($('input[name="' + fieldName + '"]:checked').length === 0) {
                            $(this).addClass('error');
                            $('#loader').hide();
                            valid = false;
                            if (!firstInvalid) firstInvalid = $(this);
                        } else {
                            $(this).removeClass('error');
                            valid = true;
                        }
                    }
                
                    // Checkbox group validation
                    if (fieldType === 'checkbox') {
                        if ($('input[name="' + fieldName + '"]:checked').length === 0) {
                            $(this).addClass('error');
                            $('#loader').hide();
                            valid = false;
                            if (!firstInvalid) firstInvalid = $(this);
                        } else {
                            $(this).removeClass('error');
                             valid = true;
                        }
                    }
                });

				
				if (currentStep === 4) { 
                    // Remove old error messages for this step
                    form.find('.error-message.terms').remove();
                
                    if (!form.find('#terms_agree').is(':checked')) {
                        $('#loader').hide();
                        valid = false;
                        $('.form-actions').before('<p class="error-message terms">You must agree to the Terms & Conditions.</p>');
                    }
                }
                
                if (!valid) {
                    // Remove duplicate messages before appending
                    form.find('.error-message.general').remove();
                    $('.step-title').after('<p class="error-message general">Please fill in all required fields.</p>');
                    $('html, body').animate({
                        scrollTop: form.offset().top - 50 // adjust offset as needed
                    }, 500);
                    return false;
                }
			
				let formData = new FormData(this);
				formData.append('action', 'prof_next_step');
				formData.append('step', form.find('[name="step"]').val());
				formData.append('current_page', window.location.pathname);
				$.ajax({
					url: "<?= admin_url('admin-ajax.php'); ?>",
					type: "POST",
					data: formData,
					contentType: false,
					processData: false,
					beforeSend: function() {
						$('#loader').css('display', 'flex');
					},
					success: function(response) {
						$('#loader').hide();
					
						console.log('AJAX response:', response);
						if (response.success && response.data.edit_message) {
						    $('.success_message').show();
                            $('.success_message').html( '<p>' + response.data.edit_message + '</p>' );
                            	return;
						}
        
        
						if (response.success && response.data.redirect_url) {
							window.location.href = response.data.redirect_url;
							return;
						}

						if (response.success && response.data.html) {
							$('#multiStepWrapper').html(response.data.html);
							$('.step-tab').removeClass('active');
							$('.step-tab').each(function(index) {
								if (index + 1 === parseInt(response.data.step)) {
									$(this).addClass('active');
								}
							});
						} else {
							alert('Something went wrong.');
						}
						 $('html, body').animate({
                            scrollTop: $('#multiStepWrapper').offset().top - 20
                        }, 500);
					},
					error: function(xhr, status, error) {
						$('#loader').hide();
						console.error('AJAX error:', error);
					}
				});
				$('#industry_focus').select2({
            		placeholder: "Select industry",
            		allowClear: true
            	});
			});

			$(document).on('click', '.back-button', function(e) {
				e.preventDefault();
				$('#loader').css('display', 'flex');
				const step = $(this).data('step');
                $('html, body').animate({
                    scrollTop: $('#multiStepWrapper').offset().top - 20
                }, 500);
				$.ajax({
					url: "<?= admin_url('admin-ajax.php'); ?>",
					type: "POST",
					dataType: 'json',
					data: {
						action: 'prof_next_step',
						step: step,
						back: 1
					},
					beforeSend: function() {
						$('#loader').css('display', 'flex');
					},
					success: function(response) {
						console.log('AJAX response:', response);
						$('#loader').hide();
						if (response.success && response.data.html) {
							$('#multiStepWrapper').html(response.data.html);
                           $.getJSON(smartlogincities.cities_json, function(data) {
                            let $city = $("#city");
                            let selectedCity = $city.data("selected"); // value from PHP
                
                            $city.empty().append('<option value="">Select your city</option>');
                
                            $.each(data.cities, function(index, cityName) {
                                let $option = $("<option>", {
                                    value: cityName,
                                    text: cityName
                                });
                
                                if (cityName === selectedCity) {
                                    $option.attr("selected", "selected");
                                }
                
                                $city.append($option);
                            });
                        });

							$('.step-tab').removeClass('active');
							$(`.step-tab`).each(function() {
								if ($(this).find('.step-count').text() == response.data.step) {
									$(this).addClass('active');
								}
							});
							 $("#city").select2({
                                placeholder: "Select your city",
                                allowClear: true,
                                width: '100%',
                                minimumResultsForSearch: 0 // always show search box
                            });

						} else {
							alert('Something went wrong. Please try again.');
						}
					},
					error: function(xhr, status, error) {
						$('#loader').hide();
						console.error('Back AJAX error:', error);
					}
				});
			});
		});

	</script>



	<?php
	return ob_get_clean();
}
add_shortcode('prof_form', 'prof_multi_step_form_shortcode');

/**
 * Handles the AJAX request for the next step in the multi-step form.
 *
 * @return void
 */
function handle_prof_next_step() {
	$step_titles = [
		1 => 'About you',
		2 => 'Your SEO Expertise',
		3 => 'Work Mode',
		4 => 'Review & Publish'
	];

	$steps = [
		1 => 'prof-about.php',
		2 => 'prof-expertise.php',
		3 => 'prof-worktype.php',
		4 => 'prof-review.php'
	];

	$current_step = isset($_POST['step']) ? (int) $_POST['step'] : 1;
	$is_back = !empty($_POST['back']);

	if (!session_id()) session_start();

	// Save current form data
	foreach ($_POST as $key => $val) {
		if (in_array($key, ['action', 'step', 'back'])) continue;

		if (is_array($val)) {
			$_SESSION['prof_form'][$key] = array_map('sanitize_text_field', $val);
		} else {
			$_SESSION['prof_form'][$key] = sanitize_text_field($val);
		}
	}

	// Save to DB
	insert_professional_user_data($current_step, $_SESSION['prof_form']);

	$final_step = max(array_keys($steps));
	$next_step = $is_back ? $current_step - 1 : $current_step + 1;

    $current_page = isset($_POST['current_page']) ? sanitize_text_field($_POST['current_page']) : '';

    if ( $next_step > $final_step ) {
    
        if ( strpos($current_page, 'edit-professional') !== false ) {
            wp_send_json_success([
                'edit_message' => __( 'Profile Updated successfully!', 'user-dashboard' ),
                'step'    => $next_step
            ]);
        } else {
            wp_send_json_success([
                'redirect_url' => home_url(),
                'step' => $next_step
            ]);
        }
        return;
    }
    
    if ( isset( $steps[ $next_step ] ) ) {
        $step_file = plugin_dir_path( __FILE__ ) . 'templates/' . $steps[ $next_step ];
        ob_start();
        include $step_file;
        $form_html = ob_get_clean();
    } else {
        // Fallback if step doesn't exist
        $form_html = '<p>' . esc_html__( 'Step not found.', 'user-dashboard' ) . '</p>';
    }

    ob_start();
    ?>
	<div id="multiStepWrapper">
		<div class="container">
			<div class="step-header">
				<?php foreach ($step_titles as $step => $label): ?>
					<?php
						$classes = 'step-tab';
						if ($step < $next_step) {
							$classes .= ' completed';
						} elseif ($step == $next_step) {
							$classes .= ' active';
						}
					?>
					<div class="<?= $classes ?>">
						<div class="step-tab-inner">
							<span class="step-count"><?php if ($step < $next_step): ?>
								<img src="<?= plugin_dir_url(dirname(__FILE__)) . 'assets/images/check-circle.png'; ?>" alt="Completed" class="step-check">
							<?php endif; ?><?= $step ?></span>
							<span class="step-label"><?= $label ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			
			<div class="registration-wrapper">
				<div class="reg-left">
					<img src="<?= plugin_dir_url(dirname(__FILE__)) . 'assets/images/registration-img.png'; ?>" alt="registration Professionals" class="reg-image">
				</div>
				<div class="reg-form">
					<form id="multiStepForm" method="post" enctype="multipart/form-data">
						<input type="hidden" name="action" value="prof_next_step">
						<input type="hidden" name="step" value="<?= $next_step ?>">
						<div class="form-step-content"><?= $form_html ?></div>
						<div class="form-actions <?php echo $next_step; ?>">
							<div class="step-indicator">Step <?= $next_step ?> of <?= count($steps) ?></div>
							<div class="button-steps">
								<?php if ($next_step > 1): ?>
									<a href="#" class="button back-button" data-step="<?= $next_step ?>">Back</a>
								<?php endif; ?>
								<?php if ($next_step < count($steps)): ?>
									<button type="submit" class="button primary">Next <svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none"><path d="M0.48346 6.00684L11.5817 5.98569M11.5817 5.98569L7.31568 1.12286M11.5817 5.98569L7.36763 10.4808" stroke="#F2F3E8" stroke-width="0.923077"></path></svg>	</button>
								<?php else: ?>
									<button type="submit" class="button primary">Submit</button>
								<?php endif; ?>
							</div>
						</div>
					</form>
					<div class="success_message"></div>
				</div>
			</div>
		</div>
	</div>
	<?php
	$html = ob_get_clean();
	wp_send_json_success(['html' => $html, 'step' => $next_step]);
}
add_action('wp_ajax_prof_next_step', 'handle_prof_next_step');
add_action('wp_ajax_nopriv_prof_next_step', 'handle_prof_next_step');
