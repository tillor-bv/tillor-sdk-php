<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=preferredTerrain`.
*/
class ReservationWithRelations_preferredTerrain implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $bookable The bookable property
    */
    private ?bool $bookable = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJson|null $geoJson The geoJson property
    */
    private ?ReservationWithRelations_preferredTerrain_geoJson $geoJson = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $surfaceArea The surfaceArea property
    */
    private ?float $surfaceArea = null;
    
    /**
     * @var string|null $terrainTypeId The terrainTypeId property
    */
    private ?string $terrainTypeId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new ReservationWithRelations_preferredTerrain and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationWithRelations_preferredTerrain
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationWithRelations_preferredTerrain {
        return new ReservationWithRelations_preferredTerrain();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bookable property value. The bookable property
     * @return bool|null
    */
    public function getBookable(): ?bool {
        return $this->bookable;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bookable' => fn(ParseNode $n) => $o->setBookable($n->getBooleanValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'geoJson' => fn(ParseNode $n) => $o->setGeoJson($n->getObjectValue([ReservationWithRelations_preferredTerrain_geoJson::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'surfaceArea' => fn(ParseNode $n) => $o->setSurfaceArea($n->getFloatValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the geoJson property value. The geoJson property
     * @return ReservationWithRelations_preferredTerrain_geoJson|null
    */
    public function getGeoJson(): ?ReservationWithRelations_preferredTerrain_geoJson {
        return $this->geoJson;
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
     * Gets the surfaceArea property value. The surfaceArea property
     * @return float|null
    */
    public function getSurfaceArea(): ?float {
        return $this->surfaceArea;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return string|null
    */
    public function getTerrainTypeId(): ?string {
        return $this->terrainTypeId;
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
        $writer->writeBooleanValue('bookable', $this->getBookable());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('geoJson', $this->getGeoJson());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('surfaceArea', $this->getSurfaceArea());
        $writer->writeStringValue('terrainTypeId', $this->getTerrainTypeId());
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
     * Sets the bookable property value. The bookable property
     * @param bool|null $value Value to set for the bookable property.
    */
    public function setBookable(?bool $value): void {
        $this->bookable = $value;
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
     * Sets the geoJson property value. The geoJson property
     * @param ReservationWithRelations_preferredTerrain_geoJson|null $value Value to set for the geoJson property.
    */
    public function setGeoJson(?ReservationWithRelations_preferredTerrain_geoJson $value): void {
        $this->geoJson = $value;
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
     * Sets the surfaceArea property value. The surfaceArea property
     * @param float|null $value Value to set for the surfaceArea property.
    */
    public function setSurfaceArea(?float $value): void {
        $this->surfaceArea = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param string|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?string $value): void {
        $this->terrainTypeId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the calculatedTariff property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCalculatedTariff(): mixed {
        return $this->additionalData['calculatedTariff'] ?? null;
    }

    /**
     * Sets the calculatedTariff property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the calculatedTariff property.
    */
    public function setCalculatedTariff(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['calculatedTariff'] = $value;
    }

    /**
     * Gets the customFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCustomFields(): mixed {
        return $this->additionalData['customFields'] ?? null;
    }

    /**
     * Sets the customFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the customFields property.
    */
    public function setCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['customFields'] = $value;
    }

    /**
     * Gets the metadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMetadata(): mixed {
        return $this->additionalData['metadata'] ?? null;
    }

    /**
     * Sets the metadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the metadata property.
    */
    public function setMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['metadata'] = $value;
    }

}
