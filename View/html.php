<?php
/**
 * @package Likert
 */

$likert_options = get_option( 'likert_test_settings', [] );

$likert_title_form = ! empty( $likert_options['title_form'] ) ? $likert_options['title_form'] : 'Twoja opinia jest mile widziana';
$likert_question   = ! empty( $likert_options['question'] ) ? $likert_options['question'] : 'Czy ten artykuł okazał się pomocny?';
$likert_submit_btn = ! empty( $likert_options['submit_btn'] ) ? $likert_options['submit_btn'] : 'Wyślij';

$likert_label_1    = ! empty( $likert_options['label_1'] ) ? $likert_options['label_1'] : 'Zdecydowanie nie - muszę szukać dalej';
$likert_label_2    = ! empty( $likert_options['label_2'] ) ? $likert_options['label_2'] : 'Raczej nie – potrzebuję czegoś innego';
$likert_label_3    = ! empty( $likert_options['label_3'] ) ? $likert_options['label_3'] : 'Nie mam zdania';
$likert_label_4    = ! empty( $likert_options['label_4'] ) ? $likert_options['label_4'] : 'Raczej tak - ciekawy i użyteczny';
$likert_label_5    = ! empty( $likert_options['label_5'] ) ? $likert_options['label_5'] : 'Zdecydowanie tak - mam wszystko i nie muszę szukać dalej';
$likert_comment_prompt = ! empty( $likert_options['comment_prompt'] ) ? $likert_options['comment_prompt'] : 'Powiedz coś więcej:';
$likert_comment_btn    = ! empty( $likert_options['comment_btn'] ) ? $likert_options['comment_btn'] : 'Zapisz komentarz';
?>

<div class="likert-form-container">
    <a href="#po-formularzu" class="skip-link screen-reader-text"><?php esc_html_e( 'Skip article rating form', 'likert-survey' ); ?></a>

    <form id="likert-form" data-post-id="<?php echo get_the_ID(); ?>">
        <?php wp_nonce_field('submit_likert_vote', 'likert_nonce'); ?>
        
        <fieldset role="radiogroup" aria-labelledby="likert-question">
            <legend class="likert-title-form"><?php echo esc_html( $likert_title_form ); ?></legend>
            <p id="likert-question"><strong><?php echo esc_html( $likert_question ); ?></strong></p>

            <div class="likert-form-item">
                <label for="likert-1">
                    <?php echo esc_html( $likert_label_1 ); ?>
                    <span class="likert-input-wrap">
                        <input type="radio" name="likert" value="1" id="likert-1" required>
                        <?php echo return_likert_svg_icons('disappointed', true, '', false, 'none'); ?>
                    </span>
                </label>
            </div>

            <div class="likert-form-item">
                <label for="likert-2">
                    <?php echo esc_html( $likert_label_2 ); ?>
                    <span class="likert-input-wrap">
                        <input type="radio" name="likert" id="likert-2" value="2">
                        <?php echo return_likert_svg_icons('sad', true, '', false, 'none'); ?>
                    </span>
                </label>
            </div>

            <div class="likert-form-item">
                <label for="likert-3">
                    <?php echo esc_html( $likert_label_3 ); ?>
                    <span class="likert-input-wrap">
                        <input type="radio" name="likert" id="likert-3" value="3">
                        <?php echo return_likert_svg_icons('indifferent', true, '', false, 'none'); ?>
                    </span>
                </label>
            </div>

            <div class="likert-form-item">
                <label for="likert-4">
                    <?php echo esc_html( $likert_label_4 ); ?>
                    <span class="likert-input-wrap">
                        <input type="radio" name="likert" id="likert-4" value="4">
                        <?php echo return_likert_svg_icons('wink', true, '', false, 'none'); ?>    
                    </span>
                </label>
            </div>

            <div class="likert-form-item">
                <label for="likert-5">
                    <?php echo esc_html( $likert_label_5 ); ?>    
                    <span class="likert-input-wrap">
                        <input type="radio" name="likert" id="likert-5" value="5">
                        <?php echo return_likert_svg_icons('happy', true, '', false, 'none'); ?>
                    </span>
                </label>
            </div>
        </fieldset>

        <button id="likert-submit" type="submit"><?php echo esc_html( $likert_submit_btn ); ?></button>

        <div id="likert-comment-stage" style="display: none; margin-top: 15px;">
            <p><label for="likert-comment-text"><strong><?php echo esc_html( $likert_comment_prompt ); ?></strong></label></p>
            <textarea id="likert-comment-text" rows="4" style="width:100%; margin-bottom:10px;"></textarea>
            
            <input type="hidden" id="likert-vote-id" value="">
            
            <button id="likert-submit-comment" type="button" class="button"><?php echo esc_html( $likert_comment_btn ); ?></button>
        </div>
        
    </form>

    <div id="po-formularzu" tabindex="-1"></div>
</div>