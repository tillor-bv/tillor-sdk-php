<?php

namespace Tillor\Generated\Orgs\Item\ControllerShortLinks\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\ControllerShortLinks\Item\Item\WithTargetItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/controller-short-links/{targetType}
*/
class WithTargetTypeItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.controllerShortLinks.item.item collection
     * @param string $targetId Unique identifier of the item
     * @return WithTargetItemRequestBuilder
    */
    public function byTargetId(string $targetId): WithTargetItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['targetId'] = $targetId;
        return new WithTargetItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WithTargetTypeItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/controller-short-links/{targetType}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
