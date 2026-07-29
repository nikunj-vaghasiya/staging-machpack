<?php

namespace Digital\Service\Controller\AbstractController;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Registry;

class ServiceLoader implements ServiceLoaderInterface
{
    /**
     * @var \Digital\Service\Model\ServiceFactory
     */
    protected $serviceFactory;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $registry;

    /**
     * @var \Magento\Framework\UrlInterface
     */
    protected $url;

    /**
     * @param \Digital\Service\Model\ServiceFactory $serviceFactory
     * @param OrderViewAuthorizationInterface $orderAuthorization
     * @param Registry $registry
     * @param \Magento\Framework\UrlInterface $url
     */
    public function __construct(
        \Digital\Service\Model\ServiceFactory $serviceFactory,
        Registry $registry,
        \Magento\Framework\UrlInterface $url
    ) {
        $this->serviceFactory = $serviceFactory;
        $this->registry = $registry;
        $this->url = $url;
    }

    /**
     *
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @return bool
     */
    public function load(RequestInterface $request, ResponseInterface $response)
    {
        $id = (int) $request->getParam('id');
        if (!$id) {
            $request->initForward();
            $request->setActionName('noroute');
            $request->setDispatched(false);
            return false;
        }

        $service = $this->serviceFactory->create()->load($id);
        $this->registry->register('current_service', $service);
        return true;
    }
}
