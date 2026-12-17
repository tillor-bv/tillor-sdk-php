<?php

namespace Tillor\Generated\Orgs\Item\Holidays;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class HolidaysGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $endDate The endDate property
    */
    private ?string $endDate = null;
    
    /**
     * @var array<string>|null $groupCodes The groupCodes property
    */
    private ?array $groupCodes = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var bool|null $nationwide The nationwide property
    */
    private ?bool $nationwide = null;
    
    /**
     * @var string|null $startDate The startDate property
    */
    private ?string $startDate = null;
    
    /**
     * @var array<string>|null $subdivisionCodes The subdivisionCodes property
    */
    private ?array $subdivisionCodes = null;
    
    /**
     * @var HolidaysGetResponse_items_type|null $type The type property
    */
    private ?HolidaysGetResponse_items_type $type = null;
    
    /**
     * Instantiates a new HolidaysGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return HolidaysGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): HolidaysGetResponse_items {
        return new HolidaysGetResponse_items();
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
     * @return string|null
    */
    public function getEndDate(): ?string {
        return $this->endDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endDate' => fn(ParseNode $n) => $o->setEndDate($n->getStringValue()),
            'groupCodes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setGroupCodes($val);
            },
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'nationwide' => fn(ParseNode $n) => $o->setNationwide($n->getBooleanValue()),
            'startDate' => fn(ParseNode $n) => $o->setStartDate($n->getStringValue()),
            'subdivisionCodes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSubdivisionCodes($val);
            },
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(HolidaysGetResponse_items_type::class)),
        ];
    }

    /**
     * Gets the groupCodes property value. The groupCodes property
     * @return array<string>|null
    */
    public function getGroupCodes(): ?array {
        return $this->groupCodes;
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
     * Gets the nationwide property value. The nationwide property
     * @return bool|null
    */
    public function getNationwide(): ?bool {
        return $this->nationwide;
    }

    /**
     * Gets the startDate property value. The startDate property
     * @return string|null
    */
    public function getStartDate(): ?string {
        return $this->startDate;
    }

    /**
     * Gets the subdivisionCodes property value. The subdivisionCodes property
     * @return array<string>|null
    */
    public function getSubdivisionCodes(): ?array {
        return $this->subdivisionCodes;
    }

    /**
     * Gets the type property value. The type property
     * @return HolidaysGetResponse_items_type|null
    */
    public function getType(): ?HolidaysGetResponse_items_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('endDate', $this->getEndDate());
        $writer->writeCollectionOfPrimitiveValues('groupCodes', $this->getGroupCodes());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeBooleanValue('nationwide', $this->getNationwide());
        $writer->writeStringValue('startDate', $this->getStartDate());
        $writer->writeCollectionOfPrimitiveValues('subdivisionCodes', $this->getSubdivisionCodes());
        $writer->writeEnumValue('type', $this->getType());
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
     * @param string|null $value Value to set for the endDate property.
    */
    public function setEndDate(?string $value): void {
        $this->endDate = $value;
    }

    /**
     * Sets the groupCodes property value. The groupCodes property
     * @param array<string>|null $value Value to set for the groupCodes property.
    */
    public function setGroupCodes(?array $value): void {
        $this->groupCodes = $value;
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
     * Sets the nationwide property value. The nationwide property
     * @param bool|null $value Value to set for the nationwide property.
    */
    public function setNationwide(?bool $value): void {
        $this->nationwide = $value;
    }

    /**
     * Sets the startDate property value. The startDate property
     * @param string|null $value Value to set for the startDate property.
    */
    public function setStartDate(?string $value): void {
        $this->startDate = $value;
    }

    /**
     * Sets the subdivisionCodes property value. The subdivisionCodes property
     * @param array<string>|null $value Value to set for the subdivisionCodes property.
    */
    public function setSubdivisionCodes(?array $value): void {
        $this->subdivisionCodes = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param HolidaysGetResponse_items_type|null $value Value to set for the type property.
    */
    public function setType(?HolidaysGetResponse_items_type $value): void {
        $this->type = $value;
    }

}
