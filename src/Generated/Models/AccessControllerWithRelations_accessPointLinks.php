<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessControllerWithRelations_accessPointLinks implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $accessPointId The accessPointId property
    */
    private ?string $accessPointId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $controllerId The controllerId property
    */
    private ?string $controllerId = null;
    
    /**
     * @var AccessControllerWithRelations_accessPointLinks_direction|null $direction The direction property
    */
    private ?AccessControllerWithRelations_accessPointLinks_direction $direction = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * Instantiates a new AccessControllerWithRelations_accessPointLinks and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessControllerWithRelations_accessPointLinks
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessControllerWithRelations_accessPointLinks {
        return new AccessControllerWithRelations_accessPointLinks();
    }

    /**
     * Gets the accessPointId property value. The accessPointId property
     * @return string|null
    */
    public function getAccessPointId(): ?string {
        return $this->accessPointId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the controllerId property value. The controllerId property
     * @return string|null
    */
    public function getControllerId(): ?string {
        return $this->controllerId;
    }

    /**
     * Gets the direction property value. The direction property
     * @return AccessControllerWithRelations_accessPointLinks_direction|null
    */
    public function getDirection(): ?AccessControllerWithRelations_accessPointLinks_direction {
        return $this->direction;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessPointId' => fn(ParseNode $n) => $o->setAccessPointId($n->getStringValue()),
            'controllerId' => fn(ParseNode $n) => $o->setControllerId($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(AccessControllerWithRelations_accessPointLinks_direction::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accessPointId', $this->getAccessPointId());
        $writer->writeStringValue('controllerId', $this->getControllerId());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessPointId property value. The accessPointId property
     * @param string|null $value Value to set for the accessPointId property.
    */
    public function setAccessPointId(?string $value): void {
        $this->accessPointId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the controllerId property value. The controllerId property
     * @param string|null $value Value to set for the controllerId property.
    */
    public function setControllerId(?string $value): void {
        $this->controllerId = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param AccessControllerWithRelations_accessPointLinks_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?AccessControllerWithRelations_accessPointLinks_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

}
