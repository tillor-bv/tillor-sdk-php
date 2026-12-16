<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SignatureRequestWithRelations_signedDocument_userMetadataMember1, SignatureRequestWithRelations_signedDocument_userMetadataMember2
*/
class SignatureRequestWithRelations_signedDocument_userMetadata implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var SignatureRequestWithRelations_signedDocument_userMetadataMember1|null $signatureRequestWithRelations_signedDocument_userMetadataMember1 Composed type representation for type SignatureRequestWithRelations_signedDocument_userMetadataMember1
    */
    private ?SignatureRequestWithRelations_signedDocument_userMetadataMember1 $signatureRequestWithRelations_signedDocument_userMetadataMember1 = null;
    
    /**
     * @var SignatureRequestWithRelations_signedDocument_userMetadataMember2|null $signatureRequestWithRelations_signedDocument_userMetadataMember2 Composed type representation for type SignatureRequestWithRelations_signedDocument_userMetadataMember2
    */
    private ?SignatureRequestWithRelations_signedDocument_userMetadataMember2 $signatureRequestWithRelations_signedDocument_userMetadataMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SignatureRequestWithRelations_signedDocument_userMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SignatureRequestWithRelations_signedDocument_userMetadata {
        $result = new SignatureRequestWithRelations_signedDocument_userMetadata();
        $result->setSignatureRequestWithRelationsSignedDocumentUserMetadataMember1(new SignatureRequestWithRelations_signedDocument_userMetadataMember1());
        $result->setSignatureRequestWithRelationsSignedDocumentUserMetadataMember2(new SignatureRequestWithRelations_signedDocument_userMetadataMember2());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSignatureRequestWithRelationsSignedDocumentUserMetadataMember1() !== null || $this->getSignatureRequestWithRelationsSignedDocumentUserMetadataMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSignatureRequestWithRelationsSignedDocumentUserMetadataMember1(), $this->getSignatureRequestWithRelationsSignedDocumentUserMetadataMember2());
        }
        return [];
    }

    /**
     * Gets the SignatureRequestWithRelations_signedDocument_userMetadataMember1 property value. Composed type representation for type SignatureRequestWithRelations_signedDocument_userMetadataMember1
     * @return SignatureRequestWithRelations_signedDocument_userMetadataMember1|null
    */
    public function getSignatureRequestWithRelationsSignedDocumentUserMetadataMember1(): ?SignatureRequestWithRelations_signedDocument_userMetadataMember1 {
        return $this->signatureRequestWithRelations_signedDocument_userMetadataMember1;
    }

    /**
     * Gets the SignatureRequestWithRelations_signedDocument_userMetadataMember2 property value. Composed type representation for type SignatureRequestWithRelations_signedDocument_userMetadataMember2
     * @return SignatureRequestWithRelations_signedDocument_userMetadataMember2|null
    */
    public function getSignatureRequestWithRelationsSignedDocumentUserMetadataMember2(): ?SignatureRequestWithRelations_signedDocument_userMetadataMember2 {
        return $this->signatureRequestWithRelations_signedDocument_userMetadataMember2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSignatureRequestWithRelationsSignedDocumentUserMetadataMember1(), $this->getSignatureRequestWithRelationsSignedDocumentUserMetadataMember2());
    }

    /**
     * Sets the SignatureRequestWithRelations_signedDocument_userMetadataMember1 property value. Composed type representation for type SignatureRequestWithRelations_signedDocument_userMetadataMember1
     * @param SignatureRequestWithRelations_signedDocument_userMetadataMember1|null $value Value to set for the SignatureRequestWithRelations_signedDocument_userMetadataMember1 property.
    */
    public function setSignatureRequestWithRelationsSignedDocumentUserMetadataMember1(?SignatureRequestWithRelations_signedDocument_userMetadataMember1 $value): void {
        $this->signatureRequestWithRelations_signedDocument_userMetadataMember1 = $value;
    }

    /**
     * Sets the SignatureRequestWithRelations_signedDocument_userMetadataMember2 property value. Composed type representation for type SignatureRequestWithRelations_signedDocument_userMetadataMember2
     * @param SignatureRequestWithRelations_signedDocument_userMetadataMember2|null $value Value to set for the SignatureRequestWithRelations_signedDocument_userMetadataMember2 property.
    */
    public function setSignatureRequestWithRelationsSignedDocumentUserMetadataMember2(?SignatureRequestWithRelations_signedDocument_userMetadataMember2 $value): void {
        $this->signatureRequestWithRelations_signedDocument_userMetadataMember2 = $value;
    }

}
