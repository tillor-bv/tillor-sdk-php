<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\MandateAgreement;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\MandateAgreements\Item\AgreementItemRequestBuilder;
use Tillor\Generated\Orgs\Item\MandateAgreements\SigningDevice\SigningDeviceRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/mandate-agreements
*/
class MandateAgreementsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The signingDevice property
    */
    public function signingDevice(): SigningDeviceRequestBuilder {
        return new SigningDeviceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.mandateAgreements.item collection
     * @param string $agreementId Unique identifier of the item
     * @return AgreementItemRequestBuilder
    */
    public function byAgreementId(string $agreementId): AgreementItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['agreement%2Did'] = $agreementId;
        return new AgreementItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new MandateAgreementsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/mandate-agreements{?codeSentAt*,createdAt*,createdById*,creditorSnapshot*,customerId*,debtorEmail*,debtorName*,documentSha256*,expiresAt*,expiryDayReminderSentAt*,failureReason*,halfwayReminderSentAt*,hasMandate*,hasNoMandate*,hasNoSignedDocument*,hasSignedDocument*,include*,limit*,locale*,mandateId*,page*,reference*,selectedMethod*,setupPaymentId*,signatureMethod*,signedAt*,signedDocumentId*,signedOnDeviceById*,signerIp*,signerUserAgent*,sortBy*,sortDir*,status*,templateVersion*,twoDayReminderSentAt*,updatedAt*,useForUtilityBills*,verificationCodeHash*,verificationTarget*,viewTokenHash*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists mandate agreements with pagination, filtering (e.g. `customerId`, `status`) and sorting.
     * @param MandateAgreementsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<MandateAgreementsGetResponse|null>
     * @throws Exception
    */
    public function get(?MandateAgreementsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [MandateAgreementsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Generates a SEPA mandate for the customer (IBAN optional) and sends it to sign: by email link, or on the reception iPad. The provider mandate is created once it is signed. Signed agreements are legal evidence, so there is no update or delete; use cancel or revoke.
     * @param MandateAgreementsPostRequestBody $body The request body
     * @param MandateAgreementsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<MandateAgreement|null>
     * @throws Exception
    */
    public function post(MandateAgreementsPostRequestBody $body, ?MandateAgreementsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [MandateAgreement::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists mandate agreements with pagination, filtering (e.g. `customerId`, `status`) and sorting.
     * @param MandateAgreementsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?MandateAgreementsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Generates a SEPA mandate for the customer (IBAN optional) and sends it to sign: by email link, or on the reception iPad. The provider mandate is created once it is signed. Signed agreements are legal evidence, so there is no update or delete; use cancel or revoke.
     * @param MandateAgreementsPostRequestBody $body The request body
     * @param MandateAgreementsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(MandateAgreementsPostRequestBody $body, ?MandateAgreementsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return MandateAgreementsRequestBuilder
    */
    public function withUrl(string $rawUrl): MandateAgreementsRequestBuilder {
        return new MandateAgreementsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
