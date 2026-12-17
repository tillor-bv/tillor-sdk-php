<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Tap\Confirm;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConfirmPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $cardBalance The cardBalance property
    */
    private ?float $cardBalance = null;
    
    /**
     * @var DateTime|null $confirmedAt The confirmedAt property
    */
    private ?DateTime $confirmedAt = null;
    
    /**
     * @var string|null $installationId The installationId property
    */
    private ?string $installationId = null;
    
    /**
     * @var bool|null $success The success property
    */
    private ?bool $success = null;
    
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
     * @var bool|null $writeSuccess The writeSuccess property
    */
    private ?bool $writeSuccess = null;
    
    /**
     * @var float|null $writtenBalance The writtenBalance property
    */
    private ?float $writtenBalance = null;
    
    /**
     * Instantiates a new ConfirmPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConfirmPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConfirmPostRequestBody {
        return new ConfirmPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the cardBalance property value. The cardBalance property
     * @return float|null
    */
    public function getCardBalance(): ?float {
        return $this->cardBalance;
    }

    /**
     * Gets the confirmedAt property value. The confirmedAt property
     * @return DateTime|null
    */
    public function getConfirmedAt(): ?DateTime {
        return $this->confirmedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'cardBalance' => fn(ParseNode $n) => $o->setCardBalance($n->getFloatValue()),
            'confirmedAt' => fn(ParseNode $n) => $o->setConfirmedAt($n->getDateTimeValue()),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getStringValue()),
            'success' => fn(ParseNode $n) => $o->setSuccess($n->getBooleanValue()),
            'tag' => fn(ParseNode $n) => $o->setTag($n->getStringValue()),
            'tapId' => fn(ParseNode $n) => $o->setTapId($n->getStringValue()),
            'transactionId' => fn(ParseNode $n) => $o->setTransactionId($n->getStringValue()),
            'writeSuccess' => fn(ParseNode $n) => $o->setWriteSuccess($n->getBooleanValue()),
            'writtenBalance' => fn(ParseNode $n) => $o->setWrittenBalance($n->getFloatValue()),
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
     * Gets the success property value. The success property
     * @return bool|null
    */
    public function getSuccess(): ?bool {
        return $this->success;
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
     * Gets the writeSuccess property value. The writeSuccess property
     * @return bool|null
    */
    public function getWriteSuccess(): ?bool {
        return $this->writeSuccess;
    }

    /**
     * Gets the writtenBalance property value. The writtenBalance property
     * @return float|null
    */
    public function getWrittenBalance(): ?float {
        return $this->writtenBalance;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('cardBalance', $this->getCardBalance());
        $writer->writeDateTimeValue('confirmedAt', $this->getConfirmedAt());
        $writer->writeStringValue('installationId', $this->getInstallationId());
        $writer->writeBooleanValue('success', $this->getSuccess());
        $writer->writeStringValue('tag', $this->getTag());
        $writer->writeStringValue('tapId', $this->getTapId());
        $writer->writeStringValue('transactionId', $this->getTransactionId());
        $writer->writeBooleanValue('writeSuccess', $this->getWriteSuccess());
        $writer->writeFloatValue('writtenBalance', $this->getWrittenBalance());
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
     * Sets the cardBalance property value. The cardBalance property
     * @param float|null $value Value to set for the cardBalance property.
    */
    public function setCardBalance(?float $value): void {
        $this->cardBalance = $value;
    }

    /**
     * Sets the confirmedAt property value. The confirmedAt property
     * @param DateTime|null $value Value to set for the confirmedAt property.
    */
    public function setConfirmedAt(?DateTime $value): void {
        $this->confirmedAt = $value;
    }

    /**
     * Sets the installationId property value. The installationId property
     * @param string|null $value Value to set for the installationId property.
    */
    public function setInstallationId(?string $value): void {
        $this->installationId = $value;
    }

    /**
     * Sets the success property value. The success property
     * @param bool|null $value Value to set for the success property.
    */
    public function setSuccess(?bool $value): void {
        $this->success = $value;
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

    /**
     * Sets the writeSuccess property value. The writeSuccess property
     * @param bool|null $value Value to set for the writeSuccess property.
    */
    public function setWriteSuccess(?bool $value): void {
        $this->writeSuccess = $value;
    }

    /**
     * Sets the writtenBalance property value. The writtenBalance property
     * @param float|null $value Value to set for the writtenBalance property.
    */
    public function setWrittenBalance(?float $value): void {
        $this->writtenBalance = $value;
    }

}
