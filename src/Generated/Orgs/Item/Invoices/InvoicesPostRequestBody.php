<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoicesPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var DateTime|null $dueDate Defaults to 7 days after the moment the request is handled.
    */
    private ?DateTime $dueDate = null;
    
    /**
     * @var DateTime|null $invoiceDate Defaults to the moment the request is handled.
    */
    private ?DateTime $invoiceDate = null;
    
    /**
     * @var InvoicesPostRequestBody_mandateId|null $mandateId The mandateId property
    */
    private ?InvoicesPostRequestBody_mandateId $mandateId = null;
    
    /**
     * Instantiates a new InvoicesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicesPostRequestBody {
        return new InvoicesPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the dueDate property value. Defaults to 7 days after the moment the request is handled.
     * @return DateTime|null
    */
    public function getDueDate(): ?DateTime {
        return $this->dueDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'dueDate' => fn(ParseNode $n) => $o->setDueDate($n->getDateTimeValue()),
            'invoiceDate' => fn(ParseNode $n) => $o->setInvoiceDate($n->getDateTimeValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getObjectValue([InvoicesPostRequestBody_mandateId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoiceDate property value. Defaults to the moment the request is handled.
     * @return DateTime|null
    */
    public function getInvoiceDate(): ?DateTime {
        return $this->invoiceDate;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return InvoicesPostRequestBody_mandateId|null
    */
    public function getMandateId(): ?InvoicesPostRequestBody_mandateId {
        return $this->mandateId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeDateTimeValue('dueDate', $this->getDueDate());
        $writer->writeDateTimeValue('invoiceDate', $this->getInvoiceDate());
        $writer->writeObjectValue('mandateId', $this->getMandateId());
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
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the dueDate property value. Defaults to 7 days after the moment the request is handled.
     * @param DateTime|null $value Value to set for the dueDate property.
    */
    public function setDueDate(?DateTime $value): void {
        $this->dueDate = $value;
    }

    /**
     * Sets the invoiceDate property value. Defaults to the moment the request is handled.
     * @param DateTime|null $value Value to set for the invoiceDate property.
    */
    public function setInvoiceDate(?DateTime $value): void {
        $this->invoiceDate = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param InvoicesPostRequestBody_mandateId|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?InvoicesPostRequestBody_mandateId $value): void {
        $this->mandateId = $value;
    }

}
