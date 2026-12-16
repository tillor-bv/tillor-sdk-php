<?php

namespace Tillor\Generated\Orgs\Item\Consumption\Batches;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Consumption\Batches\Item\WithBatchItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/consumption/batches
*/
class BatchesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.consumption.batches.item collection
     * @param string $batchId Unique identifier of the item
     * @return WithBatchItemRequestBuilder
    */
    public function byBatchId(string $batchId): WithBatchItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['batchId'] = $batchId;
        return new WithBatchItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new BatchesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/consumption/batches');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
