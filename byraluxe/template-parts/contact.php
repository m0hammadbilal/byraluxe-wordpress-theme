<?php
/**
 * Contact: Contact Form 7 form plus contact details from Byraluxe Settings.
 *
 * @package Byraluxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bx_phone = (string) bx_g( 'contact', 'phone' );
$bx_tel   = (string) bx_g( 'contact', 'phone_tel' );
$bx_addr  = (string) bx_g( 'contact', 'address' );
$bx_email = (string) bx_g( 'contact', 'email' );
$bx_hours = (string) bx_g( 'contact', 'hours' );
bx_page_hero();
?>
<section class="wrap contactgrid">
	<div class="cform"><?php echo bx_cf7( bx_f( 'form', 'form_id' ) ); // phpcs:ignore ?></div>
	<div class="cside">
		<?php bx_help_card( 'side', 'help_', 'color:var(--ivory)' ); ?>
		<?php if ( $bx_phone ) : ?><div class="cfact"><?php echo bx_icon( 'i-chat' ); // phpcs:ignore ?><div><b><?php esc_html_e( 'Phone', 'byraluxe' ); ?></b><span><a href="tel:<?php echo esc_attr( $bx_tel ); ?>" style="text-decoration:underline;text-underline-offset:4px"><?php echo esc_html( $bx_phone ); ?></a></span></div></div><?php endif; ?>
		<?php if ( $bx_email ) : ?><div class="cfact"><?php echo bx_icon( 'i-mail' ); // phpcs:ignore ?><div><b><?php esc_html_e( 'Email', 'byraluxe' ); ?></b><span><a href="mailto:<?php echo esc_attr( $bx_email ); ?>" style="text-decoration:underline;text-underline-offset:4px"><?php echo esc_html( $bx_email ); ?></a></span></div></div><?php endif; ?>
		<?php if ( $bx_addr ) : ?><div class="cfact"><?php echo bx_icon( 'i-box' ); // phpcs:ignore ?><div><b><?php esc_html_e( 'Mailing address', 'byraluxe' ); ?></b><span><?php echo nl2br( esc_html( $bx_addr ) ); // phpcs:ignore ?></span></div></div><?php endif; ?>
		<?php if ( $bx_hours ) : ?><div class="cfact"><?php echo bx_icon( 'i-sun' ); // phpcs:ignore ?><div><b><?php esc_html_e( 'Hours', 'byraluxe' ); ?></b><span><?php echo esc_html( $bx_hours ); ?></span></div></div><?php endif; ?>
	</div>
</section>
