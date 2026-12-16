<?php

namespace Tillor\Generated\Orgs\Item\LedgerOpeningBalances;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Import\ImportRequestBuilder;
use Tillor\Generated\Orgs\Item\LedgerOpeningBalances\Item\LedgerOpeningBalancesItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/ledger-opening-balances
*/
class LedgerOpeningBalancesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The import property
    */
    public function import(): ImportRequestBuilder {
        return new ImportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.ledgerOpeningBalances.item collection
     * @param string $id Unique identifier of the item
     * @return LedgerOpeningBalancesItemRequestBuilder
    */
    public function byId(string $id): LedgerOpeningBalancesItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new LedgerOpeningBalancesItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new LedgerOpeningBalancesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/ledger-opening-balances');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
