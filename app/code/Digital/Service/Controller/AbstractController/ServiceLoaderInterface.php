<?php

namespace Digital\Service\Controller\AbstractController;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;

interface ServiceLoaderInterface
{
    /**
     *
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @return \Digital\Service\Model\Service
     */
    public function load(RequestInterface $request, ResponseInterface $response);
}
