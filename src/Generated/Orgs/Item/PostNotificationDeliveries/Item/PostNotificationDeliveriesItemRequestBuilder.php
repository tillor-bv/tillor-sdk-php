<?php

namespace Tillor\Generated\Orgs\Item\PostNotificationDeliveries\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\PostNotificationDeliveries\Item\PdfPreview\PdfPreviewRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/post-notification-deliveries/{id}
*/
class PostNotificationDeliveriesItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The pdfPreview property
    */
    public function pdfPreview(): PdfPreviewRequestBuilder {
        return new PdfPreviewRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new PostNotificationDeliveriesItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/post-notification-deliveries/{id}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
