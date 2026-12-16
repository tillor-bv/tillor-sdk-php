<?php

namespace Tillor\Generated\Orgs\Item\Booking\Catalog;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CatalogGetResponse_promoCodes implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_amount|null $amount The amount property
    */
    private ?CatalogGetResponse_promoCodes_amount $amount = null;
    
    /**
     * @var bool|null $appliesToExtras The appliesToExtras property
    */
    private ?bool $appliesToExtras = null;
    
    /**
     * @var bool|null $appliesToTouristTax The appliesToTouristTax property
    */
    private ?bool $appliesToTouristTax = null;
    
    /**
     * @var array<int>|null $checkInWeekdays The checkInWeekdays property
    */
    private ?array $checkInWeekdays = null;
    
    /**
     * @var string|null $code The code property
    */
    private ?string $code = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_description|null $description The description property
    */
    private ?CatalogGetResponse_promoCodes_description $description = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var bool|null $firstBookingOnly The firstBookingOnly property
    */
    private ?bool $firstBookingOnly = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_maxNights|null $maxNights The maxNights property
    */
    private ?CatalogGetResponse_promoCodes_maxNights $maxNights = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_maxUses|null $maxUses The maxUses property
    */
    private ?CatalogGetResponse_promoCodes_maxUses $maxUses = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_maxUsesPerCustomer|null $maxUsesPerCustomer The maxUsesPerCustomer property
    */
    private ?CatalogGetResponse_promoCodes_maxUsesPerCustomer $maxUsesPerCustomer = null;
    
    /**
     * @var int|null $minNights The minNights property
    */
    private ?int $minNights = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_percentage|null $percentage The percentage property
    */
    private ?CatalogGetResponse_promoCodes_percentage $percentage = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_stayFrom|null $stayFrom The stayFrom property
    */
    private ?CatalogGetResponse_promoCodes_stayFrom $stayFrom = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_stayTo|null $stayTo The stayTo property
    */
    private ?CatalogGetResponse_promoCodes_stayTo $stayTo = null;
    
    /**
     * @var array<string>|null $terrainTypeIds The terrainTypeIds property
    */
    private ?array $terrainTypeIds = null;
    
    /**
     * @var int|null $uses The uses property
    */
    private ?int $uses = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_validFrom|null $validFrom The validFrom property
    */
    private ?CatalogGetResponse_promoCodes_validFrom $validFrom = null;
    
    /**
     * @var CatalogGetResponse_promoCodes_validTo|null $validTo The validTo property
    */
    private ?CatalogGetResponse_promoCodes_validTo $validTo = null;
    
    /**
     * Instantiates a new CatalogGetResponse_promoCodes and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CatalogGetResponse_promoCodes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CatalogGetResponse_promoCodes {
        return new CatalogGetResponse_promoCodes();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return CatalogGetResponse_promoCodes_amount|null
    */
    public function getAmount(): ?CatalogGetResponse_promoCodes_amount {
        return $this->amount;
    }

    /**
     * Gets the appliesToExtras property value. The appliesToExtras property
     * @return bool|null
    */
    public function getAppliesToExtras(): ?bool {
        return $this->appliesToExtras;
    }

    /**
     * Gets the appliesToTouristTax property value. The appliesToTouristTax property
     * @return bool|null
    */
    public function getAppliesToTouristTax(): ?bool {
        return $this->appliesToTouristTax;
    }

    /**
     * Gets the checkInWeekdays property value. The checkInWeekdays property
     * @return array<int>|null
    */
    public function getCheckInWeekdays(): ?array {
        return $this->checkInWeekdays;
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
    }

    /**
     * Gets the description property value. The description property
     * @return CatalogGetResponse_promoCodes_description|null
    */
    public function getDescription(): ?CatalogGetResponse_promoCodes_description {
        return $this->description;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getObjectValue([CatalogGetResponse_promoCodes_amount::class, 'createFromDiscriminatorValue'])),
            'appliesToExtras' => fn(ParseNode $n) => $o->setAppliesToExtras($n->getBooleanValue()),
            'appliesToTouristTax' => fn(ParseNode $n) => $o->setAppliesToTouristTax($n->getBooleanValue()),
            'checkInWeekdays' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'int');
                }
                /** @var array<int>|null $val */
                $this->setCheckInWeekdays($val);
            },
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([CatalogGetResponse_promoCodes_description::class, 'createFromDiscriminatorValue'])),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'firstBookingOnly' => fn(ParseNode $n) => $o->setFirstBookingOnly($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'maxNights' => fn(ParseNode $n) => $o->setMaxNights($n->getObjectValue([CatalogGetResponse_promoCodes_maxNights::class, 'createFromDiscriminatorValue'])),
            'maxUses' => fn(ParseNode $n) => $o->setMaxUses($n->getObjectValue([CatalogGetResponse_promoCodes_maxUses::class, 'createFromDiscriminatorValue'])),
            'maxUsesPerCustomer' => fn(ParseNode $n) => $o->setMaxUsesPerCustomer($n->getObjectValue([CatalogGetResponse_promoCodes_maxUsesPerCustomer::class, 'createFromDiscriminatorValue'])),
            'minNights' => fn(ParseNode $n) => $o->setMinNights($n->getIntegerValue()),
            'percentage' => fn(ParseNode $n) => $o->setPercentage($n->getObjectValue([CatalogGetResponse_promoCodes_percentage::class, 'createFromDiscriminatorValue'])),
            'stayFrom' => fn(ParseNode $n) => $o->setStayFrom($n->getObjectValue([CatalogGetResponse_promoCodes_stayFrom::class, 'createFromDiscriminatorValue'])),
            'stayTo' => fn(ParseNode $n) => $o->setStayTo($n->getObjectValue([CatalogGetResponse_promoCodes_stayTo::class, 'createFromDiscriminatorValue'])),
            'terrainTypeIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTerrainTypeIds($val);
            },
            'uses' => fn(ParseNode $n) => $o->setUses($n->getIntegerValue()),
            'validFrom' => fn(ParseNode $n) => $o->setValidFrom($n->getObjectValue([CatalogGetResponse_promoCodes_validFrom::class, 'createFromDiscriminatorValue'])),
            'validTo' => fn(ParseNode $n) => $o->setValidTo($n->getObjectValue([CatalogGetResponse_promoCodes_validTo::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the firstBookingOnly property value. The firstBookingOnly property
     * @return bool|null
    */
    public function getFirstBookingOnly(): ?bool {
        return $this->firstBookingOnly;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the maxNights property value. The maxNights property
     * @return CatalogGetResponse_promoCodes_maxNights|null
    */
    public function getMaxNights(): ?CatalogGetResponse_promoCodes_maxNights {
        return $this->maxNights;
    }

    /**
     * Gets the maxUses property value. The maxUses property
     * @return CatalogGetResponse_promoCodes_maxUses|null
    */
    public function getMaxUses(): ?CatalogGetResponse_promoCodes_maxUses {
        return $this->maxUses;
    }

    /**
     * Gets the maxUsesPerCustomer property value. The maxUsesPerCustomer property
     * @return CatalogGetResponse_promoCodes_maxUsesPerCustomer|null
    */
    public function getMaxUsesPerCustomer(): ?CatalogGetResponse_promoCodes_maxUsesPerCustomer {
        return $this->maxUsesPerCustomer;
    }

    /**
     * Gets the minNights property value. The minNights property
     * @return int|null
    */
    public function getMinNights(): ?int {
        return $this->minNights;
    }

    /**
     * Gets the percentage property value. The percentage property
     * @return CatalogGetResponse_promoCodes_percentage|null
    */
    public function getPercentage(): ?CatalogGetResponse_promoCodes_percentage {
        return $this->percentage;
    }

    /**
     * Gets the stayFrom property value. The stayFrom property
     * @return CatalogGetResponse_promoCodes_stayFrom|null
    */
    public function getStayFrom(): ?CatalogGetResponse_promoCodes_stayFrom {
        return $this->stayFrom;
    }

    /**
     * Gets the stayTo property value. The stayTo property
     * @return CatalogGetResponse_promoCodes_stayTo|null
    */
    public function getStayTo(): ?CatalogGetResponse_promoCodes_stayTo {
        return $this->stayTo;
    }

    /**
     * Gets the terrainTypeIds property value. The terrainTypeIds property
     * @return array<string>|null
    */
    public function getTerrainTypeIds(): ?array {
        return $this->terrainTypeIds;
    }

    /**
     * Gets the uses property value. The uses property
     * @return int|null
    */
    public function getUses(): ?int {
        return $this->uses;
    }

    /**
     * Gets the validFrom property value. The validFrom property
     * @return CatalogGetResponse_promoCodes_validFrom|null
    */
    public function getValidFrom(): ?CatalogGetResponse_promoCodes_validFrom {
        return $this->validFrom;
    }

    /**
     * Gets the validTo property value. The validTo property
     * @return CatalogGetResponse_promoCodes_validTo|null
    */
    public function getValidTo(): ?CatalogGetResponse_promoCodes_validTo {
        return $this->validTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('amount', $this->getAmount());
        $writer->writeBooleanValue('appliesToExtras', $this->getAppliesToExtras());
        $writer->writeBooleanValue('appliesToTouristTax', $this->getAppliesToTouristTax());
        $writer->writeCollectionOfPrimitiveValues('checkInWeekdays', $this->getCheckInWeekdays());
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeBooleanValue('firstBookingOnly', $this->getFirstBookingOnly());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('maxNights', $this->getMaxNights());
        $writer->writeObjectValue('maxUses', $this->getMaxUses());
        $writer->writeObjectValue('maxUsesPerCustomer', $this->getMaxUsesPerCustomer());
        $writer->writeIntegerValue('minNights', $this->getMinNights());
        $writer->writeObjectValue('percentage', $this->getPercentage());
        $writer->writeObjectValue('stayFrom', $this->getStayFrom());
        $writer->writeObjectValue('stayTo', $this->getStayTo());
        $writer->writeCollectionOfPrimitiveValues('terrainTypeIds', $this->getTerrainTypeIds());
        $writer->writeIntegerValue('uses', $this->getUses());
        $writer->writeObjectValue('validFrom', $this->getValidFrom());
        $writer->writeObjectValue('validTo', $this->getValidTo());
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
     * Sets the amount property value. The amount property
     * @param CatalogGetResponse_promoCodes_amount|null $value Value to set for the amount property.
    */
    public function setAmount(?CatalogGetResponse_promoCodes_amount $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the appliesToExtras property value. The appliesToExtras property
     * @param bool|null $value Value to set for the appliesToExtras property.
    */
    public function setAppliesToExtras(?bool $value): void {
        $this->appliesToExtras = $value;
    }

    /**
     * Sets the appliesToTouristTax property value. The appliesToTouristTax property
     * @param bool|null $value Value to set for the appliesToTouristTax property.
    */
    public function setAppliesToTouristTax(?bool $value): void {
        $this->appliesToTouristTax = $value;
    }

    /**
     * Sets the checkInWeekdays property value. The checkInWeekdays property
     * @param array<int>|null $value Value to set for the checkInWeekdays property.
    */
    public function setCheckInWeekdays(?array $value): void {
        $this->checkInWeekdays = $value;
    }

    /**
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param CatalogGetResponse_promoCodes_description|null $value Value to set for the description property.
    */
    public function setDescription(?CatalogGetResponse_promoCodes_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the firstBookingOnly property value. The firstBookingOnly property
     * @param bool|null $value Value to set for the firstBookingOnly property.
    */
    public function setFirstBookingOnly(?bool $value): void {
        $this->firstBookingOnly = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the maxNights property value. The maxNights property
     * @param CatalogGetResponse_promoCodes_maxNights|null $value Value to set for the maxNights property.
    */
    public function setMaxNights(?CatalogGetResponse_promoCodes_maxNights $value): void {
        $this->maxNights = $value;
    }

    /**
     * Sets the maxUses property value. The maxUses property
     * @param CatalogGetResponse_promoCodes_maxUses|null $value Value to set for the maxUses property.
    */
    public function setMaxUses(?CatalogGetResponse_promoCodes_maxUses $value): void {
        $this->maxUses = $value;
    }

    /**
     * Sets the maxUsesPerCustomer property value. The maxUsesPerCustomer property
     * @param CatalogGetResponse_promoCodes_maxUsesPerCustomer|null $value Value to set for the maxUsesPerCustomer property.
    */
    public function setMaxUsesPerCustomer(?CatalogGetResponse_promoCodes_maxUsesPerCustomer $value): void {
        $this->maxUsesPerCustomer = $value;
    }

    /**
     * Sets the minNights property value. The minNights property
     * @param int|null $value Value to set for the minNights property.
    */
    public function setMinNights(?int $value): void {
        $this->minNights = $value;
    }

    /**
     * Sets the percentage property value. The percentage property
     * @param CatalogGetResponse_promoCodes_percentage|null $value Value to set for the percentage property.
    */
    public function setPercentage(?CatalogGetResponse_promoCodes_percentage $value): void {
        $this->percentage = $value;
    }

    /**
     * Sets the stayFrom property value. The stayFrom property
     * @param CatalogGetResponse_promoCodes_stayFrom|null $value Value to set for the stayFrom property.
    */
    public function setStayFrom(?CatalogGetResponse_promoCodes_stayFrom $value): void {
        $this->stayFrom = $value;
    }

    /**
     * Sets the stayTo property value. The stayTo property
     * @param CatalogGetResponse_promoCodes_stayTo|null $value Value to set for the stayTo property.
    */
    public function setStayTo(?CatalogGetResponse_promoCodes_stayTo $value): void {
        $this->stayTo = $value;
    }

    /**
     * Sets the terrainTypeIds property value. The terrainTypeIds property
     * @param array<string>|null $value Value to set for the terrainTypeIds property.
    */
    public function setTerrainTypeIds(?array $value): void {
        $this->terrainTypeIds = $value;
    }

    /**
     * Sets the uses property value. The uses property
     * @param int|null $value Value to set for the uses property.
    */
    public function setUses(?int $value): void {
        $this->uses = $value;
    }

    /**
     * Sets the validFrom property value. The validFrom property
     * @param CatalogGetResponse_promoCodes_validFrom|null $value Value to set for the validFrom property.
    */
    public function setValidFrom(?CatalogGetResponse_promoCodes_validFrom $value): void {
        $this->validFrom = $value;
    }

    /**
     * Sets the validTo property value. The validTo property
     * @param CatalogGetResponse_promoCodes_validTo|null $value Value to set for the validTo property.
    */
    public function setValidTo(?CatalogGetResponse_promoCodes_validTo $value): void {
        $this->validTo = $value;
    }

}
