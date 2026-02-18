<?php

namespace Joomla\Plugin\System\Easyconsent\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\Field\CheckboxField;

class GdprcheckboxField extends CheckboxField
{
	/**
	 * Тип поля (используется в XML как type="gdprcheckbox")
	 * @var string
	 */
	protected $type = 'gdprcheckbox';

	/**
	 * Переопределяем метод получения данных для макета.
	 * Стандартный CheckboxField отбрасывает кастомные атрибуты.
	 * Мы исправляем это, добавляя все атрибуты из XML в массив данных.
	 *
	 * @return  array
	 */
	public function getLayoutData(): array
	{
		// 1. Получаем стандартные данные (name, id, value, checked...)
		$data = parent::getLayoutData();

		// 2. Проходим по всем атрибутам XML тега <field>
		foreach ($this->element->attributes() as $key => $value)
		{
			// Добавляем их в массив, если их там еще нет
			if (!isset($data[$key]))
			{
				$data[$key] = (string) $value;
			}
		}

		return $data;
	}
}