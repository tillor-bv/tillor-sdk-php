<?php

namespace Tillor\Generated\Orgs\Item\Connectors;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Connectors implements AdditionalDataHolder, Parsable 
{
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
     * @var Connectors_lanIngressAvailable|null $lanIngressAvailable The lanIngressAvailable property
    */
    private ?Connectors_lanIngressAvailable $lanIngressAvailable = null;
    
    /**
     * @var Connectors_lastHeartbeatAt|null $lastHeartbeatAt The lastHeartbeatAt property
    */
    private ?Connectors_lastHeartbeatAt $lastHeartbeatAt = null;
    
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
            'lanIngressAvailable' => fn(ParseNode $n) => $o->setLanIngressAvailable($n->getObjectValue([Connectors_lanIngressAvailable::class, 'createFromDiscriminatorValue'])),
            'lastHeartbeatAt' => fn(ParseNode $n) => $o->setLastHeartbeatAt($n->getObjectValue([Connectors_lastHeartbeatAt::class, 'createFromDiscriminatorValue'])),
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
     * @return Connectors_lanIngressAvailable|null
    */
    public function getLanIngressAvailable(): ?Connectors_lanIngressAvailable {
        return $this->lanIngressAvailable;
    }

    /**
     * Gets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @return Connectors_lastHeartbeatAt|null
    */
    public function getLastHeartbeatAt(): ?Connectors_lastHeartbeatAt {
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
        $writer->writeObjectValue('lanIngressAvailable', $this->getLanIngressAvailable());
        $writer->writeObjectValue('lastHeartbeatAt', $this->getLastHeartbeatAt());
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
     * @param Connectors_lanIngressAvailable|null $value Value to set for the lanIngressAvailable property.
    */
    public function setLanIngressAvailable(?Connectors_lanIngressAvailable $value): void {
        $this->lanIngressAvailable = $value;
    }

    /**
     * Sets the lastHeartbeatAt property value. The lastHeartbeatAt property
     * @param Connectors_lastHeartbeatAt|null $value Value to set for the lastHeartbeatAt property.
    */
    public function setLastHeartbeatAt(?Connectors_lastHeartbeatAt $value): void {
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
