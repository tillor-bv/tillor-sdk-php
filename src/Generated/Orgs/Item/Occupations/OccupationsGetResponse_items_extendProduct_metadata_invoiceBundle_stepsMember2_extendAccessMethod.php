<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationsGetResponse_items_extendProduct_metadata_invoiceBundle_stepsMember2_extendAccessMethod implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $daysAfterPeriodEnd The daysAfterPeriodEnd property
    */
    private ?int $daysAfterPeriodEnd = null;
    
    /**
     * Instantiates a new OccupationsGetResponse_items_extendProduct_metadata_invoiceBundle_stepsMember2_extendAccessMethod and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_items_extendProduct_metadata_invoiceBundle_stepsMember2_extendAccessMethod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_items_extendProduct_metadata_invoiceBundle_stepsMember2_extendAccessMethod {
        return new OccupationsGetResponse_items_extendProduct_metadata_invoiceBundle_stepsMember2_extendAccessMethod();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the daysAfterPeriodEnd property value. The daysAfterPeriodEnd property
     * @return int|null
    */
    public function getDaysAfterPeriodEnd(): ?int {
        return $this->daysAfterPeriodEnd;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'daysAfterPeriodEnd' => fn(ParseNode $n) => $o->setDaysAfterPeriodEnd($n->getIntegerValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('daysAfterPeriodEnd', $this->getDaysAfterPeriodEnd());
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
     * Sets the daysAfterPeriodEnd property value. The daysAfterPeriodEnd property
     * @param int|null $value Value to set for the daysAfterPeriodEnd property.
    */
    public function setDaysAfterPeriodEnd(?int $value): void {
        $this->daysAfterPeriodEnd = $value;
    }

}
