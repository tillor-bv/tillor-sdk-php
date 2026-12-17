<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes WithRequestPatchRequestBody_signersMember1, WithRequestPatchRequestBody_signersMember2, WithRequestPatchRequestBody_signersMember3, WithRequestPatchRequestBody_signersMember4
*/
class WithRequestPatchRequestBody_signers implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var WithRequestPatchRequestBody_signersMember1|null $withRequestPatchRequestBody_signersMember1 Composed type representation for type WithRequestPatchRequestBody_signersMember1
    */
    private ?WithRequestPatchRequestBody_signersMember1 $withRequestPatchRequestBody_signersMember1 = null;
    
    /**
     * @var WithRequestPatchRequestBody_signersMember2|null $withRequestPatchRequestBody_signersMember2 Composed type representation for type WithRequestPatchRequestBody_signersMember2
    */
    private ?WithRequestPatchRequestBody_signersMember2 $withRequestPatchRequestBody_signersMember2 = null;
    
    /**
     * @var WithRequestPatchRequestBody_signersMember3|null $withRequestPatchRequestBody_signersMember3 Composed type representation for type WithRequestPatchRequestBody_signersMember3
    */
    private ?WithRequestPatchRequestBody_signersMember3 $withRequestPatchRequestBody_signersMember3 = null;
    
    /**
     * @var WithRequestPatchRequestBody_signersMember4|null $withRequestPatchRequestBody_signersMember4 Composed type representation for type WithRequestPatchRequestBody_signersMember4
    */
    private ?WithRequestPatchRequestBody_signersMember4 $withRequestPatchRequestBody_signersMember4 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithRequestPatchRequestBody_signers
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithRequestPatchRequestBody_signers {
        $result = new WithRequestPatchRequestBody_signers();
        $result->setWithRequestPatchRequestBodySignersMember1(new WithRequestPatchRequestBody_signersMember1());
        $result->setWithRequestPatchRequestBodySignersMember2(new WithRequestPatchRequestBody_signersMember2());
        $result->setWithRequestPatchRequestBodySignersMember3(new WithRequestPatchRequestBody_signersMember3());
        $result->setWithRequestPatchRequestBodySignersMember4(new WithRequestPatchRequestBody_signersMember4());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWithRequestPatchRequestBodySignersMember1() !== null || $this->getWithRequestPatchRequestBodySignersMember2() !== null || $this->getWithRequestPatchRequestBodySignersMember3() !== null || $this->getWithRequestPatchRequestBodySignersMember4() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWithRequestPatchRequestBodySignersMember1(), $this->getWithRequestPatchRequestBodySignersMember2(), $this->getWithRequestPatchRequestBodySignersMember3(), $this->getWithRequestPatchRequestBodySignersMember4());
        }
        return [];
    }

    /**
     * Gets the WithRequestPatchRequestBody_signersMember1 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember1
     * @return WithRequestPatchRequestBody_signersMember1|null
    */
    public function getWithRequestPatchRequestBodySignersMember1(): ?WithRequestPatchRequestBody_signersMember1 {
        return $this->withRequestPatchRequestBody_signersMember1;
    }

    /**
     * Gets the WithRequestPatchRequestBody_signersMember2 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember2
     * @return WithRequestPatchRequestBody_signersMember2|null
    */
    public function getWithRequestPatchRequestBodySignersMember2(): ?WithRequestPatchRequestBody_signersMember2 {
        return $this->withRequestPatchRequestBody_signersMember2;
    }

    /**
     * Gets the WithRequestPatchRequestBody_signersMember3 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember3
     * @return WithRequestPatchRequestBody_signersMember3|null
    */
    public function getWithRequestPatchRequestBodySignersMember3(): ?WithRequestPatchRequestBody_signersMember3 {
        return $this->withRequestPatchRequestBody_signersMember3;
    }

    /**
     * Gets the WithRequestPatchRequestBody_signersMember4 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember4
     * @return WithRequestPatchRequestBody_signersMember4|null
    */
    public function getWithRequestPatchRequestBodySignersMember4(): ?WithRequestPatchRequestBody_signersMember4 {
        return $this->withRequestPatchRequestBody_signersMember4;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getWithRequestPatchRequestBodySignersMember1(), $this->getWithRequestPatchRequestBodySignersMember2(), $this->getWithRequestPatchRequestBodySignersMember3(), $this->getWithRequestPatchRequestBodySignersMember4());
    }

    /**
     * Sets the WithRequestPatchRequestBody_signersMember1 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember1
     * @param WithRequestPatchRequestBody_signersMember1|null $value Value to set for the WithRequestPatchRequestBody_signersMember1 property.
    */
    public function setWithRequestPatchRequestBodySignersMember1(?WithRequestPatchRequestBody_signersMember1 $value): void {
        $this->withRequestPatchRequestBody_signersMember1 = $value;
    }

    /**
     * Sets the WithRequestPatchRequestBody_signersMember2 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember2
     * @param WithRequestPatchRequestBody_signersMember2|null $value Value to set for the WithRequestPatchRequestBody_signersMember2 property.
    */
    public function setWithRequestPatchRequestBodySignersMember2(?WithRequestPatchRequestBody_signersMember2 $value): void {
        $this->withRequestPatchRequestBody_signersMember2 = $value;
    }

    /**
     * Sets the WithRequestPatchRequestBody_signersMember3 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember3
     * @param WithRequestPatchRequestBody_signersMember3|null $value Value to set for the WithRequestPatchRequestBody_signersMember3 property.
    */
    public function setWithRequestPatchRequestBodySignersMember3(?WithRequestPatchRequestBody_signersMember3 $value): void {
        $this->withRequestPatchRequestBody_signersMember3 = $value;
    }

    /**
     * Sets the WithRequestPatchRequestBody_signersMember4 property value. Composed type representation for type WithRequestPatchRequestBody_signersMember4
     * @param WithRequestPatchRequestBody_signersMember4|null $value Value to set for the WithRequestPatchRequestBody_signersMember4 property.
    */
    public function setWithRequestPatchRequestBodySignersMember4(?WithRequestPatchRequestBody_signersMember4 $value): void {
        $this->withRequestPatchRequestBody_signersMember4 = $value;
    }

}
