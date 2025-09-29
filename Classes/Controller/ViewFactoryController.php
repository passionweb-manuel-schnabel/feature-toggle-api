<?php

namespace Passionweb\FeatureToggle\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Configuration\Features;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\CMS\Extensionmanager\Controller\AbstractController;


class ViewFactoryController extends AbstractController
{
    public function __construct(
        private readonly ViewFactoryInterface $viewFactory,
        private readonly Features $features
    ) {}

    public function initAction(): ResponseInterface
    {
        $viewFactoryData = new ViewFactoryData(
            templateRootPaths: ['EXT:feature_toggle/Resources/Private/Templates'],
            partialRootPaths: ['EXT:feature_toggle/Resources/Private/Partials'],
            layoutRootPaths: ['EXT:feature_toggle/Resources/Private/Layouts']
        );
        $view = $this->viewFactory->create($viewFactoryData);

        if($this->features->isFeatureEnabled("extendViewFactoryContent")) {
            $output = $view->render('ViewFactory/InitExtended.html');
        } else {
            $output = $view->render('ViewFactory/Init.html');
        }

        return $this->htmlResponse($output);
    }
}
