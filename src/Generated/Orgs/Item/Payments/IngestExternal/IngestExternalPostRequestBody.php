<?php

namespace Tillor\Generated\Orgs\Item\Payments\IngestExternal;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes IngestExternalPostRequestBodyMember1, IngestExternalPostRequestBodyMember2
*/
class IngestExternalPostRequestBody implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var IngestExternalPostRequestBodyMember1|null $ingestExternalPostRequestBodyMember1 Composed type representation for type IngestExternalPostRequestBodyMember1
    */
    private ?IngestExternalPostRequestBodyMember1 $ingestExternalPostRequestBodyMember1 = null;
    
    /**
     * @var IngestExternalPostRequestBodyMember2|null $ingestExternalPostRequestBodyMember2 Composed type representation for type IngestExternalPostRequestBodyMember2
    */
    private ?IngestExternalPostRequestBodyMember2 $ingestExternalPostRequestBodyMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IngestExternalPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IngestExternalPostRequestBody {
        $result = new IngestExternalPostRequestBody();
        $result->setIngestExternalPostRequestBodyMember1(new IngestExternalPostRequestBodyMember1());
        $result->setIngestExternalPostRequestBodyMember2(new IngestExternalPostRequestBodyMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getIngestExternalPostRequestBodyMember1() !== null || $this->getIngestExternalPostRequestBodyMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getIngestExternalPostRequestBodyMember1(), $this->getIngestExternalPostRequestBodyMember2());
        }
        return [];
    }

    /**
     * Gets the ingestExternalPostRequestBodyMember1 property value. Composed type representation for type IngestExternalPostRequestBodyMember1
     * @return IngestExternalPostRequestBodyMember1|null
    */
    public function getIngestExternalPostRequestBodyMember1(): ?IngestExternalPostRequestBodyMember1 {
        return $this->ingestExternalPostRequestBodyMember1;
    }

    /**
     * Gets the ingestExternalPostRequestBodyMember2 property value. Composed type representation for type IngestExternalPostRequestBodyMember2
     * @return IngestExternalPostRequestBodyMember2|null
    */
    public function getIngestExternalPostRequestBodyMember2(): ?IngestExternalPostRequestBodyMember2 {
        return $this->ingestExternalPostRequestBodyMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getIngestExternalPostRequestBodyMember1(), $this->getIngestExternalPostRequestBodyMember2());
    }

    /**
     * Sets the ingestExternalPostRequestBodyMember1 property value. Composed type representation for type IngestExternalPostRequestBodyMember1
     * @param IngestExternalPostRequestBodyMember1|null $value Value to set for the ingestExternalPostRequestBodyMember1 property.
    */
    public function setIngestExternalPostRequestBodyMember1(?IngestExternalPostRequestBodyMember1 $value): void {
        $this->ingestExternalPostRequestBodyMember1 = $value;
    }

    /**
     * Sets the ingestExternalPostRequestBodyMember2 property value. Composed type representation for type IngestExternalPostRequestBodyMember2
     * @param IngestExternalPostRequestBodyMember2|null $value Value to set for the ingestExternalPostRequestBodyMember2 property.
    */
    public function setIngestExternalPostRequestBodyMember2(?IngestExternalPostRequestBodyMember2 $value): void {
        $this->ingestExternalPostRequestBodyMember2 = $value;
    }

}
