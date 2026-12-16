<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConflictError_data extends TillorErrorData implements Parsable 
{
    /**
     * @var ConflictError_data_conflictingCustomer|null $conflictingCustomer The conflictingCustomer property
    */
    private ?ConflictError_data_conflictingCustomer $conflictingCustomer = null;
    
    /**
     * @var array<ConflictError_data_violations>|null $violations The violations property
    */
    private ?array $violations = null;
    
    /**
     * Instantiates a new ConflictError_data and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConflictError_data
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConflictError_data {
        return new ConflictError_data();
    }

    /**
     * Gets the conflictingCustomer property value. The conflictingCustomer property
     * @return ConflictError_data_conflictingCustomer|null
    */
    public function getConflictingCustomer(): ?ConflictError_data_conflictingCustomer {
        return $this->conflictingCustomer;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'conflictingCustomer' => fn(ParseNode $n) => $o->setConflictingCustomer($n->getObjectValue([ConflictError_data_conflictingCustomer::class, 'createFromDiscriminatorValue'])),
            'violations' => fn(ParseNode $n) => $o->setViolations($n->getCollectionOfObjectValues([ConflictError_data_violations::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the violations property value. The violations property
     * @return array<ConflictError_data_violations>|null
    */
    public function getViolations(): ?array {
        return $this->violations;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('conflictingCustomer', $this->getConflictingCustomer());
        $writer->writeCollectionOfObjectValues('violations', $this->getViolations());
    }

    /**
     * Sets the conflictingCustomer property value. The conflictingCustomer property
     * @param ConflictError_data_conflictingCustomer|null $value Value to set for the conflictingCustomer property.
    */
    public function setConflictingCustomer(?ConflictError_data_conflictingCustomer $value): void {
        $this->conflictingCustomer = $value;
    }

    /**
     * Sets the violations property value. The violations property
     * @param array<ConflictError_data_violations>|null $value Value to set for the violations property.
    */
    public function setViolations(?array $value): void {
        $this->violations = $value;
    }

}
