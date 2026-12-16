<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader\Connection;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ConnectionGetResponse_authorityMember1, ConnectionGetResponse_authorityMember2
*/
class ConnectionGetResponse_authority implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ConnectionGetResponse_authorityMember1|null $connectionGetResponse_authorityMember1 Composed type representation for type ConnectionGetResponse_authorityMember1
    */
    private ?ConnectionGetResponse_authorityMember1 $connectionGetResponse_authorityMember1 = null;
    
    /**
     * @var ConnectionGetResponse_authorityMember2|null $connectionGetResponse_authorityMember2 Composed type representation for type ConnectionGetResponse_authorityMember2
    */
    private ?ConnectionGetResponse_authorityMember2 $connectionGetResponse_authorityMember2 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectionGetResponse_authority
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectionGetResponse_authority {
        $result = new ConnectionGetResponse_authority();
        $result->setConnectionGetResponseAuthorityMember1(new ConnectionGetResponse_authorityMember1());
        $result->setConnectionGetResponseAuthorityMember2(new ConnectionGetResponse_authorityMember2());
        return $result;
    }

    /**
     * Gets the connectionGetResponse_authorityMember1 property value. Composed type representation for type ConnectionGetResponse_authorityMember1
     * @return ConnectionGetResponse_authorityMember1|null
    */
    public function getConnectionGetResponseAuthorityMember1(): ?ConnectionGetResponse_authorityMember1 {
        return $this->connectionGetResponse_authorityMember1;
    }

    /**
     * Gets the connectionGetResponse_authorityMember2 property value. Composed type representation for type ConnectionGetResponse_authorityMember2
     * @return ConnectionGetResponse_authorityMember2|null
    */
    public function getConnectionGetResponseAuthorityMember2(): ?ConnectionGetResponse_authorityMember2 {
        return $this->connectionGetResponse_authorityMember2;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getConnectionGetResponseAuthorityMember1() !== null || $this->getConnectionGetResponseAuthorityMember2() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getConnectionGetResponseAuthorityMember1(), $this->getConnectionGetResponseAuthorityMember2());
        }
        return [];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getConnectionGetResponseAuthorityMember1(), $this->getConnectionGetResponseAuthorityMember2());
    }

    /**
     * Sets the connectionGetResponse_authorityMember1 property value. Composed type representation for type ConnectionGetResponse_authorityMember1
     * @param ConnectionGetResponse_authorityMember1|null $value Value to set for the connectionGetResponse_authorityMember1 property.
    */
    public function setConnectionGetResponseAuthorityMember1(?ConnectionGetResponse_authorityMember1 $value): void {
        $this->connectionGetResponse_authorityMember1 = $value;
    }

    /**
     * Sets the connectionGetResponse_authorityMember2 property value. Composed type representation for type ConnectionGetResponse_authorityMember2
     * @param ConnectionGetResponse_authorityMember2|null $value Value to set for the connectionGetResponse_authorityMember2 property.
    */
    public function setConnectionGetResponseAuthorityMember2(?ConnectionGetResponse_authorityMember2 $value): void {
        $this->connectionGetResponse_authorityMember2 = $value;
    }

}
