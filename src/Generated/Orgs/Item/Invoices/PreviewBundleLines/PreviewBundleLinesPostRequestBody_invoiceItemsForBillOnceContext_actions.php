<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_actionType|null $actionType The actionType property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_actionType $actionType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_id|null $id The id property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_id $id = null;
    
    /**
     * Instantiates a new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions {
        return new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions();
    }

    /**
     * Gets the actionType property value. The actionType property
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_actionType|null
    */
    public function getActionType(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_actionType {
        return $this->actionType;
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
            'actionType' => fn(ParseNode $n) => $o->setActionType($n->getEnumValue(PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_actionType::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getObjectValue([PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_id::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_id|null
    */
    public function getId(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_id {
        return $this->id;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('actionType', $this->getActionType());
        $writer->writeObjectValue('id', $this->getId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actionType property value. The actionType property
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_actionType|null $value Value to set for the actionType property.
    */
    public function setActionType(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_actionType $value): void {
        $this->actionType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_id|null $value Value to set for the id property.
    */
    public function setId(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions_id $value): void {
        $this->id = $value;
    }

}
