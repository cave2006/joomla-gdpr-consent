/**
 * Easy GDPR Consent - Modal Handler
 *
 * Handles modal dialog interactions for GDPR consent forms.
 * Supports native <dialog> elements with CSP-compliant event handling.
 *
 * @package     Joomla.Plugin
 * @subpackage  System.easyconsent
 * @since       1.0.0
 */

(function () {
	'use strict';

	/**
	 * Initialize modal triggers on page load.
	 *
	 * @since   1.0.0
	 */
	function initModalTriggers() {
		// Find all modal trigger links
		const triggers = document.querySelectorAll('.gdpr-modal-trigger');

		triggers.forEach(function (trigger) {
			trigger.addEventListener('click', function (event) {
				event.preventDefault();
				event.stopPropagation();

				const dialogId = trigger.getAttribute('data-dialog-id');

				if (dialogId) {
					const dialog = document.getElementById(dialogId);

					if (dialog instanceof HTMLDialogElement) {
						dialog.showModal();
					}
				}
			});
		});

		// Find all dialog close buttons
		const closeButtons = document.querySelectorAll('.gdpr-dialog-close');

		closeButtons.forEach(function (button) {
			button.addEventListener('click', function () {
				const dialog = button.closest('dialog');

				if (dialog) {
					dialog.close();
				}
			});
		});

		// Close dialog on backdrop click
		const dialogs = document.querySelectorAll('dialog.gdpr-dialog');

		dialogs.forEach(function (dialog) {
			dialog.addEventListener('click', function (event) {
				const rect = dialog.getBoundingClientRect();
				const isInDialog = (
					event.clientX >= rect.left &&
					event.clientX <= rect.right &&
					event.clientY >= rect.top &&
					event.clientY <= rect.bottom
				);

				if (!isInDialog) {
					dialog.close();
				}
			});
		});
	}

	// Initialize on DOM ready
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initModalTriggers);
	} else {
		initModalTriggers();
	}
})();
