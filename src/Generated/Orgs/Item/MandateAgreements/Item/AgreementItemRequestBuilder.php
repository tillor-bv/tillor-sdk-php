<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\MandateAgreementWithCustomerAndMandateAndSignedDocument;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\Cancel\CancelRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device\DeviceRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\Remind\RemindRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\Resend\ResendRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\Revoke\RevokeRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\SendToDevice\SendToDeviceRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\SignedDocumentUrl\SignedDocumentUrlRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/mandate-agreements/{agreement-id}
*/
class AgreementItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The cancel property
    */
    public function cancel(): CancelRequestBuilder {
        return new CancelRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The device property
    */
    public function device(): DeviceRequestBuilder {
        return new DeviceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The remind property
    */
    public function remind(): RemindRequestBuilder {
        return new RemindRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The resend property
    */
    public function resend(): ResendRequestBuilder {
        return new ResendRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The revoke property
    */
    public function revoke(): RevokeRequestBuilder {
        return new RevokeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendToDevice property
    */
    public function sendToDevice(): SendToDeviceRequestBuilder {
        return new SendToDeviceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The signedDocumentUrl property
    */
    public function signedDocumentUrl(): SignedDocumentUrlRequestBuilder {
        return new SignedDocumentUrlRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AgreementItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/mandate-agreements/{agreement%2Did}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns one mandate agreement, optionally with its customer, mandate or document.
     * @param AgreementItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<MandateAgreementWithCustomerAndMandateAndSignedDocument|null>
     * @throws Exception
    */
    public function get(?AgreementItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [MandateAgreementWithCustomerAndMandateAndSignedDocument::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns one mandate agreement, optionally with its customer, mandate or document.
     * @param AgreementItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AgreementItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return AgreementItemRequestBuilder
    */
    public function withUrl(string $rawUrl): AgreementItemRequestBuilder {
        return new AgreementItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
