<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ReservationWithRelations_preferredTerrain_geoJsonMember9_features implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry|null $geometry The geometry property
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry $geometry = null;
    
    /**
     * @var ReservationWithRelations_preferredTerrain_geoJsonMember9_features_id|null $id The id property
    */
    private ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_id $id = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new ReservationWithRelations_preferredTerrain_geoJsonMember9_features and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationWithRelations_preferredTerrain_geoJsonMember9_features {
        return new ReservationWithRelations_preferredTerrain_geoJsonMember9_features();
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
            'geometry' => fn(ParseNode $n) => $o->setGeometry($n->getObjectValue([ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getObjectValue([ReservationWithRelations_preferredTerrain_geoJsonMember9_features_id::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the geometry property value. The geometry property
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry|null
    */
    public function getGeometry(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry {
        return $this->geometry;
    }

    /**
     * Gets the id property value. The id property
     * @return ReservationWithRelations_preferredTerrain_geoJsonMember9_features_id|null
    */
    public function getId(): ?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_id {
        return $this->id;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('geometry', $this->getGeometry());
        $writer->writeObjectValue('id', $this->getId());
        $writer->writeStringValue('type', $this->getType());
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
     * Sets the geometry property value. The geometry property
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry|null $value Value to set for the geometry property.
    */
    public function setGeometry(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_geometry $value): void {
        $this->geometry = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param ReservationWithRelations_preferredTerrain_geoJsonMember9_features_id|null $value Value to set for the id property.
    */
    public function setId(?ReservationWithRelations_preferredTerrain_geoJsonMember9_features_id $value): void {
        $this->id = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
