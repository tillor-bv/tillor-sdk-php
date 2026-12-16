<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\MultiPartBody;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\SignatureRequest;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\SignatureRequests\Item\WithRequestItemRequestBuilder;
use Tillor\Generated\Orgs\Item\SignatureRequests\Signers\SignersRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/signature-requests
*/
class SignatureRequestsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The signers property
    */
    public function signers(): SignersRequestBuilder {
        return new SignersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.signatureRequests.item collection
     * @param string $requestId Unique identifier of the item
     * @return WithRequestItemRequestBuilder
    */
    public function byRequestId(string $requestId): WithRequestItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['requestId'] = $requestId;
        return new WithRequestItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new SignatureRequestsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/signature-requests{?auditLogId*,completedAt*,createdAt*,createdById*,customerId*,eventLogId*,expiresAt*,fieldId*,hasAuditLogs*,hasEventLogs*,hasFields*,hasNoAuditLogs*,hasNoEventLogs*,hasNoFields*,hasNoSignedDocument*,hasNoSigners*,hasSignedDocument*,hasSigners*,include*,limit*,message*,page*,pageCount*,reminderAfterDays*,sealFingerprint*,search*,sentAt*,signedDocumentId*,signedSha256*,signerId*,sortBy*,sortDir*,sourceDocumentId*,sourceKey*,sourceSha256*,stampedSha256*,status*,timestampAuthority*,timestampedAt*,title*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists signature requests with pagination, filtering (e.g. `customerId`, `status`), search on the title or customer name and sorting.
     * @param SignatureRequestsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SignatureRequestsGetResponse|null>
     * @throws Exception
    */
    public function get(?SignatureRequestsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [SignatureRequestsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Starts a draft signature request for a customer from an uploaded PDF (stored on the customer) or from one of the customer's PDF documents.
     * @param MultiPartBody $body The request body
     * @param SignatureRequestsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SignatureRequest|null>
     * @throws Exception
    */
    public function post(MultiPartBody $body, ?SignatureRequestsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [SignatureRequest::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists signature requests with pagination, filtering (e.g. `customerId`, `status`), search on the title or customer name and sorting.
     * @param SignatureRequestsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?SignatureRequestsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Starts a draft signature request for a customer from an uploaded PDF (stored on the customer) or from one of the customer's PDF documents.
     * @param MultiPartBody $body The request body
     * @param SignatureRequestsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(MultiPartBody $body, ?SignatureRequestsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "multipart/form-data", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return SignatureRequestsRequestBuilder
    */
    public function withUrl(string $rawUrl): SignatureRequestsRequestBuilder {
        return new SignatureRequestsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
