<?php

declare(strict_types=1);

/** generated from /home/tac/g/survos/survos/vendor/survos/maker-bundle/templates/skeleton/bundle/src/Bundle.tpl.php */

namespace Survos\BingNewsBundle;

use Survos\BingNewsBundle\Controller\BingNewsController;
use Survos\BingNewsBundle\Form\SearchFormType;
use Survos\BingNewsBundle\Service\BingNewsService;
use Survos\BingNewsBundle\Twig\TwigExtension;
use Survos\Kit\AbstractSurvosBundle;
use Survos\Kit\Routing\ConfigurableRoutesInterface;
use Survos\Kit\SurvosKitBundle;
use Survos\Kit\Traits\HasConfigurableRoutes;
use Survos\SimpleDatatables\SurvosSimpleDatatablesBundle;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Reference;

#[RequiredBundle(SurvosKitBundle::class)]
// Symfony\Component\HttpKernel\Bundle\Bundle <-- Flex auto-registration marker (see Survos\Kit\AbstractSurvosBundle)
final class SurvosBingNewsBundle extends AbstractSurvosBundle implements ConfigurableRoutesInterface
{
    use HasConfigurableRoutes;

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        parent::loadExtension($config, $container, $builder);
        // get all bundles https://symfony.com/doc/current/bundles/prepend_extension.html
        $bundles = $builder->getParameter('kernel.bundles');
        $hasSimpleDatatables = in_array(SurvosSimpleDatatablesBundle::class, array_values($bundles));

        $serviceId = 'survos_bing-news.bing-news_service';
        $container->services()->alias(BingNewsService::class, $serviceId);
        $builder->autowire($serviceId, BingNewsService::class)
            ->setArgument('$apiKey', $config['api_key'])
            ->setArgument('$endpoint', $config['endpoint'])
            ->setArgument('$cache', new Reference('cache.app'))
            ->setArgument('$cacheTimeout', $config['cache_timeout'])
            ->setAutoconfigured(true)
            ->setAutowired(true)
            ->setPublic(true);

        $builder->autowire(SearchFormType::class)
            ->setPublic(true)
            ->setAutowired(true);

        $builder->autowire(TwigExtension::class)
            ->setAutoconfigured(true);

        $builder->autowire(BingNewsController::class)
            ->setArgument('$simpleDatatablesInstalled', $hasSimpleDatatables)
            ->addTag('container.service_subscriber')
            ->addTag('controller.service_arguments')
        ;
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $this->addRouteOptions($definition->rootNode()->children(), '/bing-news');
        $rootNode = $definition->rootNode();
        $rootNode
            ->children()
                ->scalarNode('api_key')->defaultNull()->end()
                ->scalarNode('endpoint')->defaultValue('https://api.bing.microsoft.com/')->end()
                ->integerNode('cache_timeout')->defaultValue(3600)->end()
//                ->scalarNode('region')->defaultValue(null)->end()
            ->end();
    }
}
