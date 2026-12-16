<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WithRequestPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var array<WithRequestPatchRequestBody_fields>|null $fields The fields property
    */
    private ?array $fields = null;
    
    /**
     * @var WithRequestPatchRequestBody_message|null $message The message property
    */
    private ?WithRequestPatchRequestBody_message $message = null;
    
    /**
     * @var int|null $reminderAfterDays The reminderAfterDays property
    */
    private ?int $reminderAfterDays = null;
    
    /**
     * @var array<WithRequestPatchRequestBody_signers>|null $signers The signers property
    */
    private ?array $signers = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new WithRequestPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithRequestPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithRequestPatchRequestBody {
        return new WithRequestPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the expiresAt property value. The expiresAt property
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'fields' => fn(ParseNode $n) => $o->setFields($n->getCollectionOfObjectValues([WithRequestPatchRequestBody_fields::class, 'createFromDiscriminatorValue'])),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getObjectValue([WithRequestPatchRequestBody_message::class, 'createFromDiscriminatorValue'])),
            'reminderAfterDays' => fn(ParseNode $n) => $o->setReminderAfterDays($n->getIntegerValue()),
            'signers' => fn(ParseNode $n) => $o->setSigners($n->getCollectionOfObjectValues([WithRequestPatchRequestBody_signers::class, 'createFromDiscriminatorValue'])),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the fields property value. The fields property
     * @return array<WithRequestPatchRequestBody_fields>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the message property value. The message property
     * @return WithRequestPatchRequestBody_message|null
    */
    public function getMessage(): ?WithRequestPatchRequestBody_message {
        return $this->message;
    }

    /**
     * Gets the reminderAfterDays property value. The reminderAfterDays property
     * @return int|null
    */
    public function getReminderAfterDays(): ?int {
        return $this->reminderAfterDays;
    }

    /**
     * Gets the signers property value. The signers property
     * @return array<WithRequestPatchRequestBody_signers>|null
    */
    public function getSigners(): ?array {
        return $this->signers;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeCollectionOfObjectValues('fields', $this->getFields());
        $writer->writeObjectValue('message', $this->getMessage());
        $writer->writeIntegerValue('reminderAfterDays', $this->getReminderAfterDays());
        $writer->writeCollectionOfObjectValues('signers', $this->getSigners());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the fields property value. The fields property
     * @param array<WithRequestPatchRequestBody_fields>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param WithRequestPatchRequestBody_message|null $value Value to set for the message property.
    */
    public function setMessage(?WithRequestPatchRequestBody_message $value): void {
        $this->message = $value;
    }

    /**
     * Sets the reminderAfterDays property value. The reminderAfterDays property
     * @param int|null $value Value to set for the reminderAfterDays property.
    */
    public function setReminderAfterDays(?int $value): void {
        $this->reminderAfterDays = $value;
    }

    /**
     * Sets the signers property value. The signers property
     * @param array<WithRequestPatchRequestBody_signers>|null $value Value to set for the signers property.
    */
    public function setSigners(?array $value): void {
        $this->signers = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
