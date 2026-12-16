<?php

namespace Tillor\Generated\Orgs\Item\ControllerShortLinks;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\ControllerShortLinks\Item\WithTargetTypeItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/controller-short-links
*/
class ControllerShortLinksRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.controllerShortLinks.item collection
     * @param string $targetType Unique identifier of the item
     * @return WithTargetTypeItemRequestBuilder
    */
    public function byTargetType(string $targetType): WithTargetTypeItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['targetType'] = $targetType;
        return new WithTargetTypeItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ControllerShortLinksRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/controller-short-links');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
