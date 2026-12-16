<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Inbox\Threads\BulkArchive\BulkArchiveRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\BulkUnarchive\BulkUnarchiveRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\MarkAllRead\MarkAllReadRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Typing\TypingRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/inbox/threads
*/
class ThreadsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The bulkArchive property
    */
    public function bulkArchive(): BulkArchiveRequestBuilder {
        return new BulkArchiveRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The bulkUnarchive property
    */
    public function bulkUnarchive(): BulkUnarchiveRequestBuilder {
        return new BulkUnarchiveRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The markAllRead property
    */
    public function markAllRead(): MarkAllReadRequestBuilder {
        return new MarkAllReadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The typing property
    */
    public function typing(): TypingRequestBuilder {
        return new TypingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.inbox.threads.item collection
     * @param string $id Unique identifier of the item
     * @return ItemRequestBuilder
    */
    public function byId(string $id): ItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['%2Did'] = $id;
        return new ItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ThreadsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/inbox/threads');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
