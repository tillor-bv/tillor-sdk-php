<?php

namespace Tillor\Generated\Orgs\Item\TerrainTypes\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;
use Tillor\Generated\Models\AuditLog;
use Tillor\Generated\Models\EventLog;
use Tillor\Generated\Models\Terrain;

class TerrainTypesGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var float|null $basePricePerNight The basePricePerNight property
    */
    private ?float $basePricePerNight = null;
    
    /**
     * @var bool|null $bookableOnline The bookableOnline property
    */
    private ?bool $bookableOnline = null;
    
    /**
     * @var array<TerrainTypesGetResponse_bookingClosures>|null $bookingClosures Only in the response when the request has `include=bookingClosures`.
    */
    private ?array $bookingClosures = null;
    
    /**
     * @var array<TerrainTypesGetResponse_bookingExtras>|null $bookingExtras Only in the response when the request has `include=bookingExtras`.
    */
    private ?array $bookingExtras = null;
    
    /**
     * @var array<TerrainTypesGetResponse_bookingPromoCodes>|null $bookingPromoCodes Only in the response when the request has `include=bookingPromoCodes`.
    */
    private ?array $bookingPromoCodes = null;
    
    /**
     * @var array<TerrainTypesGetResponse_bookingRates>|null $bookingRates Only in the response when the request has `include=bookingRates`.
    */
    private ?array $bookingRates = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<string>|null $imageUrls The imageUrls property
    */
    private ?array $imageUrls = null;
    
    /**
     * @var float|null $includedPersons The includedPersons property
    */
    private ?float $includedPersons = null;
    
    /**
     * @var float|null $maxNights The maxNights property
    */
    private ?float $maxNights = null;
    
    /**
     * @var float|null $maxPersons The maxPersons property
    */
    private ?float $maxPersons = null;
    
    /**
     * @var float|null $minNights The minNights property
    */
    private ?float $minNights = null;
    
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
     * @var float|null $sortOrder The sortOrder property
    */
    private ?float $sortOrder = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var array<Terrain>|null $terrains Only in the response when the request has `include=terrains`.
    */
    private ?array $terrains = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new TerrainTypesGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainTypesGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainTypesGetResponse {
        return new TerrainTypesGetResponse();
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
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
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
     * Gets the bookingClosures property value. Only in the response when the request has `include=bookingClosures`.
     * @return array<TerrainTypesGetResponse_bookingClosures>|null
    */
    public function getBookingClosures(): ?array {
        return $this->bookingClosures;
    }

    /**
     * Gets the bookingExtras property value. Only in the response when the request has `include=bookingExtras`.
     * @return array<TerrainTypesGetResponse_bookingExtras>|null
    */
    public function getBookingExtras(): ?array {
        return $this->bookingExtras;
    }

    /**
     * Gets the bookingPromoCodes property value. Only in the response when the request has `include=bookingPromoCodes`.
     * @return array<TerrainTypesGetResponse_bookingPromoCodes>|null
    */
    public function getBookingPromoCodes(): ?array {
        return $this->bookingPromoCodes;
    }

    /**
     * Gets the bookingRates property value. Only in the response when the request has `include=bookingRates`.
     * @return array<TerrainTypesGetResponse_bookingRates>|null
    */
    public function getBookingRates(): ?array {
        return $this->bookingRates;
    }

    /**
     * Gets the color property value. The color property
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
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
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'basePricePerNight' => fn(ParseNode $n) => $o->setBasePricePerNight($n->getFloatValue()),
            'bookableOnline' => fn(ParseNode $n) => $o->setBookableOnline($n->getBooleanValue()),
            'bookingClosures' => fn(ParseNode $n) => $o->setBookingClosures($n->getCollectionOfObjectValues([TerrainTypesGetResponse_bookingClosures::class, 'createFromDiscriminatorValue'])),
            'bookingExtras' => fn(ParseNode $n) => $o->setBookingExtras($n->getCollectionOfObjectValues([TerrainTypesGetResponse_bookingExtras::class, 'createFromDiscriminatorValue'])),
            'bookingPromoCodes' => fn(ParseNode $n) => $o->setBookingPromoCodes($n->getCollectionOfObjectValues([TerrainTypesGetResponse_bookingPromoCodes::class, 'createFromDiscriminatorValue'])),
            'bookingRates' => fn(ParseNode $n) => $o->setBookingRates($n->getCollectionOfObjectValues([TerrainTypesGetResponse_bookingRates::class, 'createFromDiscriminatorValue'])),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'imageUrls' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setImageUrls($val);
            },
            'includedPersons' => fn(ParseNode $n) => $o->setIncludedPersons($n->getFloatValue()),
            'maxNights' => fn(ParseNode $n) => $o->setMaxNights($n->getFloatValue()),
            'maxPersons' => fn(ParseNode $n) => $o->setMaxPersons($n->getFloatValue()),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'pricePerAdultPerNight' => fn(ParseNode $n) => $o->setPricePerAdultPerNight($n->getFloatValue()),
            'pricePerAnimalPerNight' => fn(ParseNode $n) => $o->setPricePerAnimalPerNight($n->getFloatValue()),
            'pricePerChildPerNight' => fn(ParseNode $n) => $o->setPricePerChildPerNight($n->getFloatValue()),
            'publicDescription' => fn(ParseNode $n) => $o->setPublicDescription($n->getStringValue()),
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getFloatValue()),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'terrains' => fn(ParseNode $n) => $o->setTerrains($n->getCollectionOfObjectValues([Terrain::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * @return float|null
    */
    public function getIncludedPersons(): ?float {
        return $this->includedPersons;
    }

    /**
     * Gets the maxNights property value. The maxNights property
     * @return float|null
    */
    public function getMaxNights(): ?float {
        return $this->maxNights;
    }

    /**
     * Gets the maxPersons property value. The maxPersons property
     * @return float|null
    */
    public function getMaxPersons(): ?float {
        return $this->maxPersons;
    }

    /**
     * Gets the minNights property value. The minNights property
     * @return float|null
    */
    public function getMinNights(): ?float {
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
     * @return float|null
    */
    public function getSortOrder(): ?float {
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
     * Gets the terrains property value. Only in the response when the request has `include=terrains`.
     * @return array<Terrain>|null
    */
    public function getTerrains(): ?array {
        return $this->terrains;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('amenities', $this->getAmenities());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeFloatValue('basePricePerNight', $this->getBasePricePerNight());
        $writer->writeBooleanValue('bookableOnline', $this->getBookableOnline());
        $writer->writeCollectionOfObjectValues('bookingClosures', $this->getBookingClosures());
        $writer->writeCollectionOfObjectValues('bookingExtras', $this->getBookingExtras());
        $writer->writeCollectionOfObjectValues('bookingPromoCodes', $this->getBookingPromoCodes());
        $writer->writeCollectionOfObjectValues('bookingRates', $this->getBookingRates());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfPrimitiveValues('imageUrls', $this->getImageUrls());
        $writer->writeFloatValue('includedPersons', $this->getIncludedPersons());
        $writer->writeFloatValue('maxNights', $this->getMaxNights());
        $writer->writeFloatValue('maxPersons', $this->getMaxPersons());
        $writer->writeFloatValue('minNights', $this->getMinNights());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('pricePerAdultPerNight', $this->getPricePerAdultPerNight());
        $writer->writeFloatValue('pricePerAnimalPerNight', $this->getPricePerAnimalPerNight());
        $writer->writeFloatValue('pricePerChildPerNight', $this->getPricePerChildPerNight());
        $writer->writeStringValue('publicDescription', $this->getPublicDescription());
        $writer->writeFloatValue('sortOrder', $this->getSortOrder());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeCollectionOfObjectValues('terrains', $this->getTerrains());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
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
     * Sets the bookingClosures property value. Only in the response when the request has `include=bookingClosures`.
     * @param array<TerrainTypesGetResponse_bookingClosures>|null $value Value to set for the bookingClosures property.
    */
    public function setBookingClosures(?array $value): void {
        $this->bookingClosures = $value;
    }

    /**
     * Sets the bookingExtras property value. Only in the response when the request has `include=bookingExtras`.
     * @param array<TerrainTypesGetResponse_bookingExtras>|null $value Value to set for the bookingExtras property.
    */
    public function setBookingExtras(?array $value): void {
        $this->bookingExtras = $value;
    }

    /**
     * Sets the bookingPromoCodes property value. Only in the response when the request has `include=bookingPromoCodes`.
     * @param array<TerrainTypesGetResponse_bookingPromoCodes>|null $value Value to set for the bookingPromoCodes property.
    */
    public function setBookingPromoCodes(?array $value): void {
        $this->bookingPromoCodes = $value;
    }

    /**
     * Sets the bookingRates property value. Only in the response when the request has `include=bookingRates`.
     * @param array<TerrainTypesGetResponse_bookingRates>|null $value Value to set for the bookingRates property.
    */
    public function setBookingRates(?array $value): void {
        $this->bookingRates = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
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
     * @param float|null $value Value to set for the includedPersons property.
    */
    public function setIncludedPersons(?float $value): void {
        $this->includedPersons = $value;
    }

    /**
     * Sets the maxNights property value. The maxNights property
     * @param float|null $value Value to set for the maxNights property.
    */
    public function setMaxNights(?float $value): void {
        $this->maxNights = $value;
    }

    /**
     * Sets the maxPersons property value. The maxPersons property
     * @param float|null $value Value to set for the maxPersons property.
    */
    public function setMaxPersons(?float $value): void {
        $this->maxPersons = $value;
    }

    /**
     * Sets the minNights property value. The minNights property
     * @param float|null $value Value to set for the minNights property.
    */
    public function setMinNights(?float $value): void {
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
     * @param float|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?float $value): void {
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
     * Sets the terrains property value. Only in the response when the request has `include=terrains`.
     * @param array<Terrain>|null $value Value to set for the terrains property.
    */
    public function setTerrains(?array $value): void {
        $this->terrains = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
