<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\Customer;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Customers\Item\CallCard\CallCardRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\CommunicationSettings\CommunicationSettingsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Communication\CommunicationRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Consumption\ConsumptionRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Contacts\ContactsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Documents\DocumentsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Events\EventsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\ExportToAccounting\ExportToAccountingRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\FacePortrait\FacePortraitRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\InvoiceOverviewPdf\InvoiceOverviewPdfRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\InvoiceOverviewXlsx\InvoiceOverviewXlsxRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Invoices\InvoicesRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\KeyInfo\KeyInfoRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\LedgerOpeningBalances\LedgerOpeningBalancesRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Mandates\MandatesRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Meters\MetersRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\NfcTags\NfcTagsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Reservations\ReservationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\SendInvoiceOverviewPdfToIpad\SendInvoiceOverviewPdfToIpadRequestBuilder;
use Tillor\Generated\Orgs\Item\Customers\Item\Tasks\TasksRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/customers/{customer-id}
*/
class CustomerItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The callCard property
    */
    public function callCard(): CallCardRequestBuilder {
        return new CallCardRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The communication property
    */
    public function communication(): CommunicationRequestBuilder {
        return new CommunicationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The communicationSettings property
    */
    public function communicationSettings(): CommunicationSettingsRequestBuilder {
        return new CommunicationSettingsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The consumption property
    */
    public function consumption(): ConsumptionRequestBuilder {
        return new ConsumptionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The contacts property
    */
    public function contacts(): ContactsRequestBuilder {
        return new ContactsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The documents property
    */
    public function documents(): DocumentsRequestBuilder {
        return new DocumentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The events property
    */
    public function events(): EventsRequestBuilder {
        return new EventsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The exportToAccounting property
    */
    public function exportToAccounting(): ExportToAccountingRequestBuilder {
        return new ExportToAccountingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The facePortrait property
    */
    public function facePortrait(): FacePortraitRequestBuilder {
        return new FacePortraitRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoiceOverviewPdf property
    */
    public function invoiceOverviewPdf(): InvoiceOverviewPdfRequestBuilder {
        return new InvoiceOverviewPdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoiceOverviewXlsx property
    */
    public function invoiceOverviewXlsx(): InvoiceOverviewXlsxRequestBuilder {
        return new InvoiceOverviewXlsxRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The invoices property
    */
    public function invoices(): InvoicesRequestBuilder {
        return new InvoicesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The keyInfo property
    */
    public function keyInfo(): KeyInfoRequestBuilder {
        return new KeyInfoRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The ledgerOpeningBalances property
    */
    public function ledgerOpeningBalances(): LedgerOpeningBalancesRequestBuilder {
        return new LedgerOpeningBalancesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The mandates property
    */
    public function mandates(): MandatesRequestBuilder {
        return new MandatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The meters property
    */
    public function meters(): MetersRequestBuilder {
        return new MetersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nfcTags property
    */
    public function nfcTags(): NfcTagsRequestBuilder {
        return new NfcTagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The reservations property
    */
    public function reservations(): ReservationsRequestBuilder {
        return new ReservationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendInvoiceOverviewPdfToIpad property
    */
    public function sendInvoiceOverviewPdfToIpad(): SendInvoiceOverviewPdfToIpadRequestBuilder {
        return new SendInvoiceOverviewPdfToIpadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tasks property
    */
    public function tasks(): TasksRequestBuilder {
        return new TasksRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new CustomerItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/customers/{customer%2Did}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Deletes a customer by their ID.
     * @param CustomerItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Customer|null>
     * @throws Exception
    */
    public function delete(?CustomerItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toDeleteRequestInformation($requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [Customer::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Retrieves a customer by their ID. Supports virtual fields: terrains, meters, consumption (same as list endpoint).
     * @param CustomerItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CustomerGetResponse|null>
     * @throws Exception
    */
    public function get(?CustomerItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [CustomerGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Updates an existing customer with partial data. Omitted fields stay unchanged; `null` or an empty string clears a nullable field.
     * @param CustomerPatchRequestBody $body The request body
     * @param CustomerItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Customer|null>
     * @throws Exception
    */
    public function patch(CustomerPatchRequestBody $body, ?CustomerItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [Customer::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Deletes a customer by their ID.
     * @param CustomerItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?CustomerItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::DELETE;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Retrieves a customer by their ID. Supports virtual fields: terrains, meters, consumption (same as list endpoint).
     * @param CustomerItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?CustomerItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Updates an existing customer with partial data. Omitted fields stay unchanged; `null` or an empty string clears a nullable field.
     * @param CustomerPatchRequestBody $body The request body
     * @param CustomerItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(CustomerPatchRequestBody $body, ?CustomerItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return CustomerItemRequestBuilder
    */
    public function withUrl(string $rawUrl): CustomerItemRequestBuilder {
        return new CustomerItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
