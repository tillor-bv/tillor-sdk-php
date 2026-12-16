<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\SecondReading;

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
 * Builds and executes requests for operations under /orgs/{organizationId}/access-logs/{id}/second-reading
*/
class SecondReadingRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new SecondReadingRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/access-logs/{id}/second-reading');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * The second reading of the plate by the local LPR reader service: the outcome compared with the stored plate (CONFIRMED, MISMATCH, REGISTRATION_SUSPECT, PARTIAL or NO_PLATE), the plate the reader read, the reader's details and a crop of the plate. NFC/QR entries return the reading of their coupled LPR entry, or their own NO_PLATE / PARTIAL reading when the recording of a tap without a camera read had no plate. Null when the entry has not been read.
     * @param SecondReadingRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SecondReadingGetResponse|null>
     * @throws Exception
    */
    public function get(?SecondReadingRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [SecondReadingGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * The second reading of the plate by the local LPR reader service: the outcome compared with the stored plate (CONFIRMED, MISMATCH, REGISTRATION_SUSPECT, PARTIAL or NO_PLATE), the plate the reader read, the reader's details and a crop of the plate. NFC/QR entries return the reading of their coupled LPR entry, or their own NO_PLATE / PARTIAL reading when the recording of a tap without a camera read had no plate. Null when the entry has not been read.
     * @param SecondReadingRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?SecondReadingRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return SecondReadingRequestBuilder
    */
    public function withUrl(string $rawUrl): SecondReadingRequestBuilder {
        return new SecondReadingRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
