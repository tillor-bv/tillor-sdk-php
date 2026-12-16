<?php

namespace Tillor\Generated\Account\Sessions;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Sessions implements AdditionalDataHolder, Parsable 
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
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var Sessions_ipAddress|null $ipAddress The ipAddress property
    */
    private ?Sessions_ipAddress $ipAddress = null;
    
    /**
     * @var Sessions_metadata|null $metadata The metadata property
    */
    private ?Sessions_metadata $metadata = null;
    
    /**
     * @var Sessions_userAgent|null $userAgent The userAgent property
    */
    private ?Sessions_userAgent $userAgent = null;
    
    /**
     * Instantiates a new Sessions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Sessions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Sessions {
        return new Sessions();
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
     * Gets the expiresAt property value. The expiresAt property
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'ipAddress' => fn(ParseNode $n) => $o->setIpAddress($n->getObjectValue([Sessions_ipAddress::class, 'createFromDiscriminatorValue'])),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([Sessions_metadata::class, 'createFromDiscriminatorValue'])),
            'userAgent' => fn(ParseNode $n) => $o->setUserAgent($n->getObjectValue([Sessions_userAgent::class, 'createFromDiscriminatorValue'])),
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
     * Gets the ipAddress property value. The ipAddress property
     * @return Sessions_ipAddress|null
    */
    public function getIpAddress(): ?Sessions_ipAddress {
        return $this->ipAddress;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return Sessions_metadata|null
    */
    public function getMetadata(): ?Sessions_metadata {
        return $this->metadata;
    }

    /**
     * Gets the userAgent property value. The userAgent property
     * @return Sessions_userAgent|null
    */
    public function getUserAgent(): ?Sessions_userAgent {
        return $this->userAgent;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('ipAddress', $this->getIpAddress());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeObjectValue('userAgent', $this->getUserAgent());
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
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the ipAddress property value. The ipAddress property
     * @param Sessions_ipAddress|null $value Value to set for the ipAddress property.
    */
    public function setIpAddress(?Sessions_ipAddress $value): void {
        $this->ipAddress = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param Sessions_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?Sessions_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the userAgent property value. The userAgent property
     * @param Sessions_userAgent|null $value Value to set for the userAgent property.
    */
    public function setUserAgent(?Sessions_userAgent $value): void {
        $this->userAgent = $value;
    }

}
