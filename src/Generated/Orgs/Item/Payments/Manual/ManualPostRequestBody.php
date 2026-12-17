<?php

namespace Tillor\Generated\Orgs\Item\Payments\Manual;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ManualPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $comment The comment property
    */
    private ?string $comment = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var ManualPostRequestBody_method|null $method The method property
    */
    private ?ManualPostRequestBody_method $method = null;
    
    /**
     * @var DateTime|null $paidAt The paidAt property
    */
    private ?DateTime $paidAt = null;
    
    /**
     * @var bool|null $sendReminder The sendReminder property
    */
    private ?bool $sendReminder = null;
    
    /**
     * @var string|null $targetInvoiceId The targetInvoiceId property
    */
    private ?string $targetInvoiceId = null;
    
    /**
     * Instantiates a new ManualPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ManualPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ManualPostRequestBody {
        return new ManualPostRequestBody();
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
     * Gets the comment property value. The comment property
     * @return string|null
    */
    public function getComment(): ?string {
        return $this->comment;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'comment' => fn(ParseNode $n) => $o->setComment($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(ManualPostRequestBody_method::class)),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getDateTimeValue()),
            'sendReminder' => fn(ParseNode $n) => $o->setSendReminder($n->getBooleanValue()),
            'targetInvoiceId' => fn(ParseNode $n) => $o->setTargetInvoiceId($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the method property value. The method property
     * @return ManualPostRequestBody_method|null
    */
    public function getMethod(): ?ManualPostRequestBody_method {
        return $this->method;
    }

    /**
     * Gets the paidAt property value. The paidAt property
     * @return DateTime|null
    */
    public function getPaidAt(): ?DateTime {
        return $this->paidAt;
    }

    /**
     * Gets the sendReminder property value. The sendReminder property
     * @return bool|null
    */
    public function getSendReminder(): ?bool {
        return $this->sendReminder;
    }

    /**
     * Gets the targetInvoiceId property value. The targetInvoiceId property
     * @return string|null
    */
    public function getTargetInvoiceId(): ?string {
        return $this->targetInvoiceId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('comment', $this->getComment());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeDateTimeValue('paidAt', $this->getPaidAt());
        $writer->writeBooleanValue('sendReminder', $this->getSendReminder());
        $writer->writeStringValue('targetInvoiceId', $this->getTargetInvoiceId());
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
     * Sets the comment property value. The comment property
     * @param string|null $value Value to set for the comment property.
    */
    public function setComment(?string $value): void {
        $this->comment = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param ManualPostRequestBody_method|null $value Value to set for the method property.
    */
    public function setMethod(?ManualPostRequestBody_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the paidAt property value. The paidAt property
     * @param DateTime|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?DateTime $value): void {
        $this->paidAt = $value;
    }

    /**
     * Sets the sendReminder property value. The sendReminder property
     * @param bool|null $value Value to set for the sendReminder property.
    */
    public function setSendReminder(?bool $value): void {
        $this->sendReminder = $value;
    }

    /**
     * Sets the targetInvoiceId property value. The targetInvoiceId property
     * @param string|null $value Value to set for the targetInvoiceId property.
    */
    public function setTargetInvoiceId(?string $value): void {
        $this->targetInvoiceId = $value;
    }

}
