<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=currentTranscription`.
*/
class VoipCallWithRelations_currentTranscription implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $currentSummaryId The currentSummaryId property
    */
    private ?string $currentSummaryId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $model The model property
    */
    private ?string $model = null;
    
    /**
     * @var VoipCallWithRelations_currentTranscription_provider|null $provider The provider property
    */
    private ?VoipCallWithRelations_currentTranscription_provider $provider = null;
    
    /**
     * @var VoipCallWithRelations_currentTranscription_status|null $status The status property
    */
    private ?VoipCallWithRelations_currentTranscription_status $status = null;
    
    /**
     * @var string|null $text The text property
    */
    private ?string $text = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $voipCallId The voipCallId property
    */
    private ?string $voipCallId = null;
    
    /**
     * Instantiates a new VoipCallWithRelations_currentTranscription and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipCallWithRelations_currentTranscription
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipCallWithRelations_currentTranscription {
        return new VoipCallWithRelations_currentTranscription();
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
     * Gets the currentSummaryId property value. The currentSummaryId property
     * @return string|null
    */
    public function getCurrentSummaryId(): ?string {
        return $this->currentSummaryId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currentSummaryId' => fn(ParseNode $n) => $o->setCurrentSummaryId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(VoipCallWithRelations_currentTranscription_provider::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(VoipCallWithRelations_currentTranscription_status::class)),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'voipCallId' => fn(ParseNode $n) => $o->setVoipCallId($n->getStringValue()),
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
     * @return VoipCallWithRelations_currentTranscription_provider|null
    */
    public function getProvider(): ?VoipCallWithRelations_currentTranscription_provider {
        return $this->provider;
    }

    /**
     * Gets the status property value. The status property
     * @return VoipCallWithRelations_currentTranscription_status|null
    */
    public function getStatus(): ?VoipCallWithRelations_currentTranscription_status {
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
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the voipCallId property value. The voipCallId property
     * @return string|null
    */
    public function getVoipCallId(): ?string {
        return $this->voipCallId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currentSummaryId', $this->getCurrentSummaryId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('voipCallId', $this->getVoipCallId());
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
     * Sets the currentSummaryId property value. The currentSummaryId property
     * @param string|null $value Value to set for the currentSummaryId property.
    */
    public function setCurrentSummaryId(?string $value): void {
        $this->currentSummaryId = $value;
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
     * @param VoipCallWithRelations_currentTranscription_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?VoipCallWithRelations_currentTranscription_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param VoipCallWithRelations_currentTranscription_status|null $value Value to set for the status property.
    */
    public function setStatus(?VoipCallWithRelations_currentTranscription_status $value): void {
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
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the voipCallId property value. The voipCallId property
     * @param string|null $value Value to set for the voipCallId property.
    */
    public function setVoipCallId(?string $value): void {
        $this->voipCallId = $value;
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
