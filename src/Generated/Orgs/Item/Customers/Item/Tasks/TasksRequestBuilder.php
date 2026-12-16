<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Tasks;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TaskWithRelationsPage;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/customers/{customer-id}/tasks
*/
class TasksRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new TasksRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/customers/{customer%2Did}/tasks{?actionChosenAt*,actionChosenById*,actionId*,actionNote*,assigneeGroupId*,assigneeId*,assigneeOrderId*,attachmentId*,auditLogId*,bankAccountTransactionId*,blockedById*,blockingId*,chosenActionId*,commentId*,completedAt*,completionLocked*,createdAt*,createdById*,customFields*,deadlineNotifiedAt*,description*,dueDate*,eventLogId*,hasActionChosenBy*,hasActions*,hasAssigneeGroups*,hasAssigneeOrders*,hasAssignees*,hasAttachments*,hasAuditLogs*,hasBankAccountTransactions*,hasBlockedBy*,hasBlocking*,hasChosenAction*,hasComment*,hasComments*,hasCreatedBy*,hasCustomers*,hasEventLogs*,hasInboxThreads*,hasInvoices*,hasLabels*,hasMeters*,hasNoActionChosenBy*,hasNoActions*,hasNoAssigneeGroups*,hasNoAssigneeOrders*,hasNoAssignees*,hasNoAttachments*,hasNoAuditLogs*,hasNoBankAccountTransactions*,hasNoBlockedBy*,hasNoBlocking*,hasNoChosenAction*,hasNoComment*,hasNoComments*,hasNoCreatedBy*,hasNoCustomers*,hasNoEventLogs*,hasNoInboxThreads*,hasNoInvoices*,hasNoLabels*,hasNoMeters*,hasNoParent*,hasNoPrintQueueJobs*,hasNoProducts*,hasNoReservations*,hasNoSubtasks*,hasNoTerrains*,hasNoThreadComments*,hasNoTimeEntries*,hasNoTimeTrackers*,hasNoViewMemberships*,hasNoVoipCalls*,hasParent*,hasPrintQueueJobs*,hasProducts*,hasReservations*,hasSubtasks*,hasTerrains*,hasThreadComments*,hasTimeEntries*,hasTimeTrackers*,hasViewMemberships*,hasVoipCalls*,inboxThreadId*,include*,invoiceId*,labelId*,limit*,metadata*,meterId*,name*,page*,parentId*,printQueueJobId*,priority*,productId*,remindAt*,remindByEmail*,remindByPush*,remindRrule*,reminderSentAt*,reservationId*,search*,sortBy*,sortDir*,sortOrder*,status*,subtaskId*,terrainId*,threadCommentId*,timeEntryId*,timeTrackerId*,updatedAt*,viewMembershipId*,voipCallId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists tasks for a customer with pagination, filtering, and sorting.
     * @param TasksRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TaskWithRelationsPage|null>
     * @throws Exception
    */
    public function get(?TasksRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [TaskWithRelationsPage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists tasks for a customer with pagination, filtering, and sorting.
     * @param TasksRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?TasksRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return TasksRequestBuilder
    */
    public function withUrl(string $rawUrl): TasksRequestBuilder {
        return new TasksRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
