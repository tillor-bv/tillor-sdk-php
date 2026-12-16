<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\FacePortrait;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1, string
*/
class FacePortraitGetResponse_scanMember1_facePictureS3Key implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1|null $facePortraitGetResponse_scanMember1_facePictureS3KeyMember1 Composed type representation for type FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1
    */
    private ?FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1 $facePortraitGetResponse_scanMember1_facePictureS3KeyMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FacePortraitGetResponse_scanMember1_facePictureS3Key
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FacePortraitGetResponse_scanMember1_facePictureS3Key {
        $result = new FacePortraitGetResponse_scanMember1_facePictureS3Key();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setFacePortraitGetResponseScanMember1FacePictureS3KeyMember1(new FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1());
        }
        return $result;
    }

    /**
     * Gets the facePortraitGetResponse_scanMember1_facePictureS3KeyMember1 property value. Composed type representation for type FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1
     * @return FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1|null
    */
    public function getFacePortraitGetResponseScanMember1FacePictureS3KeyMember1(): ?FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1 {
        return $this->facePortraitGetResponse_scanMember1_facePictureS3KeyMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getFacePortraitGetResponseScanMember1FacePictureS3KeyMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getFacePortraitGetResponseScanMember1FacePictureS3KeyMember1());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getFacePortraitGetResponseScanMember1FacePictureS3KeyMember1());
        }
    }

    /**
     * Sets the facePortraitGetResponse_scanMember1_facePictureS3KeyMember1 property value. Composed type representation for type FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1
     * @param FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1|null $value Value to set for the facePortraitGetResponse_scanMember1_facePictureS3KeyMember1 property.
    */
    public function setFacePortraitGetResponseScanMember1FacePictureS3KeyMember1(?FacePortraitGetResponse_scanMember1_facePictureS3KeyMember1 $value): void {
        $this->facePortraitGetResponse_scanMember1_facePictureS3KeyMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
