<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\NfcTagWithRelations;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\NfcTags\Item\Assign\AssignRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\AuthorizedGroups\AuthorizedGroupsRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\Balance\BalanceRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\Blocked\BlockedRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\CardLink\CardLinkRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\NotifyLowBalance\NotifyLowBalanceRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\PersonalUrl\PersonalUrlRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\SelfService\SelfServiceRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp\TopUpRequestBuilder;
use Tillor\Generated\Orgs\Item\NfcTags\Item\Unassign\UnassignRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags/{-id}
*/
class ItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The assign property
    */
    public function assign(): AssignRequestBuilder {
        return new AssignRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The authorizedGroups property
    */
    public function authorizedGroups(): AuthorizedGroupsRequestBuilder {
        return new AuthorizedGroupsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The balance property
    */
    public function balance(): BalanceRequestBuilder {
        return new BalanceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The blocked property
    */
    public function blocked(): BlockedRequestBuilder {
        return new BlockedRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The cardLink property
    */
    public function cardLink(): CardLinkRequestBuilder {
        return new CardLinkRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The notifyLowBalance property
    */
    public function notifyLowBalance(): NotifyLowBalanceRequestBuilder {
        return new NotifyLowBalanceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The personalUrl property
    */
    public function personalUrl(): PersonalUrlRequestBuilder {
        return new PersonalUrlRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The selfService property
    */
    public function selfService(): SelfServiceRequestBuilder {
        return new SelfServiceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The topUp property
    */
    public function topUp(): TopUpRequestBuilder {
        return new TopUpRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unassign property
    */
    public function unassign(): UnassignRequestBuilder {
        return new UnassignRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags/{%2Did}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Gets an NFC tag by its ID. Use include parameter to include relations like customer.
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<NfcTagWithRelations|null>
     * @throws Exception
    */
    public function get(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [NfcTagWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Gets an NFC tag by its ID. Use include parameter to include relations like customer.
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ItemRequestBuilder {
        return new ItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
