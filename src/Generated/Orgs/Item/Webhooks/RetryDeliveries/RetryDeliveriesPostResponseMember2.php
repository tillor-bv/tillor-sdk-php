<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\RetryDeliveries;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RetryDeliveriesPostResponseMember2 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $attemptedCount The attemptedCount property
    */
    private ?int $attemptedCount = null;
    
    /**
     * @var string|null $mode The mode property
    */
    private ?string $mode = null;
    
    /**
     * @var int|null $pendingRetry The pendingRetry property
    */
    private ?int $pendingRetry = null;
    
    /**
     * @var int|null $permanentlyFailed The permanentlyFailed property
    */
    private ?int $permanentlyFailed = null;
    
    /**
     * @var bool|null $started The started property
    */
    private ?bool $started = null;
    
    /**
     * Instantiates a new RetryDeliveriesPostResponseMember2 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RetryDeliveriesPostResponseMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RetryDeliveriesPostResponseMember2 {
        return new RetryDeliveriesPostResponseMember2();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attemptedCount property value. The attemptedCount property
     * @return int|null
    */
    public function getAttemptedCount(): ?int {
        return $this->attemptedCount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attemptedCount' => fn(ParseNode $n) => $o->setAttemptedCount($n->getIntegerValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getStringValue()),
            'pendingRetry' => fn(ParseNode $n) => $o->setPendingRetry($n->getIntegerValue()),
            'permanentlyFailed' => fn(ParseNode $n) => $o->setPermanentlyFailed($n->getIntegerValue()),
            'started' => fn(ParseNode $n) => $o->setStarted($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the mode property value. The mode property
     * @return string|null
    */
    public function getMode(): ?string {
        return $this->mode;
    }

    /**
     * Gets the pendingRetry property value. The pendingRetry property
     * @return int|null
    */
    public function getPendingRetry(): ?int {
        return $this->pendingRetry;
    }

    /**
     * Gets the permanentlyFailed property value. The permanentlyFailed property
     * @return int|null
    */
    public function getPermanentlyFailed(): ?int {
        return $this->permanentlyFailed;
    }

    /**
     * Gets the started property value. The started property
     * @return bool|null
    */
    public function getStarted(): ?bool {
        return $this->started;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('attemptedCount', $this->getAttemptedCount());
        $writer->writeStringValue('mode', $this->getMode());
        $writer->writeIntegerValue('pendingRetry', $this->getPendingRetry());
        $writer->writeIntegerValue('permanentlyFailed', $this->getPermanentlyFailed());
        $writer->writeBooleanValue('started', $this->getStarted());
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
     * Sets the attemptedCount property value. The attemptedCount property
     * @param int|null $value Value to set for the attemptedCount property.
    */
    public function setAttemptedCount(?int $value): void {
        $this->attemptedCount = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param string|null $value Value to set for the mode property.
    */
    public function setMode(?string $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the pendingRetry property value. The pendingRetry property
     * @param int|null $value Value to set for the pendingRetry property.
    */
    public function setPendingRetry(?int $value): void {
        $this->pendingRetry = $value;
    }

    /**
     * Sets the permanentlyFailed property value. The permanentlyFailed property
     * @param int|null $value Value to set for the permanentlyFailed property.
    */
    public function setPermanentlyFailed(?int $value): void {
        $this->permanentlyFailed = $value;
    }

    /**
     * Sets the started property value. The started property
     * @param bool|null $value Value to set for the started property.
    */
    public function setStarted(?bool $value): void {
        $this->started = $value;
    }

}
