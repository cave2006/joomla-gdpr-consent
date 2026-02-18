<?php
/*
 * @package     Joomla.System.Easyconsent
 * @version     1.0.0
 * @author      CaveDesign Studio
 * @copyright   Copyright (c) 2026 CaveDesign Studio. All Rights Reserved.
 * @license     GNU/GPL license: https://www.gnu.org/copyleft/gpl.html
 */

namespace Joomla\Plugin\System\Easyconsent\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;
use Joomla\Registry\Registry;

/**
 * Easy GDPR Consent plugin.
 *
 * Adds a mandatory consent checkbox to Joomla forms for GDPR compliance.
 *
 * @since  1.0.0
 */
class Easyconsent extends CMSPlugin implements SubscriberInterface
{
	/**
	 * Load the language file on instantiation.
	 *
	 * @var    bool
	 *
	 * @since  1.0.0
	 */
	protected $autoloadLanguage = true;

	/**
	 * Cached privacy URLs to avoid repeated route generation.
	 *
	 * @var    array
	 *
	 * @since  1.0.0
	 */
	private static array $cachedPrivacyUrls = [];

	/**
	 * Constructor.
	 *
	 * @param   object  $dispatcher  The event dispatcher.
	 * @param   array   $config      The plugin configuration array.
	 *                              Contains 'params' key with plugin parameters.
	 *
	 * @since   1.0.0
	 */
	public function __construct(object $dispatcher, array $config = [])
	{
		// Extract params from config - Joomla stores them in 'params' key
		$params = $config['params'] ?? [];

		// Convert to Registry if needed
		if (!empty($params) && !($params instanceof Registry))
		{
			$config['params'] = new Registry($params);
		}

		parent::__construct($dispatcher, $config);
	}

	/**
	 * Mapping of form names to fieldset names.
	 *
	 * @var    array
	 *
	 * @since  1.0.0
	 */
	private const FIELDSET_MAP = [
		'com_users.reset_request' => 'default',
		'com_users.reset_confirm' => 'default',
		'com_users.registration'  => 'default',
		'com_users.remind'        => 'default',
		'com_users.login'         => 'credentials',
		'com_contact.contact'     => 'contact',
	];

	/**
	 * Returns an array of events this subscriber will listen to.
	 *
	 * @return  array
	 *
	 * @since   1.0.0
	 */
	public static function getSubscribedEvents(): array
	{
		return [
			'onContentPrepareForm' => 'onContentPrepareForm',
		];
	}

	/**
	 * Adds GDPR consent checkbox to specified forms.
	 *
	 * @param   Event  $event  The event arguments.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	public function onContentPrepareForm(Event $event): void
	{
		$app = $this->getApplication();

		// Skip in administrator area
		if ($app->isClient('administrator'))
		{
			return;
		}

		$form = $event->getArgument('subject');

		if (!$form instanceof Form)
		{
			return;
		}

		// Get target forms from plugin configuration
		$targetForms = $this->getTargetForms();

		$formName = $form->getName();

		if (!\in_array($formName, $targetForms, true))
		{
			return;
		}

		// Get privacy article ID
		$articleId = (int) $this->params->get('privacy_article');

		if (!$articleId)
		{
			Log::add(
				'Easyconsent: Privacy article not configured for form ' . $formName,
				Log::WARNING,
				'easyconsent'
			);

			return;
		}

		$displayType = $this->params->get('display_type', 'blank');
		$framework   = $this->params->get('framework', 'bs5');

		$privacyUrl = $this->getPrivacyUrl($articleId, $displayType);

		$textPre  = Text::_('PLG_SYSTEM_EASYCONSENT_TEXT_PRE');
		$linkText = Text::_('PLG_SYSTEM_EASYCONSENT_LINK_TEXT');

		$class = 'required';

		if ($framework === 'uikit3')
		{
			$class .= ' uk-checkbox';
		}
		elseif ($framework === 'bs5')
		{
			$class .= ' form-check-input';
		}

		$fieldsetName = self::FIELDSET_MAP[$formName] ?? 'default';
		$layoutPath   = 'plugins.system.easyconsent.field.' . $framework;

		$xml = '
				<form>
				    <fieldset name="' . $fieldsetName . '" addfieldprefix="Joomla\Plugin\System\Easyconsent\Field">
                        <field name="gdpr_consent" type="gdprcheckbox"
                            layout="' . $layoutPath . '"
                            class="' . $class . '"
                            required="true"
                            value="1"
                            filter="int"
                            hiddenLabel="true"
                            privacy_url="' . htmlspecialchars($privacyUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"
                            display_type="' . $displayType . '"
                            text_pre="' . htmlspecialchars($textPre, ENT_QUOTES, 'UTF-8') . '"
                            link_text="' . htmlspecialchars($linkText, ENT_QUOTES, 'UTF-8') . '"
                        />
                    </fieldset>
				</form>
				';

		try
		{
			$form->load($xml);
		}
		catch (\Exception $e)
		{
			Log::add(
				'Easyconsent: Failed to load form XML - ' . $e->getMessage(),
				Log::ERROR,
				'easyconsent'
			);
		}
	}

	/**
	 * Get merged list of target forms from configuration.
	 *
	 * @return  array
	 *
	 * @since   1.0.0
	 */
	private function getTargetForms(): array
	{
		$targetForms = (array) $this->params->get('target_forms', []);
		$customRaw   = (string) $this->params->get('custom_target_forms', '');

		if ($customRaw !== '')
		{
			$customList = preg_split('/[\s,]+/', $customRaw, -1, PREG_SPLIT_NO_EMPTY);

			if (\is_array($customList))
			{
				$targetForms = array_merge($targetForms, $customList);
			}
		}

		return array_unique($targetForms);
	}

	/**
	 * Get cached or generate privacy policy URL.
	 *
	 * @param   integer  $articleId    Article ID.
	 * @param   string   $displayType  Display type (blank or modal).
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function getPrivacyUrl(int $articleId, string $displayType = 'blank'): string
	{
		$cacheKey = $articleId . ':' . $displayType;

		if (!isset(self::$cachedPrivacyUrls[$cacheKey]))
		{
			$urlParams = 'index.php?option=com_content&view=article&id=' . $articleId;

			if ($displayType === 'modal')
			{
				$urlParams .= '&tmpl=component';
			}

			self::$cachedPrivacyUrls[$cacheKey] = Route::_($urlParams);
		}

		return self::$cachedPrivacyUrls[$cacheKey];
	}
}
