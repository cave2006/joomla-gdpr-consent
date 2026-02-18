<?php
/*
 * @package     Joomla.System.Easyconsent
 * @version     1.0.0
 * @author      CaveDesign Studio
 * @copyright   Copyright (c) 2026 CaveDesign Studio. All Rights Reserved.
 * @license     GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

/**
 * Layout for GDPR Consent Checkbox - Pure HTML (no framework)
 *
 * Uses native HTML5 <dialog> element for modal display.
 *
 * @var  array  $displayData
 *
 * @since  1.0.0
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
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

$dialogHtml = '';

if ($displayType === 'modal')
{
	$dialogId      = 'gdpr-dialog-' . $id;
	$dialogIdSafe  = json_encode($dialogId, JSON_HEX_APOS | JSON_HEX_QUOT);
	$onclick       = 'document.getElementById(' . $dialogIdSafe . ').showModal(); event.preventDefault(); event.stopPropagation();';
	$linkHtml      = '<a href="#" onclick="' . htmlspecialchars($onclick, ENT_QUOTES, 'UTF-8') . '">' . $linkText . '</a>';

	ob_start();
	?>
	<dialog id="<?php echo $dialogId; ?>" class="gdpr-dialog">
		<div class="gdpr-dialog-header">
			<h3><?php echo $linkText; ?></h3>
			<button type="button" class="gdpr-dialog-close"
					aria-label="<?php echo Text::_('JLIB_HTML_BEHAVIOR_CLOSE'); ?>"
					onclick="this.closest('dialog').close()">
				&times;
			</button>
		</div>
		<div class="gdpr-dialog-body">
			<iframe src="<?php echo $privacyUrl; ?>" loading="lazy"></iframe>
		</div>
	</dialog>
	<?php
	$dialogHtml = ob_get_clean();
}
else
{
	$linkHtml = '<a href="' . $privacyUrl . '" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">'
		. $linkText . '</a>';
}

$labelHtml = sprintf($textPre, $linkHtml);
$star      = !empty($field['required']) ? ' <span class="star" aria-hidden="true">*</span>' : '';

// Load CSS via WebAssetManager for modal mode
if ($displayType === 'modal')
{
	$app = Factory::getApplication();
	$wa  = $app->getDocument()->getWebAssetManager();

	if (!$wa->assetExists('style', 'plg_system_easyconsent.consent'))
	{
		$wa->registerStyle('plg_system_easyconsent.consent', 'plg_system_easyconsent/css/consent.css');
	}

	$wa->useStyle('plg_system_easyconsent.consent');
}
?>

<div class="control-group">
	<label class="checkbox">
		<input type="checkbox"
			   name="<?php echo $name; ?>"
			   id="<?php echo $id; ?>"
			   value="<?php echo $value; ?>"
			   class="<?php echo $class; ?>"
				<?php echo $checked . $required; ?>>

		<?php echo $labelHtml . $star; ?>
	</label>
</div>

<?php echo $dialogHtml; ?>
