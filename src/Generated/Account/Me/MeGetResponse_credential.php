<?php

namespace Tillor\Generated\Account\Me;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MeGetResponse_credentialMember1, MeGetResponse_credentialMember2, MeGetResponse_credentialMember3
*/
class MeGetResponse_credential implements ComposedTypeWrapper, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var MeGetResponse_credentialMember1|null $meGetResponse_credentialMember1 Composed type representation for type MeGetResponse_credentialMember1
    */
    private ?MeGetResponse_credentialMember1 $meGetResponse_credentialMember1 = null;
    
    /**
     * @var MeGetResponse_credentialMember2|null $meGetResponse_credentialMember2 Composed type representation for type MeGetResponse_credentialMember2
    */
    private ?MeGetResponse_credentialMember2 $meGetResponse_credentialMember2 = null;
    
    /**
     * @var MeGetResponse_credentialMember3|null $meGetResponse_credentialMember3 Composed type representation for type MeGetResponse_credentialMember3
    */
    private ?MeGetResponse_credentialMember3 $meGetResponse_credentialMember3 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeGetResponse_credential
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeGetResponse_credential {
        $result = new MeGetResponse_credential();
        $result->setMeGetResponseCredentialMember1(new MeGetResponse_credentialMember1());
        $result->setMeGetResponseCredentialMember2(new MeGetResponse_credentialMember2());
        $result->setMeGetResponseCredentialMember3(new MeGetResponse_credentialMember3());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMeGetResponseCredentialMember1() !== null || $this->getMeGetResponseCredentialMember2() !== null || $this->getMeGetResponseCredentialMember3() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMeGetResponseCredentialMember1(), $this->getMeGetResponseCredentialMember2(), $this->getMeGetResponseCredentialMember3());
        }
        return [];
    }

    /**
     * Gets the meGetResponse_credentialMember1 property value. Composed type representation for type MeGetResponse_credentialMember1
     * @return MeGetResponse_credentialMember1|null
    */
    public function getMeGetResponseCredentialMember1(): ?MeGetResponse_credentialMember1 {
        return $this->meGetResponse_credentialMember1;
    }

    /**
     * Gets the meGetResponse_credentialMember2 property value. Composed type representation for type MeGetResponse_credentialMember2
     * @return MeGetResponse_credentialMember2|null
    */
    public function getMeGetResponseCredentialMember2(): ?MeGetResponse_credentialMember2 {
        return $this->meGetResponse_credentialMember2;
    }

    /**
     * Gets the meGetResponse_credentialMember3 property value. Composed type representation for type MeGetResponse_credentialMember3
     * @return MeGetResponse_credentialMember3|null
    */
    public function getMeGetResponseCredentialMember3(): ?MeGetResponse_credentialMember3 {
        return $this->meGetResponse_credentialMember3;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMeGetResponseCredentialMember1(), $this->getMeGetResponseCredentialMember2(), $this->getMeGetResponseCredentialMember3());
    }

    /**
     * Sets the meGetResponse_credentialMember1 property value. Composed type representation for type MeGetResponse_credentialMember1
     * @param MeGetResponse_credentialMember1|null $value Value to set for the meGetResponse_credentialMember1 property.
    */
    public function setMeGetResponseCredentialMember1(?MeGetResponse_credentialMember1 $value): void {
        $this->meGetResponse_credentialMember1 = $value;
    }

    /**
     * Sets the meGetResponse_credentialMember2 property value. Composed type representation for type MeGetResponse_credentialMember2
     * @param MeGetResponse_credentialMember2|null $value Value to set for the meGetResponse_credentialMember2 property.
    */
    public function setMeGetResponseCredentialMember2(?MeGetResponse_credentialMember2 $value): void {
        $this->meGetResponse_credentialMember2 = $value;
    }

    /**
     * Sets the meGetResponse_credentialMember3 property value. Composed type representation for type MeGetResponse_credentialMember3
     * @param MeGetResponse_credentialMember3|null $value Value to set for the meGetResponse_credentialMember3 property.
    */
    public function setMeGetResponseCredentialMember3(?MeGetResponse_credentialMember3 $value): void {
        $this->meGetResponse_credentialMember3 = $value;
    }

}
