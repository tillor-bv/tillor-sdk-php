<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PeppolDirectoryEntity implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $additionalInfo The additionalInfo property
    */
    private ?string $additionalInfo = null;
    
    /**
     * @var string|null $countryCode The countryCode property
    */
    private ?string $countryCode = null;
    
    /**
     * @var string|null $geoInfo The geoInfo property
    */
    private ?string $geoInfo = null;
    
    /**
     * @var array<PeppolDirectoryEntity_identifiers>|null $identifiers The identifiers property
    */
    private ?array $identifiers = null;
    
    /**
     * @var array<PeppolDirectoryEntity_name>|null $name The name property
    */
    private ?array $name = null;
    
    /**
     * @var string|null $regDate The regDate property
    */
    private ?string $regDate = null;
    
    /**
     * @var array<string>|null $websites The websites property
    */
    private ?array $websites = null;
    
    /**
     * Instantiates a new PeppolDirectoryEntity and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PeppolDirectoryEntity
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PeppolDirectoryEntity {
        return new PeppolDirectoryEntity();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the additionalInfo property value. The additionalInfo property
     * @return string|null
    */
    public function getAdditionalInfo(): ?string {
        return $this->additionalInfo;
    }

    /**
     * Gets the countryCode property value. The countryCode property
     * @return string|null
    */
    public function getCountryCode(): ?string {
        return $this->countryCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'additionalInfo' => fn(ParseNode $n) => $o->setAdditionalInfo($n->getStringValue()),
            'countryCode' => fn(ParseNode $n) => $o->setCountryCode($n->getStringValue()),
            'geoInfo' => fn(ParseNode $n) => $o->setGeoInfo($n->getStringValue()),
            'identifiers' => fn(ParseNode $n) => $o->setIdentifiers($n->getCollectionOfObjectValues([PeppolDirectoryEntity_identifiers::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getCollectionOfObjectValues([PeppolDirectoryEntity_name::class, 'createFromDiscriminatorValue'])),
            'regDate' => fn(ParseNode $n) => $o->setRegDate($n->getStringValue()),
            'websites' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setWebsites($val);
            },
        ];
    }

    /**
     * Gets the geoInfo property value. The geoInfo property
     * @return string|null
    */
    public function getGeoInfo(): ?string {
        return $this->geoInfo;
    }

    /**
     * Gets the identifiers property value. The identifiers property
     * @return array<PeppolDirectoryEntity_identifiers>|null
    */
    public function getIdentifiers(): ?array {
        return $this->identifiers;
    }

    /**
     * Gets the name property value. The name property
     * @return array<PeppolDirectoryEntity_name>|null
    */
    public function getName(): ?array {
        return $this->name;
    }

    /**
     * Gets the regDate property value. The regDate property
     * @return string|null
    */
    public function getRegDate(): ?string {
        return $this->regDate;
    }

    /**
     * Gets the websites property value. The websites property
     * @return array<string>|null
    */
    public function getWebsites(): ?array {
        return $this->websites;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('additionalInfo', $this->getAdditionalInfo());
        $writer->writeStringValue('countryCode', $this->getCountryCode());
        $writer->writeStringValue('geoInfo', $this->getGeoInfo());
        $writer->writeCollectionOfObjectValues('identifiers', $this->getIdentifiers());
        $writer->writeCollectionOfObjectValues('name', $this->getName());
        $writer->writeStringValue('regDate', $this->getRegDate());
        $writer->writeCollectionOfPrimitiveValues('websites', $this->getWebsites());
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
     * Sets the additionalInfo property value. The additionalInfo property
     * @param string|null $value Value to set for the additionalInfo property.
    */
    public function setAdditionalInfo(?string $value): void {
        $this->additionalInfo = $value;
    }

    /**
     * Sets the countryCode property value. The countryCode property
     * @param string|null $value Value to set for the countryCode property.
    */
    public function setCountryCode(?string $value): void {
        $this->countryCode = $value;
    }

    /**
     * Sets the geoInfo property value. The geoInfo property
     * @param string|null $value Value to set for the geoInfo property.
    */
    public function setGeoInfo(?string $value): void {
        $this->geoInfo = $value;
    }

    /**
     * Sets the identifiers property value. The identifiers property
     * @param array<PeppolDirectoryEntity_identifiers>|null $value Value to set for the identifiers property.
    */
    public function setIdentifiers(?array $value): void {
        $this->identifiers = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param array<PeppolDirectoryEntity_name>|null $value Value to set for the name property.
    */
    public function setName(?array $value): void {
        $this->name = $value;
    }

    /**
     * Sets the regDate property value. The regDate property
     * @param string|null $value Value to set for the regDate property.
    */
    public function setRegDate(?string $value): void {
        $this->regDate = $value;
    }

    /**
     * Sets the websites property value. The websites property
     * @param array<string>|null $value Value to set for the websites property.
    */
    public function setWebsites(?array $value): void {
        $this->websites = $value;
    }

}
