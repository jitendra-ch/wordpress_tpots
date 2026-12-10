<?php
/**
 * "Register your interest" modal with the lead form and thank you message.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$university_groups    = university_lead_programmes();
$university_locations = university_lead_locations();
$university_select    = __( 'Select an option', 'university-programs' );
$university_privacy   = get_privacy_policy_url();
?>
<dialog id="enquire" class="lead-modal" aria-labelledby="lead-modal-title" data-lead-modal>
	<div class="lead-modal__header">
		<h2 id="lead-modal-title" class="lead-modal__title"><?php esc_html_e( 'Register your interest', 'university-programs' ); ?></h2>
		<button class="lead-modal__close" type="button" data-lead-close <?php echo program_track_attr( 'button', 'close-enquiry-form', 'lead-form', 'componentButton' ); ?>>
			<?php university_icon( 'close' ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Close', 'university-programs' ); ?></span>
		</button>
	</div>

	<div class="lead-modal__success" role="status" tabindex="-1" hidden data-lead-success>
		<svg class="lead-modal__success-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m8 12.4 2.7 2.6L16.2 9.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
		<p>
			<strong><?php esc_html_e( 'Thank you for registering your interest', 'university-programs' ); ?></strong>
			<?php esc_html_e( "We'll send you helpful information and updates about this programme, the application process, and more.", 'university-programs' ); ?>
		</p>
	</div>

	<form class="lead-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-lead-form
		data-msg-required="<?php esc_attr_e( 'This field is required.', 'university-programs' ); ?>"
		data-msg-check="<?php esc_attr_e( 'Please check the highlighted fields.', 'university-programs' ); ?>"
		data-msg-failed="<?php esc_attr_e( 'Something went wrong. Please try again.', 'university-programs' ); ?>"
	>
		<input type="hidden" name="action" value="university_lead">
		<?php wp_nonce_field( 'university_lead', 'university_lead_nonce', false ); ?>

		<div class="lead-form__honeypot" aria-hidden="true">
			<label for="lead-website"><?php esc_html_e( 'Leave this field empty', 'university-programs' ); ?></label>
			<input id="lead-website" type="text" name="website" tabindex="-1" autocomplete="off">
		</div>

		<div class="lead-form__fields">
			<p class="lead-form__error" role="alert" hidden data-lead-error></p>

			<div class="lead-form__field lead-form__field--full">
				<label for="lead-enquiring-as"><?php esc_html_e( 'I am enquiring as', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<select id="lead-enquiring-as" name="enquiring_as" required>
					<option value=""><?php echo esc_html( $university_select ); ?></option>
					<?php foreach ( university_lead_enquirer_types() as $university_value => $university_label ) : ?>
						<option value="<?php echo esc_attr( $university_value ); ?>"><?php echo esc_html( $university_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="lead-form__field">
				<label for="lead-level"><?php esc_html_e( 'Level of interest', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<select id="lead-level" name="level" required data-lead-level>
					<option value=""><?php echo esc_html( $university_select ); ?></option>
					<?php foreach ( $university_groups as $university_slug => $university_group ) : ?>
						<option value="<?php echo esc_attr( $university_slug ); ?>"><?php echo esc_html( $university_group['term']->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="lead-form__field">
				<label for="lead-programme"><?php esc_html_e( 'Programme of interest', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<select id="lead-programme" name="programme" required data-lead-programme>
					<option value=""><?php echo esc_html( $university_select ); ?></option>
					<?php foreach ( $university_groups as $university_slug => $university_group ) : ?>
						<optgroup label="<?php echo esc_attr( $university_group['term']->name ); ?>" data-level="<?php echo esc_attr( $university_slug ); ?>">
							<?php foreach ( $university_group['programs'] as $university_program ) : ?>
								<option value="<?php echo esc_attr( $university_program->ID ); ?>"><?php echo esc_html( get_the_title( $university_program ) ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="lead-form__field">
				<label for="lead-first-name"><?php esc_html_e( 'First name', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<input id="lead-first-name" type="text" name="first_name" maxlength="60" autocomplete="given-name" required>
			</div>

			<div class="lead-form__field">
				<label for="lead-last-name"><?php esc_html_e( 'Last name', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<input id="lead-last-name" type="text" name="last_name" maxlength="60" autocomplete="family-name" required>
			</div>

			<div class="lead-form__field">
				<label for="lead-country"><?php esc_html_e( 'Country', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<select id="lead-country" name="country" required data-lead-country>
					<option value=""><?php echo esc_html( $university_select ); ?></option>
					<?php foreach ( array_keys( $university_locations ) as $university_country ) : ?>
						<option value="<?php echo esc_attr( $university_country ); ?>"><?php echo esc_html( $university_country ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="lead-form__field">
				<label for="lead-city"><?php esc_html_e( 'City', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<select id="lead-city" name="city" required data-lead-city>
					<option value=""><?php echo esc_html( $university_select ); ?></option>
					<?php foreach ( $university_locations as $university_country => $university_cities ) : ?>
						<optgroup label="<?php echo esc_attr( $university_country ); ?>" data-country="<?php echo esc_attr( $university_country ); ?>">
							<?php foreach ( $university_cities as $university_city ) : ?>
								<option value="<?php echo esc_attr( $university_city ); ?>"><?php echo esc_html( $university_city ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="lead-form__field">
				<label for="lead-phone"><?php esc_html_e( 'Phone number', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<input id="lead-phone" type="tel" name="phone" value="+91" maxlength="20" autocomplete="tel" required>
			</div>

			<div class="lead-form__field">
				<label for="lead-email"><?php esc_html_e( 'Email', 'university-programs' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<input id="lead-email" type="email" name="email" maxlength="100" autocomplete="email" required>
			</div>
		</div>

		<div class="lead-form__footer">
			<p class="lead-form__consent">
				<?php esc_html_e( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'university-programs' ); ?>
				<?php if ( $university_privacy ) : ?>
					<a href="<?php echo esc_url( $university_privacy ); ?>"><?php esc_html_e( 'Privacy Policy', 'university-programs' ); ?></a>
				<?php endif; ?>
			</p>
			<button class="lead-form__submit" type="submit" data-lead-submit <?php echo program_track_attr( 'button', 'submit-enquiry-form', 'lead-form', 'componentButton' ); ?>><?php esc_html_e( 'Submit', 'university-programs' ); ?></button>
		</div>
	</form>
</dialog>
