<?php

namespace Tillor\Generated\Orgs\Item\Comments;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\CommentWithRelationsForCreateComment;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Comments\Item\CommentsItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Comments\Pdf\PdfRequestBuilder;
use Tillor\Generated\Orgs\Item\Comments\Tree\TreeRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/comments
*/
class CommentsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The pdf property
    */
    public function pdf(): PdfRequestBuilder {
        return new PdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tree property
    */
    public function tree(): TreeRequestBuilder {
        return new TreeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.comments.item collection
     * @param string $id Unique identifier of the item
     * @return CommentsItemRequestBuilder
    */
    public function byId(string $id): CommentsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new CommentsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new CommentsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/comments{?attachmentId*,auditLogId*,content*,createdAt*,createdById*,customerId*,emailReplyTokenId*,eventLogId*,hasAttachments*,hasAuditLogs*,hasCreatedBy*,hasCustomer*,hasEmailReplyTokens*,hasEventLogs*,hasInvoice*,hasMentionedUsers*,hasMeter*,hasNoAttachments*,hasNoAuditLogs*,hasNoCreatedBy*,hasNoCustomer*,hasNoEmailReplyTokens*,hasNoEventLogs*,hasNoInvoice*,hasNoMentionedUsers*,hasNoMeter*,hasNoParent*,hasNoPayment*,hasNoPaymentReport*,hasNoReplies*,hasNoReservation*,hasNoResolvedBy*,hasNoTask*,hasNoTasks*,hasNoTerrain*,hasParent*,hasPayment*,hasPaymentReport*,hasReplies*,hasReservation*,hasResolvedBy*,hasTask*,hasTasks*,hasTerrain*,inboundEmailId*,include*,invoiceId*,limit*,mentionedUserId*,meterId*,page*,parentId*,paymentId*,paymentReportId*,pinned*,replyId*,reservationId*,resolvedAt*,resolvedById*,sanitizedContent*,search*,sortBy*,sortDir*,style*,taskId*,terrainId*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists comments with filtering, sorting, and pagination.
     * @param CommentsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CommentsGetResponse|null>
     * @throws Exception
    */
    public function get(?CommentsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [CommentsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Creates a new comment with the provided data.
     * @param CommentsPostRequestBody $body The request body
     * @param CommentsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CommentWithRelationsForCreateComment|null>
     * @throws Exception
    */
    public function post(CommentsPostRequestBody $body, ?CommentsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [CommentWithRelationsForCreateComment::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists comments with filtering, sorting, and pagination.
     * @param CommentsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?CommentsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Creates a new comment with the provided data.
     * @param CommentsPostRequestBody $body The request body
     * @param CommentsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CommentsPostRequestBody $body, ?CommentsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return CommentsRequestBuilder
    */
    public function withUrl(string $rawUrl): CommentsRequestBuilder {
        return new CommentsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
