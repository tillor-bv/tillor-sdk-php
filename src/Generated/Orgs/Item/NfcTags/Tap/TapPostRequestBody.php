<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Tap;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TapPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var float|null $cardBalance The cardBalance property
    */
    private ?float $cardBalance = null;
    
    /**
     * @var TapPostRequestBody_description|null $description The description property
    */
    private ?TapPostRequestBody_description $description = null;
    
    /**
     * @var string|null $installationId The installationId property
    */
    private ?string $installationId = null;
    
    /**
     * @var DateTime|null $occurredAt The occurredAt property
    */
    private ?DateTime $occurredAt = null;
    
    /**
     * @var bool|null $requiresCardWrite The requiresCardWrite property
    */
    private ?bool $requiresCardWrite = null;
    
    /**
     * @var string|null $tag The tag property
    */
    private ?string $tag = null;
    
    /**
     * @var string|null $tapId The tapId property
    */
    private ?string $tapId = null;
    
    /**
     * @var string|null $transactionId The transactionId property
    */
    private ?string $transactionId = null;
    
    /**
     * Instantiates a new TapPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TapPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TapPostRequestBody {
        return new TapPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the cardBalance property value. The cardBalance property
     * @return float|null
    */
    public function getCardBalance(): ?float {
        return $this->cardBalance;
    }

    /**
     * Gets the description property value. The description property
     * @return TapPostRequestBody_description|null
    */
    public function getDescription(): ?TapPostRequestBody_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'cardBalance' => fn(ParseNode $n) => $o->setCardBalance($n->getFloatValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([TapPostRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getStringValue()),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'requiresCardWrite' => fn(ParseNode $n) => $o->setRequiresCardWrite($n->getBooleanValue()),
            'tag' => fn(ParseNode $n) => $o->setTag($n->getStringValue()),
            'tapId' => fn(ParseNode $n) => $o->setTapId($n->getStringValue()),
            'transactionId' => fn(ParseNode $n) => $o->setTransactionId($n->getStringValue()),
        ];
    }

    /**
     * Gets the installationId property value. The installationId property
     * @return string|null
    */
    public function getInstallationId(): ?string {
        return $this->installationId;
    }

    /**
     * Gets the occurredAt property value. The occurredAt property
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        return $this->occurredAt;
    }

    /**
     * Gets the requiresCardWrite property value. The requiresCardWrite property
     * @return bool|null
    */
    public function getRequiresCardWrite(): ?bool {
        return $this->requiresCardWrite;
    }

    /**
     * Gets the tag property value. The tag property
     * @return string|null
    */
    public function getTag(): ?string {
        return $this->tag;
    }

    /**
     * Gets the tapId property value. The tapId property
     * @return string|null
    */
    public function getTapId(): ?string {
        return $this->tapId;
    }

    /**
     * Gets the transactionId property value. The transactionId property
     * @return string|null
    */
    public function getTransactionId(): ?string {
        return $this->transactionId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeFloatValue('cardBalance', $this->getCardBalance());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeStringValue('installationId', $this->getInstallationId());
        $writer->writeDateTimeValue('occurredAt', $this->getOccurredAt());
        $writer->writeBooleanValue('requiresCardWrite', $this->getRequiresCardWrite());
        $writer->writeStringValue('tag', $this->getTag());
        $writer->writeStringValue('tapId', $this->getTapId());
        $writer->writeStringValue('transactionId', $this->getTransactionId());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the cardBalance property value. The cardBalance property
     * @param float|null $value Value to set for the cardBalance property.
    */
    public function setCardBalance(?float $value): void {
        $this->cardBalance = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param TapPostRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?TapPostRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the installationId property value. The installationId property
     * @param string|null $value Value to set for the installationId property.
    */
    public function setInstallationId(?string $value): void {
        $this->installationId = $value;
    }

    /**
     * Sets the occurredAt property value. The occurredAt property
     * @param DateTime|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the requiresCardWrite property value. The requiresCardWrite property
     * @param bool|null $value Value to set for the requiresCardWrite property.
    */
    public function setRequiresCardWrite(?bool $value): void {
        $this->requiresCardWrite = $value;
    }

    /**
     * Sets the tag property value. The tag property
     * @param string|null $value Value to set for the tag property.
    */
    public function setTag(?string $value): void {
        $this->tag = $value;
    }

    /**
     * Sets the tapId property value. The tapId property
     * @param string|null $value Value to set for the tapId property.
    */
    public function setTapId(?string $value): void {
        $this->tapId = $value;
    }

    /**
     * Sets the transactionId property value. The transactionId property
     * @param string|null $value Value to set for the transactionId property.
    */
    public function setTransactionId(?string $value): void {
        $this->transactionId = $value;
    }

}
