<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TerrainsPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $bookable The bookable property
    */
    private ?bool $bookable = null;
    
    /**
     * @var TerrainsPatchRequestBody_customFields|null $customFields The customFields property
    */
    private ?TerrainsPatchRequestBody_customFields $customFields = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var TerrainsPatchRequestBody_geoJson|null $geoJson The geoJson property
    */
    private ?TerrainsPatchRequestBody_geoJson $geoJson = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var TerrainsPatchRequestBody_terrainTypeId|null $terrainTypeId The terrainTypeId property
    */
    private ?TerrainsPatchRequestBody_terrainTypeId $terrainTypeId = null;
    
    /**
     * Instantiates a new TerrainsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsPatchRequestBody {
        return new TerrainsPatchRequestBody();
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
     * Gets the customFields property value. The customFields property
     * @return TerrainsPatchRequestBody_customFields|null
    */
    public function getCustomFields(): ?TerrainsPatchRequestBody_customFields {
        return $this->customFields;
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
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([TerrainsPatchRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'geoJson' => fn(ParseNode $n) => $o->setGeoJson($n->getObjectValue([TerrainsPatchRequestBody_geoJson::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getObjectValue([TerrainsPatchRequestBody_terrainTypeId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the geoJson property value. The geoJson property
     * @return TerrainsPatchRequestBody_geoJson|null
    */
    public function getGeoJson(): ?TerrainsPatchRequestBody_geoJson {
        return $this->geoJson;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return TerrainsPatchRequestBody_terrainTypeId|null
    */
    public function getTerrainTypeId(): ?TerrainsPatchRequestBody_terrainTypeId {
        return $this->terrainTypeId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('bookable', $this->getBookable());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('geoJson', $this->getGeoJson());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('terrainTypeId', $this->getTerrainTypeId());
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
     * Sets the customFields property value. The customFields property
     * @param TerrainsPatchRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?TerrainsPatchRequestBody_customFields $value): void {
        $this->customFields = $value;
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
     * @param TerrainsPatchRequestBody_geoJson|null $value Value to set for the geoJson property.
    */
    public function setGeoJson(?TerrainsPatchRequestBody_geoJson $value): void {
        $this->geoJson = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param TerrainsPatchRequestBody_terrainTypeId|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?TerrainsPatchRequestBody_terrainTypeId $value): void {
        $this->terrainTypeId = $value;
    }

}
