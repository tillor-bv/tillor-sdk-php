<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Links;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes LinksGetResponse_appleUrlMember1, string
*/
class LinksGetResponse_appleUrl implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var LinksGetResponse_appleUrlMember1|null $linksGetResponse_appleUrlMember1 Composed type representation for type LinksGetResponse_appleUrlMember1
    */
    private ?LinksGetResponse_appleUrlMember1 $linksGetResponse_appleUrlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LinksGetResponse_appleUrl
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LinksGetResponse_appleUrl {
        $result = new LinksGetResponse_appleUrl();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setLinksGetResponseAppleUrlMember1(new LinksGetResponse_appleUrlMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getLinksGetResponseAppleUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getLinksGetResponseAppleUrlMember1());
        }
        return [];
    }

    /**
     * Gets the linksGetResponse_appleUrlMember1 property value. Composed type representation for type LinksGetResponse_appleUrlMember1
     * @return LinksGetResponse_appleUrlMember1|null
    */
    public function getLinksGetResponseAppleUrlMember1(): ?LinksGetResponse_appleUrlMember1 {
        return $this->linksGetResponse_appleUrlMember1;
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
            $writer->writeObjectValue(null, $this->getLinksGetResponseAppleUrlMember1());
        }
    }

    /**
     * Sets the linksGetResponse_appleUrlMember1 property value. Composed type representation for type LinksGetResponse_appleUrlMember1
     * @param LinksGetResponse_appleUrlMember1|null $value Value to set for the linksGetResponse_appleUrlMember1 property.
    */
    public function setLinksGetResponseAppleUrlMember1(?LinksGetResponse_appleUrlMember1 $value): void {
        $this->linksGetResponse_appleUrlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
