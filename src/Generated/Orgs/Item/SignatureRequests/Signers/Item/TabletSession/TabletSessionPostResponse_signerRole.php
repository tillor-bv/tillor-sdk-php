<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item\TabletSession;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, TabletSessionPostResponse_signerRoleMember1
*/
class TabletSessionPostResponse_signerRole implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var TabletSessionPostResponse_signerRoleMember1|null $tabletSessionPostResponse_signerRoleMember1 Composed type representation for type TabletSessionPostResponse_signerRoleMember1
    */
    private ?TabletSessionPostResponse_signerRoleMember1 $tabletSessionPostResponse_signerRoleMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TabletSessionPostResponse_signerRole
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TabletSessionPostResponse_signerRole {
        $result = new TabletSessionPostResponse_signerRole();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setTabletSessionPostResponseSignerRoleMember1(new TabletSessionPostResponse_signerRoleMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getTabletSessionPostResponseSignerRoleMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getTabletSessionPostResponseSignerRoleMember1());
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
     * Gets the tabletSessionPostResponse_signerRoleMember1 property value. Composed type representation for type TabletSessionPostResponse_signerRoleMember1
     * @return TabletSessionPostResponse_signerRoleMember1|null
    */
    public function getTabletSessionPostResponseSignerRoleMember1(): ?TabletSessionPostResponse_signerRoleMember1 {
        return $this->tabletSessionPostResponse_signerRoleMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getTabletSessionPostResponseSignerRoleMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the tabletSessionPostResponse_signerRoleMember1 property value. Composed type representation for type TabletSessionPostResponse_signerRoleMember1
     * @param TabletSessionPostResponse_signerRoleMember1|null $value Value to set for the tabletSessionPostResponse_signerRoleMember1 property.
    */
    public function setTabletSessionPostResponseSignerRoleMember1(?TabletSessionPostResponse_signerRoleMember1 $value): void {
        $this->tabletSessionPostResponse_signerRoleMember1 = $value;
    }

}
