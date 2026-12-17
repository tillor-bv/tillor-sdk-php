<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskVoipCalls_currentTranscription implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var TaskVoipCalls_currentTranscription_currentSummary|null $currentSummary The currentSummary property
    */
    private ?TaskVoipCalls_currentTranscription_currentSummary $currentSummary = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $model The model property
    */
    private ?string $model = null;
    
    /**
     * @var TaskVoipCalls_currentTranscription_provider|null $provider The provider property
    */
    private ?TaskVoipCalls_currentTranscription_provider $provider = null;
    
    /**
     * @var TaskVoipCalls_currentTranscription_status|null $status The status property
    */
    private ?TaskVoipCalls_currentTranscription_status $status = null;
    
    /**
     * @var string|null $text The text property
    */
    private ?string $text = null;
    
    /**
     * Instantiates a new TaskVoipCalls_currentTranscription and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskVoipCalls_currentTranscription
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskVoipCalls_currentTranscription {
        return new TaskVoipCalls_currentTranscription();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currentSummary property value. The currentSummary property
     * @return TaskVoipCalls_currentTranscription_currentSummary|null
    */
    public function getCurrentSummary(): ?TaskVoipCalls_currentTranscription_currentSummary {
        return $this->currentSummary;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currentSummary' => fn(ParseNode $n) => $o->setCurrentSummary($n->getObjectValue([TaskVoipCalls_currentTranscription_currentSummary::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(TaskVoipCalls_currentTranscription_provider::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TaskVoipCalls_currentTranscription_status::class)),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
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
     * Gets the model property value. The model property
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the provider property value. The provider property
     * @return TaskVoipCalls_currentTranscription_provider|null
    */
    public function getProvider(): ?TaskVoipCalls_currentTranscription_provider {
        return $this->provider;
    }

    /**
     * Gets the status property value. The status property
     * @return TaskVoipCalls_currentTranscription_status|null
    */
    public function getStatus(): ?TaskVoipCalls_currentTranscription_status {
        return $this->status;
    }

    /**
     * Gets the text property value. The text property
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('currentSummary', $this->getCurrentSummary());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('text', $this->getText());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currentSummary property value. The currentSummary property
     * @param TaskVoipCalls_currentTranscription_currentSummary|null $value Value to set for the currentSummary property.
    */
    public function setCurrentSummary(?TaskVoipCalls_currentTranscription_currentSummary $value): void {
        $this->currentSummary = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the model property value. The model property
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param TaskVoipCalls_currentTranscription_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?TaskVoipCalls_currentTranscription_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param TaskVoipCalls_currentTranscription_status|null $value Value to set for the status property.
    */
    public function setStatus(?TaskVoipCalls_currentTranscription_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the text property value. The text property
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Gets the speech property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getSpeech(): mixed {
        return $this->additionalData['speech'] ?? null;
    }

    /**
     * Sets the speech property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the speech property.
    */
    public function setSpeech(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['speech'] = $value;
    }

}
