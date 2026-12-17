<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InboxEventWithAiHandoff_aiHandoff implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $arrivalDate The arrivalDate property
    */
    private ?DateTime $arrivalDate = null;
    
    /**
     * @var string|null $assistantName The assistantName property
    */
    private ?string $assistantName = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $inboxEventId The inboxEventId property
    */
    private ?string $inboxEventId = null;
    
    /**
     * @var InboxEventWithAiHandoff_aiHandoff_intent|null $intent The intent property
    */
    private ?InboxEventWithAiHandoff_aiHandoff_intent $intent = null;
    
    /**
     * @var string|null $procedureId The procedureId property
    */
    private ?string $procedureId = null;
    
    /**
     * @var string|null $summary The summary property
    */
    private ?string $summary = null;
    
    /**
     * @var string|null $threadId The threadId property
    */
    private ?string $threadId = null;
    
    /**
     * @var InboxEventWithAiHandoff_aiHandoff_urgency|null $urgency The urgency property
    */
    private ?InboxEventWithAiHandoff_aiHandoff_urgency $urgency = null;
    
    /**
     * Instantiates a new InboxEventWithAiHandoff_aiHandoff and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InboxEventWithAiHandoff_aiHandoff
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InboxEventWithAiHandoff_aiHandoff {
        return new InboxEventWithAiHandoff_aiHandoff();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the arrivalDate property value. The arrivalDate property
     * @return DateTime|null
    */
    public function getArrivalDate(): ?DateTime {
        return $this->arrivalDate;
    }

    /**
     * Gets the assistantName property value. The assistantName property
     * @return string|null
    */
    public function getAssistantName(): ?string {
        return $this->assistantName;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'arrivalDate' => fn(ParseNode $n) => $o->setArrivalDate($n->getDateTimeValue()),
            'assistantName' => fn(ParseNode $n) => $o->setAssistantName($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inboxEventId' => fn(ParseNode $n) => $o->setInboxEventId($n->getStringValue()),
            'intent' => fn(ParseNode $n) => $o->setIntent($n->getEnumValue(InboxEventWithAiHandoff_aiHandoff_intent::class)),
            'procedureId' => fn(ParseNode $n) => $o->setProcedureId($n->getStringValue()),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getStringValue()),
            'threadId' => fn(ParseNode $n) => $o->setThreadId($n->getStringValue()),
            'urgency' => fn(ParseNode $n) => $o->setUrgency($n->getEnumValue(InboxEventWithAiHandoff_aiHandoff_urgency::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the inboxEventId property value. The inboxEventId property
     * @return string|null
    */
    public function getInboxEventId(): ?string {
        return $this->inboxEventId;
    }

    /**
     * Gets the intent property value. The intent property
     * @return InboxEventWithAiHandoff_aiHandoff_intent|null
    */
    public function getIntent(): ?InboxEventWithAiHandoff_aiHandoff_intent {
        return $this->intent;
    }

    /**
     * Gets the procedureId property value. The procedureId property
     * @return string|null
    */
    public function getProcedureId(): ?string {
        return $this->procedureId;
    }

    /**
     * Gets the summary property value. The summary property
     * @return string|null
    */
    public function getSummary(): ?string {
        return $this->summary;
    }

    /**
     * Gets the threadId property value. The threadId property
     * @return string|null
    */
    public function getThreadId(): ?string {
        return $this->threadId;
    }

    /**
     * Gets the urgency property value. The urgency property
     * @return InboxEventWithAiHandoff_aiHandoff_urgency|null
    */
    public function getUrgency(): ?InboxEventWithAiHandoff_aiHandoff_urgency {
        return $this->urgency;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('arrivalDate', $this->getArrivalDate());
        $writer->writeStringValue('assistantName', $this->getAssistantName());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('inboxEventId', $this->getInboxEventId());
        $writer->writeEnumValue('intent', $this->getIntent());
        $writer->writeStringValue('procedureId', $this->getProcedureId());
        $writer->writeStringValue('summary', $this->getSummary());
        $writer->writeStringValue('threadId', $this->getThreadId());
        $writer->writeEnumValue('urgency', $this->getUrgency());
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
     * Sets the arrivalDate property value. The arrivalDate property
     * @param DateTime|null $value Value to set for the arrivalDate property.
    */
    public function setArrivalDate(?DateTime $value): void {
        $this->arrivalDate = $value;
    }

    /**
     * Sets the assistantName property value. The assistantName property
     * @param string|null $value Value to set for the assistantName property.
    */
    public function setAssistantName(?string $value): void {
        $this->assistantName = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inboxEventId property value. The inboxEventId property
     * @param string|null $value Value to set for the inboxEventId property.
    */
    public function setInboxEventId(?string $value): void {
        $this->inboxEventId = $value;
    }

    /**
     * Sets the intent property value. The intent property
     * @param InboxEventWithAiHandoff_aiHandoff_intent|null $value Value to set for the intent property.
    */
    public function setIntent(?InboxEventWithAiHandoff_aiHandoff_intent $value): void {
        $this->intent = $value;
    }

    /**
     * Sets the procedureId property value. The procedureId property
     * @param string|null $value Value to set for the procedureId property.
    */
    public function setProcedureId(?string $value): void {
        $this->procedureId = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param string|null $value Value to set for the summary property.
    */
    public function setSummary(?string $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the threadId property value. The threadId property
     * @param string|null $value Value to set for the threadId property.
    */
    public function setThreadId(?string $value): void {
        $this->threadId = $value;
    }

    /**
     * Sets the urgency property value. The urgency property
     * @param InboxEventWithAiHandoff_aiHandoff_urgency|null $value Value to set for the urgency property.
    */
    public function setUrgency(?InboxEventWithAiHandoff_aiHandoff_urgency $value): void {
        $this->urgency = $value;
    }

}
