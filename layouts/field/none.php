<?php
/**
 * Layout for Pure HTML (No Framework) using native <dialog>
 *
 * Note: This layout requires the consent-modal.js and consent.css files
 * to be loaded in the document head. Use WebAssetManager to include them:
 *
 * $wa = $app->getDocument()->getWebAssetManager();
 * $wa->useStyle('plg_system_easyconsent.consent')
 *    ->useScript('plg_system_easyconsent.consent-modal');
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

/** @var array $displayData */
$field       = $displayData;

// Стандартные атрибуты
$id          = htmlspecialchars($field['id'], ENT_QUOTES, 'UTF-8');
$name        = htmlspecialchars($field['name'], ENT_QUOTES, 'UTF-8');
$value       = htmlspecialchars($field['value'] ?? '1', ENT_QUOTES, 'UTF-8');
$checked     = !empty($field['checked']) ? ' checked' : '';
$required    = !empty($field['required']) ? ' required aria-required="true"' : '';
$class       = htmlspecialchars($field['class'] ?? '', ENT_QUOTES, 'UTF-8');

// Кастомные атрибуты
$privacyUrl  = htmlspecialchars($field['privacy_url'] ?? '#', ENT_QUOTES, 'UTF-8');
$displayType = htmlspecialchars($field['display_type'] ?? 'blank', ENT_QUOTES, 'UTF-8');
$textPre     = htmlspecialchars($field['text_pre'] ?? 'I agree to %s', ENT_QUOTES, 'UTF-8');
$linkText    = htmlspecialchars($field['link_text'] ?? 'Policy', ENT_QUOTES, 'UTF-8');

// Переменная для HTML диалога
$dialogHtml = '';

// --- ЛОГИКА (VIEW LOGIC) ---

if ($displayType === 'modal')
{
	// Уникальный ID для диалога
	$dialogId = 'gdpr-dialog-' . $id;

	// Ссылка-триггер с data-атрибутом вместо inline JS (CSP compliant)
	$linkHtml = '<a href="#" class="gdpr-modal-trigger" data-dialog-id="' . $dialogId . '">' . $linkText . '</a>';

	// HTML Диалога
	ob_start();
	?>
	<dialog id="<?php echo $dialogId; ?>" class="gdpr-dialog">
		<div class="gdpr-dialog-header">
			<h3><?php echo $linkText; ?></h3>
			<button type="button" class="gdpr-dialog-close" aria-label="<?php echo Text::_('JLIB_HTML_BEHAVIOR_CLOSE'); ?>">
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
	// Обычная ссылка
	$linkHtml = '<a href="' . $privacyUrl . '" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">' . $linkText . '</a>';
}

$labelHtml = sprintf($textPre, $linkHtml);
$star = !empty($field['required']) ? ' <span class="star" aria-hidden="true">*</span>' : '';

// Register and use web assets for 'none' framework mode
if ($displayType === 'modal')
{
	$app = Factory::getApplication();
	$wa  = $app->getDocument()->getWebAssetManager();

	if (!$wa->assetExists('style', 'plg_system_easyconsent.consent'))
	{
		$wa->registerStyle('plg_system_easyconsent.consent', 'plg_system_easyconsent/consent.css');
	}

	if (!$wa->assetExists('script', 'plg_system_easyconsent.consent-modal'))
	{
		$wa->registerScript('plg_system_easyconsent.consent-modal', 'plg_system_easyconsent/consent-modal.js')
			->addDependency('core');
	}

	$wa->useStyle('plg_system_easyconsent.consent')
		->useScript('plg_system_easyconsent.consent-modal');
}
?>

	<!-- Вывод чекбокса -->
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

	<!-- Вывод диалога (скрыт по умолчанию браузером) -->
<?php echo $dialogHtml; ?>
