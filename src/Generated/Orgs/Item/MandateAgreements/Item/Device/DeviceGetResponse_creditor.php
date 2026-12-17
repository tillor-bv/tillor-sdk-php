<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeviceGetResponse_creditor implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $creditorAddress The creditorAddress property
    */
    private ?string $creditorAddress = null;
    
    /**
     * @var string|null $creditorId The creditorId property
    */
    private ?string $creditorId = null;
    
    /**
     * @var string|null $creditorName The creditorName property
    */
    private ?string $creditorName = null;
    
    /**
     * @var DeviceGetResponse_creditor_organizationAddress|null $organizationAddress The organizationAddress property
    */
    private ?DeviceGetResponse_creditor_organizationAddress $organizationAddress = null;
    
    /**
     * @var string|null $organizationName The organizationName property
    */
    private ?string $organizationName = null;
    
    /**
     * Instantiates a new DeviceGetResponse_creditor and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeviceGetResponse_creditor
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeviceGetResponse_creditor {
        return new DeviceGetResponse_creditor();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the creditorAddress property value. The creditorAddress property
     * @return string|null
    */
    public function getCreditorAddress(): ?string {
        return $this->creditorAddress;
    }

    /**
     * Gets the creditorId property value. The creditorId property
     * @return string|null
    */
    public function getCreditorId(): ?string {
        return $this->creditorId;
    }

    /**
     * Gets the creditorName property value. The creditorName property
     * @return string|null
    */
    public function getCreditorName(): ?string {
        return $this->creditorName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'creditorAddress' => fn(ParseNode $n) => $o->setCreditorAddress($n->getStringValue()),
            'creditorId' => fn(ParseNode $n) => $o->setCreditorId($n->getStringValue()),
            'creditorName' => fn(ParseNode $n) => $o->setCreditorName($n->getStringValue()),
            'organizationAddress' => fn(ParseNode $n) => $o->setOrganizationAddress($n->getObjectValue([DeviceGetResponse_creditor_organizationAddress::class, 'createFromDiscriminatorValue'])),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
        ];
    }

    /**
     * Gets the organizationAddress property value. The organizationAddress property
     * @return DeviceGetResponse_creditor_organizationAddress|null
    */
    public function getOrganizationAddress(): ?DeviceGetResponse_creditor_organizationAddress {
        return $this->organizationAddress;
    }

    /**
     * Gets the organizationName property value. The organizationName property
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('creditorAddress', $this->getCreditorAddress());
        $writer->writeStringValue('creditorId', $this->getCreditorId());
        $writer->writeStringValue('creditorName', $this->getCreditorName());
        $writer->writeObjectValue('organizationAddress', $this->getOrganizationAddress());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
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
     * Sets the creditorAddress property value. The creditorAddress property
     * @param string|null $value Value to set for the creditorAddress property.
    */
    public function setCreditorAddress(?string $value): void {
        $this->creditorAddress = $value;
    }

    /**
     * Sets the creditorId property value. The creditorId property
     * @param string|null $value Value to set for the creditorId property.
    */
    public function setCreditorId(?string $value): void {
        $this->creditorId = $value;
    }

    /**
     * Sets the creditorName property value. The creditorName property
     * @param string|null $value Value to set for the creditorName property.
    */
    public function setCreditorName(?string $value): void {
        $this->creditorName = $value;
    }

    /**
     * Sets the organizationAddress property value. The organizationAddress property
     * @param DeviceGetResponse_creditor_organizationAddress|null $value Value to set for the organizationAddress property.
    */
    public function setOrganizationAddress(?DeviceGetResponse_creditor_organizationAddress $value): void {
        $this->organizationAddress = $value;
    }

    /**
     * Sets the organizationName property value. The organizationName property
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

}
