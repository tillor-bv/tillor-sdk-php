<?php

namespace Tillor\Generated\Orgs\Item\Comments\Tree;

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
 * Builds and executes requests for operations under /orgs/{organizationId}/comments/tree
*/
class TreeRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new TreeRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/comments/tree{?attachmentId*,auditLogId*,content*,createdAt*,createdById*,customerId*,emailReplyTokenId*,eventLogId*,hasAttachments*,hasAuditLogs*,hasCreatedBy*,hasCustomer*,hasEmailReplyTokens*,hasEventLogs*,hasInvoice*,hasMentionedUsers*,hasMeter*,hasNoAttachments*,hasNoAuditLogs*,hasNoCreatedBy*,hasNoCustomer*,hasNoEmailReplyTokens*,hasNoEventLogs*,hasNoInvoice*,hasNoMentionedUsers*,hasNoMeter*,hasNoParent*,hasNoPayment*,hasNoPaymentReport*,hasNoReplies*,hasNoReservation*,hasNoResolvedBy*,hasNoTask*,hasNoTasks*,hasNoTerrain*,hasParent*,hasPayment*,hasPaymentReport*,hasReplies*,hasReservation*,hasResolvedBy*,hasTask*,hasTasks*,hasTerrain*,inboundEmailId*,include*,invoiceId*,limit*,mentionedUserId*,meterId*,page*,parentId*,paymentId*,paymentReportId*,pinned*,replyId*,reservationId*,resolvedAt*,resolvedById*,sanitizedContent*,search*,sortBy*,sortDir*,style*,taskId*,terrainId*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists comments as a tree structure with nested replies. Filter by customerId, invoiceId, terrainId, etc.
     * @param TreeRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<array<Tree>|null>
     * @throws Exception
    */
    public function get(?TreeRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendCollectionAsync($requestInfo, [Tree::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists comments as a tree structure with nested replies. Filter by customerId, invoiceId, terrainId, etc.
     * @param TreeRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?TreeRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return TreeRequestBuilder
    */
    public function withUrl(string $rawUrl): TreeRequestBuilder {
        return new TreeRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
