<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskWithRelations_parent_viewMemberships_view implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskWithRelations_parent_viewMemberships_view_scope|null $scope The scope property
    */
    private ?TaskWithRelations_parent_viewMemberships_view_scope $scope = null;
    
    /**
     * Instantiates a new TaskWithRelations_parent_viewMemberships_view and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelations_parent_viewMemberships_view
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelations_parent_viewMemberships_view {
        return new TaskWithRelations_parent_viewMemberships_view();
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
            'scope' => fn(ParseNode $n) => $o->setScope($n->getEnumValue(TaskWithRelations_parent_viewMemberships_view_scope::class)),
        ];
    }

    /**
     * Gets the scope property value. The scope property
     * @return TaskWithRelations_parent_viewMemberships_view_scope|null
    */
    public function getScope(): ?TaskWithRelations_parent_viewMemberships_view_scope {
        return $this->scope;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('scope', $this->getScope());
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
     * Sets the scope property value. The scope property
     * @param TaskWithRelations_parent_viewMemberships_view_scope|null $value Value to set for the scope property.
    */
    public function setScope(?TaskWithRelations_parent_viewMemberships_view_scope $value): void {
        $this->scope = $value;
    }

}
