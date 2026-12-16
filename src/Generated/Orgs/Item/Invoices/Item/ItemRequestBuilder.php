<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\Invoice;
use Tillor\Generated\Models\InvoiceWithItemsAndPayments;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Invoices\Item\AutomatedReminders\AutomatedRemindersRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\Book\BookRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\Copy\CopyRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\ExportToAccounting\ExportToAccountingRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\Mandate\MandateRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\MoveToCustomer\MoveToCustomerRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\Navigation\NavigationRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\PaymentInfo\PaymentInfoRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\PaymentLink\PaymentLinkRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\Pdf\PdfRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\PersonalUrl\PersonalUrlRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\PrintPdf\PrintPdfRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\Recalculate\RecalculateRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\RestoreVersion\RestoreVersionRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\Reverse\ReverseRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\RevertToDraft\RevertToDraftRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\SendNotification\SendNotificationRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\SendOverPeppol\SendOverPeppolRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\SendPdfToIpad\SendPdfToIpadRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\SendReminder\SendReminderRequestBuilder;
use Tillor\Generated\Orgs\Item\Invoices\Item\TerminalPayments\TerminalPaymentsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/invoices/{-id}
*/
class ItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The automatedReminders property
    */
    public function automatedReminders(): AutomatedRemindersRequestBuilder {
        return new AutomatedRemindersRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The book property
    */
    public function book(): BookRequestBuilder {
        return new BookRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The copy property
    */
    public function copy(): CopyRequestBuilder {
        return new CopyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The exportToAccounting property
    */
    public function exportToAccounting(): ExportToAccountingRequestBuilder {
        return new ExportToAccountingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The mandate property
    */
    public function mandate(): MandateRequestBuilder {
        return new MandateRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The moveToCustomer property
    */
    public function moveToCustomer(): MoveToCustomerRequestBuilder {
        return new MoveToCustomerRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The navigation property
    */
    public function navigation(): NavigationRequestBuilder {
        return new NavigationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The paymentInfo property
    */
    public function paymentInfo(): PaymentInfoRequestBuilder {
        return new PaymentInfoRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The paymentLink property
    */
    public function paymentLink(): PaymentLinkRequestBuilder {
        return new PaymentLinkRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pdf property
    */
    public function pdf(): PdfRequestBuilder {
        return new PdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The personalUrl property
    */
    public function personalUrl(): PersonalUrlRequestBuilder {
        return new PersonalUrlRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The printPdf property
    */
    public function printPdf(): PrintPdfRequestBuilder {
        return new PrintPdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The recalculate property
    */
    public function recalculate(): RecalculateRequestBuilder {
        return new RecalculateRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The restoreVersion property
    */
    public function restoreVersion(): RestoreVersionRequestBuilder {
        return new RestoreVersionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The reverse property
    */
    public function reverse(): ReverseRequestBuilder {
        return new ReverseRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The revertToDraft property
    */
    public function revertToDraft(): RevertToDraftRequestBuilder {
        return new RevertToDraftRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendNotification property
    */
    public function sendNotification(): SendNotificationRequestBuilder {
        return new SendNotificationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendOverPeppol property
    */
    public function sendOverPeppol(): SendOverPeppolRequestBuilder {
        return new SendOverPeppolRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendPdfToIpad property
    */
    public function sendPdfToIpad(): SendPdfToIpadRequestBuilder {
        return new SendPdfToIpadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendReminder property
    */
    public function sendReminder(): SendReminderRequestBuilder {
        return new SendReminderRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The terminalPayments property
    */
    public function terminalPayments(): TerminalPaymentsRequestBuilder {
        return new TerminalPaymentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/invoices/{%2Did}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Deletes an invoice by its ID.
     * @param ItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<Invoice|null>
     * @throws Exception
    */
    public function delete(?ItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [Invoice::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Gets an invoice by its ID with optional includes. Use include parameter to include relations like items, customer.
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<GetResponse|null>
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
        return $this->requestAdapter->sendAsync($requestInfo, [GetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Replaces an existing invoice with new data. For lines whose product defines metadata.invoiceBundle, bundle child rows are regenerated server-side only when that anchor's product, quantity, or (Extend occupation period) occupation changed versus the stored invoice; otherwise the submitted bundle children are preserved.
     * @param PutRequestBody $body The request body
     * @param ItemRequestBuilderPutRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InvoiceWithItemsAndPayments|null>
     * @throws Exception
    */
    public function put(PutRequestBody $body, ?ItemRequestBuilderPutRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPutRequestInformation($body, $requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [InvoiceWithItemsAndPayments::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Deletes an invoice by its ID.
     * @param ItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?ItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Gets an invoice by its ID with optional includes. Use include parameter to include relations like items, customer.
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
     * Replaces an existing invoice with new data. For lines whose product defines metadata.invoiceBundle, bundle child rows are regenerated server-side only when that anchor's product, quantity, or (Extend occupation period) occupation changed versus the stored invoice; otherwise the submitted bundle children are preserved.
     * @param PutRequestBody $body The request body
     * @param ItemRequestBuilderPutRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPutRequestInformation(PutRequestBody $body, ?ItemRequestBuilderPutRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PUT;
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
     * @return ItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ItemRequestBuilder {
        return new ItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
