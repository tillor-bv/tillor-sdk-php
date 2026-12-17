<?php

namespace Tillor\Generated\Orgs\Item\Inbox\TranslationSettings;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TranslationSettingsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $languageDetectionAvailable The languageDetectionAvailable property
    */
    private ?bool $languageDetectionAvailable = null;
    
    /**
     * Instantiates a new TranslationSettingsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TranslationSettingsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TranslationSettingsGetResponse {
        return new TranslationSettingsGetResponse();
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
            'languageDetectionAvailable' => fn(ParseNode $n) => $o->setLanguageDetectionAvailable($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the languageDetectionAvailable property value. The languageDetectionAvailable property
     * @return bool|null
    */
    public function getLanguageDetectionAvailable(): ?bool {
        return $this->languageDetectionAvailable;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('languageDetectionAvailable', $this->getLanguageDetectionAvailable());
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
     * Sets the languageDetectionAvailable property value. The languageDetectionAvailable property
     * @param bool|null $value Value to set for the languageDetectionAvailable property.
    */
    public function setLanguageDetectionAvailable(?bool $value): void {
        $this->languageDetectionAvailable = $value;
    }

}
