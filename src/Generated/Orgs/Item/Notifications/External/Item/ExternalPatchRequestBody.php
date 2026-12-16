<?php

namespace Tillor\Generated\Orgs\Item\Notifications\External\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ExternalPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ExternalPatchRequestBody_clickedAt|null $clickedAt The clickedAt property
    */
    private ?ExternalPatchRequestBody_clickedAt $clickedAt = null;
    
    /**
     * @var ExternalPatchRequestBody_email|null $email The email property
    */
    private ?ExternalPatchRequestBody_email $email = null;
    
    /**
     * @var ExternalPatchRequestBody_errorMessage|null $errorMessage The errorMessage property
    */
    private ?ExternalPatchRequestBody_errorMessage $errorMessage = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var ExternalPatchRequestBody_readAt|null $readAt The readAt property
    */
    private ?ExternalPatchRequestBody_readAt $readAt = null;
    
    /**
     * @var DateTime|null $sentAt The sentAt property
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var ExternalPatchRequestBody_status|null $status The status property
    */
    private ?ExternalPatchRequestBody_status $status = null;
    
    /**
     * Instantiates a new ExternalPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalPatchRequestBody {
        return new ExternalPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the clickedAt property value. The clickedAt property
     * @return ExternalPatchRequestBody_clickedAt|null
    */
    public function getClickedAt(): ?ExternalPatchRequestBody_clickedAt {
        return $this->clickedAt;
    }

    /**
     * Gets the email property value. The email property
     * @return ExternalPatchRequestBody_email|null
    */
    public function getEmail(): ?ExternalPatchRequestBody_email {
        return $this->email;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return ExternalPatchRequestBody_errorMessage|null
    */
    public function getErrorMessage(): ?ExternalPatchRequestBody_errorMessage {
        return $this->errorMessage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'clickedAt' => fn(ParseNode $n) => $o->setClickedAt($n->getObjectValue([ExternalPatchRequestBody_clickedAt::class, 'createFromDiscriminatorValue'])),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([ExternalPatchRequestBody_email::class, 'createFromDiscriminatorValue'])),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getObjectValue([ExternalPatchRequestBody_errorMessage::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'readAt' => fn(ParseNode $n) => $o->setReadAt($n->getObjectValue([ExternalPatchRequestBody_readAt::class, 'createFromDiscriminatorValue'])),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ExternalPatchRequestBody_status::class)),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the readAt property value. The readAt property
     * @return ExternalPatchRequestBody_readAt|null
    */
    public function getReadAt(): ?ExternalPatchRequestBody_readAt {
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
     * @return ExternalPatchRequestBody_status|null
    */
    public function getStatus(): ?ExternalPatchRequestBody_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('clickedAt', $this->getClickedAt());
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeObjectValue('errorMessage', $this->getErrorMessage());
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
     * Sets the clickedAt property value. The clickedAt property
     * @param ExternalPatchRequestBody_clickedAt|null $value Value to set for the clickedAt property.
    */
    public function setClickedAt(?ExternalPatchRequestBody_clickedAt $value): void {
        $this->clickedAt = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param ExternalPatchRequestBody_email|null $value Value to set for the email property.
    */
    public function setEmail(?ExternalPatchRequestBody_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param ExternalPatchRequestBody_errorMessage|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?ExternalPatchRequestBody_errorMessage $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the readAt property value. The readAt property
     * @param ExternalPatchRequestBody_readAt|null $value Value to set for the readAt property.
    */
    public function setReadAt(?ExternalPatchRequestBody_readAt $value): void {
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
     * @param ExternalPatchRequestBody_status|null $value Value to set for the status property.
    */
    public function setStatus(?ExternalPatchRequestBody_status $value): void {
        $this->status = $value;
    }

}
