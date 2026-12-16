<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Consumption\InvoiceBookSendPrint;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceBookSendPrintPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoiceBookSendPrintPostRequestBody_mandateId|null $mandateId The mandateId property
    */
    private ?InvoiceBookSendPrintPostRequestBody_mandateId $mandateId = null;
    
    /**
     * @var bool|null $sendEmail The sendEmail property
    */
    private ?bool $sendEmail = null;
    
    /**
     * @var bool|null $sendPost The sendPost property
    */
    private ?bool $sendPost = null;
    
    /**
     * @var bool|null $sendPostRegisteredWithReceipt The sendPostRegisteredWithReceipt property
    */
    private ?bool $sendPostRegisteredWithReceipt = null;
    
    /**
     * @var bool|null $sendSms The sendSms property
    */
    private ?bool $sendSms = null;
    
    /**
     * @var bool|null $sendWhatsApp The sendWhatsApp property
    */
    private ?bool $sendWhatsApp = null;
    
    /**
     * Instantiates a new InvoiceBookSendPrintPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setSendEmail(false);
        $this->setSendPost(false);
        $this->setSendPostRegisteredWithReceipt(false);
        $this->setSendSms(false);
        $this->setSendWhatsApp(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceBookSendPrintPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceBookSendPrintPostRequestBody {
        return new InvoiceBookSendPrintPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getObjectValue([InvoiceBookSendPrintPostRequestBody_mandateId::class, 'createFromDiscriminatorValue'])),
            'sendEmail' => fn(ParseNode $n) => $o->setSendEmail($n->getBooleanValue()),
            'sendPost' => fn(ParseNode $n) => $o->setSendPost($n->getBooleanValue()),
            'sendPostRegisteredWithReceipt' => fn(ParseNode $n) => $o->setSendPostRegisteredWithReceipt($n->getBooleanValue()),
            'sendSms' => fn(ParseNode $n) => $o->setSendSms($n->getBooleanValue()),
            'sendWhatsApp' => fn(ParseNode $n) => $o->setSendWhatsApp($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return InvoiceBookSendPrintPostRequestBody_mandateId|null
    */
    public function getMandateId(): ?InvoiceBookSendPrintPostRequestBody_mandateId {
        return $this->mandateId;
    }

    /**
     * Gets the sendEmail property value. The sendEmail property
     * @return bool|null
    */
    public function getSendEmail(): ?bool {
        return $this->sendEmail;
    }

    /**
     * Gets the sendPost property value. The sendPost property
     * @return bool|null
    */
    public function getSendPost(): ?bool {
        return $this->sendPost;
    }

    /**
     * Gets the sendPostRegisteredWithReceipt property value. The sendPostRegisteredWithReceipt property
     * @return bool|null
    */
    public function getSendPostRegisteredWithReceipt(): ?bool {
        return $this->sendPostRegisteredWithReceipt;
    }

    /**
     * Gets the sendSms property value. The sendSms property
     * @return bool|null
    */
    public function getSendSms(): ?bool {
        return $this->sendSms;
    }

    /**
     * Gets the sendWhatsApp property value. The sendWhatsApp property
     * @return bool|null
    */
    public function getSendWhatsApp(): ?bool {
        return $this->sendWhatsApp;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('mandateId', $this->getMandateId());
        $writer->writeBooleanValue('sendEmail', $this->getSendEmail());
        $writer->writeBooleanValue('sendPost', $this->getSendPost());
        $writer->writeBooleanValue('sendPostRegisteredWithReceipt', $this->getSendPostRegisteredWithReceipt());
        $writer->writeBooleanValue('sendSms', $this->getSendSms());
        $writer->writeBooleanValue('sendWhatsApp', $this->getSendWhatsApp());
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
     * Sets the mandateId property value. The mandateId property
     * @param InvoiceBookSendPrintPostRequestBody_mandateId|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?InvoiceBookSendPrintPostRequestBody_mandateId $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the sendEmail property value. The sendEmail property
     * @param bool|null $value Value to set for the sendEmail property.
    */
    public function setSendEmail(?bool $value): void {
        $this->sendEmail = $value;
    }

    /**
     * Sets the sendPost property value. The sendPost property
     * @param bool|null $value Value to set for the sendPost property.
    */
    public function setSendPost(?bool $value): void {
        $this->sendPost = $value;
    }

    /**
     * Sets the sendPostRegisteredWithReceipt property value. The sendPostRegisteredWithReceipt property
     * @param bool|null $value Value to set for the sendPostRegisteredWithReceipt property.
    */
    public function setSendPostRegisteredWithReceipt(?bool $value): void {
        $this->sendPostRegisteredWithReceipt = $value;
    }

    /**
     * Sets the sendSms property value. The sendSms property
     * @param bool|null $value Value to set for the sendSms property.
    */
    public function setSendSms(?bool $value): void {
        $this->sendSms = $value;
    }

    /**
     * Sets the sendWhatsApp property value. The sendWhatsApp property
     * @param bool|null $value Value to set for the sendWhatsApp property.
    */
    public function setSendWhatsApp(?bool $value): void {
        $this->sendWhatsApp = $value;
    }

}
