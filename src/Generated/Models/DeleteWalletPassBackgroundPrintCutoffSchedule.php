<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class DeleteWalletPassBackgroundPrintCutoffSchedule implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<float>|null $friday The friday property
    */
    private ?array $friday = null;
    
    /**
     * @var array<float>|null $monday The monday property
    */
    private ?array $monday = null;
    
    /**
     * @var array<float>|null $saturday The saturday property
    */
    private ?array $saturday = null;
    
    /**
     * @var array<float>|null $sunday The sunday property
    */
    private ?array $sunday = null;
    
    /**
     * @var array<float>|null $thursday The thursday property
    */
    private ?array $thursday = null;
    
    /**
     * @var array<float>|null $tuesday The tuesday property
    */
    private ?array $tuesday = null;
    
    /**
     * @var array<float>|null $wednesday The wednesday property
    */
    private ?array $wednesday = null;
    
    /**
     * Instantiates a new DeleteWalletPassBackgroundPrintCutoffSchedule and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeleteWalletPassBackgroundPrintCutoffSchedule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeleteWalletPassBackgroundPrintCutoffSchedule {
        return new DeleteWalletPassBackgroundPrintCutoffSchedule();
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
            'friday' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setFriday($val);
            },
            'monday' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setMonday($val);
            },
            'saturday' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setSaturday($val);
            },
            'sunday' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setSunday($val);
            },
            'thursday' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setThursday($val);
            },
            'tuesday' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setTuesday($val);
            },
            'wednesday' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('float');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setWednesday($val);
            },
        ];
    }

    /**
     * Gets the friday property value. The friday property
     * @return array<float>|null
    */
    public function getFriday(): ?array {
        return $this->friday;
    }

    /**
     * Gets the monday property value. The monday property
     * @return array<float>|null
    */
    public function getMonday(): ?array {
        return $this->monday;
    }

    /**
     * Gets the saturday property value. The saturday property
     * @return array<float>|null
    */
    public function getSaturday(): ?array {
        return $this->saturday;
    }

    /**
     * Gets the sunday property value. The sunday property
     * @return array<float>|null
    */
    public function getSunday(): ?array {
        return $this->sunday;
    }

    /**
     * Gets the thursday property value. The thursday property
     * @return array<float>|null
    */
    public function getThursday(): ?array {
        return $this->thursday;
    }

    /**
     * Gets the tuesday property value. The tuesday property
     * @return array<float>|null
    */
    public function getTuesday(): ?array {
        return $this->tuesday;
    }

    /**
     * Gets the wednesday property value. The wednesday property
     * @return array<float>|null
    */
    public function getWednesday(): ?array {
        return $this->wednesday;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('friday', $this->getFriday());
        $writer->writeCollectionOfPrimitiveValues('monday', $this->getMonday());
        $writer->writeCollectionOfPrimitiveValues('saturday', $this->getSaturday());
        $writer->writeCollectionOfPrimitiveValues('sunday', $this->getSunday());
        $writer->writeCollectionOfPrimitiveValues('thursday', $this->getThursday());
        $writer->writeCollectionOfPrimitiveValues('tuesday', $this->getTuesday());
        $writer->writeCollectionOfPrimitiveValues('wednesday', $this->getWednesday());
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
     * Sets the friday property value. The friday property
     * @param array<float>|null $value Value to set for the friday property.
    */
    public function setFriday(?array $value): void {
        $this->friday = $value;
    }

    /**
     * Sets the monday property value. The monday property
     * @param array<float>|null $value Value to set for the monday property.
    */
    public function setMonday(?array $value): void {
        $this->monday = $value;
    }

    /**
     * Sets the saturday property value. The saturday property
     * @param array<float>|null $value Value to set for the saturday property.
    */
    public function setSaturday(?array $value): void {
        $this->saturday = $value;
    }

    /**
     * Sets the sunday property value. The sunday property
     * @param array<float>|null $value Value to set for the sunday property.
    */
    public function setSunday(?array $value): void {
        $this->sunday = $value;
    }

    /**
     * Sets the thursday property value. The thursday property
     * @param array<float>|null $value Value to set for the thursday property.
    */
    public function setThursday(?array $value): void {
        $this->thursday = $value;
    }

    /**
     * Sets the tuesday property value. The tuesday property
     * @param array<float>|null $value Value to set for the tuesday property.
    */
    public function setTuesday(?array $value): void {
        $this->tuesday = $value;
    }

    /**
     * Sets the wednesday property value. The wednesday property
     * @param array<float>|null $value Value to set for the wednesday property.
    */
    public function setWednesday(?array $value): void {
        $this->wednesday = $value;
    }

}
