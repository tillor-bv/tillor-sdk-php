<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\CameraSnapshot;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CameraSnapshotRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CameraSnapshotRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CameraSnapshotRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CameraSnapshotRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CameraSnapshotRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CameraSnapshotRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CameraSnapshotRequestBuilderGetQueryParameters.
     * @param bool|null $exact 
     * @param int|null $offsetSeconds 
     * @return CameraSnapshotRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?bool $exact = null, ?int $offsetSeconds = null): CameraSnapshotRequestBuilderGetQueryParameters {
        return new CameraSnapshotRequestBuilderGetQueryParameters($exact, $offsetSeconds);
    }

}
