<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\FacePortrait;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes FacePortraitGetResponse_scanMember1, FacePortraitGetResponse_scanMember2
*/
class FacePortraitGetResponse_scan implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var FacePortraitGetResponse_scanMember1|null $facePortraitGetResponse_scanMember1 Composed type representation for type FacePortraitGetResponse_scanMember1
    */
    private ?FacePortraitGetResponse_scanMember1 $facePortraitGetResponse_scanMember1 = null;
    
    /**
     * @var FacePortraitGetResponse_scanMember2|null $facePortraitGetResponse_scanMember2 Composed type representation for type FacePortraitGetResponse_scanMember2
    */
    private ?FacePortraitGetResponse_scanMember2 $facePortraitGetResponse_scanMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FacePortraitGetResponse_scan
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FacePortraitGetResponse_scan {
        $result = new FacePortraitGetResponse_scan();
        $result->setFacePortraitGetResponseScanMember1(new FacePortraitGetResponse_scanMember1());
        $result->setFacePortraitGetResponseScanMember2(new FacePortraitGetResponse_scanMember2());
        return $result;
    }

    /**
     * Gets the facePortraitGetResponse_scanMember1 property value. Composed type representation for type FacePortraitGetResponse_scanMember1
     * @return FacePortraitGetResponse_scanMember1|null
    */
    public function getFacePortraitGetResponseScanMember1(): ?FacePortraitGetResponse_scanMember1 {
        return $this->facePortraitGetResponse_scanMember1;
    }

    /**
     * Gets the facePortraitGetResponse_scanMember2 property value. Composed type representation for type FacePortraitGetResponse_scanMember2
     * @return FacePortraitGetResponse_scanMember2|null
    */
    public function getFacePortraitGetResponseScanMember2(): ?FacePortraitGetResponse_scanMember2 {
        return $this->facePortraitGetResponse_scanMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFacePortraitGetResponseScanMember1() !== null || $this->getFacePortraitGetResponseScanMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getFacePortraitGetResponseScanMember1(), $this->getFacePortraitGetResponseScanMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getFacePortraitGetResponseScanMember1(), $this->getFacePortraitGetResponseScanMember2());
    }

    /**
     * Sets the facePortraitGetResponse_scanMember1 property value. Composed type representation for type FacePortraitGetResponse_scanMember1
     * @param FacePortraitGetResponse_scanMember1|null $value Value to set for the facePortraitGetResponse_scanMember1 property.
    */
    public function setFacePortraitGetResponseScanMember1(?FacePortraitGetResponse_scanMember1 $value): void {
        $this->facePortraitGetResponse_scanMember1 = $value;
    }

    /**
     * Sets the facePortraitGetResponse_scanMember2 property value. Composed type representation for type FacePortraitGetResponse_scanMember2
     * @param FacePortraitGetResponse_scanMember2|null $value Value to set for the facePortraitGetResponse_scanMember2 property.
    */
    public function setFacePortraitGetResponseScanMember2(?FacePortraitGetResponse_scanMember2 $value): void {
        $this->facePortraitGetResponse_scanMember2 = $value;
    }

}
