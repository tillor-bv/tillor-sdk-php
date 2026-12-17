<?php

namespace Tillor\Generated\Translations;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\TranslationTree;

/**
 * Composed type wrapper for classes string, TranslationTree
*/
class TranslationsGetResponse implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToJson;

    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TranslationTree|null $translationTree Composed type representation for type TranslationTree
    */
    private ?TranslationTree $translationTree = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TranslationsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TranslationsGetResponse {
        $result = new TranslationsGetResponse();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTranslationTree(new TranslationTree());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTranslationTree() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTranslationTree());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Gets the TranslationTree property value. Composed type representation for type TranslationTree
     * @return TranslationTree|null
    */
    public function getTranslationTree(): ?TranslationTree {
        return $this->translationTree;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTranslationTree());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the TranslationTree property value. Composed type representation for type TranslationTree
     * @param TranslationTree|null $value Value to set for the TranslationTree property.
    */
    public function setTranslationTree(?TranslationTree $value): void {
        $this->translationTree = $value;
    }

}
