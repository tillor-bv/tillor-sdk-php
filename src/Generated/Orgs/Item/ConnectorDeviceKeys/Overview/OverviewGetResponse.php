<?php

namespace Tillor\Generated\Orgs\Item\ConnectorDeviceKeys\Overview;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OverviewGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $checkedAt The checkedAt property
    */
    private ?DateTime $checkedAt = null;
    
    /**
     * @var array<OverviewGetResponse_deviceKeys>|null $deviceKeys The deviceKeys property
    */
    private ?array $deviceKeys = null;
    
    /**
     * @var array<OverviewGetResponse_requests>|null $requests The requests property
    */
    private ?array $requests = null;
    
    /**
     * @var int|null $staleAfterMs The staleAfterMs property
    */
    private ?int $staleAfterMs = null;
    
    /**
     * Instantiates a new OverviewGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OverviewGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OverviewGetResponse {
        return new OverviewGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkedAt property value. The checkedAt property
     * @return DateTime|null
    */
    public function getCheckedAt(): ?DateTime {
        return $this->checkedAt;
    }

    /**
     * Gets the deviceKeys property value. The deviceKeys property
     * @return array<OverviewGetResponse_deviceKeys>|null
    */
    public function getDeviceKeys(): ?array {
        return $this->deviceKeys;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'checkedAt' => fn(ParseNode $n) => $o->setCheckedAt($n->getDateTimeValue()),
            'deviceKeys' => fn(ParseNode $n) => $o->setDeviceKeys($n->getCollectionOfObjectValues([OverviewGetResponse_deviceKeys::class, 'createFromDiscriminatorValue'])),
            'requests' => fn(ParseNode $n) => $o->setRequests($n->getCollectionOfObjectValues([OverviewGetResponse_requests::class, 'createFromDiscriminatorValue'])),
            'staleAfterMs' => fn(ParseNode $n) => $o->setStaleAfterMs($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the requests property value. The requests property
     * @return array<OverviewGetResponse_requests>|null
    */
    public function getRequests(): ?array {
        return $this->requests;
    }

    /**
     * Gets the staleAfterMs property value. The staleAfterMs property
     * @return int|null
    */
    public function getStaleAfterMs(): ?int {
        return $this->staleAfterMs;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('checkedAt', $this->getCheckedAt());
        $writer->writeCollectionOfObjectValues('deviceKeys', $this->getDeviceKeys());
        $writer->writeCollectionOfObjectValues('requests', $this->getRequests());
        $writer->writeIntegerValue('staleAfterMs', $this->getStaleAfterMs());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the checkedAt property value. The checkedAt property
     * @param DateTime|null $value Value to set for the checkedAt property.
    */
    public function setCheckedAt(?DateTime $value): void {
        $this->checkedAt = $value;
    }

    /**
     * Sets the deviceKeys property value. The deviceKeys property
     * @param array<OverviewGetResponse_deviceKeys>|null $value Value to set for the deviceKeys property.
    */
    public function setDeviceKeys(?array $value): void {
        $this->deviceKeys = $value;
    }

    /**
     * Sets the requests property value. The requests property
     * @param array<OverviewGetResponse_requests>|null $value Value to set for the requests property.
    */
    public function setRequests(?array $value): void {
        $this->requests = $value;
    }

    /**
     * Sets the staleAfterMs property value. The staleAfterMs property
     * @param int|null $value Value to set for the staleAfterMs property.
    */
    public function setStaleAfterMs(?int $value): void {
        $this->staleAfterMs = $value;
    }

}
