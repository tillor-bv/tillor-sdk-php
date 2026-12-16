<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp;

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
use Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp\Item\WithPaymentItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags/{-id}/top-up
*/
class TopUpRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.nfcTags.item.topUp.item collection
     * @param string $paymentId Unique identifier of the item
     * @return WithPaymentItemRequestBuilder
    */
    public function byPaymentId(string $paymentId): WithPaymentItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['paymentId'] = $paymentId;
        return new WithPaymentItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new TopUpRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags/{%2Did}/top-up');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Creates the online payment for a top-up of an NFC tag, for whoever holds the tag's verification code: the provider page to open, and a QR code or app link when the method allows finishing in place. No invoice exists until the payment is paid; then the top-up is invoiced and the tag credited. Repeating a request with the same topupId returns the first payment.
     * @param TopUpPostRequestBody $body The request body
     * @param TopUpRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TopUpPostResponse|null>
     * @throws Exception
    */
    public function post(TopUpPostRequestBody $body, ?TopUpRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [TopUpPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates the online payment for a top-up of an NFC tag, for whoever holds the tag's verification code: the provider page to open, and a QR code or app link when the method allows finishing in place. No invoice exists until the payment is paid; then the top-up is invoiced and the tag credited. Repeating a request with the same topupId returns the first payment.
     * @param TopUpPostRequestBody $body The request body
     * @param TopUpRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(TopUpPostRequestBody $body, ?TopUpRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return TopUpRequestBuilder
    */
    public function withUrl(string $rawUrl): TopUpRequestBuilder {
        return new TopUpRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
