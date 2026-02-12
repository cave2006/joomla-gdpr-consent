<?php
namespace Joomla\Plugin\System\Easyconsent\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

class ConsentField extends FormField
{
	protected $type = 'Consent';

	protected function getLabel()
	{
		return null;
	}

	protected function getInput()
	{
		$framework = (string) ($this->element['framework'] ?? 'bs5');
		$labelHtml = Text::_((string) $this->element['label']);
		$required  = $this->required ? ' required aria-required="true"' : '';

		$checked = ($this->value == 1) ? ' checked' : '';

		$classes = ['required'];

		if ($framework === 'bs5') {
			$classes[] = 'form-check-input';
		} elseif ($framework === 'uikit3') {
			$classes[] = 'uk-checkbox';
		}

		$classAttr = 'class="' . implode(' ', $classes) . '"';

		$input = sprintf(
			'<input type="checkbox" name="%s" id="%s" value="1" %s %s %s>',
			$this->name,
			$this->id,
			$classAttr,
			$checked,
			$required
		);

		if ($this->required) {
			$labelHtml .= ' <span class="star" aria-hidden="true">*</span>';
		}

		// --- BOOTSTRAP 5 ---
		// .form-check > (input + label)
		if ($framework === 'bs5') {
			return sprintf(
				'<div class="form-check">%s<label class="form-check-label" for="%s">%s</label></div>',
				$input,
				$this->id,
				$labelHtml
			);
		}

		// --- UIKIT 3 ---
		if ($framework === 'uikit3') {
			return sprintf(
				'<label class="uk-text-small">%s <span class="uk-margin-small-left">%s</span></label>',
				$input,
				$labelHtml
			);
		}

		// --- DEFAULT / NO FRAMEWORK ---
		return sprintf(
			'<label>%s %s</label>',
			$input,
			$labelHtml
		);
	}
}