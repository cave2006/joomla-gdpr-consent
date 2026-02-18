<?php
/*
 * @package     Joomla.System.Easyconsent
 * @version     1.0.0
 * @author      CaveDesign Studio
 * @copyright   Copyright (c) 2026 CaveDesign Studio. All Rights Reserved.
 * @license     GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

namespace Joomla\Plugin\System\Easyconsent\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\Field\CheckboxField;

/**
 * GDPR Consent Checkbox Field.
 *
 * Custom field type for GDPR consent checkbox with privacy policy link.
 *
 * @since  1.0.0
 */
class GdprcheckboxField extends CheckboxField
{
	/**
	 * The type of input form field to display.
	 *
	 * @var    string
	 *
	 * @since  1.0.0
	 */
	protected $type = 'gdprcheckbox';

	/**
	 * Method to get the data to be passed to the layout for rendering.
	 *
	 * @return  array
	 *
	 * @since   1.0.0
	 */
	public function getLayoutData(): array
	{
		$data = parent::getLayoutData();

		// Add all XML attributes to layout data
		foreach ($this->element->attributes() as $key => $value)
		{
			if (!isset($data[$key]))
			{
				$data[$key] = (string) $value;
			}
		}

		return $data;
	}
}