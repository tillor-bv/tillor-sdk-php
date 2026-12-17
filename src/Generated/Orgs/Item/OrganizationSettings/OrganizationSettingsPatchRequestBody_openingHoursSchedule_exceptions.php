<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions_blocks>|null $blocks The blocks property
    */
    private ?array $blocks = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $until The until property
    */
    private ?string $until = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions {
        return new OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions();
    }

    /**
     * Gets the blocks property value. The blocks property
     * @return array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions_blocks>|null
    */
    public function getBlocks(): ?array {
        return $this->blocks;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blocks' => fn(ParseNode $n) => $o->setBlocks($n->getCollectionOfObjectValues([OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions_blocks::class, 'createFromDiscriminatorValue'])),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'until' => fn(ParseNode $n) => $o->setUntil($n->getStringValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the until property value. The until property
     * @return string|null
    */
    public function getUntil(): ?string {
        return $this->until;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('blocks', $this->getBlocks());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('until', $this->getUntil());
    }

    /**
     * Sets the blocks property value. The blocks property
     * @param array<OrganizationSettingsPatchRequestBody_openingHoursSchedule_exceptions_blocks>|null $value Value to set for the blocks property.
    */
    public function setBlocks(?array $value): void {
        $this->blocks = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the until property value. The until property
     * @param string|null $value Value to set for the until property.
    */
    public function setUntil(?string $value): void {
        $this->until = $value;
    }

}
