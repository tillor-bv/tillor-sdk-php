<?php

namespace Tillor\Generated\Orgs\Item\AutomationRuns;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AutomationRunsGetResponse_items_inheritedSteps implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $at The at property
    */
    private ?string $at = null;
    
    /**
     * @var string|null $branch The branch property
    */
    private ?string $branch = null;
    
    /**
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var bool|null $forked The forked property
    */
    private ?bool $forked = null;
    
    /**
     * @var array<string>|null $missingVariables The missingVariables property
    */
    private ?array $missingVariables = null;
    
    /**
     * @var string|null $nodeId The nodeId property
    */
    private ?string $nodeId = null;
    
    /**
     * @var AutomationRunsGetResponse_items_inheritedSteps_payload|null $payload The payload property
    */
    private ?AutomationRunsGetResponse_items_inheritedSteps_payload $payload = null;
    
    /**
     * @var array<AutomationRunsGetResponse_items_inheritedSteps_rules>|null $rules The rules property
    */
    private ?array $rules = null;
    
    /**
     * @var AutomationRunsGetResponse_items_inheritedSteps_status|null $status The status property
    */
    private ?AutomationRunsGetResponse_items_inheritedSteps_status $status = null;
    
    /**
     * @var string|null $traceId The traceId property
    */
    private ?string $traceId = null;
    
    /**
     * @var string|null $triggerRunId The triggerRunId property
    */
    private ?string $triggerRunId = null;
    
    /**
     * @var AutomationRunsGetResponse_items_inheritedSteps_type|null $type The type property
    */
    private ?AutomationRunsGetResponse_items_inheritedSteps_type $type = null;
    
    /**
     * @var AutomationRunsGetResponse_items_inheritedSteps_values|null $values The values property
    */
    private ?AutomationRunsGetResponse_items_inheritedSteps_values $values = null;
    
    /**
     * Instantiates a new AutomationRunsGetResponse_items_inheritedSteps and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationRunsGetResponse_items_inheritedSteps
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationRunsGetResponse_items_inheritedSteps {
        return new AutomationRunsGetResponse_items_inheritedSteps();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. The at property
     * @return string|null
    */
    public function getAt(): ?string {
        return $this->at;
    }

    /**
     * Gets the branch property value. The branch property
     * @return string|null
    */
    public function getBranch(): ?string {
        return $this->branch;
    }

    /**
     * Gets the error property value. The error property
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getStringValue()),
            'branch' => fn(ParseNode $n) => $o->setBranch($n->getStringValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'forked' => fn(ParseNode $n) => $o->setForked($n->getBooleanValue()),
            'missingVariables' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setMissingVariables($val);
            },
            'nodeId' => fn(ParseNode $n) => $o->setNodeId($n->getStringValue()),
            'payload' => fn(ParseNode $n) => $o->setPayload($n->getObjectValue([AutomationRunsGetResponse_items_inheritedSteps_payload::class, 'createFromDiscriminatorValue'])),
            'rules' => fn(ParseNode $n) => $o->setRules($n->getCollectionOfObjectValues([AutomationRunsGetResponse_items_inheritedSteps_rules::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AutomationRunsGetResponse_items_inheritedSteps_status::class)),
            'traceId' => fn(ParseNode $n) => $o->setTraceId($n->getStringValue()),
            'triggerRunId' => fn(ParseNode $n) => $o->setTriggerRunId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AutomationRunsGetResponse_items_inheritedSteps_type::class)),
            'values' => fn(ParseNode $n) => $o->setValues($n->getObjectValue([AutomationRunsGetResponse_items_inheritedSteps_values::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the forked property value. The forked property
     * @return bool|null
    */
    public function getForked(): ?bool {
        return $this->forked;
    }

    /**
     * Gets the missingVariables property value. The missingVariables property
     * @return array<string>|null
    */
    public function getMissingVariables(): ?array {
        return $this->missingVariables;
    }

    /**
     * Gets the nodeId property value. The nodeId property
     * @return string|null
    */
    public function getNodeId(): ?string {
        return $this->nodeId;
    }

    /**
     * Gets the payload property value. The payload property
     * @return AutomationRunsGetResponse_items_inheritedSteps_payload|null
    */
    public function getPayload(): ?AutomationRunsGetResponse_items_inheritedSteps_payload {
        return $this->payload;
    }

    /**
     * Gets the rules property value. The rules property
     * @return array<AutomationRunsGetResponse_items_inheritedSteps_rules>|null
    */
    public function getRules(): ?array {
        return $this->rules;
    }

    /**
     * Gets the status property value. The status property
     * @return AutomationRunsGetResponse_items_inheritedSteps_status|null
    */
    public function getStatus(): ?AutomationRunsGetResponse_items_inheritedSteps_status {
        return $this->status;
    }

    /**
     * Gets the traceId property value. The traceId property
     * @return string|null
    */
    public function getTraceId(): ?string {
        return $this->traceId;
    }

    /**
     * Gets the triggerRunId property value. The triggerRunId property
     * @return string|null
    */
    public function getTriggerRunId(): ?string {
        return $this->triggerRunId;
    }

    /**
     * Gets the type property value. The type property
     * @return AutomationRunsGetResponse_items_inheritedSteps_type|null
    */
    public function getType(): ?AutomationRunsGetResponse_items_inheritedSteps_type {
        return $this->type;
    }

    /**
     * Gets the values property value. The values property
     * @return AutomationRunsGetResponse_items_inheritedSteps_values|null
    */
    public function getValues(): ?AutomationRunsGetResponse_items_inheritedSteps_values {
        return $this->values;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('at', $this->getAt());
        $writer->writeStringValue('branch', $this->getBranch());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeBooleanValue('forked', $this->getForked());
        $writer->writeCollectionOfPrimitiveValues('missingVariables', $this->getMissingVariables());
        $writer->writeStringValue('nodeId', $this->getNodeId());
        $writer->writeObjectValue('payload', $this->getPayload());
        $writer->writeCollectionOfObjectValues('rules', $this->getRules());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('traceId', $this->getTraceId());
        $writer->writeStringValue('triggerRunId', $this->getTriggerRunId());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeObjectValue('values', $this->getValues());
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
     * Sets the at property value. The at property
     * @param string|null $value Value to set for the at property.
    */
    public function setAt(?string $value): void {
        $this->at = $value;
    }

    /**
     * Sets the branch property value. The branch property
     * @param string|null $value Value to set for the branch property.
    */
    public function setBranch(?string $value): void {
        $this->branch = $value;
    }

    /**
     * Sets the error property value. The error property
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the forked property value. The forked property
     * @param bool|null $value Value to set for the forked property.
    */
    public function setForked(?bool $value): void {
        $this->forked = $value;
    }

    /**
     * Sets the missingVariables property value. The missingVariables property
     * @param array<string>|null $value Value to set for the missingVariables property.
    */
    public function setMissingVariables(?array $value): void {
        $this->missingVariables = $value;
    }

    /**
     * Sets the nodeId property value. The nodeId property
     * @param string|null $value Value to set for the nodeId property.
    */
    public function setNodeId(?string $value): void {
        $this->nodeId = $value;
    }

    /**
     * Sets the payload property value. The payload property
     * @param AutomationRunsGetResponse_items_inheritedSteps_payload|null $value Value to set for the payload property.
    */
    public function setPayload(?AutomationRunsGetResponse_items_inheritedSteps_payload $value): void {
        $this->payload = $value;
    }

    /**
     * Sets the rules property value. The rules property
     * @param array<AutomationRunsGetResponse_items_inheritedSteps_rules>|null $value Value to set for the rules property.
    */
    public function setRules(?array $value): void {
        $this->rules = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param AutomationRunsGetResponse_items_inheritedSteps_status|null $value Value to set for the status property.
    */
    public function setStatus(?AutomationRunsGetResponse_items_inheritedSteps_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the traceId property value. The traceId property
     * @param string|null $value Value to set for the traceId property.
    */
    public function setTraceId(?string $value): void {
        $this->traceId = $value;
    }

    /**
     * Sets the triggerRunId property value. The triggerRunId property
     * @param string|null $value Value to set for the triggerRunId property.
    */
    public function setTriggerRunId(?string $value): void {
        $this->triggerRunId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AutomationRunsGetResponse_items_inheritedSteps_type|null $value Value to set for the type property.
    */
    public function setType(?AutomationRunsGetResponse_items_inheritedSteps_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the values property value. The values property
     * @param AutomationRunsGetResponse_items_inheritedSteps_values|null $value Value to set for the values property.
    */
    public function setValues(?AutomationRunsGetResponse_items_inheritedSteps_values $value): void {
        $this->values = $value;
    }

}
