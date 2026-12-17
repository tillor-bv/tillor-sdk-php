<?php

namespace Tillor\Generated\Orgs\Item\Admisol\CustOpenDocs;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustOpenDocsGetResponse_ADMISOL implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<CustOpenDocsGetResponse_ADMISOL_DOC>|null $dOC The DOC property
    */
    private ?array $dOC = null;
    
    /**
     * Instantiates a new CustOpenDocsGetResponse_ADMISOL and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustOpenDocsGetResponse_ADMISOL
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustOpenDocsGetResponse_ADMISOL {
        return new CustOpenDocsGetResponse_ADMISOL();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the DOC property value. The DOC property
     * @return array<CustOpenDocsGetResponse_ADMISOL_DOC>|null
    */
    public function getDOC(): ?array {
        return $this->dOC;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'DOC' => fn(ParseNode $n) => $o->setDOC($n->getCollectionOfObjectValues([CustOpenDocsGetResponse_ADMISOL_DOC::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('DOC', $this->getDOC());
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
     * Sets the DOC property value. The DOC property
     * @param array<CustOpenDocsGetResponse_ADMISOL_DOC>|null $value Value to set for the DOC property.
    */
    public function setDOC(?array $value): void {
        $this->dOC = $value;
    }

}
