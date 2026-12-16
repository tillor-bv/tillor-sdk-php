<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationsPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OccupationsPatchRequestBody_customFields|null $customFields The customFields property
    */
    private ?OccupationsPatchRequestBody_customFields $customFields = null;
    
    /**
     * @var OccupationsPatchRequestBody_description|null $description The description property
    */
    private ?OccupationsPatchRequestBody_description $description = null;
    
    /**
     * @var OccupationsPatchRequestBody_extendProductId|null $extendProductId The extendProductId property
    */
    private ?OccupationsPatchRequestBody_extendProductId $extendProductId = null;
    
    /**
     * @var OccupationsPatchRequestBody_invoicedUntil|null $invoicedUntil The invoicedUntil property
    */
    private ?OccupationsPatchRequestBody_invoicedUntil $invoicedUntil = null;
    
    /**
     * @var OccupationsPatchRequestBody_occupationType|null $occupationType The occupationType property
    */
    private ?OccupationsPatchRequestBody_occupationType $occupationType = null;
    
    /**
     * @var OccupationsPatchRequestBody_paidUntil|null $paidUntil The paidUntil property
    */
    private ?OccupationsPatchRequestBody_paidUntil $paidUntil = null;
    
    /**
     * @var OccupationsPatchRequestBody_price|null $price The price property
    */
    private ?OccupationsPatchRequestBody_price $price = null;
    
    /**
     * @var OccupationsPatchRequestBody_rentPeriod|null $rentPeriod The rentPeriod property
    */
    private ?OccupationsPatchRequestBody_rentPeriod $rentPeriod = null;
    
    /**
     * Instantiates a new OccupationsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsPatchRequestBody {
        return new OccupationsPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return OccupationsPatchRequestBody_customFields|null
    */
    public function getCustomFields(): ?OccupationsPatchRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * Gets the description property value. The description property
     * @return OccupationsPatchRequestBody_description|null
    */
    public function getDescription(): ?OccupationsPatchRequestBody_description {
        return $this->description;
    }

    /**
     * Gets the extendProductId property value. The extendProductId property
     * @return OccupationsPatchRequestBody_extendProductId|null
    */
    public function getExtendProductId(): ?OccupationsPatchRequestBody_extendProductId {
        return $this->extendProductId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([OccupationsPatchRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([OccupationsPatchRequestBody_description::class, 'createFromDiscriminatorValue'])),
            'extendProductId' => fn(ParseNode $n) => $o->setExtendProductId($n->getObjectValue([OccupationsPatchRequestBody_extendProductId::class, 'createFromDiscriminatorValue'])),
            'invoicedUntil' => fn(ParseNode $n) => $o->setInvoicedUntil($n->getObjectValue([OccupationsPatchRequestBody_invoicedUntil::class, 'createFromDiscriminatorValue'])),
            'occupationType' => fn(ParseNode $n) => $o->setOccupationType($n->getEnumValue(OccupationsPatchRequestBody_occupationType::class)),
            'paidUntil' => fn(ParseNode $n) => $o->setPaidUntil($n->getObjectValue([OccupationsPatchRequestBody_paidUntil::class, 'createFromDiscriminatorValue'])),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getObjectValue([OccupationsPatchRequestBody_price::class, 'createFromDiscriminatorValue'])),
            'rentPeriod' => fn(ParseNode $n) => $o->setRentPeriod($n->getObjectValue([OccupationsPatchRequestBody_rentPeriod::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoicedUntil property value. The invoicedUntil property
     * @return OccupationsPatchRequestBody_invoicedUntil|null
    */
    public function getInvoicedUntil(): ?OccupationsPatchRequestBody_invoicedUntil {
        return $this->invoicedUntil;
    }

    /**
     * Gets the occupationType property value. The occupationType property
     * @return OccupationsPatchRequestBody_occupationType|null
    */
    public function getOccupationType(): ?OccupationsPatchRequestBody_occupationType {
        return $this->occupationType;
    }

    /**
     * Gets the paidUntil property value. The paidUntil property
     * @return OccupationsPatchRequestBody_paidUntil|null
    */
    public function getPaidUntil(): ?OccupationsPatchRequestBody_paidUntil {
        return $this->paidUntil;
    }

    /**
     * Gets the price property value. The price property
     * @return OccupationsPatchRequestBody_price|null
    */
    public function getPrice(): ?OccupationsPatchRequestBody_price {
        return $this->price;
    }

    /**
     * Gets the rentPeriod property value. The rentPeriod property
     * @return OccupationsPatchRequestBody_rentPeriod|null
    */
    public function getRentPeriod(): ?OccupationsPatchRequestBody_rentPeriod {
        return $this->rentPeriod;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeObjectValue('extendProductId', $this->getExtendProductId());
        $writer->writeObjectValue('invoicedUntil', $this->getInvoicedUntil());
        $writer->writeEnumValue('occupationType', $this->getOccupationType());
        $writer->writeObjectValue('paidUntil', $this->getPaidUntil());
        $writer->writeObjectValue('price', $this->getPrice());
        $writer->writeObjectValue('rentPeriod', $this->getRentPeriod());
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
     * Sets the customFields property value. The customFields property
     * @param OccupationsPatchRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?OccupationsPatchRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param OccupationsPatchRequestBody_description|null $value Value to set for the description property.
    */
    public function setDescription(?OccupationsPatchRequestBody_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the extendProductId property value. The extendProductId property
     * @param OccupationsPatchRequestBody_extendProductId|null $value Value to set for the extendProductId property.
    */
    public function setExtendProductId(?OccupationsPatchRequestBody_extendProductId $value): void {
        $this->extendProductId = $value;
    }

    /**
     * Sets the invoicedUntil property value. The invoicedUntil property
     * @param OccupationsPatchRequestBody_invoicedUntil|null $value Value to set for the invoicedUntil property.
    */
    public function setInvoicedUntil(?OccupationsPatchRequestBody_invoicedUntil $value): void {
        $this->invoicedUntil = $value;
    }

    /**
     * Sets the occupationType property value. The occupationType property
     * @param OccupationsPatchRequestBody_occupationType|null $value Value to set for the occupationType property.
    */
    public function setOccupationType(?OccupationsPatchRequestBody_occupationType $value): void {
        $this->occupationType = $value;
    }

    /**
     * Sets the paidUntil property value. The paidUntil property
     * @param OccupationsPatchRequestBody_paidUntil|null $value Value to set for the paidUntil property.
    */
    public function setPaidUntil(?OccupationsPatchRequestBody_paidUntil $value): void {
        $this->paidUntil = $value;
    }

    /**
     * Sets the price property value. The price property
     * @param OccupationsPatchRequestBody_price|null $value Value to set for the price property.
    */
    public function setPrice(?OccupationsPatchRequestBody_price $value): void {
        $this->price = $value;
    }

    /**
     * Sets the rentPeriod property value. The rentPeriod property
     * @param OccupationsPatchRequestBody_rentPeriod|null $value Value to set for the rentPeriod property.
    */
    public function setRentPeriod(?OccupationsPatchRequestBody_rentPeriod $value): void {
        $this->rentPeriod = $value;
    }

}
