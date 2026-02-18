<?php
/*
 * @package     Joomla.System.Easyconsent
 * @version     1.0.0
 * @author      CaveDesign Studio
 * @copyright   Copyright (c) 2026 CaveDesign Studio. All Rights Reserved.
 * @license     GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

/**
 * Layout for GDPR Consent Checkbox - Bootstrap 5
 *
 * @var  array  $displayData  Layout data
 *
 * @since  1.0.0
 */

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

if ($displayType === 'modal')
{
	$modalId = 'modal-' . $id;

	$linkHtml = HTMLHelper::link(
		$privacyUrl,
		$linkText,
		[
			'data-bs-toggle' => 'modal',
			'data-bs-target' => '#' . $modalId,
			'onclick'        => 'event.stopPropagation();'
		]
	);

	echo HTMLHelper::_(
		'bootstrap.renderModal',
		$modalId,
		[
			'url'        => $privacyUrl,
			'title'      => $linkText,
			'height'     => '100%',
			'width'      => '100%',
			'modalWidth' => 80,
			'bodyHeight' => 70,
			'footer'     => '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">'
				. Text::_('JLIB_HTML_BEHAVIOR_CLOSE') . '</button>',
		]
	);
}
else
{
	$linkHtml = '<a href="' . $privacyUrl . '" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">'
		. $linkText . '</a>';
}

$labelHtml = sprintf($textPre, $linkHtml);
$star      = !empty($field['required']) ? ' <span class="star" aria-hidden="true">*</span>' : '';
?>

<div class="form-check">
	<input type="checkbox"
		   name="<?php echo $name; ?>"
		   id="<?php echo $id; ?>"
		   value="<?php echo $value; ?>"
		   class="<?php echo $class; ?>"
			<?php echo $checked . $required; ?>>

	<label class="form-check-label" for="<?php echo $id; ?>">
		<?php echo $labelHtml . $star; ?>
	</label>
</div>
