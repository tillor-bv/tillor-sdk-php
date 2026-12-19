<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\CardKey;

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

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags/card-key
*/
class CardKeyRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new CardKeyRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags/card-key');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns the diversified Ultralight C key of one registered card of the organization under its current master, plus the NXP factory key. Needs nfc-tags:pos:charge or nfc-tags:pos:top-up, or nfc-tags:read from a signed-in person (an API key with only nfc-tags:read is refused). With nfc-tags:pos:provision the UID may be a blank card that is not registered yet, and previousCardKeyHexes holds the card keys under older masters so the card can be re-keyed; for everyone else it is empty. 60 requests per minute per session for POS roles, and 20 for read-only balance checks.
     * @param CardKeyPostRequestBody $body The request body
     * @param CardKeyRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CardKeyPostResponse|null>
     * @throws Exception
    */
    public function post(CardKeyPostRequestBody $body, ?CardKeyRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [CardKeyPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns the diversified Ultralight C key of one registered card of the organization under its current master, plus the NXP factory key. Needs nfc-tags:pos:charge or nfc-tags:pos:top-up, or nfc-tags:read from a signed-in person (an API key with only nfc-tags:read is refused). With nfc-tags:pos:provision the UID may be a blank card that is not registered yet, and previousCardKeyHexes holds the card keys under older masters so the card can be re-keyed; for everyone else it is empty. 60 requests per minute per session for POS roles, and 20 for read-only balance checks.
     * @param CardKeyPostRequestBody $body The request body
     * @param CardKeyRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CardKeyPostRequestBody $body, ?CardKeyRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return CardKeyRequestBuilder
    */
    public function withUrl(string $rawUrl): CardKeyRequestBuilder {
        return new CardKeyRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
