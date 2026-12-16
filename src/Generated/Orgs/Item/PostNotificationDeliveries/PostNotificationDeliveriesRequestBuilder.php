<?php

namespace Tillor\Generated\Orgs\Item\PostNotificationDeliveries;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\PostNotificationDeliveries\Item\PostNotificationDeliveriesItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/post-notification-deliveries
*/
class PostNotificationDeliveriesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.postNotificationDeliveries.item collection
     * @param string $id Unique identifier of the item
     * @return PostNotificationDeliveriesItemRequestBuilder
    */
    public function byId(string $id): PostNotificationDeliveriesItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new PostNotificationDeliveriesItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PostNotificationDeliveriesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/post-notification-deliveries');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
