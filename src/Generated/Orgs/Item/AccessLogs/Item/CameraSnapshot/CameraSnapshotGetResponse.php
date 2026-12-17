<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\CameraSnapshot;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CameraSnapshotGetResponseMember1, CameraSnapshotGetResponseMember2, CameraSnapshotGetResponseMember3, CameraSnapshotGetResponseMember4
*/
class CameraSnapshotGetResponse implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var CameraSnapshotGetResponseMember1|null $cameraSnapshotGetResponseMember1 Composed type representation for type CameraSnapshotGetResponseMember1
    */
    private ?CameraSnapshotGetResponseMember1 $cameraSnapshotGetResponseMember1 = null;
    
    /**
     * @var CameraSnapshotGetResponseMember2|null $cameraSnapshotGetResponseMember2 Composed type representation for type CameraSnapshotGetResponseMember2
    */
    private ?CameraSnapshotGetResponseMember2 $cameraSnapshotGetResponseMember2 = null;
    
    /**
     * @var CameraSnapshotGetResponseMember3|null $cameraSnapshotGetResponseMember3 Composed type representation for type CameraSnapshotGetResponseMember3
    */
    private ?CameraSnapshotGetResponseMember3 $cameraSnapshotGetResponseMember3 = null;
    
    /**
     * @var CameraSnapshotGetResponseMember4|null $cameraSnapshotGetResponseMember4 Composed type representation for type CameraSnapshotGetResponseMember4
    */
    private ?CameraSnapshotGetResponseMember4 $cameraSnapshotGetResponseMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CameraSnapshotGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CameraSnapshotGetResponse {
        $result = new CameraSnapshotGetResponse();
        $result->setCameraSnapshotGetResponseMember1(new CameraSnapshotGetResponseMember1());
        $result->setCameraSnapshotGetResponseMember2(new CameraSnapshotGetResponseMember2());
        $result->setCameraSnapshotGetResponseMember3(new CameraSnapshotGetResponseMember3());
        $result->setCameraSnapshotGetResponseMember4(new CameraSnapshotGetResponseMember4());
        return $result;
    }

    /**
     * Gets the cameraSnapshotGetResponseMember1 property value. Composed type representation for type CameraSnapshotGetResponseMember1
     * @return CameraSnapshotGetResponseMember1|null
    */
    public function getCameraSnapshotGetResponseMember1(): ?CameraSnapshotGetResponseMember1 {
        return $this->cameraSnapshotGetResponseMember1;
    }

    /**
     * Gets the cameraSnapshotGetResponseMember2 property value. Composed type representation for type CameraSnapshotGetResponseMember2
     * @return CameraSnapshotGetResponseMember2|null
    */
    public function getCameraSnapshotGetResponseMember2(): ?CameraSnapshotGetResponseMember2 {
        return $this->cameraSnapshotGetResponseMember2;
    }

    /**
     * Gets the cameraSnapshotGetResponseMember3 property value. Composed type representation for type CameraSnapshotGetResponseMember3
     * @return CameraSnapshotGetResponseMember3|null
    */
    public function getCameraSnapshotGetResponseMember3(): ?CameraSnapshotGetResponseMember3 {
        return $this->cameraSnapshotGetResponseMember3;
    }

    /**
     * Gets the cameraSnapshotGetResponseMember4 property value. Composed type representation for type CameraSnapshotGetResponseMember4
     * @return CameraSnapshotGetResponseMember4|null
    */
    public function getCameraSnapshotGetResponseMember4(): ?CameraSnapshotGetResponseMember4 {
        return $this->cameraSnapshotGetResponseMember4;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCameraSnapshotGetResponseMember1() !== null || $this->getCameraSnapshotGetResponseMember2() !== null || $this->getCameraSnapshotGetResponseMember3() !== null || $this->getCameraSnapshotGetResponseMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCameraSnapshotGetResponseMember1(), $this->getCameraSnapshotGetResponseMember2(), $this->getCameraSnapshotGetResponseMember3(), $this->getCameraSnapshotGetResponseMember4());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getCameraSnapshotGetResponseMember1(), $this->getCameraSnapshotGetResponseMember2(), $this->getCameraSnapshotGetResponseMember3(), $this->getCameraSnapshotGetResponseMember4());
    }

    /**
     * Sets the cameraSnapshotGetResponseMember1 property value. Composed type representation for type CameraSnapshotGetResponseMember1
     * @param CameraSnapshotGetResponseMember1|null $value Value to set for the cameraSnapshotGetResponseMember1 property.
    */
    public function setCameraSnapshotGetResponseMember1(?CameraSnapshotGetResponseMember1 $value): void {
        $this->cameraSnapshotGetResponseMember1 = $value;
    }

    /**
     * Sets the cameraSnapshotGetResponseMember2 property value. Composed type representation for type CameraSnapshotGetResponseMember2
     * @param CameraSnapshotGetResponseMember2|null $value Value to set for the cameraSnapshotGetResponseMember2 property.
    */
    public function setCameraSnapshotGetResponseMember2(?CameraSnapshotGetResponseMember2 $value): void {
        $this->cameraSnapshotGetResponseMember2 = $value;
    }

    /**
     * Sets the cameraSnapshotGetResponseMember3 property value. Composed type representation for type CameraSnapshotGetResponseMember3
     * @param CameraSnapshotGetResponseMember3|null $value Value to set for the cameraSnapshotGetResponseMember3 property.
    */
    public function setCameraSnapshotGetResponseMember3(?CameraSnapshotGetResponseMember3 $value): void {
        $this->cameraSnapshotGetResponseMember3 = $value;
    }

    /**
     * Sets the cameraSnapshotGetResponseMember4 property value. Composed type representation for type CameraSnapshotGetResponseMember4
     * @param CameraSnapshotGetResponseMember4|null $value Value to set for the cameraSnapshotGetResponseMember4 property.
    */
    public function setCameraSnapshotGetResponseMember4(?CameraSnapshotGetResponseMember4 $value): void {
        $this->cameraSnapshotGetResponseMember4 = $value;
    }

}
