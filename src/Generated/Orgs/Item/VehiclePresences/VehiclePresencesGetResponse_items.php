<?php

namespace Tillor\Generated\Orgs\Item\VehiclePresences;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VehiclePresencesGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var VehiclePresencesGetResponse_items_accessMethod|null $accessMethod Only in the response when the request has `include=accessMethod`.
    */
    private ?VehiclePresencesGetResponse_items_accessMethod $accessMethod = null;
    
    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var VehiclePresencesGetResponse_items_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?VehiclePresencesGetResponse_items_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var DateTime|null $enteredAt The enteredAt property
    */
    private ?DateTime $enteredAt = null;
    
    /**
     * @var DateTime|null $ghostedAt The ghostedAt property
    */
    private ?DateTime $ghostedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var VehiclePresencesGetResponse_items_lastAccessPoint|null $lastAccessPoint Only in the response when the request has `include=lastAccessPoint`.
    */
    private ?VehiclePresencesGetResponse_items_lastAccessPoint $lastAccessPoint = null;
    
    /**
     * @var string|null $lastAccessPointId The lastAccessPointId property
    */
    private ?string $lastAccessPointId = null;
    
    /**
     * @var DateTime|null $lastSeenAt The lastSeenAt property
    */
    private ?DateTime $lastSeenAt = null;
    
    /**
     * @var DateTime|null $leftAt The leftAt property
    */
    private ?DateTime $leftAt = null;
    
    /**
     * @var string|null $plate The plate property
    */
    private ?string $plate = null;
    
    /**
     * @var VehiclePresencesGetResponse_items_status|null $status The status property
    */
    private ?VehiclePresencesGetResponse_items_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new VehiclePresencesGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VehiclePresencesGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VehiclePresencesGetResponse_items {
        return new VehiclePresencesGetResponse_items();
    }

    /**
     * Gets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @return VehiclePresencesGetResponse_items_accessMethod|null
    */
    public function getAccessMethod(): ?VehiclePresencesGetResponse_items_accessMethod {
        return $this->accessMethod;
    }

    /**
     * Gets the accessMethodId property value. The accessMethodId property
     * @return string|null
    */
    public function getAccessMethodId(): ?string {
        return $this->accessMethodId;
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
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return VehiclePresencesGetResponse_items_customer|null
    */
    public function getCustomer(): ?VehiclePresencesGetResponse_items_customer {
        return $this->customer;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the enteredAt property value. The enteredAt property
     * @return DateTime|null
    */
    public function getEnteredAt(): ?DateTime {
        return $this->enteredAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethod' => fn(ParseNode $n) => $o->setAccessMethod($n->getObjectValue([VehiclePresencesGetResponse_items_accessMethod::class, 'createFromDiscriminatorValue'])),
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([VehiclePresencesGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'enteredAt' => fn(ParseNode $n) => $o->setEnteredAt($n->getDateTimeValue()),
            'ghostedAt' => fn(ParseNode $n) => $o->setGhostedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastAccessPoint' => fn(ParseNode $n) => $o->setLastAccessPoint($n->getObjectValue([VehiclePresencesGetResponse_items_lastAccessPoint::class, 'createFromDiscriminatorValue'])),
            'lastAccessPointId' => fn(ParseNode $n) => $o->setLastAccessPointId($n->getStringValue()),
            'lastSeenAt' => fn(ParseNode $n) => $o->setLastSeenAt($n->getDateTimeValue()),
            'leftAt' => fn(ParseNode $n) => $o->setLeftAt($n->getDateTimeValue()),
            'plate' => fn(ParseNode $n) => $o->setPlate($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(VehiclePresencesGetResponse_items_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the ghostedAt property value. The ghostedAt property
     * @return DateTime|null
    */
    public function getGhostedAt(): ?DateTime {
        return $this->ghostedAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastAccessPoint property value. Only in the response when the request has `include=lastAccessPoint`.
     * @return VehiclePresencesGetResponse_items_lastAccessPoint|null
    */
    public function getLastAccessPoint(): ?VehiclePresencesGetResponse_items_lastAccessPoint {
        return $this->lastAccessPoint;
    }

    /**
     * Gets the lastAccessPointId property value. The lastAccessPointId property
     * @return string|null
    */
    public function getLastAccessPointId(): ?string {
        return $this->lastAccessPointId;
    }

    /**
     * Gets the lastSeenAt property value. The lastSeenAt property
     * @return DateTime|null
    */
    public function getLastSeenAt(): ?DateTime {
        return $this->lastSeenAt;
    }

    /**
     * Gets the leftAt property value. The leftAt property
     * @return DateTime|null
    */
    public function getLeftAt(): ?DateTime {
        return $this->leftAt;
    }

    /**
     * Gets the plate property value. The plate property
     * @return string|null
    */
    public function getPlate(): ?string {
        return $this->plate;
    }

    /**
     * Gets the status property value. The status property
     * @return VehiclePresencesGetResponse_items_status|null
    */
    public function getStatus(): ?VehiclePresencesGetResponse_items_status {
        return $this->status;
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
        $writer->writeObjectValue('accessMethod', $this->getAccessMethod());
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeDateTimeValue('enteredAt', $this->getEnteredAt());
        $writer->writeDateTimeValue('ghostedAt', $this->getGhostedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('lastAccessPoint', $this->getLastAccessPoint());
        $writer->writeStringValue('lastAccessPointId', $this->getLastAccessPointId());
        $writer->writeDateTimeValue('lastSeenAt', $this->getLastSeenAt());
        $writer->writeDateTimeValue('leftAt', $this->getLeftAt());
        $writer->writeStringValue('plate', $this->getPlate());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @param VehiclePresencesGetResponse_items_accessMethod|null $value Value to set for the accessMethod property.
    */
    public function setAccessMethod(?VehiclePresencesGetResponse_items_accessMethod $value): void {
        $this->accessMethod = $value;
    }

    /**
     * Sets the accessMethodId property value. The accessMethodId property
     * @param string|null $value Value to set for the accessMethodId property.
    */
    public function setAccessMethodId(?string $value): void {
        $this->accessMethodId = $value;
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
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param VehiclePresencesGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?VehiclePresencesGetResponse_items_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the enteredAt property value. The enteredAt property
     * @param DateTime|null $value Value to set for the enteredAt property.
    */
    public function setEnteredAt(?DateTime $value): void {
        $this->enteredAt = $value;
    }

    /**
     * Sets the ghostedAt property value. The ghostedAt property
     * @param DateTime|null $value Value to set for the ghostedAt property.
    */
    public function setGhostedAt(?DateTime $value): void {
        $this->ghostedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastAccessPoint property value. Only in the response when the request has `include=lastAccessPoint`.
     * @param VehiclePresencesGetResponse_items_lastAccessPoint|null $value Value to set for the lastAccessPoint property.
    */
    public function setLastAccessPoint(?VehiclePresencesGetResponse_items_lastAccessPoint $value): void {
        $this->lastAccessPoint = $value;
    }

    /**
     * Sets the lastAccessPointId property value. The lastAccessPointId property
     * @param string|null $value Value to set for the lastAccessPointId property.
    */
    public function setLastAccessPointId(?string $value): void {
        $this->lastAccessPointId = $value;
    }

    /**
     * Sets the lastSeenAt property value. The lastSeenAt property
     * @param DateTime|null $value Value to set for the lastSeenAt property.
    */
    public function setLastSeenAt(?DateTime $value): void {
        $this->lastSeenAt = $value;
    }

    /**
     * Sets the leftAt property value. The leftAt property
     * @param DateTime|null $value Value to set for the leftAt property.
    */
    public function setLeftAt(?DateTime $value): void {
        $this->leftAt = $value;
    }

    /**
     * Sets the plate property value. The plate property
     * @param string|null $value Value to set for the plate property.
    */
    public function setPlate(?string $value): void {
        $this->plate = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param VehiclePresencesGetResponse_items_status|null $value Value to set for the status property.
    */
    public function setStatus(?VehiclePresencesGetResponse_items_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
