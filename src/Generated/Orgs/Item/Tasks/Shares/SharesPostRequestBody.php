<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Shares;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SharesPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SharesPostRequestBody_filter|null $filter The filter property
    */
    private ?SharesPostRequestBody_filter $filter = null;
    
    /**
     * @var SharesPostRequestBody_kind|null $kind The kind property
    */
    private ?SharesPostRequestBody_kind $kind = null;
    
    /**
     * @var string|null $viewId The viewId property
    */
    private ?string $viewId = null;
    
    /**
     * Instantiates a new SharesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SharesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SharesPostRequestBody {
        return new SharesPostRequestBody();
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
            'filter' => fn(ParseNode $n) => $o->setFilter($n->getObjectValue([SharesPostRequestBody_filter::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SharesPostRequestBody_kind::class)),
            'viewId' => fn(ParseNode $n) => $o->setViewId($n->getStringValue()),
        ];
    }

    /**
     * Gets the filter property value. The filter property
     * @return SharesPostRequestBody_filter|null
    */
    public function getFilter(): ?SharesPostRequestBody_filter {
        return $this->filter;
    }

    /**
     * Gets the kind property value. The kind property
     * @return SharesPostRequestBody_kind|null
    */
    public function getKind(): ?SharesPostRequestBody_kind {
        return $this->kind;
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
        $writer->writeObjectValue('filter', $this->getFilter());
        $writer->writeEnumValue('kind', $this->getKind());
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
     * Sets the filter property value. The filter property
     * @param SharesPostRequestBody_filter|null $value Value to set for the filter property.
    */
    public function setFilter(?SharesPostRequestBody_filter $value): void {
        $this->filter = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param SharesPostRequestBody_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SharesPostRequestBody_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the viewId property value. The viewId property
     * @param string|null $value Value to set for the viewId property.
    */
    public function setViewId(?string $value): void {
        $this->viewId = $value;
    }

}
