<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision;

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
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags/register-provision
*/
class RegisterProvisionRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new RegisterProvisionRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags/register-provision');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Upserts the tag by UID, stores Ultralight C provision metadata, and returns the tag plus personalUrl: the tag's card link, to write as the card's NDEF URL. The card link never changes for a tag, also when its customer does. Pass ndefUrl (the URL read from the card, null when it has none) so the tag page can show what is on the card. Requires nfc-tags:pos:provision.
     * @param RegisterProvisionPostRequestBody $body The request body
     * @param RegisterProvisionRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<RegisterProvisionPostResponse|null>
     * @throws Exception
    */
    public function post(RegisterProvisionPostRequestBody $body, ?RegisterProvisionRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [RegisterProvisionPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Upserts the tag by UID, stores Ultralight C provision metadata, and returns the tag plus personalUrl: the tag's card link, to write as the card's NDEF URL. The card link never changes for a tag, also when its customer does. Pass ndefUrl (the URL read from the card, null when it has none) so the tag page can show what is on the card. Requires nfc-tags:pos:provision.
     * @param RegisterProvisionPostRequestBody $body The request body
     * @param RegisterProvisionRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(RegisterProvisionPostRequestBody $body, ?RegisterProvisionRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return RegisterProvisionRequestBuilder
    */
    public function withUrl(string $rawUrl): RegisterProvisionRequestBuilder {
        return new RegisterProvisionRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
