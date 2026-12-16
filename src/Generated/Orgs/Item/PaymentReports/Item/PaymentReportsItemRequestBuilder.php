<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\PaymentReportWithRelations;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\PaymentReports\Item\EscapedPrint\PrintRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentReports\Item\ExportToAccounting\ExportToAccountingRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentReports\Item\Navigation\NavigationRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentReports\Item\Pdf\PdfRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentReports\Item\Recalculate\RecalculateRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/payment-reports/{id}
*/
class PaymentReportsItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The print property
    */
    public function escapedPrint(): PrintRequestBuilder {
        return new PrintRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The exportToAccounting property
    */
    public function exportToAccounting(): ExportToAccountingRequestBuilder {
        return new ExportToAccountingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The navigation property
    */
    public function navigation(): NavigationRequestBuilder {
        return new NavigationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pdf property
    */
    public function pdf(): PdfRequestBuilder {
        return new PdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The recalculate property
    */
    public function recalculate(): RecalculateRequestBuilder {
        return new RecalculateRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new PaymentReportsItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/payment-reports/{id}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Retrieves a payment report by its ID with associated payments.
     * @param PaymentReportsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PaymentReportWithRelations|null>
     * @throws Exception
    */
    public function get(?PaymentReportsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [PaymentReportWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Retrieves a payment report by its ID with associated payments.
     * @param PaymentReportsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PaymentReportsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return PaymentReportsItemRequestBuilder
    */
    public function withUrl(string $rawUrl): PaymentReportsItemRequestBuilder {
        return new PaymentReportsItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
