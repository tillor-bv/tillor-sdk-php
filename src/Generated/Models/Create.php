<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Create implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DateTime|null $expires The expires property
    */
    private ?DateTime $expires = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var string|null $keyDisplay The keyDisplay property
    */
    private ?string $keyDisplay = null;
    
    /**
     * @var DateTime|null $lastUsedAt The lastUsedAt property
    */
    private ?DateTime $lastUsedAt = null;
    
    /**
     * @var ApiKeyMetadata|null $metadata The metadata property
    */
    private ?ApiKeyMetadata $metadata = null;
    
    /**
     * @var Create_rateLimit|null $rateLimit The rateLimit property
    */
    private ?Create_rateLimit $rateLimit = null;
    
    /**
     * @var float|null $requestCount The requestCount property
    */
    private ?float $requestCount = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new Create and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Create
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Create {
        return new Create();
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
     * Gets the expires property value. The expires property
     * @return DateTime|null
    */
    public function getExpires(): ?DateTime {
        return $this->expires;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'expires' => fn(ParseNode $n) => $o->setExpires($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'keyDisplay' => fn(ParseNode $n) => $o->setKeyDisplay($n->getStringValue()),
            'lastUsedAt' => fn(ParseNode $n) => $o->setLastUsedAt($n->getDateTimeValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([ApiKeyMetadata::class, 'createFromDiscriminatorValue'])),
            'rateLimit' => fn(ParseNode $n) => $o->setRateLimit($n->getObjectValue([Create_rateLimit::class, 'createFromDiscriminatorValue'])),
            'requestCount' => fn(ParseNode $n) => $o->setRequestCount($n->getFloatValue()),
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
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the keyDisplay property value. The keyDisplay property
     * @return string|null
    */
    public function getKeyDisplay(): ?string {
        return $this->keyDisplay;
    }

    /**
     * Gets the lastUsedAt property value. The lastUsedAt property
     * @return DateTime|null
    */
    public function getLastUsedAt(): ?DateTime {
        return $this->lastUsedAt;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return ApiKeyMetadata|null
    */
    public function getMetadata(): ?ApiKeyMetadata {
        return $this->metadata;
    }

    /**
     * Gets the rateLimit property value. The rateLimit property
     * @return Create_rateLimit|null
    */
    public function getRateLimit(): ?Create_rateLimit {
        return $this->rateLimit;
    }

    /**
     * Gets the requestCount property value. The requestCount property
     * @return float|null
    */
    public function getRequestCount(): ?float {
        return $this->requestCount;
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
        $writer->writeDateTimeValue('expires', $this->getExpires());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('keyDisplay', $this->getKeyDisplay());
        $writer->writeDateTimeValue('lastUsedAt', $this->getLastUsedAt());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeObjectValue('rateLimit', $this->getRateLimit());
        $writer->writeFloatValue('requestCount', $this->getRequestCount());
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
     * Sets the expires property value. The expires property
     * @param DateTime|null $value Value to set for the expires property.
    */
    public function setExpires(?DateTime $value): void {
        $this->expires = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the keyDisplay property value. The keyDisplay property
     * @param string|null $value Value to set for the keyDisplay property.
    */
    public function setKeyDisplay(?string $value): void {
        $this->keyDisplay = $value;
    }

    /**
     * Sets the lastUsedAt property value. The lastUsedAt property
     * @param DateTime|null $value Value to set for the lastUsedAt property.
    */
    public function setLastUsedAt(?DateTime $value): void {
        $this->lastUsedAt = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param ApiKeyMetadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?ApiKeyMetadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the rateLimit property value. The rateLimit property
     * @param Create_rateLimit|null $value Value to set for the rateLimit property.
    */
    public function setRateLimit(?Create_rateLimit $value): void {
        $this->rateLimit = $value;
    }

    /**
     * Sets the requestCount property value. The requestCount property
     * @param float|null $value Value to set for the requestCount property.
    */
    public function setRequestCount(?float $value): void {
        $this->requestCount = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
