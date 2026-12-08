<?php

/**
 * Provide a public-facing view for the pslzme text elementor widget.
 *
 *
 * @link       https://www.pslzme.com
 * @since      1.0.0
 *
 * @package    pslzme
 * @subpackage pslzme/public/partials
 */
?>

<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$animationDirection = $settings['marquee_animation_direction'] ?? 'left';
$divider_id = absint( $settings['pslzme_marquee_divider']['id'] ?? 0 );
$divider_url = $divider_id ? wp_get_attachment_url( $divider_id ) : '';

$decryptionController = DecryptionController::get_instance();
$varsSet = $decryptionController->vars_set();


$content_one = '';
$content_two = '';

if ($varsSet && !empty($settings['marquee_personalized_text'])) {
    $content_one = $settings['marquee_personalized_text'];
} else {
    $content_one = $settings['marquee_unpersonalized_text'];
}

if ($varsSet && !empty($settings['marquee_personalized_text_two'])) {
    $content_two = $settings['marquee_personalized_text_two'];
} else {
    if (!empty($settings['marquee_unpersonalized_text_two'])) {
        $content_two = $settings['marquee_unpersonalized_text_two'];
    } else {
        $content_two = $settings['marquee_unpersonalized_text'];
    }
}

?>

<?php if (!empty($content_one)) : ?>
    <div class="pslzme-marquee">
        <div class="pslzme-marquee-item <?= $animationDirection === 'left' ? 'pslzme-marquee-text-anim-left' : 'pslzme-marquee-text-anim-right' ?> ">
            <div class="pslzme-marquee-inner">
                <p><?php echo esc_html( $content_one ); ?></p>
            </div>
        </div>
        
        <div class="pslzme-marquee-item <?= $animationDirection === 'left' ? 'pslzme-marquee-text-anim-left' : 'pslzme-marquee-text-anim-right' ?> ">
            <div class="pslzme-marquee-inner">
                <?php if(!empty($divider_url)) :?>
                   <img
                        class="pslzme-marquee-divider"
                        src="<?php echo esc_url( $divider_url ); ?>"
                        alt=""
                    >
                <?php else: ?>
                    <p><?php echo esc_html( $content_two ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="pslzme-marquee-item <?= $animationDirection === 'left' ? 'pslzme-marquee-text-anim-left' : 'pslzme-marquee-text-anim-right' ?> ">
            <div class="pslzme-marquee-inner">
                <?php if(!empty($divider_url)): ?>
                    <p><?php echo esc_html( $content_two ); ?></p>
                <?php else: ?>
                    <p><?php echo esc_html( $content_one ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="pslzme-marquee-item <?= $animationDirection === 'left' ? 'pslzme-marquee-text-anim-left' : 'pslzme-marquee-text-anim-right' ?> ">
            <div class="pslzme-marquee-inner">
                <?php if(!empty($divider_url)) :?>
                   <img
                        class="pslzme-marquee-divider"
                        src="<?php echo esc_url( $divider_url ); ?>"
                        alt=""
                    >
                <?php else: ?>
                    <p><?php echo esc_html( $content_two ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>