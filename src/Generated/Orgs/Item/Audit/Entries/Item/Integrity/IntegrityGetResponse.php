<?php

namespace Tillor\Generated\Orgs\Item\Audit\Entries\Item\Integrity;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class IntegrityGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $chainHash The chainHash property
    */
    private ?string $chainHash = null;
    
    /**
     * @var IntegrityGetResponse_checkpoint|null $checkpoint The checkpoint property
    */
    private ?IntegrityGetResponse_checkpoint $checkpoint = null;
    
    /**
     * @var string|null $contentHash The contentHash property
    */
    private ?string $contentHash = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var float|null $sealDelayMs The sealDelayMs property
    */
    private ?float $sealDelayMs = null;
    
    /**
     * @var float|null $sequence The sequence property
    */
    private ?float $sequence = null;
    
    /**
     * @var IntegrityGetResponse_state|null $state The state property
    */
    private ?IntegrityGetResponse_state $state = null;
    
    /**
     * @var bool|null $verified The verified property
    */
    private ?bool $verified = null;
    
    /**
     * Instantiates a new IntegrityGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IntegrityGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IntegrityGetResponse {
        return new IntegrityGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the chainHash property value. The chainHash property
     * @return string|null
    */
    public function getChainHash(): ?string {
        return $this->chainHash;
    }

    /**
     * Gets the checkpoint property value. The checkpoint property
     * @return IntegrityGetResponse_checkpoint|null
    */
    public function getCheckpoint(): ?IntegrityGetResponse_checkpoint {
        return $this->checkpoint;
    }

    /**
     * Gets the contentHash property value. The contentHash property
     * @return string|null
    */
    public function getContentHash(): ?string {
        return $this->contentHash;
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
            'chainHash' => fn(ParseNode $n) => $o->setChainHash($n->getStringValue()),
            'checkpoint' => fn(ParseNode $n) => $o->setCheckpoint($n->getObjectValue([IntegrityGetResponse_checkpoint::class, 'createFromDiscriminatorValue'])),
            'contentHash' => fn(ParseNode $n) => $o->setContentHash($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'sealDelayMs' => fn(ParseNode $n) => $o->setSealDelayMs($n->getFloatValue()),
            'sequence' => fn(ParseNode $n) => $o->setSequence($n->getFloatValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(IntegrityGetResponse_state::class)),
            'verified' => fn(ParseNode $n) => $o->setVerified($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the sealDelayMs property value. The sealDelayMs property
     * @return float|null
    */
    public function getSealDelayMs(): ?float {
        return $this->sealDelayMs;
    }

    /**
     * Gets the sequence property value. The sequence property
     * @return float|null
    */
    public function getSequence(): ?float {
        return $this->sequence;
    }

    /**
     * Gets the state property value. The state property
     * @return IntegrityGetResponse_state|null
    */
    public function getState(): ?IntegrityGetResponse_state {
        return $this->state;
    }

    /**
     * Gets the verified property value. The verified property
     * @return bool|null
    */
    public function getVerified(): ?bool {
        return $this->verified;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('chainHash', $this->getChainHash());
        $writer->writeObjectValue('checkpoint', $this->getCheckpoint());
        $writer->writeStringValue('contentHash', $this->getContentHash());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('sealDelayMs', $this->getSealDelayMs());
        $writer->writeFloatValue('sequence', $this->getSequence());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeBooleanValue('verified', $this->getVerified());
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
     * Sets the chainHash property value. The chainHash property
     * @param string|null $value Value to set for the chainHash property.
    */
    public function setChainHash(?string $value): void {
        $this->chainHash = $value;
    }

    /**
     * Sets the checkpoint property value. The checkpoint property
     * @param IntegrityGetResponse_checkpoint|null $value Value to set for the checkpoint property.
    */
    public function setCheckpoint(?IntegrityGetResponse_checkpoint $value): void {
        $this->checkpoint = $value;
    }

    /**
     * Sets the contentHash property value. The contentHash property
     * @param string|null $value Value to set for the contentHash property.
    */
    public function setContentHash(?string $value): void {
        $this->contentHash = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the sealDelayMs property value. The sealDelayMs property
     * @param float|null $value Value to set for the sealDelayMs property.
    */
    public function setSealDelayMs(?float $value): void {
        $this->sealDelayMs = $value;
    }

    /**
     * Sets the sequence property value. The sequence property
     * @param float|null $value Value to set for the sequence property.
    */
    public function setSequence(?float $value): void {
        $this->sequence = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param IntegrityGetResponse_state|null $value Value to set for the state property.
    */
    public function setState(?IntegrityGetResponse_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the verified property value. The verified property
     * @param bool|null $value Value to set for the verified property.
    */
    public function setVerified(?bool $value): void {
        $this->verified = $value;
    }

}
