<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Defines the states an organization member can work; this is not verification of professional licensing.
*/
class OrganizationMemberStateEligibility implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $allowedStates Allowed state abbreviations when all states is false. An empty list permits no states.
    */
    private ?array $allowedStates = null;
    
    /**
     * @var bool|null $allStates Whether all states are eligible, subject to organization and source restrictions.
    */
    private ?bool $allStates = null;
    
    /**
     * @var array<string>|null $excludedStates Contact-address states this member cannot be assigned or contact, in either eligibility mode.
    */
    private ?array $excludedStates = null;
    
    /**
     * Instantiates a new OrganizationMemberStateEligibility and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationMemberStateEligibility
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationMemberStateEligibility {
        return new OrganizationMemberStateEligibility();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowedStates property value. Allowed state abbreviations when all states is false. An empty list permits no states.
     * @return array<string>|null
    */
    public function getAllowedStates(): ?array {
        return $this->allowedStates;
    }

    /**
     * Gets the allStates property value. Whether all states are eligible, subject to organization and source restrictions.
     * @return bool|null
    */
    public function getAllStates(): ?bool {
        return $this->allStates;
    }

    /**
     * Gets the excludedStates property value. Contact-address states this member cannot be assigned or contact, in either eligibility mode.
     * @return array<string>|null
    */
    public function getExcludedStates(): ?array {
        return $this->excludedStates;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowedStates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAllowedStates($val);
            },
            'allStates' => fn(ParseNode $n) => $o->setAllStates($n->getBooleanValue()),
            'excludedStates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludedStates($val);
            },
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('allowedStates', $this->getAllowedStates());
        $writer->writeBooleanValue('allStates', $this->getAllStates());
        $writer->writeCollectionOfPrimitiveValues('excludedStates', $this->getExcludedStates());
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
     * Sets the allowedStates property value. Allowed state abbreviations when all states is false. An empty list permits no states.
     * @param array<string>|null $value Value to set for the allowedStates property.
    */
    public function setAllowedStates(?array $value): void {
        $this->allowedStates = $value;
    }

    /**
     * Sets the allStates property value. Whether all states are eligible, subject to organization and source restrictions.
     * @param bool|null $value Value to set for the allStates property.
    */
    public function setAllStates(?bool $value): void {
        $this->allStates = $value;
    }

    /**
     * Sets the excludedStates property value. Contact-address states this member cannot be assigned or contact, in either eligibility mode.
     * @param array<string>|null $value Value to set for the excludedStates property.
    */
    public function setExcludedStates(?array $value): void {
        $this->excludedStates = $value;
    }

}
