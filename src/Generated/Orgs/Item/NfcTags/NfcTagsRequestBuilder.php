<?php

namespace Tillor\Generated\Orgs\Item\NfcTags;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\NfcTagWithRelationsPage;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\NfcTags\ByUid\ByUidRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\CardKey\CardKeyRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\ItemRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\PhysicalCheck\PhysicalCheckRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\PosTopUps\PosTopUpsRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision\RegisterProvisionRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Tap\TapRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Unprovision\UnprovisionRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Virtual\VirtualRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags
*/
class NfcTagsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The byUid property
    */
    public function byUid(): ByUidRequestBuilder {
        return new ByUidRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The cardKey property
    */
    public function cardKey(): CardKeyRequestBuilder {
        return new CardKeyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The physicalCheck property
    */
    public function physicalCheck(): PhysicalCheckRequestBuilder {
        return new PhysicalCheckRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The posTopUps property
    */
    public function posTopUps(): PosTopUpsRequestBuilder {
        return new PosTopUpsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The registerProvision property
    */
    public function registerProvision(): RegisterProvisionRequestBuilder {
        return new RegisterProvisionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tap property
    */
    public function tap(): TapRequestBuilder {
        return new TapRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unprovision property
    */
    public function unprovision(): UnprovisionRequestBuilder {
        return new UnprovisionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The virtual property
    */
    public function virtual(): VirtualRequestBuilder {
        return new VirtualRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.nfcTags.item collection
     * @param string $id Unique identifier of the item
     * @return ItemRequestBuilder
    */
    public function byId(string $id): ItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['%2Did'] = $id;
        return new ItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new NfcTagsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags{?activatedFrom*,activatedUntil*,auditLogId*,authorizedGroupId*,balance*,blockedAt*,createdAt*,customerId*,displayName*,eventLogId*,hasAuditLogs*,hasAuthorizedGroups*,hasCustomer*,hasEventLogs*,hasNoAuditLogs*,hasNoAuthorizedGroups*,hasNoCustomer*,hasNoEventLogs*,hasNoPhysicalCheckReceipts*,hasNoTransactions*,hasNoWalletPasses*,hasPhysicalCheckReceipts*,hasTransactions*,hasWalletPasses*,include*,limit*,ndefUrl*,ndefUrlSeenAt*,page*,physicalBalance*,physicalCheckReceiptId*,physicalChecked*,physicalCheckedAt*,physicalUnchecked*,search*,sortBy*,sortDir*,status*,transactionId*,type*,uid*,updatedAt*,walletPassId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists NFC tags with pagination, filtering, and sorting. Use include for relations.
     * @param NfcTagsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<NfcTagWithRelationsPage|null>
     * @throws Exception
    */
    public function get(?NfcTagsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [NfcTagWithRelationsPage::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists NFC tags with pagination, filtering, and sorting. Use include for relations.
     * @param NfcTagsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?NfcTagsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return NfcTagsRequestBuilder
    */
    public function withUrl(string $rawUrl): NfcTagsRequestBuilder {
        return new NfcTagsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
