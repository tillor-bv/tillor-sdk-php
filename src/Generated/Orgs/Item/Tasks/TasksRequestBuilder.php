<?php

namespace Tillor\Generated\Orgs\Item\Tasks;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TaskWithRelations;
use Tillor\Generated\Models\TaskWithRelationsPage;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Tasks\Assigned\AssignedRequestBuilder;
use Tillor\Generated\Orgs\Item\Tasks\Item\ItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Tasks\Open\OpenRequestBuilder;
use Tillor\Generated\Orgs\Item\Tasks\Shares\SharesRequestBuilder;
use Tillor\Generated\Orgs\Item\Tasks\TimeEntries\TimeEntriesRequestBuilder;
use Tillor\Generated\Orgs\Item\Tasks\TimeTracker\TimeTrackerRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/tasks
*/
class TasksRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The assigned property
    */
    public function assigned(): AssignedRequestBuilder {
        return new AssignedRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The open property
    */
    public function open(): OpenRequestBuilder {
        return new OpenRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The shares property
    */
    public function shares(): SharesRequestBuilder {
        return new SharesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The timeEntries property
    */
    public function timeEntries(): TimeEntriesRequestBuilder {
        return new TimeEntriesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The timeTracker property
    */
    public function timeTracker(): TimeTrackerRequestBuilder {
        return new TimeTrackerRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.tasks.item collection
     * @param string $id Unique identifier of the item
     * @return ItemRequestBuilder
    */
    public function byId(string $id): ItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['%2Did'] = $id;
        return new ItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new TasksRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/tasks{?actionChosenAt*,actionChosenById*,actionId*,actionNote*,assigneeGroupId*,assigneeId*,assigneeOrderId*,attachmentId*,auditLogId*,bankAccountTransactionId*,blockedById*,blockingId*,chosenActionId*,commentId*,completedAt*,completionLocked*,createdAt*,createdById*,customFields*,customerId*,deadlineNotifiedAt*,description*,dueDate*,eventLogId*,filter*,hasActionChosenBy*,hasActions*,hasAssigneeGroups*,hasAssigneeOrders*,hasAssignees*,hasAttachments*,hasAuditLogs*,hasBankAccountTransactions*,hasBlockedBy*,hasBlocking*,hasChosenAction*,hasComment*,hasComments*,hasCreatedBy*,hasCustomers*,hasEventLogs*,hasInboxThreads*,hasInvoices*,hasLabels*,hasMeters*,hasNoActionChosenBy*,hasNoActions*,hasNoAssigneeGroups*,hasNoAssigneeOrders*,hasNoAssignees*,hasNoAttachments*,hasNoAuditLogs*,hasNoBankAccountTransactions*,hasNoBlockedBy*,hasNoBlocking*,hasNoChosenAction*,hasNoComment*,hasNoComments*,hasNoCreatedBy*,hasNoCustomers*,hasNoEventLogs*,hasNoInboxThreads*,hasNoInvoices*,hasNoLabels*,hasNoMeters*,hasNoParent*,hasNoPrintQueueJobs*,hasNoProducts*,hasNoReservations*,hasNoSubtasks*,hasNoTerrains*,hasNoThreadComments*,hasNoTimeEntries*,hasNoTimeTrackers*,hasNoViewMemberships*,hasNoVoipCalls*,hasParent*,hasPrintQueueJobs*,hasProducts*,hasReservations*,hasSubtasks*,hasTerrains*,hasThreadComments*,hasTimeEntries*,hasTimeTrackers*,hasViewMemberships*,hasVoipCalls*,inboxThreadId*,include*,invoiceId*,labelId*,limit*,metadata*,meterId*,name*,page*,parentId*,printQueueJobId*,priority*,productId*,remindAt*,remindByEmail*,remindByPush*,remindRrule*,reminderSentAt*,reservationId*,search*,sortBy*,sortDir*,sortOrder*,status*,subtaskId*,terrainId*,threadCommentId*,timeEntryId*,timeTrackerId*,updatedAt*,viewMembershipId*,voipCallId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists tasks with pagination, filtering, and sorting.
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
     * Creates a new task.
     * @param TasksPostRequestBody $body The request body
     * @param TasksRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<TaskWithRelations|null>
     * @throws Exception
    */
    public function post(TasksPostRequestBody $body, ?TasksRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [TaskWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists tasks with pagination, filtering, and sorting.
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
     * Creates a new task.
     * @param TasksPostRequestBody $body The request body
     * @param TasksRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(TasksPostRequestBody $body, ?TasksRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return TasksRequestBuilder
    */
    public function withUrl(string $rawUrl): TasksRequestBuilder {
        return new TasksRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
