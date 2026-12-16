<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Move;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class MovePostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $assigneeId The assigneeId property
    */
    private ?string $assigneeId = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var MovePostRequestBody_fromGroupValue|null $fromGroupValue The fromGroupValue property
    */
    private ?MovePostRequestBody_fromGroupValue $fromGroupValue = null;
    
    /**
     * @var MovePostRequestBody_groupBy|null $groupBy The groupBy property
    */
    private ?MovePostRequestBody_groupBy $groupBy = null;
    
    /**
     * @var MovePostRequestBody_groupValue|null $groupValue The groupValue property
    */
    private ?MovePostRequestBody_groupValue $groupValue = null;
    
    /**
     * @var MovePostRequestBody_laneId|null $laneId The laneId property
    */
    private ?MovePostRequestBody_laneId $laneId = null;
    
    /**
     * @var array<string>|null $orderedIds The orderedIds property
    */
    private ?array $orderedIds = null;
    
    /**
     * @var int|null $sortOrder The sortOrder property
    */
    private ?int $sortOrder = null;
    
    /**
     * @var string|null $viewId The viewId property
    */
    private ?string $viewId = null;
    
    /**
     * Instantiates a new MovePostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setGroupBy(new MovePostRequestBody_groupBy('NONE'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MovePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MovePostRequestBody {
        return new MovePostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assigneeId property value. The assigneeId property
     * @return string|null
    */
    public function getAssigneeId(): ?string {
        return $this->assigneeId;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'assigneeId' => fn(ParseNode $n) => $o->setAssigneeId($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'fromGroupValue' => fn(ParseNode $n) => $o->setFromGroupValue($n->getObjectValue([MovePostRequestBody_fromGroupValue::class, 'createFromDiscriminatorValue'])),
            'groupBy' => fn(ParseNode $n) => $o->setGroupBy($n->getEnumValue(MovePostRequestBody_groupBy::class)),
            'groupValue' => fn(ParseNode $n) => $o->setGroupValue($n->getObjectValue([MovePostRequestBody_groupValue::class, 'createFromDiscriminatorValue'])),
            'laneId' => fn(ParseNode $n) => $o->setLaneId($n->getObjectValue([MovePostRequestBody_laneId::class, 'createFromDiscriminatorValue'])),
            'orderedIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOrderedIds($val);
            },
            'sortOrder' => fn(ParseNode $n) => $o->setSortOrder($n->getIntegerValue()),
            'viewId' => fn(ParseNode $n) => $o->setViewId($n->getStringValue()),
        ];
    }

    /**
     * Gets the fromGroupValue property value. The fromGroupValue property
     * @return MovePostRequestBody_fromGroupValue|null
    */
    public function getFromGroupValue(): ?MovePostRequestBody_fromGroupValue {
        return $this->fromGroupValue;
    }

    /**
     * Gets the groupBy property value. The groupBy property
     * @return MovePostRequestBody_groupBy|null
    */
    public function getGroupBy(): ?MovePostRequestBody_groupBy {
        return $this->groupBy;
    }

    /**
     * Gets the groupValue property value. The groupValue property
     * @return MovePostRequestBody_groupValue|null
    */
    public function getGroupValue(): ?MovePostRequestBody_groupValue {
        return $this->groupValue;
    }

    /**
     * Gets the laneId property value. The laneId property
     * @return MovePostRequestBody_laneId|null
    */
    public function getLaneId(): ?MovePostRequestBody_laneId {
        return $this->laneId;
    }

    /**
     * Gets the orderedIds property value. The orderedIds property
     * @return array<string>|null
    */
    public function getOrderedIds(): ?array {
        return $this->orderedIds;
    }

    /**
     * Gets the sortOrder property value. The sortOrder property
     * @return int|null
    */
    public function getSortOrder(): ?int {
        return $this->sortOrder;
    }

    /**
     * Gets the viewId property value. The viewId property
     * @return string|null
    */
    public function getViewId(): ?string {
        return $this->viewId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('assigneeId', $this->getAssigneeId());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('fromGroupValue', $this->getFromGroupValue());
        $writer->writeEnumValue('groupBy', $this->getGroupBy());
        $writer->writeObjectValue('groupValue', $this->getGroupValue());
        $writer->writeObjectValue('laneId', $this->getLaneId());
        $writer->writeCollectionOfPrimitiveValues('orderedIds', $this->getOrderedIds());
        $writer->writeIntegerValue('sortOrder', $this->getSortOrder());
        $writer->writeStringValue('viewId', $this->getViewId());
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
     * Sets the assigneeId property value. The assigneeId property
     * @param string|null $value Value to set for the assigneeId property.
    */
    public function setAssigneeId(?string $value): void {
        $this->assigneeId = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the fromGroupValue property value. The fromGroupValue property
     * @param MovePostRequestBody_fromGroupValue|null $value Value to set for the fromGroupValue property.
    */
    public function setFromGroupValue(?MovePostRequestBody_fromGroupValue $value): void {
        $this->fromGroupValue = $value;
    }

    /**
     * Sets the groupBy property value. The groupBy property
     * @param MovePostRequestBody_groupBy|null $value Value to set for the groupBy property.
    */
    public function setGroupBy(?MovePostRequestBody_groupBy $value): void {
        $this->groupBy = $value;
    }

    /**
     * Sets the groupValue property value. The groupValue property
     * @param MovePostRequestBody_groupValue|null $value Value to set for the groupValue property.
    */
    public function setGroupValue(?MovePostRequestBody_groupValue $value): void {
        $this->groupValue = $value;
    }

    /**
     * Sets the laneId property value. The laneId property
     * @param MovePostRequestBody_laneId|null $value Value to set for the laneId property.
    */
    public function setLaneId(?MovePostRequestBody_laneId $value): void {
        $this->laneId = $value;
    }

    /**
     * Sets the orderedIds property value. The orderedIds property
     * @param array<string>|null $value Value to set for the orderedIds property.
    */
    public function setOrderedIds(?array $value): void {
        $this->orderedIds = $value;
    }

    /**
     * Sets the sortOrder property value. The sortOrder property
     * @param int|null $value Value to set for the sortOrder property.
    */
    public function setSortOrder(?int $value): void {
        $this->sortOrder = $value;
    }

    /**
     * Sets the viewId property value. The viewId property
     * @param string|null $value Value to set for the viewId property.
    */
    public function setViewId(?string $value): void {
        $this->viewId = $value;
    }

}
