<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\ReadPlateFromRecording;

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
 * Builds and executes requests for operations under /orgs/{organizationId}/access-logs/{id}/read-plate-from-recording
*/
class ReadPlateFromRecordingRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new ReadPlateFromRecordingRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/access-logs/{id}/read-plate-from-recording');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Queues a reading of the UniFi Protect recording around an NFC/QR entry that has no coupled LPR entry. A plate found in it becomes an LPR entry at the tap time, coupled to the tap (and converts the QR when it auto-converts and the reading is unambiguous); no plate is stored on the tap as NO_PLATE or PARTIAL. Protect must still have the recording.
     * @param ReadPlateFromRecordingRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ReadPlateFromRecordingPostResponse|null>
     * @throws Exception
    */
    public function post(?ReadPlateFromRecordingRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [ReadPlateFromRecordingPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Queues a reading of the UniFi Protect recording around an NFC/QR entry that has no coupled LPR entry. A plate found in it becomes an LPR entry at the tap time, coupled to the tap (and converts the QR when it auto-converts and the reading is unambiguous); no plate is stored on the tap as NO_PLATE or PARTIAL. Protect must still have the recording.
     * @param ReadPlateFromRecordingRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(?ReadPlateFromRecordingRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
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
     * @return ReadPlateFromRecordingRequestBuilder
    */
    public function withUrl(string $rawUrl): ReadPlateFromRecordingRequestBuilder {
        return new ReadPlateFromRecordingRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
