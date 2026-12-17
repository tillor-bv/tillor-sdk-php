<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationsDeleteRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $endDate The endDate property
    */
    private ?DateTime $endDate = null;
    
    /**
     * @var array<OccupationsDeleteRequestBody_endReadings>|null $endReadings The endReadings property
    */
    private ?array $endReadings = null;
    
    /**
     * Instantiates a new OccupationsDeleteRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsDeleteRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsDeleteRequestBody {
        return new OccupationsDeleteRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the endDate property value. The endDate property
     * @return DateTime|null
    */
    public function getEndDate(): ?DateTime {
        return $this->endDate;
    }

    /**
     * Gets the endReadings property value. The endReadings property
     * @return array<OccupationsDeleteRequestBody_endReadings>|null
    */
    public function getEndReadings(): ?array {
        return $this->endReadings;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endDate' => fn(ParseNode $n) => $o->setEndDate($n->getDateTimeValue()),
            'endReadings' => fn(ParseNode $n) => $o->setEndReadings($n->getCollectionOfObjectValues([OccupationsDeleteRequestBody_endReadings::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('endDate', $this->getEndDate());
        $writer->writeCollectionOfObjectValues('endReadings', $this->getEndReadings());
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
     * Sets the endDate property value. The endDate property
     * @param DateTime|null $value Value to set for the endDate property.
    */
    public function setEndDate(?DateTime $value): void {
        $this->endDate = $value;
    }

    /**
     * Sets the endReadings property value. The endReadings property
     * @param array<OccupationsDeleteRequestBody_endReadings>|null $value Value to set for the endReadings property.
    */
    public function setEndReadings(?array $value): void {
        $this->endReadings = $value;
    }

}
