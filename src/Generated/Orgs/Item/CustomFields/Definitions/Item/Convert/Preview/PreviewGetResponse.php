<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item\Convert\Preview;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PreviewGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $converted The converted property
    */
    private ?float $converted = null;
    
    /**
     * @var array<PreviewGetResponse_dependents>|null $dependents The dependents property
    */
    private ?array $dependents = null;
    
    /**
     * @var float|null $failed The failed property
    */
    private ?float $failed = null;
    
    /**
     * @var array<PreviewGetResponse_failures>|null $failures The failures property
    */
    private ?array $failures = null;
    
    /**
     * @var PreviewGetResponse_from|null $from The from property
    */
    private ?PreviewGetResponse_from $from = null;
    
    /**
     * @var array<string>|null $newOptions The newOptions property
    */
    private ?array $newOptions = null;
    
    /**
     * @var PreviewGetResponse_to|null $to The to property
    */
    private ?PreviewGetResponse_to $to = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * @var float|null $unchanged The unchanged property
    */
    private ?float $unchanged = null;
    
    /**
     * Instantiates a new PreviewGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewGetResponse {
        return new PreviewGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the converted property value. The converted property
     * @return float|null
    */
    public function getConverted(): ?float {
        return $this->converted;
    }

    /**
     * Gets the dependents property value. The dependents property
     * @return array<PreviewGetResponse_dependents>|null
    */
    public function getDependents(): ?array {
        return $this->dependents;
    }

    /**
     * Gets the failed property value. The failed property
     * @return float|null
    */
    public function getFailed(): ?float {
        return $this->failed;
    }

    /**
     * Gets the failures property value. The failures property
     * @return array<PreviewGetResponse_failures>|null
    */
    public function getFailures(): ?array {
        return $this->failures;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'converted' => fn(ParseNode $n) => $o->setConverted($n->getFloatValue()),
            'dependents' => fn(ParseNode $n) => $o->setDependents($n->getCollectionOfObjectValues([PreviewGetResponse_dependents::class, 'createFromDiscriminatorValue'])),
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getFloatValue()),
            'failures' => fn(ParseNode $n) => $o->setFailures($n->getCollectionOfObjectValues([PreviewGetResponse_failures::class, 'createFromDiscriminatorValue'])),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getEnumValue(PreviewGetResponse_from::class)),
            'newOptions' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNewOptions($val);
            },
            'to' => fn(ParseNode $n) => $o->setTo($n->getEnumValue(PreviewGetResponse_to::class)),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
            'unchanged' => fn(ParseNode $n) => $o->setUnchanged($n->getFloatValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return PreviewGetResponse_from|null
    */
    public function getFrom(): ?PreviewGetResponse_from {
        return $this->from;
    }

    /**
     * Gets the newOptions property value. The newOptions property
     * @return array<string>|null
    */
    public function getNewOptions(): ?array {
        return $this->newOptions;
    }

    /**
     * Gets the to property value. The to property
     * @return PreviewGetResponse_to|null
    */
    public function getTo(): ?PreviewGetResponse_to {
        return $this->to;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Gets the unchanged property value. The unchanged property
     * @return float|null
    */
    public function getUnchanged(): ?float {
        return $this->unchanged;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('converted', $this->getConverted());
        $writer->writeCollectionOfObjectValues('dependents', $this->getDependents());
        $writer->writeFloatValue('failed', $this->getFailed());
        $writer->writeCollectionOfObjectValues('failures', $this->getFailures());
        $writer->writeEnumValue('from', $this->getFrom());
        $writer->writeCollectionOfPrimitiveValues('newOptions', $this->getNewOptions());
        $writer->writeEnumValue('to', $this->getTo());
        $writer->writeFloatValue('total', $this->getTotal());
        $writer->writeFloatValue('unchanged', $this->getUnchanged());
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
     * Sets the converted property value. The converted property
     * @param float|null $value Value to set for the converted property.
    */
    public function setConverted(?float $value): void {
        $this->converted = $value;
    }

    /**
     * Sets the dependents property value. The dependents property
     * @param array<PreviewGetResponse_dependents>|null $value Value to set for the dependents property.
    */
    public function setDependents(?array $value): void {
        $this->dependents = $value;
    }

    /**
     * Sets the failed property value. The failed property
     * @param float|null $value Value to set for the failed property.
    */
    public function setFailed(?float $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the failures property value. The failures property
     * @param array<PreviewGetResponse_failures>|null $value Value to set for the failures property.
    */
    public function setFailures(?array $value): void {
        $this->failures = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param PreviewGetResponse_from|null $value Value to set for the from property.
    */
    public function setFrom(?PreviewGetResponse_from $value): void {
        $this->from = $value;
    }

    /**
     * Sets the newOptions property value. The newOptions property
     * @param array<string>|null $value Value to set for the newOptions property.
    */
    public function setNewOptions(?array $value): void {
        $this->newOptions = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param PreviewGetResponse_to|null $value Value to set for the to property.
    */
    public function setTo(?PreviewGetResponse_to $value): void {
        $this->to = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

    /**
     * Sets the unchanged property value. The unchanged property
     * @param float|null $value Value to set for the unchanged property.
    */
    public function setUnchanged(?float $value): void {
        $this->unchanged = $value;
    }

}
