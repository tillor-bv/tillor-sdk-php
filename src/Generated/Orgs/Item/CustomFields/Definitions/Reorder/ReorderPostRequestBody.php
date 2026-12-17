<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Reorder;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ReorderPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ReorderPostRequestBody_entity|null $entity The entity property
    */
    private ?ReorderPostRequestBody_entity $entity = null;
    
    /**
     * @var array<string>|null $ids The ids property
    */
    private ?array $ids = null;
    
    /**
     * Instantiates a new ReorderPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReorderPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReorderPostRequestBody {
        return new ReorderPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the entity property value. The entity property
     * @return ReorderPostRequestBody_entity|null
    */
    public function getEntity(): ?ReorderPostRequestBody_entity {
        return $this->entity;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'entity' => fn(ParseNode $n) => $o->setEntity($n->getEnumValue(ReorderPostRequestBody_entity::class)),
            'ids' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setIds($val);
            },
        ];
    }

    /**
     * Gets the ids property value. The ids property
     * @return array<string>|null
    */
    public function getIds(): ?array {
        return $this->ids;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('entity', $this->getEntity());
        $writer->writeCollectionOfPrimitiveValues('ids', $this->getIds());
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
     * Sets the entity property value. The entity property
     * @param ReorderPostRequestBody_entity|null $value Value to set for the entity property.
    */
    public function setEntity(?ReorderPostRequestBody_entity $value): void {
        $this->entity = $value;
    }

    /**
     * Sets the ids property value. The ids property
     * @param array<string>|null $value Value to set for the ids property.
    */
    public function setIds(?array $value): void {
        $this->ids = $value;
    }

}
