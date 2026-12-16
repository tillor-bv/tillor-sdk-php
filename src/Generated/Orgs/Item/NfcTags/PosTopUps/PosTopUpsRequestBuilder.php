<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\PosTopUps;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\NfcPosTopUpState;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\NfcTags\PosTopUps\Item\WithTopupItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags/pos-top-ups
*/
class PosTopUpsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.nfcTags.posTopUps.item collection
     * @param string $topupId Unique identifier of the item
     * @return WithTopupItemRequestBuilder
    */
    public function byTopupId(string $topupId): WithTopupItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['topupId'] = $topupId;
        return new WithTopupItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PosTopUpsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags/pos-top-ups');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Takes the money for a top-up of an NFC tag at the POS: cash is recorded and credited at once, a terminal payment is sent to the terminal set for the device and credited when it is paid. The invoice is made once the payment is paid. Repeating a request with the same topupId returns the first attempt.
     * @param PosTopUpsPostRequestBody $body The request body
     * @param PosTopUpsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<NfcPosTopUpState|null>
     * @throws Exception
    */
    public function post(PosTopUpsPostRequestBody $body, ?PosTopUpsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [NfcPosTopUpState::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Takes the money for a top-up of an NFC tag at the POS: cash is recorded and credited at once, a terminal payment is sent to the terminal set for the device and credited when it is paid. The invoice is made once the payment is paid. Repeating a request with the same topupId returns the first attempt.
     * @param PosTopUpsPostRequestBody $body The request body
     * @param PosTopUpsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(PosTopUpsPostRequestBody $body, ?PosTopUpsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return PosTopUpsRequestBuilder
    */
    public function withUrl(string $rawUrl): PosTopUpsRequestBuilder {
        return new PosTopUpsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
