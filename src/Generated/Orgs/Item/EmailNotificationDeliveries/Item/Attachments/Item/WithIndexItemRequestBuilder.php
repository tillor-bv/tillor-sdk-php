<?php

namespace Tillor\Generated\Orgs\Item\EmailNotificationDeliveries\Item\Attachments\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\EmailNotificationDeliveries\Item\Attachments\Item\Url\UrlRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/email-notification-deliveries/{id}/attachments/{index}
*/
class WithIndexItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The url property
    */
    public function url(): UrlRequestBuilder {
        return new UrlRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithIndexItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/email-notification-deliveries/{id}/attachments/{index}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
