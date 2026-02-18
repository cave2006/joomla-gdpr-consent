<?php
/**
 * Layout for UIkit 3 (YOOtheme Pro)
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

/** @var array $displayData */
$field       = $displayData;

// Стандартные атрибуты чекбокса
$id          = htmlspecialchars($field['id'], ENT_QUOTES, 'UTF-8');
$name        = htmlspecialchars($field['name'], ENT_QUOTES, 'UTF-8');
$value       = htmlspecialchars($field['value'] ?? '1', ENT_QUOTES, 'UTF-8');
$checked     = !empty($field['checked']) ? ' checked' : '';
$required    = !empty($field['required']) ? ' required aria-required="true"' : '';
$class       = htmlspecialchars($field['class'] ?? '', ENT_QUOTES, 'UTF-8');

// Кастомные атрибуты из XML (переданные через GdprcheckboxField)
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

// Переменная для хранения HTML модального окна (если нужно)
$modalHtml = '';

// --- ЛОГИКА ОТОБРАЖЕНИЯ (VIEW LOGIC) ---

if ($displayType === 'modal')
{
	// Генерируем уникальный ID для модалки
	$modalId = 'modal-consent-' . $id;

	// Ссылка-триггер (uk-toggle)
	// event.stopPropagation() обязателен, иначе клик по ссылке переключит чекбокс
	$linkHtml = '<a href="#' . $modalId . '" uk-toggle onclick="event.stopPropagation();">' . $linkText . '</a>';

	// HTML модального окна
	// Используем iframe для загрузки статьи (tmpl=component)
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
	// Обычная ссылка в новой вкладке
	$linkHtml = '<a href="' . $privacyUrl . '" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();">' . $linkText . '</a>';
}

// Формируем итоговый текст лейбла
$labelHtml = sprintf($textPre, $linkHtml);
$star = !empty($field['required']) ? ' <span class="star uk-text-danger" aria-hidden="true">*</span>' : '';

?>

	<!-- Вывод чекбокса -->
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

	<!-- Вывод модального окна (скрыто по умолчанию, UIkit переместит его в конец body) -->
<?php echo $modalHtml; ?>