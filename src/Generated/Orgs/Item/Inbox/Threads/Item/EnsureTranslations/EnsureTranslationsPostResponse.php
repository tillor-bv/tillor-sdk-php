<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\EnsureTranslations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EnsureTranslationsPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $translatedCount The translatedCount property
    */
    private ?int $translatedCount = null;
    
    /**
     * Instantiates a new EnsureTranslationsPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EnsureTranslationsPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EnsureTranslationsPostResponse {
        return new EnsureTranslationsPostResponse();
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
            'translatedCount' => fn(ParseNode $n) => $o->setTranslatedCount($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the translatedCount property value. The translatedCount property
     * @return int|null
    */
    public function getTranslatedCount(): ?int {
        return $this->translatedCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('translatedCount', $this->getTranslatedCount());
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
     * Sets the translatedCount property value. The translatedCount property
     * @param int|null $value Value to set for the translatedCount property.
    */
    public function setTranslatedCount(?int $value): void {
        $this->translatedCount = $value;
    }

}
