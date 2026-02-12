<?php

namespace Joomla\Plugin\System\Easyconsent\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

final class EasyConsent extends CMSPlugin implements SubscriberInterface
{
	/**
	 * Load the language file on instantiation.
	 *
	 * @var    bool
	 *
	 * @since  __DEPLOY_VERSION__
	 */
	protected $autoloadLanguage = true;

	/**
	 * Returns an array of events this subscriber will listen to.
	 *
	 * @return  array
	 *
	 * @since   __DEPLOY_VERSION__
	 */
	public static function getSubscribedEvents(): array
	{
		return [
			'onContentPrepareForm' => 'onContentPrepareForm',
		];
	}

	/**
	 * Method add consent checkbox
	 * @param   Event  $event
	 *
	 * @return void
	 * @since __DEPLOY_VERSION__
	 */
	public function onContentPrepareForm(Event $event): void
	{
		if ($this->getApplication()->isClient('administrator'))
		{
			return;
		}

		$form = $event->getArgument('subject');

		if (!$form instanceof Form)
		{
			return;
		}

		$targetForms = (array) $this->params->get('target_forms', []);
		$customRaw = (string) $this->params->get('custom_target_forms', '');

		if ($customRaw !== '')
		{
			$customList = preg_split('/[\s,]+/', $customRaw, -1, PREG_SPLIT_NO_EMPTY);

			$targetForms = array_merge($targetForms, $customList);
		}

		$formName    = $form->getName();

		if (!in_array($formName, $targetForms, true))
		{
			return;
		}

		$articleId = (int) $this->params->get('privacy_article');

		if (!$articleId)
		{
			return;
		}

		$link  = Route::_('index.php?option=com_content&view=article&id=' . $articleId);
		$label = Text::sprintf('PLG_SYSTEM_EASYCONSENT_LABEL_HTML', $link);

		$framework = $this->params->get('framework', 'bs5');
		$class     = 'required';

		if ($framework === 'uikit3')
		{
			$class .= ' uk-checkbox';
		}
		elseif ($framework === 'bs5')
		{
			$class .= ' form-check-input';
		}

		$fieldsetMap = [
			'com_users.reset_request'  => 'default',
			'com_users.reset_confirm'  => 'default',
			'com_users.registration'   => 'default',
			'com_users.login'          => 'credentials',
			'com_contact.contact'      => 'contact',
		];

		$fieldsetName = $fieldsetMap[$formName] ?? 'default';

		$xml = '
				<form>
				    <fieldset name="' . $fieldsetName . '" addfieldprefix="Joomla\Plugin\System\Easyconsent\Field">
				        <field name="gdpr_consent" type="consent" 
				            label="' . htmlspecialchars($label, ENT_QUOTES) . '"
				            class="' . $class . '"
				            framework="' . $framework . '"
				            required="true"
				            value="1"
							filter="int"
							hiddenLabel="true"
						/>
				    </fieldset>
				</form>
				';

		$form->load($xml);
	}
}