<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Extension\Service\Provider\PluginDispatcher;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Joomla\CMS\Application\ApplicationInterface;
use Joomla\Plugin\System\Easyconsent\Extension\Easyconsent;

return new class implements ServiceProviderInterface {

	/**
	 * Registers the service provider with a DI container.
	 *
	 * @param   Container  $container  The DI container.
	 *
	 * @since   1.0.0
	 */
	public function register(Container $container)
	{
		$container->registerServiceProvider(new PluginDispatcher('\\Joomla\\Plugin\\System\\Easyconsent'));

		$container->set(
			PluginInterface::class,
			function (Container $container) {
				$plugin = new Easyconsent(
					$container->get(DispatcherInterface::class),
					$container->get('config')->get('plugins.easyconsent', [])
				);

				$plugin->setApplication($container->get(ApplicationInterface::class));

				return $plugin;
			}
		);
	}
};
