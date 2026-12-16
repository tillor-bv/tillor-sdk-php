<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Links;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes LinksGetResponse_googleUrlMember1, string
*/
class LinksGetResponse_googleUrl implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var LinksGetResponse_googleUrlMember1|null $linksGetResponse_googleUrlMember1 Composed type representation for type LinksGetResponse_googleUrlMember1
    */
    private ?LinksGetResponse_googleUrlMember1 $linksGetResponse_googleUrlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LinksGetResponse_googleUrl
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LinksGetResponse_googleUrl {
        $result = new LinksGetResponse_googleUrl();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setLinksGetResponseGoogleUrlMember1(new LinksGetResponse_googleUrlMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getLinksGetResponseGoogleUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getLinksGetResponseGoogleUrlMember1());
        }
        return [];
    }

    /**
     * Gets the linksGetResponse_googleUrlMember1 property value. Composed type representation for type LinksGetResponse_googleUrlMember1
     * @return LinksGetResponse_googleUrlMember1|null
    */
    public function getLinksGetResponseGoogleUrlMember1(): ?LinksGetResponse_googleUrlMember1 {
        return $this->linksGetResponse_googleUrlMember1;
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
            $writer->writeObjectValue(null, $this->getLinksGetResponseGoogleUrlMember1());
        }
    }

    /**
     * Sets the linksGetResponse_googleUrlMember1 property value. Composed type representation for type LinksGetResponse_googleUrlMember1
     * @param LinksGetResponse_googleUrlMember1|null $value Value to set for the linksGetResponse_googleUrlMember1 property.
    */
    public function setLinksGetResponseGoogleUrlMember1(?LinksGetResponse_googleUrlMember1 $value): void {
        $this->linksGetResponse_googleUrlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
