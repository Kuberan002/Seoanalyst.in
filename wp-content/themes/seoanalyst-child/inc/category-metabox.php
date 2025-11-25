<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Add extra fields to Category edit form
 */
function sc_category_edit_fields( $term ) {
    $meta = get_term_meta( $term->term_id );

    // Helper: get value safely
    $v = function($key, $default = '') use ($meta) {
        return isset($meta[$key][0]) ? maybe_unserialize($meta[$key][0]) : $default;
    };

    $city_name = $v('sc_city_name');



    $fold1_cta1_text = $v('sc_fold1_cta1_text');
    $fold1_cta1_link = $v('sc_fold1_cta1_link');
    $fold1_cta2_text = $v('sc_fold1_cta2_text');
    $fold1_cta2_link = $v('sc_fold1_cta2_link');

    $fold2_desc = $v('sc_fold2_desc');

    $fold3_title    = $v('sc_fold3_title');
    $fold3_desc1    = $v('sc_fold3_desc1');
    $fold3_desc2    = $v('sc_fold3_desc2');
    $fold3_cta_text = $v('sc_fold3_cta_text');

    $fold4_title = $v('sc_fold4_title');
    $fold4_desc1 = $v('sc_fold4_desc1');
    $fold4_cards = $v('sc_fold4_cards', []);
    if (empty($fold4_cards)) $fold4_cards = array_fill(0, 6, ['icon' => '', 'title' => '', 'description' => '', 'cta_text' => '', 'cta_link' => '']);

    $fold5_title = $v('sc_fold5_title');
    $fold5_desc  = $v('sc_fold5_desc');
    $fold5_cardsubtitle = $v('sc_fold5_cardsubtitle');
    $fold5_cards = $v('sc_fold5_cards', []);
    if (empty($fold5_cards)) $fold5_cards = array_fill(0, 5, ['icon' => '', 'title' => '', 'description' => '']);

    $fold6_title = $v('sc_fold6_title');
    $fold6_desc  = $v('sc_fold6_desc');
    $fold6_cta_text = $v('sc_fold6_cta_text');
    $fold6_cta_link = $v('sc_fold6_cta_link');
    $faq_image = $v('sc_faq_image');

    $fold7_title = $v('sc_fold7_title');
    $fold7_ctas = $v('sc_fold7_ctas', array_fill(0, 4, ['text' => '', 'link' => '']));
    $city_image = $v('sc_city_image');
    ?>
    <style>
      .sc-term-field { margin:20px 0; }
      .sc-term-field label { font-weight:600; display:block; margin-bottom:4px; }
      .sc-term-field input[type="text"],
      .sc-term-field input[type="url"],
      .sc-term-field textarea { width:100%; max-width:600px; }
      .sc-fieldset { border:1px solid #ddd; padding:15px; margin:15px 0; background:#fafafa; }
      .sc-fieldset h4 { margin-top:0; }
      .sc-card { border:1px solid #eee; padding:10px; margin:10px 0; }
      .sc-icon-upload { margin-bottom:10px; }
      .sc-icon-preview { max-width:60px; }
      .sc-fieldset > input,.sc-fieldset > label{ width: 100%; display: block; max-width: 600px; margin: 5px 0; }
      .sc-fieldset > input{ margin-bottom: 15px; }
    </style>
<!-- CATEGORY IMAGE -->
<tr class="form-field">
    <th scope="row"><label for="sc_category_image">Category Featured Image</label></th>
    <td>
        <div class="sc-icon-upload">
            <input type="hidden" class="sc-icon-url" name="sc_category_image" id="sc_category_image" value="<?php echo esc_url($v('sc_category_image')); ?>">
            <img src="<?php echo esc_url($v('sc_category_image')); ?>" class="sc-icon-preview" style="max-width:100px;<?php echo $v('sc_category_image') ? '' : 'display:none;'; ?>">
            <button type="button" class="button sc-upload-btn">Upload Category Image</button>
            <button type="button" class="button sc-remove-icon-btn">Remove Category Image</button>
        </div>
        <p class="description">Upload a main image for this category.</p>
    </td>
</tr>

    <tr class="form-field sc-term-field">
        <th scope="row"><label for="sc_city_name">City Name</label></th>
        <td><input type="text" name="sc_city_name" id="sc_city_name"
                   value="<?php echo esc_attr($city_name); ?>"></td>
    </tr>

    <!-- FOLD 1 -->
    <tr class="form-field sc-term-field">
        <th scope="row"><label for="sc_category_description">Category Description</label></th>
        <td>
            <?php
            wp_editor(
                wp_kses_post( $v('sc_category_description') ),
                'sc_category_description',
                [
                    'textarea_name' => 'sc_category_description',
                    'textarea_rows' => 5,
                    'media_buttons' => true,
                    'teeny' => false,
                    'tinymce' => true,
                    'quicktags' => true,
                ]
            );
            ?>
            <p class="description">Enter the category description with rich text formatting.</p>
        </td>
    </tr>
    <tr class="form-field">
        <th colspan="2">
            <div class="sc-fieldset">                
                <h4>Fold 1 – Two CTAs</h4>
                <label>CTA 1 Text</label>
                <input type="text" name="sc_fold1_cta1_text" placeholder="Browse Delhi SEO Agencies" value="<?php echo esc_attr($fold1_cta1_text); ?>">
                <label>CTA 1 Link</label>
                <input type="url" name="sc_fold1_cta1_link" placeholder="https://seoanalyst.in/delhi-agencies" value="<?php echo esc_url($fold1_cta1_link); ?>">
                <label>CTA 2 Text</label>
                <input type="text" name="sc_fold1_cta2_text" placeholder="List your agency in Delhi" value="<?php echo esc_attr($fold1_cta2_text); ?>">
                <label>CTA 2 Link</label>
                <input type="url" name="sc_fold1_cta2_link" placeholder="https://seoanalyst.in/list-your-agency-in-delhi" value="<?php echo esc_url($fold1_cta2_link); ?>">
            </div>
        </th>
    </tr>

    <!-- FOLD 2 -->
    <tr class="form-field">
        <th colspan="2">
            <div class="sc-fieldset">
                <h4>Featured SEO Agencies in City</h4>
                <textarea name="sc_fold2_desc" rows="3"><?php echo esc_textarea($fold2_desc); ?></textarea>
            </div>
        </th>
    </tr>

    <!-- FOLD 3 -->
    <tr class="form-field">
        <th colspan="2">
            <div class="sc-fieldset">
                <h4>Top 10 SEO Agencies in city</h4>
                <label>Title</label>
                <input type="text" placeholder="Top 10 SEO Agencies in Delhi" name="sc_fold3_title" value="<?php echo esc_attr($fold3_title); ?>">
                <label>Short Description 1</label>
                <textarea name="sc_fold3_desc1" placeholder="Explore Delhi’s leading SEO companies with proven track records. Compare services, ratings, locations, and retainers to find the best fit for your business." rows="2"><?php echo esc_textarea($fold3_desc1); ?></textarea>
                <label>Short Description 2</label>
                <textarea name="sc_fold3_desc2" placeholder="Each of these Delhi SEO companies has its own strengths – from technical SEO prowess to creative content marketing. Evaluate their services and client reviews to choose the right partner." rows="2"><?php echo esc_textarea($fold3_desc2); ?></textarea>
                <label>CTA Text</label>
                <input type="text" name="sc_fold3_cta_text" placeholder="Explore more Delhi SEO Agencies" value="<?php echo esc_attr($fold3_cta_text); ?>">
            </div>
        </th>
    </tr>

    <!-- FOLD 4 -->
    <tr class="form-field">
        <th colspan="2">
            <div class="sc-fieldset">
                <h4>Why is the city a Growing SEO Hub in 2025?</h4>
                <label>Title</label>
                <input type="text" name="sc_fold4_title" placeholder="Why is Delhi a Growing SEO Hub in 2025?" value="<?php echo esc_attr($fold4_title); ?>">
                <label>Short Description 1</label>
                <textarea name="sc_fold4_desc1" placeholder="Delhi isn’t just India’s capital — it’s one of the fastest-growing SEO and digital marketing hubs in the country. Here’s what makes Delhi a magnet for businesses and talent:" rows="2"><?php echo esc_textarea($fold4_desc1); ?></textarea>
                <div id="sc_fold4_cards_container">
                    <h1 style="margin-top:20px; margin-bottom:10px;">Cards</h1>
                    <?php foreach ($fold4_cards as $i => $card): ?>
                        <div class="sc-card" data-index="<?php echo $i; ?>">
                            <h4>Card <?php echo $i+1; ?></h4>
                            <button type="button" class="button sc-remove-card-btn">Remove Card</button>
                            <div class="sc-icon-upload">
                                <input type="hidden" class="sc-icon-url" name="sc_fold4_cards[<?php echo $i; ?>][icon]" value="<?php echo esc_attr($card['icon']); ?>">
                                <img src="<?php echo esc_url($card['icon']); ?>" class="sc-icon-preview" style="max-width:60px;<?php echo $card['icon'] ? '' : 'display:none;'; ?>">
                                <button type="button" class="button sc-upload-btn">Upload Icon</button>
                                <button type="button" class="button sc-remove-icon-btn">Remove Icon</button>
                            </div>
                            <p><input type="text" name="sc_fold4_cards[<?php echo $i; ?>][title]" placeholder="Title" value="<?php echo esc_attr($card['title']); ?>"></p>
                            <p><textarea name="sc_fold4_cards[<?php echo $i; ?>][description]" placeholder="Description"><?php echo esc_textarea($card['description']); ?></textarea></p>
                            <p><input type="text" name="sc_fold4_cards[<?php echo $i; ?>][cta_text]" placeholder="CTA Text" value="<?php echo esc_attr($card['cta_text']); ?>"></p>
                            <p><input type="url" name="sc_fold4_cards[<?php echo $i; ?>][cta_link]" placeholder="CTA Link" value="<?php echo esc_url($card['cta_link']); ?>"></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="button" id="sc_add_fold4_card">Add Card</button>
            </div>
        </th>
    </tr>

    <!-- FOLD 5 -->
    <tr class="form-field">
        <th colspan="2">
            <div class="sc-fieldset">
                <h4>Choosing the Right SEO Partner</h4>
                <label>Title</label>
                <input type="text" placeholder="Choosing the Right SEO Partner in Delhi" name="sc_fold5_title" value="<?php echo esc_attr($fold5_title); ?>">
                <label>Description</label>
                <textarea name="sc_fold5_desc" placeholder="Not sure which SEO company in Delhi is right for you? Use this simple checklist to evaluate agencies with confidence." rows="2"><?php echo esc_textarea($fold5_desc); ?></textarea>
                
                <label>Card sub title</label>
                <input type="text" placeholder="Choosing the Right SEO Partner in Delhi" name="sc_fold5_cardsubtitle" value="<?php echo esc_attr($fold5_cardsubtitle); ?>">
                
                <div id="sc_fold5_cards_container">
                    <h1 style="margin-top:20px; margin-bottom:10px;">Cards</h1>
                    <?php foreach ($fold5_cards as $i => $card): ?>
                        <div class="sc-card" data-index="<?php echo $i; ?>">
                            <h4>Card <?php echo $i+1; ?></h4> <button type="button" class="button sc-remove-card-btn">Remove Card</button>
                            <div class="sc-icon-upload">
                                <input type="hidden" class="sc-icon-url" name="sc_fold5_cards[<?php echo $i; ?>][icon]" value="<?php echo esc_attr($card['icon']); ?>">
                                <img src="<?php echo esc_url($card['icon']); ?>" class="sc-icon-preview" style="max-width:60px;<?php echo $card['icon'] ? '' : 'display:none;'; ?>">
                                <button type="button" class="button sc-upload-btn">Upload Icon</button>
                                <button type="button" class="button sc-remove-icon-btn">Remove Icon</button>
                            </div>
                            <p><input type="text" name="sc_fold5_cards[<?php echo $i; ?>][title]" placeholder="Title" value="<?php echo esc_attr($card['title']); ?>"></p>
                            <p><textarea name="sc_fold5_cards[<?php echo $i; ?>][description]" placeholder="Description"><?php echo esc_textarea($card['description']); ?></textarea></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="button" id="sc_add_fold5_card">Add Card</button>
            </div>
        </th>
    </tr>

    <!-- FOLD 6 -->
    
    <tr class="form-field">
        <th scope="row"><label for="sc_faq_image">FAQ Section</label></th>
        <td>            
            <h4>FAQ Section Image</h4>
            <div class="sc-icon-upload">
                <input type="hidden" class="sc-icon-url" name="sc_faq_image" id="sc_faq_image" value="<?php echo esc_url($v('sc_faq_image')); ?>">
                <img src="<?php echo esc_url($v('sc_faq_image')); ?>" class="sc-icon-preview" style="max-width:100px;<?php echo $v('sc_faq_image') ? '' : 'display:none;'; ?>">
                <button type="button" class="button sc-upload-btn">Upload FAQ Image</button>
                <button type="button" class="button sc-remove-icon-btn">Remove FAQ Image</button>
            </div>
        </td>
    </tr>
    <tr class="form-field">
        <th colspan="2">
            <div class="sc-fieldset">                
                <label>Title</label>
                <input type="text" name="sc_fold6_title" value="<?php echo esc_attr($fold6_title); ?>">
                <label>Description</label>
                <textarea name="sc_fold6_desc" ><?php echo esc_textarea($fold6_desc); ?></textarea>
                <label>CTA Text</label> 
                <input type="text" name="sc_fold6_cta_text" placeholder="Browse Best SEO Agencies in Delhi" value="<?php echo esc_attr($fold6_cta_text); ?>">
                <label>CTA Link</label>
                <input type="url" name="sc_fold6_cta_link" placeholder="https://seoanalyst.in/delhi-agencies" value="<?php echo esc_url($fold6_cta_link); ?>">
            </div>
        </th>
    </tr>

    <!-- FOLD 7 -->
    <tr class="form-field">
        <th colspan="2">
            <div class="sc-fieldset">
                <label>Title</label>
                <input type="text" name="sc_fold7_title" placeholder="Explore SEO Agencies Near Delhi" value="<?php echo esc_attr($fold7_title); ?>">
                <?php for ( $i=0; $i<4; $i++ ) :
                    $cta = $fold7_ctas[$i] ?? ['text' => '', 'link' => ''];
                ?>                        
                <input placeholder="CTA Text <?php echo $i+1; ?>" type="text" name="sc_fold7_ctas[<?php echo $i; ?>][text]" value="<?php echo esc_attr($cta['text']); ?>">                
                <input placeholder="CTA Link <?php echo $i+1; ?>" type="url" name="sc_fold7_ctas[<?php echo $i; ?>][link]" value="<?php echo esc_url($cta['link']); ?>">                    
                <?php endfor; ?>
            </div>
        </th>
        <td>            
            <h4>City Image</h4>
            <div class="sc-icon-upload">
                <input type="hidden" class="sc-icon-url" name="sc_city_image" id="sc_city_image" value="<?php echo esc_url($v('sc_city_image')); ?>">
                <img src="<?php echo esc_url($v('sc_city_image')); ?>" class="sc-icon-preview" style="max-width:100px;<?php echo $v('sc_city_image') ? '' : 'display:none;'; ?>">
                <button type="button" class="button sc-upload-btn">Upload FAQ Image</button>
                <button type="button" class="button sc-remove-icon-btn">Remove FAQ Image</button>
            </div>
        </td>
    </tr>

    <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Media Uploader
            $(document).on('click', '.sc-upload-btn', function(e) {
                e.preventDefault();
                var button = $(this);
                var uploader = wp.media({
                    title: 'Select Icon',
                    button: { text: 'Use this image' },
                    multiple: false
                }).on('select', function() {
                    var attachment = uploader.state().get('selection').first().toJSON();
                    button.siblings('.sc-icon-preview').attr('src', attachment.url).show();
                    button.siblings('.sc-icon-url').val(attachment.url);
                }).open();
            });

            // Remove Icon
            $(document).on('click', '.sc-remove-icon-btn', function(e) {
                e.preventDefault();
                $(this).siblings('.sc-icon-preview').hide().attr('src', '');
                $(this).siblings('.sc-icon-url').val('');
            });

            // Add Fold4 Card
            var fold4Index = <?php echo count($fold4_cards); ?>;
            $('#sc_add_fold4_card').on('click', function() {
                var html = `
                    <div class="sc-card" data-index="${fold4Index}">
                        <h4>Card ${fold4Index + 1} <button type="button" class="button sc-remove-card-btn">Remove Card</button></h4>
                        <div class="sc-icon-upload">
                            <input type="hidden" class="sc-icon-url" name="sc_fold4_cards[${fold4Index}][icon]" value="">
                            <img src="" class="sc-icon-preview" style="max-width:60px; display:none;">
                            <button type="button" class="button sc-upload-btn">Upload Icon</button>
                            <button type="button" class="button sc-remove-icon-btn">Remove Icon</button>
                        </div>
                        <p><input type="text" name="sc_fold4_cards[${fold4Index}][title]" placeholder="Title"></p>
                        <p><textarea name="sc_fold4_cards[${fold4Index}][description]" placeholder="Description"></textarea></p>
                        <p><input type="text" name="sc_fold4_cards[${fold4Index}][cta_text]" placeholder="CTA Text"></p>
                        <p><input type="url" name="sc_fold4_cards[${fold4Index}][cta_link]" placeholder="CTA Link"></p>
                    </div>
                `;
                $('#sc_fold4_cards_container').append(html);
                fold4Index++;
            });

            // Add Fold5 Card
            var fold5Index = <?php echo count($fold5_cards); ?>;
            $('#sc_add_fold5_card').on('click', function() {
                var html = `
                    <div class="sc-card" data-index="${fold5Index}">
                        <h4>Card ${fold5Index + 1} <button type="button" class="button sc-remove-card-btn">Remove Card</button></h4>
                        <div class="sc-icon-upload">
                            <input type="hidden" class="sc-icon-url" name="sc_fold5_cards[${fold5Index}][icon]" value="">
                            <img src="" class="sc-icon-preview" style="max-width:60px; display:none;">
                            <button type="button" class="button sc-upload-btn">Upload Icon</button>
                            <button type="button" class="button sc-remove-icon-btn">Remove Icon</button>
                        </div>
                        <p><input type="text" name="sc_fold5_cards[${fold5Index}][title]" placeholder="Title"></p>
                        <p><textarea name="sc_fold5_cards[${fold5Index}][description]" placeholder="Description"></textarea></p>
                    </div>
                `;
                $('#sc_fold5_cards_container').append(html);
                fold5Index++;
            });

            // Remove Card
            $(document).on('click', '.sc-remove-card-btn', function() {
                $(this).closest('.sc-card').remove();
            });
        });
    </script>
    <?php
}
add_action( 'category_edit_form_fields', 'sc_category_edit_fields' );
// Enqueue WordPress editor scripts
function sc_enqueue_editor_scripts() {
    if ( is_admin() && isset( $_GET['taxonomy'] ) && $_GET['taxonomy'] === 'category' ) {
        wp_enqueue_editor();
    }
}
add_action( 'admin_enqueue_scripts', 'sc_enqueue_editor_scripts' );
/**
 * Save term meta
 */
function sc_category_save_meta( $term_id ) {
    $fields = [
        'sc_category_description',
        'sc_city_name',
'sc_category_image', // ✅ new field
        'sc_faq_image',
        'sc_fold1_cta1_text','sc_fold1_cta1_link','sc_fold1_cta2_text','sc_fold1_cta2_link',
        'sc_fold2_desc',
        'sc_fold3_title','sc_fold3_desc1','sc_fold3_desc2','sc_fold3_cta_text',
        'sc_fold4_title','sc_fold4_desc1','sc_fold4_cards',
        'sc_fold5_title','sc_fold5_desc','sc_fold5_cards','sc_fold5_cardsubtitle',
        'sc_fold6_title','sc_fold6_desc','sc_fold6_cta_text','sc_fold6_cta_link',
        'sc_fold7_title','sc_fold7_ctas','sc_city_image',
    ];
    foreach ( $fields as $field ) {
        if ( $field === 'sc_category_description' ) {
            update_term_meta( $term_id, $field, wp_kses_post( $_POST[$field] ?? '' ) );
            continue;
        }
        if ( isset($_POST[$field]) ) {
            $value = $_POST[$field];
            if ( is_array($value) ) {
                $clean = [];
                foreach ( $value as $i => $item ) {
                    if ( is_array($item) ) {
                        $clean[$i] = [];
                        foreach ( $item as $k => $v ) {
                            $clean[$i][$k] = ( $k === 'description' ) ? sanitize_textarea_field($v) : ( $k === 'cta_link' || $k === 'link' || $k === 'icon' ? esc_url_raw($v) : sanitize_text_field($v) );
                        }
                    } else {
                        $clean[$i] = sanitize_text_field($item);
                    }
                }
                update_term_meta( $term_id, $field, $clean );
            } else {
                update_term_meta( $term_id, $field, ( strpos($field, 'desc') !== false ? sanitize_textarea_field($value) : sanitize_text_field($value) ) );
            }
        } else {
            delete_term_meta( $term_id, $field );
        }
    }
}
add_action( 'edited_category', 'sc_category_save_meta' );
add_action( 'created_category', 'sc_category_save_meta' );