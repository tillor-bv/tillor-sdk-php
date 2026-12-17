<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CatalogGetResponse_accommodations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $amenities The amenities property
    */
    private ?array $amenities = null;
    
    /**
     * @var float|null $basePricePerNight The basePricePerNight property
    */
    private ?float $basePricePerNight = null;
    
    /**
     * @var bool|null $bookableOnline The bookableOnline property
    */
    private ?bool $bookableOnline = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<string>|null $imageUrls The imageUrls property
    */
    private ?array $imageUrls = null;
    
    /**
     * @var int|null $includedPersons The includedPersons property
    */
    private ?int $includedPersons = null;
    
    /**
     * @var int|null $maxNights The maxNights property
    */
    private ?int $maxNights = null;
    
    /**
     * @var int|null $maxPersons The maxPersons property
    */
    private ?int $maxPersons = null;
    
    /**
     * @var int|null $minNights The minNights property
    */
    private ?int $minNights = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $pricePerAdultPerNight The pricePerAdultPerNight property
    */
    private ?float $pricePerAdultPerNight = null;
    
    /**
     * @var float|null $pricePerAnimalPerNight The pricePerAnimalPerNight property
    */
    private ?float $pricePerAnimalPerNight = null;
    
    /**
     * @var float|null $pricePerChildPerNight The pricePerChildPerNight property
    */
    private ?float $pricePerChildPerNight = null;
    
    /**
     * @var string|null $publicDescription The publicDescription property
    */
    private ?string $publicDescription = null;
    
    /**
     * @var int|null $sortOrder The sortOrder property
    */
    private ?int $sortOrder = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var int|null $unitCount The unitCount property
    */
    private ?int $unitCount = null;
    
    /**
     * Instantiates a new CatalogGetResponse_accommodations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_accommodations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_accommodations {
        return new CatalogGetResponse_accommodations();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amenities property value. The amenities property
     * @return array<string>|null
    */
    public function getAmenities(): ?array {
        return $this->amenities;
    }

    /**
     * Gets the basePricePerNight property value. The basePricePerNight property
     * @return float|null
    */
    public function getBasePricePerNight(): ?float {
        return $this->basePricePerNight;
    }

    /**
     * Gets the bookableOnline property value. The bookableOnline property
     * @return bool|null
    */
    public function getBookableOnline(): ?bool {
        return $this->bookableOnline;
    }

    /**
     * Gets the color property value. The color property
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amenities' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAmenities($val);
            },
            'basePricePerNight' => fn(ParseNode $n) => $o->setBasePricePerNight($n->getFloatValue()),
            'bookableOnline' => fn(ParseNode $n) => $o->setBookableOnline($n->getBooleanValue()),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'imageUrls' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setImageUrls($val);
            },
            'includedPersons' => fn(ParseNode $n) => $o->setIncludedPersons($n->getIntegerValue()),
            'maxNights' => fn(ParseNode $n) => $o->setMaxNights($n->getIntegerValue()),
            'maxPersons' => fn(ParseNode $n) => $o->setMaxPersons($n->getIntegerValue()),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getIntegerValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'pricePerAdultPerNight' => fn(ParseNode $n) => $o->setPricePerAdultPerNight($n->getFloatValue()),
            'pricePerAnimalPerNight' => fn(ParseNode $n) => $o->setPricePerAnimalPerNight($n->getFloatValue()),
            'pricePerChildPerNight' => fn(ParseNode $n) => $o->setPricePerChildPerNight($n->getFloatValue()),
            'publicDescription' => fn(ParseNode $n) => $o->setPublicDescription($n->getStringValue()),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getIntegerValue()),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'unitCount' => fn(ParseNode $n) => $o->setUnitCount($n->getIntegerValue()),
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
     * Gets the imageUrls property value. The imageUrls property
     * @return array<string>|null
    */
    public function getImageUrls(): ?array {
        return $this->imageUrls;
    }

    /**
     * Gets the includedPersons property value. The includedPersons property
     * @return int|null
    */
    public function getIncludedPersons(): ?int {
        return $this->includedPersons;
    }

    /**
     * Gets the maxNights property value. The maxNights property
     * @return int|null
    */
    public function getMaxNights(): ?int {
        return $this->maxNights;
    }

    /**
     * Gets the maxPersons property value. The maxPersons property
     * @return int|null
    */
    public function getMaxPersons(): ?int {
        return $this->maxPersons;
    }

    /**
     * Gets the minNights property value. The minNights property
     * @return int|null
    */
    public function getMinNights(): ?int {
        return $this->minNights;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the pricePerAdultPerNight property value. The pricePerAdultPerNight property
     * @return float|null
    */
    public function getPricePerAdultPerNight(): ?float {
        return $this->pricePerAdultPerNight;
    }

    /**
     * Gets the pricePerAnimalPerNight property value. The pricePerAnimalPerNight property
     * @return float|null
    */
    public function getPricePerAnimalPerNight(): ?float {
        return $this->pricePerAnimalPerNight;
    }

    /**
     * Gets the pricePerChildPerNight property value. The pricePerChildPerNight property
     * @return float|null
    */
    public function getPricePerChildPerNight(): ?float {
        return $this->pricePerChildPerNight;
    }

    /**
     * Gets the publicDescription property value. The publicDescription property
     * @return string|null
    */
    public function getPublicDescription(): ?string {
        return $this->publicDescription;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return int|null
    */
    public function getSortOrder(): ?int {
        return $this->sortOrder;
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the unitCount property value. The unitCount property
     * @return int|null
    */
    public function getUnitCount(): ?int {
        return $this->unitCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('amenities', $this->getAmenities());
        $writer->writeFloatValue('basePricePerNight', $this->getBasePricePerNight());
        $writer->writeBooleanValue('bookableOnline', $this->getBookableOnline());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfPrimitiveValues('imageUrls', $this->getImageUrls());
        $writer->writeIntegerValue('includedPersons', $this->getIncludedPersons());
        $writer->writeIntegerValue('maxNights', $this->getMaxNights());
        $writer->writeIntegerValue('maxPersons', $this->getMaxPersons());
        $writer->writeIntegerValue('minNights', $this->getMinNights());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('pricePerAdultPerNight', $this->getPricePerAdultPerNight());
        $writer->writeFloatValue('pricePerAnimalPerNight', $this->getPricePerAnimalPerNight());
        $writer->writeFloatValue('pricePerChildPerNight', $this->getPricePerChildPerNight());
        $writer->writeStringValue('publicDescription', $this->getPublicDescription());
        $writer->writeIntegerValue('sortOrder', $this->getSortOrder());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeIntegerValue('unitCount', $this->getUnitCount());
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
     * Sets the amenities property value. The amenities property
     * @param array<string>|null $value Value to set for the amenities property.
    */
    public function setAmenities(?array $value): void {
        $this->amenities = $value;
    }

    /**
     * Sets the basePricePerNight property value. The basePricePerNight property
     * @param float|null $value Value to set for the basePricePerNight property.
    */
    public function setBasePricePerNight(?float $value): void {
        $this->basePricePerNight = $value;
    }

    /**
     * Sets the bookableOnline property value. The bookableOnline property
     * @param bool|null $value Value to set for the bookableOnline property.
    */
    public function setBookableOnline(?bool $value): void {
        $this->bookableOnline = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the imageUrls property value. The imageUrls property
     * @param array<string>|null $value Value to set for the imageUrls property.
    */
    public function setImageUrls(?array $value): void {
        $this->imageUrls = $value;
    }

    /**
     * Sets the includedPersons property value. The includedPersons property
     * @param int|null $value Value to set for the includedPersons property.
    */
    public function setIncludedPersons(?int $value): void {
        $this->includedPersons = $value;
    }

    /**
     * Sets the maxNights property value. The maxNights property
     * @param int|null $value Value to set for the maxNights property.
    */
    public function setMaxNights(?int $value): void {
        $this->maxNights = $value;
    }

    /**
     * Sets the maxPersons property value. The maxPersons property
     * @param int|null $value Value to set for the maxPersons property.
    */
    public function setMaxPersons(?int $value): void {
        $this->maxPersons = $value;
    }

    /**
     * Sets the minNights property value. The minNights property
     * @param int|null $value Value to set for the minNights property.
    */
    public function setMinNights(?int $value): void {
        $this->minNights = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the pricePerAdultPerNight property value. The pricePerAdultPerNight property
     * @param float|null $value Value to set for the pricePerAdultPerNight property.
    */
    public function setPricePerAdultPerNight(?float $value): void {
        $this->pricePerAdultPerNight = $value;
    }

    /**
     * Sets the pricePerAnimalPerNight property value. The pricePerAnimalPerNight property
     * @param float|null $value Value to set for the pricePerAnimalPerNight property.
    */
    public function setPricePerAnimalPerNight(?float $value): void {
        $this->pricePerAnimalPerNight = $value;
    }

    /**
     * Sets the pricePerChildPerNight property value. The pricePerChildPerNight property
     * @param float|null $value Value to set for the pricePerChildPerNight property.
    */
    public function setPricePerChildPerNight(?float $value): void {
        $this->pricePerChildPerNight = $value;
    }

    /**
     * Sets the publicDescription property value. The publicDescription property
     * @param string|null $value Value to set for the publicDescription property.
    */
    public function setPublicDescription(?string $value): void {
        $this->publicDescription = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param int|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?int $value): void {
        $this->sortOrder = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the unitCount property value. The unitCount property
     * @param int|null $value Value to set for the unitCount property.
    */
    public function setUnitCount(?int $value): void {
        $this->unitCount = $value;
    }

}
