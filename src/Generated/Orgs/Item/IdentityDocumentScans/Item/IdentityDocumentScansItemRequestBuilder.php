<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Psr\Http\Message\StreamInterface;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\IdentityDocumentScanWithRelations;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\AssignContact\AssignContactRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\AssignCustomer\AssignCustomerRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\CreateContact\CreateContactRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\CreateCustomer\CreateCustomerRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Download\DownloadRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\NameMatchSuggestions\NameMatchSuggestionsRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Pdf\PdfRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\PrintPdf\PrintPdfRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Raster\RasterRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Unlink\UnlinkRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/identity-document-scans/{id}
*/
class IdentityDocumentScansItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The assignContact property
    */
    public function assignContact(): AssignContactRequestBuilder {
        return new AssignContactRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The assignCustomer property
    */
    public function assignCustomer(): AssignCustomerRequestBuilder {
        return new AssignCustomerRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The createContact property
    */
    public function createContact(): CreateContactRequestBuilder {
        return new CreateContactRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The createCustomer property
    */
    public function createCustomer(): CreateCustomerRequestBuilder {
        return new CreateCustomerRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The download property
    */
    public function download(): DownloadRequestBuilder {
        return new DownloadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nameMatchSuggestions property
    */
    public function nameMatchSuggestions(): NameMatchSuggestionsRequestBuilder {
        return new NameMatchSuggestionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pdf property
    */
    public function pdf(): PdfRequestBuilder {
        return new PdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The printPdf property
    */
    public function printPdf(): PrintPdfRequestBuilder {
        return new PrintPdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The raster property
    */
    public function raster(): RasterRequestBuilder {
        return new RasterRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unlink property
    */
    public function unlink(): UnlinkRequestBuilder {
        return new UnlinkRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new IdentityDocumentScansItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/identity-document-scans/{id}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Permanently deletes an identity document scan and its encrypted files from storage.
     * @param IdentityDocumentScansItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<StreamInterface|null>
     * @throws Exception
    */
    public function delete(?IdentityDocumentScansItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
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
        /** @var Promise<StreamInterface|null> $result */
        $result = $this->requestAdapter->sendPrimitiveAsync($requestInfo, StreamInterface::class, $errorMappings);
        return $result;
    }

    /**
     * Gets an identity document scan by its ID.
     * @param IdentityDocumentScansItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<IdentityDocumentScanWithRelations|null>
     * @throws Exception
    */
    public function get(?IdentityDocumentScansItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [IdentityDocumentScanWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Permanently deletes an identity document scan and its encrypted files from storage.
     * @param IdentityDocumentScansItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?IdentityDocumentScansItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Gets an identity document scan by its ID.
     * @param IdentityDocumentScansItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?IdentityDocumentScansItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return IdentityDocumentScansItemRequestBuilder
    */
    public function withUrl(string $rawUrl): IdentityDocumentScansItemRequestBuilder {
        return new IdentityDocumentScansItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
