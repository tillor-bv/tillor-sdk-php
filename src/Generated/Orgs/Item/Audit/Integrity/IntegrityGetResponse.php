<?php

namespace Tillor\Generated\Orgs\Item\Audit\Integrity;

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
     * @var IntegrityGetResponse_broken|null $broken The broken property
    */
    private ?IntegrityGetResponse_broken $broken = null;
    
    /**
     * @var float|null $headSequence The headSequence property
    */
    private ?float $headSequence = null;
    
    /**
     * @var float|null $historyCount The historyCount property
    */
    private ?float $historyCount = null;
    
    /**
     * @var DateTime|null $historySealedAt The historySealedAt property
    */
    private ?DateTime $historySealedAt = null;
    
    /**
     * @var DateTime|null $lastChainedAt The lastChainedAt property
    */
    private ?DateTime $lastChainedAt = null;
    
    /**
     * @var IntegrityGetResponse_lastCheckpoint|null $lastCheckpoint The lastCheckpoint property
    */
    private ?IntegrityGetResponse_lastCheckpoint $lastCheckpoint = null;
    
    /**
     * @var DateTime|null $lastVerifiedAt The lastVerifiedAt property
    */
    private ?DateTime $lastVerifiedAt = null;
    
    /**
     * @var float|null $lastVerifiedSequence The lastVerifiedSequence property
    */
    private ?float $lastVerifiedSequence = null;
    
    /**
     * @var float|null $lateSealedCount The lateSealedCount property
    */
    private ?float $lateSealedCount = null;
    
    /**
     * @var float|null $pending The pending property
    */
    private ?float $pending = null;
    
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
     * Gets the broken property value. The broken property
     * @return IntegrityGetResponse_broken|null
    */
    public function getBroken(): ?IntegrityGetResponse_broken {
        return $this->broken;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'broken' => fn(ParseNode $n) => $o->setBroken($n->getObjectValue([IntegrityGetResponse_broken::class, 'createFromDiscriminatorValue'])),
            'headSequence' => fn(ParseNode $n) => $o->setHeadSequence($n->getFloatValue()),
            'historyCount' => fn(ParseNode $n) => $o->setHistoryCount($n->getFloatValue()),
            'historySealedAt' => fn(ParseNode $n) => $o->setHistorySealedAt($n->getDateTimeValue()),
            'lastChainedAt' => fn(ParseNode $n) => $o->setLastChainedAt($n->getDateTimeValue()),
            'lastCheckpoint' => fn(ParseNode $n) => $o->setLastCheckpoint($n->getObjectValue([IntegrityGetResponse_lastCheckpoint::class, 'createFromDiscriminatorValue'])),
            'lastVerifiedAt' => fn(ParseNode $n) => $o->setLastVerifiedAt($n->getDateTimeValue()),
            'lastVerifiedSequence' => fn(ParseNode $n) => $o->setLastVerifiedSequence($n->getFloatValue()),
            'lateSealedCount' => fn(ParseNode $n) => $o->setLateSealedCount($n->getFloatValue()),
            'pending' => fn(ParseNode $n) => $o->setPending($n->getFloatValue()),
        ];
    }

    /**
     * Gets the headSequence property value. The headSequence property
     * @return float|null
    */
    public function getHeadSequence(): ?float {
        return $this->headSequence;
    }

    /**
     * Gets the historyCount property value. The historyCount property
     * @return float|null
    */
    public function getHistoryCount(): ?float {
        return $this->historyCount;
    }

    /**
     * Gets the historySealedAt property value. The historySealedAt property
     * @return DateTime|null
    */
    public function getHistorySealedAt(): ?DateTime {
        return $this->historySealedAt;
    }

    /**
     * Gets the lastChainedAt property value. The lastChainedAt property
     * @return DateTime|null
    */
    public function getLastChainedAt(): ?DateTime {
        return $this->lastChainedAt;
    }

    /**
     * Gets the lastCheckpoint property value. The lastCheckpoint property
     * @return IntegrityGetResponse_lastCheckpoint|null
    */
    public function getLastCheckpoint(): ?IntegrityGetResponse_lastCheckpoint {
        return $this->lastCheckpoint;
    }

    /**
     * Gets the lastVerifiedAt property value. The lastVerifiedAt property
     * @return DateTime|null
    */
    public function getLastVerifiedAt(): ?DateTime {
        return $this->lastVerifiedAt;
    }

    /**
     * Gets the lastVerifiedSequence property value. The lastVerifiedSequence property
     * @return float|null
    */
    public function getLastVerifiedSequence(): ?float {
        return $this->lastVerifiedSequence;
    }

    /**
     * Gets the lateSealedCount property value. The lateSealedCount property
     * @return float|null
    */
    public function getLateSealedCount(): ?float {
        return $this->lateSealedCount;
    }

    /**
     * Gets the pending property value. The pending property
     * @return float|null
    */
    public function getPending(): ?float {
        return $this->pending;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('broken', $this->getBroken());
        $writer->writeFloatValue('headSequence', $this->getHeadSequence());
        $writer->writeFloatValue('historyCount', $this->getHistoryCount());
        $writer->writeDateTimeValue('historySealedAt', $this->getHistorySealedAt());
        $writer->writeDateTimeValue('lastChainedAt', $this->getLastChainedAt());
        $writer->writeObjectValue('lastCheckpoint', $this->getLastCheckpoint());
        $writer->writeDateTimeValue('lastVerifiedAt', $this->getLastVerifiedAt());
        $writer->writeFloatValue('lastVerifiedSequence', $this->getLastVerifiedSequence());
        $writer->writeFloatValue('lateSealedCount', $this->getLateSealedCount());
        $writer->writeFloatValue('pending', $this->getPending());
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
     * Sets the broken property value. The broken property
     * @param IntegrityGetResponse_broken|null $value Value to set for the broken property.
    */
    public function setBroken(?IntegrityGetResponse_broken $value): void {
        $this->broken = $value;
    }

    /**
     * Sets the headSequence property value. The headSequence property
     * @param float|null $value Value to set for the headSequence property.
    */
    public function setHeadSequence(?float $value): void {
        $this->headSequence = $value;
    }

    /**
     * Sets the historyCount property value. The historyCount property
     * @param float|null $value Value to set for the historyCount property.
    */
    public function setHistoryCount(?float $value): void {
        $this->historyCount = $value;
    }

    /**
     * Sets the historySealedAt property value. The historySealedAt property
     * @param DateTime|null $value Value to set for the historySealedAt property.
    */
    public function setHistorySealedAt(?DateTime $value): void {
        $this->historySealedAt = $value;
    }

    /**
     * Sets the lastChainedAt property value. The lastChainedAt property
     * @param DateTime|null $value Value to set for the lastChainedAt property.
    */
    public function setLastChainedAt(?DateTime $value): void {
        $this->lastChainedAt = $value;
    }

    /**
     * Sets the lastCheckpoint property value. The lastCheckpoint property
     * @param IntegrityGetResponse_lastCheckpoint|null $value Value to set for the lastCheckpoint property.
    */
    public function setLastCheckpoint(?IntegrityGetResponse_lastCheckpoint $value): void {
        $this->lastCheckpoint = $value;
    }

    /**
     * Sets the lastVerifiedAt property value. The lastVerifiedAt property
     * @param DateTime|null $value Value to set for the lastVerifiedAt property.
    */
    public function setLastVerifiedAt(?DateTime $value): void {
        $this->lastVerifiedAt = $value;
    }

    /**
     * Sets the lastVerifiedSequence property value. The lastVerifiedSequence property
     * @param float|null $value Value to set for the lastVerifiedSequence property.
    */
    public function setLastVerifiedSequence(?float $value): void {
        $this->lastVerifiedSequence = $value;
    }

    /**
     * Sets the lateSealedCount property value. The lateSealedCount property
     * @param float|null $value Value to set for the lateSealedCount property.
    */
    public function setLateSealedCount(?float $value): void {
        $this->lateSealedCount = $value;
    }

    /**
     * Sets the pending property value. The pending property
     * @param float|null $value Value to set for the pending property.
    */
    public function setPending(?float $value): void {
        $this->pending = $value;
    }

}
