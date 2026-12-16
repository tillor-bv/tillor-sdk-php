<?php

namespace Tillor\Generated\Orgs\Item\Reservations\Item\Extras;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ExtrasPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bookingExtraId The bookingExtraId property
    */
    private ?string $bookingExtraId = null;
    
    /**
     * @var ExtrasPostRequestBody_endsOn|null $endsOn The endsOn property
    */
    private ?ExtrasPostRequestBody_endsOn $endsOn = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var int|null $quantity The quantity property
    */
    private ?int $quantity = null;
    
    /**
     * @var ExtrasPostRequestBody_startsOn|null $startsOn The startsOn property
    */
    private ?ExtrasPostRequestBody_startsOn $startsOn = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var ExtrasPostRequestBody_unit|null $unit The unit property
    */
    private ?ExtrasPostRequestBody_unit $unit = null;
    
    /**
     * @var float|null $unitPrice The unitPrice property
    */
    private ?float $unitPrice = null;
    
    /**
     * Instantiates a new ExtrasPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setQuantity(1);
        $this->setTaxPercentage(21);
        $this->setUnit(new ExtrasPostRequestBody_unit('PER_STAY'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtrasPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtrasPostRequestBody {
        return new ExtrasPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bookingExtraId property value. The bookingExtraId property
     * @return string|null
    */
    public function getBookingExtraId(): ?string {
        return $this->bookingExtraId;
    }

    /**
     * Gets the endsOn property value. The endsOn property
     * @return ExtrasPostRequestBody_endsOn|null
    */
    public function getEndsOn(): ?ExtrasPostRequestBody_endsOn {
        return $this->endsOn;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bookingExtraId' => fn(ParseNode $n) => $o->setBookingExtraId($n->getStringValue()),
            'endsOn' => fn(ParseNode $n) => $o->setEndsOn($n->getObjectValue([ExtrasPostRequestBody_endsOn::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getIntegerValue()),
            'startsOn' => fn(ParseNode $n) => $o->setStartsOn($n->getObjectValue([ExtrasPostRequestBody_startsOn::class, 'createFromDiscriminatorValue'])),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'unit' => fn(ParseNode $n) => $o->setUnit($n->getEnumValue(ExtrasPostRequestBody_unit::class)),
            'unitPrice' => fn(ParseNode $n) => $o->setUnitPrice($n->getFloatValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return int|null
    */
    public function getQuantity(): ?int {
        return $this->quantity;
    }

    /**
     * Gets the startsOn property value. The startsOn property
     * @return ExtrasPostRequestBody_startsOn|null
    */
    public function getStartsOn(): ?ExtrasPostRequestBody_startsOn {
        return $this->startsOn;
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the unit property value. The unit property
     * @return ExtrasPostRequestBody_unit|null
    */
    public function getUnit(): ?ExtrasPostRequestBody_unit {
        return $this->unit;
    }

    /**
     * Gets the unitPrice property value. The unitPrice property
     * @return float|null
    */
    public function getUnitPrice(): ?float {
        return $this->unitPrice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bookingExtraId', $this->getBookingExtraId());
        $writer->writeObjectValue('endsOn', $this->getEndsOn());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeIntegerValue('quantity', $this->getQuantity());
        $writer->writeObjectValue('startsOn', $this->getStartsOn());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeEnumValue('unit', $this->getUnit());
        $writer->writeFloatValue('unitPrice', $this->getUnitPrice());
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
     * Sets the bookingExtraId property value. The bookingExtraId property
     * @param string|null $value Value to set for the bookingExtraId property.
    */
    public function setBookingExtraId(?string $value): void {
        $this->bookingExtraId = $value;
    }

    /**
     * Sets the endsOn property value. The endsOn property
     * @param ExtrasPostRequestBody_endsOn|null $value Value to set for the endsOn property.
    */
    public function setEndsOn(?ExtrasPostRequestBody_endsOn $value): void {
        $this->endsOn = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param int|null $value Value to set for the quantity property.
    */
    public function setQuantity(?int $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the startsOn property value. The startsOn property
     * @param ExtrasPostRequestBody_startsOn|null $value Value to set for the startsOn property.
    */
    public function setStartsOn(?ExtrasPostRequestBody_startsOn $value): void {
        $this->startsOn = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the unit property value. The unit property
     * @param ExtrasPostRequestBody_unit|null $value Value to set for the unit property.
    */
    public function setUnit(?ExtrasPostRequestBody_unit $value): void {
        $this->unit = $value;
    }

    /**
     * Sets the unitPrice property value. The unitPrice property
     * @param float|null $value Value to set for the unitPrice property.
    */
    public function setUnitPrice(?float $value): void {
        $this->unitPrice = $value;
    }

}
