<?php
/*
 * @package     Joomla.System.Easyconsent
 * @version     1.0.0
 * @author      CaveDesign Studio
 * @copyright   Copyright (c) 2026 CaveDesign Studio. All Rights Reserved.
 * @license     GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

/**
 * Layout for GDPR Consent Checkbox - UIkit 3
 *
 * @var  array  $displayData
 *
 * @since  1.0.0
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$field       = $displayData;
$id          = htmlspecialchars($field['id'], ENT_QUOTES, 'UTF-8');
$name        = htmlspecialchars($field['name'], ENT_QUOTES, 'UTF-8');
$value       = htmlspecialchars($field['value'] ?? '1', ENT_QUOTES, 'UTF-8');
$checked     = !empty($field['checked']) ? ' checked' : '';
$required    = !empty($field['required']) ? ' required aria-required="true"' : '';
$class       = htmlspecialchars($field['class'] ?? '', ENT_QUOTES, 'UTF-8');

$privacyUrl  = htmlspecialchars($field['privacy_url'] ?? '#', ENT_QUOTES, 'UTF-8');
$displayType = htmlspecialchars($field['display_type'] ?? 'blank', ENT_QUOTES, 'UTF-8');
$textPre     = htmlspecialchars($field['text_pre'] ?? 'I agree to %s', ENT_QUOTES, 'UTF-8');
$linkText    = htmlspecialchars($field['link_text'] ?? 'Policy', ENT_QUOTES, 'UTF-8');

$modalHtml = '';

if ($displayType === 'modal')
{
	$modalId = 'modal-consent-' . $id;

	$linkHtml = '<a href="#' . $modalId . '" uk-toggle onclick="event.stopPropagation();">' . $linkText . '</a>';

	ob_start();
	?>
	<div id="<?php echo $modalId; ?>" class="uk-modal-container" uk-modal>
		<div class="uk-modal-dialog uk-modal-body" uk-overflow-auto>
			<button class="uk-modal-close-default" type="button" uk-close></button>
			<h2 class="uk-modal-title"><?php echo $linkText; ?></h2>
			<div class="uk-margin">
				<iframe src="<?php echo $privacyUrl; ?>"
						width="100%"
						height="500"
						frameborder="0"
						style="border: 1px solid #e5e5e5; min-height: 50vh;">
				</iframe>
			</div>
		</div>
	</div>
	<?php
	$modalHtml = ob_get_clean();
}
else
{
	$linkHtml = '<a href="' . $privacyUrl . '" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">'
		. $linkText . '</a>';
}

$labelHtml = sprintf($textPre, $linkHtml);
$star      = !empty($field['required']) ? ' <span class="star uk-text-danger" aria-hidden="true">*</span>' : '';
?>

<div class="uk-margin-small">
	<label class="uk-text-small">
		<input type="checkbox"
			   name="<?php echo $name; ?>"
			   id="<?php echo $id; ?>"
			   value="<?php echo $value; ?>"
			   class="<?php echo $class; ?>"
				<?php echo $checked . $required; ?>>

		<span class="uk-margin-small-left">
			<?php echo $labelHtml . $star; ?>
		</span>
	</label>
</div>

<?php echo $modalHtml; ?>
