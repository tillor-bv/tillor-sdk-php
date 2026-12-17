<?php

namespace Tillor\Generated\Orgs\Item\Admisol\CustOpenDocs;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustOpenDocsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CustOpenDocsGetResponse_ADMISOL|null $aDMISOL The ADMISOL property
    */
    private ?CustOpenDocsGetResponse_ADMISOL $aDMISOL = null;
    
    /**
     * @var string|null $xml The Xml property
    */
    private ?string $xml = null;
    
    /**
     * Instantiates a new CustOpenDocsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustOpenDocsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustOpenDocsGetResponse {
        return new CustOpenDocsGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the ADMISOL property value. The ADMISOL property
     * @return CustOpenDocsGetResponse_ADMISOL|null
    */
    public function getADMISOL(): ?CustOpenDocsGetResponse_ADMISOL {
        return $this->aDMISOL;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'ADMISOL' => fn(ParseNode $n) => $o->setADMISOL($n->getObjectValue([CustOpenDocsGetResponse_ADMISOL::class, 'createFromDiscriminatorValue'])),
            '?xml' => fn(ParseNode $n) => $o->setXml($n->getStringValue()),
        ];
    }

    /**
     * Gets the ?xml property value. The Xml property
     * @return string|null
    */
    public function getXml(): ?string {
        return $this->xml;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('ADMISOL', $this->getADMISOL());
        $writer->writeStringValue('?xml', $this->getXml());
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
     * Sets the ADMISOL property value. The ADMISOL property
     * @param CustOpenDocsGetResponse_ADMISOL|null $value Value to set for the ADMISOL property.
    */
    public function setADMISOL(?CustOpenDocsGetResponse_ADMISOL $value): void {
        $this->aDMISOL = $value;
    }

    /**
     * Sets the ?xml property value. The Xml property
     * @param string|null $value Value to set for the ?xml property.
    */
    public function setXml(?string $value): void {
        $this->xml = $value;
    }

}
