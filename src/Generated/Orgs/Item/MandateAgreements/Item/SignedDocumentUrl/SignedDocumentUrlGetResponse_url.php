<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\SignedDocumentUrl;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SignedDocumentUrlGetResponse_urlMember1, string
*/
class SignedDocumentUrlGetResponse_url implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var SignedDocumentUrlGetResponse_urlMember1|null $signedDocumentUrlGetResponse_urlMember1 Composed type representation for type SignedDocumentUrlGetResponse_urlMember1
    */
    private ?SignedDocumentUrlGetResponse_urlMember1 $signedDocumentUrlGetResponse_urlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SignedDocumentUrlGetResponse_url
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SignedDocumentUrlGetResponse_url {
        $result = new SignedDocumentUrlGetResponse_url();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setSignedDocumentUrlGetResponseUrlMember1(new SignedDocumentUrlGetResponse_urlMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSignedDocumentUrlGetResponseUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSignedDocumentUrlGetResponseUrlMember1());
        }
        return [];
    }

    /**
     * Gets the signedDocumentUrlGetResponse_urlMember1 property value. Composed type representation for type SignedDocumentUrlGetResponse_urlMember1
     * @return SignedDocumentUrlGetResponse_urlMember1|null
    */
    public function getSignedDocumentUrlGetResponseUrlMember1(): ?SignedDocumentUrlGetResponse_urlMember1 {
        return $this->signedDocumentUrlGetResponse_urlMember1;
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
            $writer->writeObjectValue(null, $this->getSignedDocumentUrlGetResponseUrlMember1());
        }
    }

    /**
     * Sets the signedDocumentUrlGetResponse_urlMember1 property value. Composed type representation for type SignedDocumentUrlGetResponse_urlMember1
     * @param SignedDocumentUrlGetResponse_urlMember1|null $value Value to set for the signedDocumentUrlGetResponse_urlMember1 property.
    */
    public function setSignedDocumentUrlGetResponseUrlMember1(?SignedDocumentUrlGetResponse_urlMember1 $value): void {
        $this->signedDocumentUrlGetResponse_urlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
