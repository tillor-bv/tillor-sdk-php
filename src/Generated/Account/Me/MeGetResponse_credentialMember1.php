<?php

namespace Tillor\Generated\Account\Me;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class MeGetResponse_credentialMember1 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $method The method property
    */
    private ?string $method = null;
    
    /**
     * @var array<string>|null $organizationIds The organizationIds property
    */
    private ?array $organizationIds = null;
    
    /**
     * @var array<string>|null $scopes The scopes property
    */
    private ?array $scopes = null;
    
    /**
     * Instantiates a new MeGetResponse_credentialMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeGetResponse_credentialMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeGetResponse_credentialMember1 {
        return new MeGetResponse_credentialMember1();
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
            'method' => fn(ParseNode $n) => $o->setMethod($n->getStringValue()),
            'organizationIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOrganizationIds($val);
            },
            'scopes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setScopes($val);
            },
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return string|null
    */
    public function getMethod(): ?string {
        return $this->method;
    }

    /**
     * Gets the organizationIds property value. The organizationIds property
     * @return array<string>|null
    */
    public function getOrganizationIds(): ?array {
        return $this->organizationIds;
    }

    /**
     * Gets the scopes property value. The scopes property
     * @return array<string>|null
    */
    public function getScopes(): ?array {
        return $this->scopes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('method', $this->getMethod());
        $writer->writeCollectionOfPrimitiveValues('organizationIds', $this->getOrganizationIds());
        $writer->writeCollectionOfPrimitiveValues('scopes', $this->getScopes());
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
     * Sets the method property value. The method property
     * @param string|null $value Value to set for the method property.
    */
    public function setMethod(?string $value): void {
        $this->method = $value;
    }

    /**
     * Sets the organizationIds property value. The organizationIds property
     * @param array<string>|null $value Value to set for the organizationIds property.
    */
    public function setOrganizationIds(?array $value): void {
        $this->organizationIds = $value;
    }

    /**
     * Sets the scopes property value. The scopes property
     * @param array<string>|null $value Value to set for the scopes property.
    */
    public function setScopes(?array $value): void {
        $this->scopes = $value;
    }

}
