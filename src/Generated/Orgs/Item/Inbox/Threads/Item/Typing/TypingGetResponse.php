<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TypingGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $participantTyping The participantTyping property
    */
    private ?bool $participantTyping = null;
    
    /**
     * @var array<TypingGetResponse_staffTypers>|null $staffTypers The staffTypers property
    */
    private ?array $staffTypers = null;
    
    /**
     * @var bool|null $staffTyping The staffTyping property
    */
    private ?bool $staffTyping = null;
    
    /**
     * Instantiates a new TypingGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TypingGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TypingGetResponse {
        return new TypingGetResponse();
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
            'participantTyping' => fn(ParseNode $n) => $o->setParticipantTyping($n->getBooleanValue()),
            'staffTypers' => fn(ParseNode $n) => $o->setStaffTypers($n->getCollectionOfObjectValues([TypingGetResponse_staffTypers::class, 'createFromDiscriminatorValue'])),
            'staffTyping' => fn(ParseNode $n) => $o->setStaffTyping($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the participantTyping property value. The participantTyping property
     * @return bool|null
    */
    public function getParticipantTyping(): ?bool {
        return $this->participantTyping;
    }

    /**
     * Gets the staffTypers property value. The staffTypers property
     * @return array<TypingGetResponse_staffTypers>|null
    */
    public function getStaffTypers(): ?array {
        return $this->staffTypers;
    }

    /**
     * Gets the staffTyping property value. The staffTyping property
     * @return bool|null
    */
    public function getStaffTyping(): ?bool {
        return $this->staffTyping;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('participantTyping', $this->getParticipantTyping());
        $writer->writeCollectionOfObjectValues('staffTypers', $this->getStaffTypers());
        $writer->writeBooleanValue('staffTyping', $this->getStaffTyping());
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
     * Sets the participantTyping property value. The participantTyping property
     * @param bool|null $value Value to set for the participantTyping property.
    */
    public function setParticipantTyping(?bool $value): void {
        $this->participantTyping = $value;
    }

    /**
     * Sets the staffTypers property value. The staffTypers property
     * @param array<TypingGetResponse_staffTypers>|null $value Value to set for the staffTypers property.
    */
    public function setStaffTypers(?array $value): void {
        $this->staffTypers = $value;
    }

    /**
     * Sets the staffTyping property value. The staffTyping property
     * @param bool|null $value Value to set for the staffTyping property.
    */
    public function setStaffTyping(?bool $value): void {
        $this->staffTyping = $value;
    }

}
