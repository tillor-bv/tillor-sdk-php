<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1, string
*/
class PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1|null $previewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 Composed type representation for type PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1
    */
    private ?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 $previewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId {
        $result = new PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPreviewBundleLinesPostRequestBodyExistingAnchorSnapshotsTerrainIdMember1(new PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPreviewBundleLinesPostRequestBodyExistingAnchorSnapshotsTerrainIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPreviewBundleLinesPostRequestBodyExistingAnchorSnapshotsTerrainIdMember1());
        }
        return [];
    }

    /**
     * Gets the previewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 property value. Composed type representation for type PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1
     * @return PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1|null
    */
    public function getPreviewBundleLinesPostRequestBodyExistingAnchorSnapshotsTerrainIdMember1(): ?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 {
        return $this->previewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1;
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
            $writer->writeObjectValue(null, $this->getPreviewBundleLinesPostRequestBodyExistingAnchorSnapshotsTerrainIdMember1());
        }
    }

    /**
     * Sets the previewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 property value. Composed type representation for type PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1
     * @param PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1|null $value Value to set for the previewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 property.
    */
    public function setPreviewBundleLinesPostRequestBodyExistingAnchorSnapshotsTerrainIdMember1(?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 $value): void {
        $this->previewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
