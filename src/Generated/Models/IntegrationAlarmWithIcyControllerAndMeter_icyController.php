<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=icyController`.
*/
class IntegrationAlarmWithIcyControllerAndMeter_icyController implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var float|null $deviceId The deviceId property
    */
    private ?float $deviceId = null;
    
    /**
     * @var float|null $deviceTypeId The deviceTypeId property
    */
    private ?float $deviceTypeId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastSeenAt The lastSeenAt property
    */
    private ?DateTime $lastSeenAt = null;
    
    /**
     * @var float|null $locationId The locationId property
    */
    private ?float $locationId = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $serialNumber The serialNumber property
    */
    private ?string $serialNumber = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new IntegrationAlarmWithIcyControllerAndMeter_icyController and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IntegrationAlarmWithIcyControllerAndMeter_icyController
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IntegrationAlarmWithIcyControllerAndMeter_icyController {
        return new IntegrationAlarmWithIcyControllerAndMeter_icyController();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the deviceId property value. The deviceId property
     * @return float|null
    */
    public function getDeviceId(): ?float {
        return $this->deviceId;
    }

    /**
     * Gets the deviceTypeId property value. The deviceTypeId property
     * @return float|null
    */
    public function getDeviceTypeId(): ?float {
        return $this->deviceTypeId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'deviceId' => fn(ParseNode $n) => $o->setDeviceId($n->getFloatValue()),
            'deviceTypeId' => fn(ParseNode $n) => $o->setDeviceTypeId($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastSeenAt' => fn(ParseNode $n) => $o->setLastSeenAt($n->getDateTimeValue()),
            'locationId' => fn(ParseNode $n) => $o->setLocationId($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'serialNumber' => fn(ParseNode $n) => $o->setSerialNumber($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastSeenAt property value. The lastSeenAt property
     * @return DateTime|null
    */
    public function getLastSeenAt(): ?DateTime {
        return $this->lastSeenAt;
    }

    /**
     * Gets the locationId property value. The locationId property
     * @return float|null
    */
    public function getLocationId(): ?float {
        return $this->locationId;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the serialNumber property value. The serialNumber property
     * @return string|null
    */
    public function getSerialNumber(): ?string {
        return $this->serialNumber;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('deviceId', $this->getDeviceId());
        $writer->writeFloatValue('deviceTypeId', $this->getDeviceTypeId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastSeenAt', $this->getLastSeenAt());
        $writer->writeFloatValue('locationId', $this->getLocationId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('serialNumber', $this->getSerialNumber());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the deviceId property value. The deviceId property
     * @param float|null $value Value to set for the deviceId property.
    */
    public function setDeviceId(?float $value): void {
        $this->deviceId = $value;
    }

    /**
     * Sets the deviceTypeId property value. The deviceTypeId property
     * @param float|null $value Value to set for the deviceTypeId property.
    */
    public function setDeviceTypeId(?float $value): void {
        $this->deviceTypeId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastSeenAt property value. The lastSeenAt property
     * @param DateTime|null $value Value to set for the lastSeenAt property.
    */
    public function setLastSeenAt(?DateTime $value): void {
        $this->lastSeenAt = $value;
    }

    /**
     * Sets the locationId property value. The locationId property
     * @param float|null $value Value to set for the locationId property.
    */
    public function setLocationId(?float $value): void {
        $this->locationId = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the serialNumber property value. The serialNumber property
     * @param string|null $value Value to set for the serialNumber property.
    */
    public function setSerialNumber(?string $value): void {
        $this->serialNumber = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
