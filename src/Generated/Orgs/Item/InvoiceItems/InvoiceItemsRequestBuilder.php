<?php

namespace Tillor\Generated\Orgs\Item\InvoiceItems;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\InvoiceItems\Item\InvoiceItemsItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/invoice-items
*/
class InvoiceItemsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.invoiceItems.item collection
     * @param string $id Unique identifier of the item
     * @return InvoiceItemsItemRequestBuilder
    */
    public function byId(string $id): InvoiceItemsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new InvoiceItemsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new InvoiceItemsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/invoice-items{?actionId*,amountPerUnit*,amountPerUnitWithTax*,amountSubtotal*,amountTax*,amountTotal*,childLineId*,createdAt*,description*,displaySequence*,hasActions*,hasChildLines*,hasNoActions*,hasNoChildLines*,hasNoProduct*,hasNoReservation*,hasProduct*,hasReservation*,include*,invoiceId*,ledger*,limit*,page*,parentItemId*,productId*,quantity*,quoteLineKey*,reservationId*,search*,sortBy*,sortDir*,style*,taxPercentage*,taxRegime*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists invoice line items with pagination, sorting, and filters. Optional `search` matches line description, invoice display id, product name, and numeric quantity or amounts. Default sort follows display sequence.
     * @param InvoiceItemsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InvoiceItemsGetResponse|null>
     * @throws Exception
    */
    public function get(?InvoiceItemsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [TillorError::class, 'createFromDiscriminatorValue'],
                '401' => [TillorError::class, 'createFromDiscriminatorValue'],
                '403' => [TillorError::class, 'createFromDiscriminatorValue'],
                '404' => [TillorError::class, 'createFromDiscriminatorValue'],
                '409' => [ConflictError::class, 'createFromDiscriminatorValue'],
                '410' => [TillorError::class, 'createFromDiscriminatorValue'],
                '416' => [TillorError::class, 'createFromDiscriminatorValue'],
                '422' => [UnprocessableContentError::class, 'createFromDiscriminatorValue'],
                '429' => [TooManyRequestsError::class, 'createFromDiscriminatorValue'],
                '500' => [TillorError::class, 'createFromDiscriminatorValue'],
                '503' => [TillorError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [InvoiceItemsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists invoice line items with pagination, sorting, and filters. Optional `search` matches line description, invoice display id, product name, and numeric quantity or amounts. Default sort follows display sequence.
     * @param InvoiceItemsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?InvoiceItemsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return InvoiceItemsRequestBuilder
    */
    public function withUrl(string $rawUrl): InvoiceItemsRequestBuilder {
        return new InvoiceItemsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
