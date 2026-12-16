<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\DeleteWalletPassBackground;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\OrganizationSettings\FeatureFlags\FeatureFlagsRequestBuilder;
use Tillor\Generated\Orgs\Item\OrganizationSettings\OpeningHours\OpeningHoursRequestBuilder;
use Tillor\Generated\Orgs\Item\OrganizationSettings\TaxPercentages\TaxPercentagesRequestBuilder;
use Tillor\Generated\Orgs\Item\OrganizationSettings\TerrainTariffFormula\TerrainTariffFormulaRequestBuilder;
use Tillor\Generated\Orgs\Item\OrganizationSettings\WalletPassBackground\WalletPassBackgroundRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/organization-settings
*/
class OrganizationSettingsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The featureFlags property
    */
    public function featureFlags(): FeatureFlagsRequestBuilder {
        return new FeatureFlagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The openingHours property
    */
    public function openingHours(): OpeningHoursRequestBuilder {
        return new OpeningHoursRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The taxPercentages property
    */
    public function taxPercentages(): TaxPercentagesRequestBuilder {
        return new TaxPercentagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The terrainTariffFormula property
    */
    public function terrainTariffFormula(): TerrainTariffFormulaRequestBuilder {
        return new TerrainTariffFormulaRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The walletPassBackground property
    */
    public function walletPassBackground(): WalletPassBackgroundRequestBuilder {
        return new WalletPassBackgroundRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new OrganizationSettingsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/organization-settings');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns organization settings for the current organization. Requires organization:settings:read or organization:settings:write.
     * @param OrganizationSettingsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<DeleteWalletPassBackground|null>
     * @throws Exception
    */
    public function get(?OrganizationSettingsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [DeleteWalletPassBackground::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Partially updates organization settings. Requires organization:settings:write; `terrainTariffFormula` also requires terrain-tariff:write.
     * @param OrganizationSettingsPatchRequestBody $body The request body
     * @param OrganizationSettingsRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<DeleteWalletPassBackground|null>
     * @throws Exception
    */
    public function patch(OrganizationSettingsPatchRequestBody $body, ?OrganizationSettingsRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [DeleteWalletPassBackground::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns organization settings for the current organization. Requires organization:settings:read or organization:settings:write.
     * @param OrganizationSettingsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?OrganizationSettingsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Partially updates organization settings. Requires organization:settings:write; `terrainTariffFormula` also requires terrain-tariff:write.
     * @param OrganizationSettingsPatchRequestBody $body The request body
     * @param OrganizationSettingsRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(OrganizationSettingsPatchRequestBody $body, ?OrganizationSettingsRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return OrganizationSettingsRequestBuilder
    */
    public function withUrl(string $rawUrl): OrganizationSettingsRequestBuilder {
        return new OrganizationSettingsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
