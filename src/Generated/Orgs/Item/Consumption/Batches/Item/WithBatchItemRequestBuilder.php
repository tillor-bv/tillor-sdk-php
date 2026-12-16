<?php

namespace Tillor\Generated\Orgs\Item\Consumption\Batches\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Consumption\Batches\Item\MarkInvoiced\MarkInvoicedRequestBuilder;
use Tillor\Generated\Orgs\Item\Consumption\Batches\Item\MarkNotInvoiced\MarkNotInvoicedRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/consumption/batches/{batchId}
*/
class WithBatchItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The markInvoiced property
    */
    public function markInvoiced(): MarkInvoicedRequestBuilder {
        return new MarkInvoicedRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The markNotInvoiced property
    */
    public function markNotInvoiced(): MarkNotInvoicedRequestBuilder {
        return new MarkNotInvoicedRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithBatchItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/consumption/batches/{batchId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
