<?php

namespace Tillor\Generated\Orgs\Item\Organization;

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
use Tillor\Generated\Orgs\Item\Organization\Assets\AssetsRequestBuilder;
use Tillor\Generated\Orgs\Item\Organization\Invitations\InvitationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Organization\Memberships\MembershipsRequestBuilder;
use Tillor\Generated\Orgs\Item\Organization\Permissions\PermissionsRequestBuilder;
use Tillor\Generated\Orgs\Item\Organization\Profile\ProfileRequestBuilder;
use Tillor\Generated\Orgs\Item\Organization\Users\UsersRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/organization
*/
class OrganizationRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The assets property
    */
    public function assets(): AssetsRequestBuilder {
        return new AssetsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invitations property
    */
    public function invitations(): InvitationsRequestBuilder {
        return new InvitationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The memberships property
    */
    public function memberships(): MembershipsRequestBuilder {
        return new MembershipsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The permissions property
    */
    public function permissions(): PermissionsRequestBuilder {
        return new PermissionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The profile property
    */
    public function profile(): ProfileRequestBuilder {
        return new ProfileRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The users property
    */
    public function users(): UsersRequestBuilder {
        return new UsersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new OrganizationRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/organization');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Updates the current organization's profile. Members with organization:settings:write can change IBAN and address. Super-admins can change all profile fields except maintenance mode, which is toggled from /orgs.
     * @param OrganizationPatchRequestBody $body The request body
     * @param OrganizationRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<OrganizationPatchResponse|null>
     * @throws Exception
    */
    public function patch(OrganizationPatchRequestBody $body, ?OrganizationRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [OrganizationPatchResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Updates the current organization's profile. Members with organization:settings:write can change IBAN and address. Super-admins can change all profile fields except maintenance mode, which is toggled from /orgs.
     * @param OrganizationPatchRequestBody $body The request body
     * @param OrganizationRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(OrganizationPatchRequestBody $body, ?OrganizationRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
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
     * @return OrganizationRequestBuilder
    */
    public function withUrl(string $rawUrl): OrganizationRequestBuilder {
        return new OrganizationRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
