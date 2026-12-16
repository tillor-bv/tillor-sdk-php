<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ExternalPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $channel The channel property
    */
    private ?string $channel = null;
    
    /**
     * @var ExternalPostRequestBody_clickedAt|null $clickedAt The clickedAt property
    */
    private ?ExternalPostRequestBody_clickedAt $clickedAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var ExternalPostRequestBody_email|null $email The email property
    */
    private ?ExternalPostRequestBody_email $email = null;
    
    /**
     * @var ExternalPostRequestBody_errorMessage|null $errorMessage The errorMessage property
    */
    private ?ExternalPostRequestBody_errorMessage $errorMessage = null;
    
    /**
     * @var string|null $externalReference Your own id for this notification. Unique per externalSource; repeating a create with the same pair returns the existing notification.
    */
    private ?string $externalReference = null;
    
    /**
     * @var string|null $externalSource Namespace of the system that sent the notification, e.g. 'mailchimp'.
    */
    private ?string $externalSource = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $name Short staff-facing label, e.g. 'Booking confirmation'. Searchable; no personal data.
    */
    private ?string $name = null;
    
    /**
     * @var ExternalPostRequestBody_readAt|null $readAt The readAt property
    */
    private ?ExternalPostRequestBody_readAt $readAt = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var ExternalPostRequestBody_status|null $status The status property
    */
    private ?ExternalPostRequestBody_status $status = null;
    
    /**
     * Instantiates a new ExternalPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPostRequestBody {
        return new ExternalPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channel property value. The channel property
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * Gets the clickedAt property value. The clickedAt property
     * @return ExternalPostRequestBody_clickedAt|null
    */
    public function getClickedAt(): ?ExternalPostRequestBody_clickedAt {
        return $this->clickedAt;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the email property value. The email property
     * @return ExternalPostRequestBody_email|null
    */
    public function getEmail(): ?ExternalPostRequestBody_email {
        return $this->email;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return ExternalPostRequestBody_errorMessage|null
    */
    public function getErrorMessage(): ?ExternalPostRequestBody_errorMessage {
        return $this->errorMessage;
    }

    /**
     * Gets the externalReference property value. Your own id for this notification. Unique per externalSource; repeating a create with the same pair returns the existing notification.
     * @return string|null
    */
    public function getExternalReference(): ?string {
        return $this->externalReference;
    }

    /**
     * Gets the externalSource property value. Namespace of the system that sent the notification, e.g. 'mailchimp'.
     * @return string|null
    */
    public function getExternalSource(): ?string {
        return $this->externalSource;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'clickedAt' => fn(ParseNode $n) => $o->setClickedAt($n->getObjectValue([ExternalPostRequestBody_clickedAt::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([ExternalPostRequestBody_email::class, 'createFromDiscriminatorValue'])),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getObjectValue([ExternalPostRequestBody_errorMessage::class, 'createFromDiscriminatorValue'])),
            'externalReference' => fn(ParseNode $n) => $o->setExternalReference($n->getStringValue()),
            'externalSource' => fn(ParseNode $n) => $o->setExternalSource($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getObjectValue([ExternalPostRequestBody_readAt::class, 'createFromDiscriminatorValue'])),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ExternalPostRequestBody_status::class)),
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
     * Gets the name property value. Short staff-facing label, e.g. 'Booking confirmation'. Searchable; no personal data.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the readAt property value. The readAt property
     * @return ExternalPostRequestBody_readAt|null
    */
    public function getReadAt(): ?ExternalPostRequestBody_readAt {
        return $this->readAt;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the status property value. The status property
     * @return ExternalPostRequestBody_status|null
    */
    public function getStatus(): ?ExternalPostRequestBody_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeObjectValue('clickedAt', $this->getClickedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeObjectValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('externalReference', $this->getExternalReference());
        $writer->writeStringValue('externalSource', $this->getExternalSource());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('readAt', $this->getReadAt());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the channel property value. The channel property
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the clickedAt property value. The clickedAt property
     * @param ExternalPostRequestBody_clickedAt|null $value Value to set for the clickedAt property.
    */
    public function setClickedAt(?ExternalPostRequestBody_clickedAt $value): void {
        $this->clickedAt = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param ExternalPostRequestBody_email|null $value Value to set for the email property.
    */
    public function setEmail(?ExternalPostRequestBody_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param ExternalPostRequestBody_errorMessage|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?ExternalPostRequestBody_errorMessage $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the externalReference property value. Your own id for this notification. Unique per externalSource; repeating a create with the same pair returns the existing notification.
     * @param string|null $value Value to set for the externalReference property.
    */
    public function setExternalReference(?string $value): void {
        $this->externalReference = $value;
    }

    /**
     * Sets the externalSource property value. Namespace of the system that sent the notification, e.g. 'mailchimp'.
     * @param string|null $value Value to set for the externalSource property.
    */
    public function setExternalSource(?string $value): void {
        $this->externalSource = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the name property value. Short staff-facing label, e.g. 'Booking confirmation'. Searchable; no personal data.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the readAt property value. The readAt property
     * @param ExternalPostRequestBody_readAt|null $value Value to set for the readAt property.
    */
    public function setReadAt(?ExternalPostRequestBody_readAt $value): void {
        $this->readAt = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ExternalPostRequestBody_status|null $value Value to set for the status property.
    */
    public function setStatus(?ExternalPostRequestBody_status $value): void {
        $this->status = $value;
    }

}
