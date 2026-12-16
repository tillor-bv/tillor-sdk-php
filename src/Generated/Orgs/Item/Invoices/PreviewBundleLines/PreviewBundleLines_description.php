<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PreviewBundleLines_descriptionMember1, string
*/
class PreviewBundleLines_description implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PreviewBundleLines_descriptionMember1|null $previewBundleLines_descriptionMember1 Composed type representation for type PreviewBundleLines_descriptionMember1
    */
    private ?PreviewBundleLines_descriptionMember1 $previewBundleLines_descriptionMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLines_description
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLines_description {
        $result = new PreviewBundleLines_description();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPreviewBundleLinesDescriptionMember1(new PreviewBundleLines_descriptionMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPreviewBundleLinesDescriptionMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPreviewBundleLinesDescriptionMember1());
        }
        return [];
    }

    /**
     * Gets the previewBundleLines_descriptionMember1 property value. Composed type representation for type PreviewBundleLines_descriptionMember1
     * @return PreviewBundleLines_descriptionMember1|null
    */
    public function getPreviewBundleLinesDescriptionMember1(): ?PreviewBundleLines_descriptionMember1 {
        return $this->previewBundleLines_descriptionMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getPreviewBundleLinesDescriptionMember1());
        }
    }

    /**
     * Sets the previewBundleLines_descriptionMember1 property value. Composed type representation for type PreviewBundleLines_descriptionMember1
     * @param PreviewBundleLines_descriptionMember1|null $value Value to set for the previewBundleLines_descriptionMember1 property.
    */
    public function setPreviewBundleLinesDescriptionMember1(?PreviewBundleLines_descriptionMember1 $value): void {
        $this->previewBundleLines_descriptionMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
