<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1, MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2
*/
class MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1|null $mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 Composed type representation for type MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 $mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 = null;
    
    /**
     * @var MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2|null $mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 Composed type representation for type MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2
    */
    private ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 $mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata {
        $result = new MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadata();
        $result->setMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember1(new MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1());
        $result->setMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember2(new MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember1() !== null || $this->getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember1(), $this->getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 property value. Composed type representation for type MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1|null
    */
    public function getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember1(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 {
        return $this->mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1;
    }

    /**
     * Gets the MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 property value. Composed type representation for type MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2
     * @return MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2|null
    */
    public function getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember2(): ?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 {
        return $this->mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember1(), $this->getMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember2());
    }

    /**
     * Sets the MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 property value. Composed type representation for type MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1|null $value Value to set for the MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 property.
    */
    public function setMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember1(?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 $value): void {
        $this->mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember1 = $value;
    }

    /**
     * Sets the MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 property value. Composed type representation for type MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2
     * @param MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2|null $value Value to set for the MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 property.
    */
    public function setMandateAgreementWithCustomerAndMandateAndSignedDocumentSignedDocumentUserMetadataMember2(?MandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 $value): void {
        $this->mandateAgreementWithCustomerAndMandateAndSignedDocument_signedDocument_userMetadataMember2 = $value;
    }

}
