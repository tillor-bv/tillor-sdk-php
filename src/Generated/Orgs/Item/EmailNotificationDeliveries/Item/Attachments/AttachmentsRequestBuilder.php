<?php

namespace Tillor\Generated\Orgs\Item\EmailNotificationDeliveries\Item\Attachments;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\EmailNotificationDeliveries\Item\Attachments\Item\WithIndexItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/email-notification-deliveries/{id}/attachments
*/
class AttachmentsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.emailNotificationDeliveries.item.attachments.item collection
     * @param int $index Unique identifier of the item
     * @return WithIndexItemRequestBuilder
    */
    public function byIndex(int $index): WithIndexItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['index'] = $index;
        return new WithIndexItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new AttachmentsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/email-notification-deliveries/{id}/attachments');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
