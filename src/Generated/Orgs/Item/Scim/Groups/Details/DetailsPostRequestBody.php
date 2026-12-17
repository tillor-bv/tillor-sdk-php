<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups\Details;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DetailsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<DetailsPostRequestBody_groups>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * Instantiates a new DetailsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DetailsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DetailsPostRequestBody {
        return new DetailsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([DetailsPostRequestBody_groups::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<DetailsPostRequestBody_groups>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('groups', $this->getGroups());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the groups property value. The groups property
     * @param array<DetailsPostRequestBody_groups>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

}
