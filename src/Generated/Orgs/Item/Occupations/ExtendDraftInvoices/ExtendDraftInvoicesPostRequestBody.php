<?php

namespace Tillor\Generated\Orgs\Item\Occupations\ExtendDraftInvoices;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ExtendDraftInvoicesPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $includeConsumption The includeConsumption property
    */
    private ?bool $includeConsumption = null;
    
    /**
     * @var array<string>|null $occupationIds The occupationIds property
    */
    private ?array $occupationIds = null;
    
    /**
     * Instantiates a new ExtendDraftInvoicesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIncludeConsumption(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExtendDraftInvoicesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExtendDraftInvoicesPostRequestBody {
        return new ExtendDraftInvoicesPostRequestBody();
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
            'includeConsumption' => fn(ParseNode $n) => $o->setIncludeConsumption($n->getBooleanValue()),
            'occupationIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOccupationIds($val);
            },
        ];
    }

    /**
     * Gets the includeConsumption property value. The includeConsumption property
     * @return bool|null
    */
    public function getIncludeConsumption(): ?bool {
        return $this->includeConsumption;
    }

    /**
     * Gets the occupationIds property value. The occupationIds property
     * @return array<string>|null
    */
    public function getOccupationIds(): ?array {
        return $this->occupationIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('includeConsumption', $this->getIncludeConsumption());
        $writer->writeCollectionOfPrimitiveValues('occupationIds', $this->getOccupationIds());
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
     * Sets the includeConsumption property value. The includeConsumption property
     * @param bool|null $value Value to set for the includeConsumption property.
    */
    public function setIncludeConsumption(?bool $value): void {
        $this->includeConsumption = $value;
    }

    /**
     * Sets the occupationIds property value. The occupationIds property
     * @param array<string>|null $value Value to set for the occupationIds property.
    */
    public function setOccupationIds(?array $value): void {
        $this->occupationIds = $value;
    }

}
