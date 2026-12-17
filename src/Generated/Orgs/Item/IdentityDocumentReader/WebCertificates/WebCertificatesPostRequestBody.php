<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader\WebCertificates;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class WebCertificatesPostRequestBody implements Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string>|null $hosts The hosts property
    */
    private ?array $hosts = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WebCertificatesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WebCertificatesPostRequestBody {
        return new WebCertificatesPostRequestBody();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'hosts' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setHosts($val);
            },
        ];
    }

    /**
     * Gets the hosts property value. The hosts property
     * @return array<string>|null
    */
    public function getHosts(): ?array {
        return $this->hosts;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('hosts', $this->getHosts());
    }

    /**
     * Sets the hosts property value. The hosts property
     * @param array<string>|null $value Value to set for the hosts property.
    */
    public function setHosts(?array $value): void {
        $this->hosts = $value;
    }

}
