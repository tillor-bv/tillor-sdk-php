<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\PaymentWithRelations;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Payments\Item\CreditRefundEpcQr\CreditRefundEpcQrRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Item\Invoice\InvoiceRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Item\Pdf\PdfRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Item\SendManualBankTransferReminder\SendManualBankTransferReminderRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Item\SendPdfToIpad\SendPdfToIpadRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Item\SkipDelay\SkipDelayRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Item\Sync\SyncRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/payments/{-id}
*/
class ItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The creditRefundEpcQr property
    */
    public function creditRefundEpcQr(): CreditRefundEpcQrRequestBuilder {
        return new CreditRefundEpcQrRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoice property
    */
    public function invoice(): InvoiceRequestBuilder {
        return new InvoiceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pdf property
    */
    public function pdf(): PdfRequestBuilder {
        return new PdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendManualBankTransferReminder property
    */
    public function sendManualBankTransferReminder(): SendManualBankTransferReminderRequestBuilder {
        return new SendManualBankTransferReminderRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendPdfToIpad property
    */
    public function sendPdfToIpad(): SendPdfToIpadRequestBuilder {
        return new SendPdfToIpadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The skipDelay property
    */
    public function skipDelay(): SkipDelayRequestBuilder {
        return new SkipDelayRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sync property
    */
    public function sync(): SyncRequestBuilder {
        return new SyncRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/payments/{%2Did}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns a single payment by ID with optional relation includes (e.g. customer, invoice).
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PaymentWithRelations|null>
     * @throws Exception
    */
    public function get(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [PaymentWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns a single payment by ID with optional relation includes (e.g. customer, invoice).
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ItemRequestBuilder {
        return new ItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
