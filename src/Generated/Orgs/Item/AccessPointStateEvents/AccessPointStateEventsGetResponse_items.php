<?php

namespace Tillor\Generated\Orgs\Item\AccessPointStateEvents;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessPointStateEventsGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var AccessPointStateEventsGetResponse_items_accessPoint|null $accessPoint Only in the response when the request has `include=accessPoint`.
    */
    private ?AccessPointStateEventsGetResponse_items_accessPoint $accessPoint = null;
    
    /**
     * @var string|null $accessPointId The accessPointId property
    */
    private ?string $accessPointId = null;
    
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
     * @var string|null $source The source property
    */
    private ?string $source = null;
    
    /**
     * @var AccessPointStateEventsGetResponse_items_state|null $state The state property
    */
    private ?AccessPointStateEventsGetResponse_items_state $state = null;
    
    /**
     * Instantiates a new AccessPointStateEventsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessPointStateEventsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessPointStateEventsGetResponse_items {
        return new AccessPointStateEventsGetResponse_items();
    }

    /**
     * Gets the accessPoint property value. Only in the response when the request has `include=accessPoint`.
     * @return AccessPointStateEventsGetResponse_items_accessPoint|null
    */
    public function getAccessPoint(): ?AccessPointStateEventsGetResponse_items_accessPoint {
        return $this->accessPoint;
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
            'accessPoint' => fn(ParseNode $n) => $o->setAccessPoint($n->getObjectValue([AccessPointStateEventsGetResponse_items_accessPoint::class, 'createFromDiscriminatorValue'])),
            'accessPointId' => fn(ParseNode $n) => $o->setAccessPointId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(AccessPointStateEventsGetResponse_items_state::class)),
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
     * Gets the source property value. The source property
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Gets the state property value. The state property
     * @return AccessPointStateEventsGetResponse_items_state|null
    */
    public function getState(): ?AccessPointStateEventsGetResponse_items_state {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('accessPoint', $this->getAccessPoint());
        $writer->writeStringValue('accessPointId', $this->getAccessPointId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessPoint property value. Only in the response when the request has `include=accessPoint`.
     * @param AccessPointStateEventsGetResponse_items_accessPoint|null $value Value to set for the accessPoint property.
    */
    public function setAccessPoint(?AccessPointStateEventsGetResponse_items_accessPoint $value): void {
        $this->accessPoint = $value;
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
     * Sets the source property value. The source property
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param AccessPointStateEventsGetResponse_items_state|null $value Value to set for the state property.
    */
    public function setState(?AccessPointStateEventsGetResponse_items_state $value): void {
        $this->state = $value;
    }

}
