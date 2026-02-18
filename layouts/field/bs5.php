<?php
/**
 * @var   array   $displayData  Layout data
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

$field       = $displayData;
$id          = htmlspecialchars($field['id'], ENT_QUOTES, 'UTF-8');
$name        = htmlspecialchars($field['name'], ENT_QUOTES, 'UTF-8');
$value       = htmlspecialchars($field['value'] ?? '1', ENT_QUOTES, 'UTF-8');
$checked     = !empty($field['checked']) ? ' checked' : '';
$required    = !empty($field['required']) ? ' required aria-required="true"' : '';
$class       = htmlspecialchars($field['class'] ?? '', ENT_QUOTES, 'UTF-8');

// Получаем наши кастомные данные, которые пробросил GdprcheckboxField
$privacyUrl  = htmlspecialchars($field['privacy_url'] ?? '#', ENT_QUOTES, 'UTF-8');
$displayType = htmlspecialchars($field['display_type'] ?? 'blank', ENT_QUOTES, 'UTF-8');
$textPre     = htmlspecialchars($field['text_pre'] ?? 'I agree to %s', ENT_QUOTES, 'UTF-8');
$linkText    = htmlspecialchars($field['link_text'] ?? 'Policy', ENT_QUOTES, 'UTF-8');

// Register and use web assets for modal mode
if ($displayType === 'modal')
{
	$app = Factory::getApplication();
	$wa  = $app->getDocument()->getWebAssetManager();

	if (!$wa->assetExists('style', 'plg_system_easyconsent.consent'))
	{
		$wa->registerStyle('plg_system_easyconsent.consent', 'plg_system_easyconsent/consent.css');
	}

	$wa->useStyle('plg_system_easyconsent.consent');
}

// Логика отображения (View Logic)
if ($displayType === 'modal')
{
	$modalId = 'modal-' . $id;

	// Ссылка-триггер
	$linkHtml = HTMLHelper::link(
			$privacyUrl,
			$linkText,
			[
					'data-bs-toggle' => 'modal',
					'data-bs-target' => '#' . $modalId,
					'onclick'        => 'event.stopPropagation();'
			]
	);

	// Модальное окно
	echo HTMLHelper::_(
			'bootstrap.renderModal',
			$modalId,
			[
					'url'    => $privacyUrl,
					'title'  => $linkText,
					'height' => '100%',
					'width'  => '100%',
					'modalWidth' => 80,
					'bodyHeight' => 70,
					'footer' => '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">' . Text::_('JLIB_HTML_BEHAVIOR_CLOSE') . '</button>',
			]
	);
}
else
{
	$linkHtml = '<a href="' . $privacyUrl . '" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">' . $linkText . '</a>';
}

$labelHtml = sprintf($textPre, $linkHtml);
$star = !empty($field['required']) ? ' <span class="star" aria-hidden="true">*</span>' : '';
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