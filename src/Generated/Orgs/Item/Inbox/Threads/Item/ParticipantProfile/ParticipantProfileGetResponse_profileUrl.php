<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantProfile;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes ParticipantProfileGetResponse_profileUrlMember1, string
*/
class ParticipantProfileGetResponse_profileUrl implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var ParticipantProfileGetResponse_profileUrlMember1|null $participantProfileGetResponse_profileUrlMember1 Composed type representation for type ParticipantProfileGetResponse_profileUrlMember1
    */
    private ?ParticipantProfileGetResponse_profileUrlMember1 $participantProfileGetResponse_profileUrlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ParticipantProfileGetResponse_profileUrl
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ParticipantProfileGetResponse_profileUrl {
        $result = new ParticipantProfileGetResponse_profileUrl();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setParticipantProfileGetResponseProfileUrlMember1(new ParticipantProfileGetResponse_profileUrlMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getParticipantProfileGetResponseProfileUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getParticipantProfileGetResponseProfileUrlMember1());
        }
        return [];
    }

    /**
     * Gets the participantProfileGetResponse_profileUrlMember1 property value. Composed type representation for type ParticipantProfileGetResponse_profileUrlMember1
     * @return ParticipantProfileGetResponse_profileUrlMember1|null
    */
    public function getParticipantProfileGetResponseProfileUrlMember1(): ?ParticipantProfileGetResponse_profileUrlMember1 {
        return $this->participantProfileGetResponse_profileUrlMember1;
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
            $writer->writeObjectValue(null, $this->getParticipantProfileGetResponseProfileUrlMember1());
        }
    }

    /**
     * Sets the participantProfileGetResponse_profileUrlMember1 property value. Composed type representation for type ParticipantProfileGetResponse_profileUrlMember1
     * @param ParticipantProfileGetResponse_profileUrlMember1|null $value Value to set for the participantProfileGetResponse_profileUrlMember1 property.
    */
    public function setParticipantProfileGetResponseProfileUrlMember1(?ParticipantProfileGetResponse_profileUrlMember1 $value): void {
        $this->participantProfileGetResponse_profileUrlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
