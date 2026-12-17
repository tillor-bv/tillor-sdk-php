<?php

namespace Tillor\Generated\Orgs\Item\Connectors;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Connectors implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $lanIngressAvailable The lanIngressAvailable property
    */
    private ?bool $lanIngressAvailable = null;
    
    /**
     * @var DateTime|null $lastHeartbeatAt The lastHeartbeatAt property
    */
    private ?DateTime $lastHeartbeatAt = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new Connectors and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Connectors
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Connectors {
        return new Connectors();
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lanIngressAvailable' => fn(ParseNode $n) => $o->setLanIngressAvailable($n->getBooleanValue()),
            'lastHeartbeatAt' => fn(ParseNode $n) => $o->setLastHeartbeatAt($n->getDateTimeValue()),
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
     * Gets the lanIngressAvailable property value. The lanIngressAvailable property
     * @return bool|null
    */
    public function getLanIngressAvailable(): ?bool {
        return $this->lanIngressAvailable;
    }

    /**
     * Gets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @return DateTime|null
    */
    public function getLastHeartbeatAt(): ?DateTime {
        return $this->lastHeartbeatAt;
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
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('lanIngressAvailable', $this->getLanIngressAvailable());
        $writer->writeDateTimeValue('lastHeartbeatAt', $this->getLastHeartbeatAt());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lanIngressAvailable property value. The lanIngressAvailable property
     * @param bool|null $value Value to set for the lanIngressAvailable property.
    */
    public function setLanIngressAvailable(?bool $value): void {
        $this->lanIngressAvailable = $value;
    }

    /**
     * Sets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @param DateTime|null $value Value to set for the lastHeartbeatAt property.
    */
    public function setLastHeartbeatAt(?DateTime $value): void {
        $this->lastHeartbeatAt = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
