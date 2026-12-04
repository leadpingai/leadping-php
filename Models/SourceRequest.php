<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Defines the fields clients can send when working with lead source.
*/
class SourceRequest implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $automaticConsentValidation Whether to validate consent certificates during intake. Skipped validation leaves consent unverified.
    */
    private ?bool $automaticConsentValidation = null;
    
    /**
     * @var bool|null $automaticPhoneLookup Whether to look up lead phone numbers during intake. When disabled, lookup is required before calling or texting.
    */
    private ?bool $automaticPhoneLookup = null;
    
    /**
     * @var int|null $dailyLeadLimit Maximum new leads accepted per UTC day. Null means unlimited; zero pauses intake.
    */
    private ?int $dailyLeadLimit = null;
    
    /**
     * @var array<string>|null $defaultTagIds Tag IDs automatically assigned to leads created by this source.
    */
    private ?array $defaultTagIds = null;
    
    /**
     * @var array<string>|null $defaultTagNames Tag names automatically assigned to leads created by this source.
    */
    private ?array $defaultTagNames = null;
    
    /**
     * @var string|null $description Human-readable description that explains this lead source request to API users.
    */
    private ?string $description = null;
    
    /**
     * @var array<string>|null $excludedStates US contact-address states rejected during source intake.
    */
    private ?array $excludedStates = null;
    
    /**
     * @var string|null $name Human-readable source name.
    */
    private ?string $name = null;
    
    /**
     * @var bool|null $normalizeIncomingData Whether to normalize capitalization in incoming lead names and cities.
    */
    private ?bool $normalizeIncomingData = null;
    
    /**
     * @var bool|null $requiresTrustedForm Indicates whether leads from this source must include a TrustedForm or Leadping Consent certificate for consent proof.
    */
    private ?bool $requiresTrustedForm = null;
    
    /**
     * Instantiates a new SourceRequest and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceRequest {
        return new SourceRequest();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the automaticConsentValidation property value. Whether to validate consent certificates during intake. Skipped validation leaves consent unverified.
     * @return bool|null
    */
    public function getAutomaticConsentValidation(): ?bool {
        return $this->automaticConsentValidation;
    }

    /**
     * Gets the automaticPhoneLookup property value. Whether to look up lead phone numbers during intake. When disabled, lookup is required before calling or texting.
     * @return bool|null
    */
    public function getAutomaticPhoneLookup(): ?bool {
        return $this->automaticPhoneLookup;
    }

    /**
     * Gets the dailyLeadLimit property value. Maximum new leads accepted per UTC day. Null means unlimited; zero pauses intake.
     * @return int|null
    */
    public function getDailyLeadLimit(): ?int {
        return $this->dailyLeadLimit;
    }

    /**
     * Gets the defaultTagIds property value. Tag IDs automatically assigned to leads created by this source.
     * @return array<string>|null
    */
    public function getDefaultTagIds(): ?array {
        return $this->defaultTagIds;
    }

    /**
     * Gets the defaultTagNames property value. Tag names automatically assigned to leads created by this source.
     * @return array<string>|null
    */
    public function getDefaultTagNames(): ?array {
        return $this->defaultTagNames;
    }

    /**
     * Gets the description property value. Human-readable description that explains this lead source request to API users.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the excludedStates property value. US contact-address states rejected during source intake.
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
            'automaticConsentValidation' => fn(ParseNode $n) => $o->setAutomaticConsentValidation($n->getBooleanValue()),
            'automaticPhoneLookup' => fn(ParseNode $n) => $o->setAutomaticPhoneLookup($n->getBooleanValue()),
            'dailyLeadLimit' => fn(ParseNode $n) => $o->setDailyLeadLimit($n->getIntegerValue()),
            'defaultTagIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setDefaultTagIds($val);
            },
            'defaultTagNames' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setDefaultTagNames($val);
            },
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'excludedStates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludedStates($val);
            },
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'normalizeIncomingData' => fn(ParseNode $n) => $o->setNormalizeIncomingData($n->getBooleanValue()),
            'requiresTrustedForm' => fn(ParseNode $n) => $o->setRequiresTrustedForm($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the name property value. Human-readable source name.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the normalizeIncomingData property value. Whether to normalize capitalization in incoming lead names and cities.
     * @return bool|null
    */
    public function getNormalizeIncomingData(): ?bool {
        return $this->normalizeIncomingData;
    }

    /**
     * Gets the requiresTrustedForm property value. Indicates whether leads from this source must include a TrustedForm or Leadping Consent certificate for consent proof.
     * @return bool|null
    */
    public function getRequiresTrustedForm(): ?bool {
        return $this->requiresTrustedForm;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('automaticConsentValidation', $this->getAutomaticConsentValidation());
        $writer->writeBooleanValue('automaticPhoneLookup', $this->getAutomaticPhoneLookup());
        $writer->writeIntegerValue('dailyLeadLimit', $this->getDailyLeadLimit());
        $writer->writeCollectionOfPrimitiveValues('defaultTagIds', $this->getDefaultTagIds());
        $writer->writeCollectionOfPrimitiveValues('defaultTagNames', $this->getDefaultTagNames());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfPrimitiveValues('excludedStates', $this->getExcludedStates());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeBooleanValue('normalizeIncomingData', $this->getNormalizeIncomingData());
        $writer->writeBooleanValue('requiresTrustedForm', $this->getRequiresTrustedForm());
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
     * Sets the automaticConsentValidation property value. Whether to validate consent certificates during intake. Skipped validation leaves consent unverified.
     * @param bool|null $value Value to set for the automaticConsentValidation property.
    */
    public function setAutomaticConsentValidation(?bool $value): void {
        $this->automaticConsentValidation = $value;
    }

    /**
     * Sets the automaticPhoneLookup property value. Whether to look up lead phone numbers during intake. When disabled, lookup is required before calling or texting.
     * @param bool|null $value Value to set for the automaticPhoneLookup property.
    */
    public function setAutomaticPhoneLookup(?bool $value): void {
        $this->automaticPhoneLookup = $value;
    }

    /**
     * Sets the dailyLeadLimit property value. Maximum new leads accepted per UTC day. Null means unlimited; zero pauses intake.
     * @param int|null $value Value to set for the dailyLeadLimit property.
    */
    public function setDailyLeadLimit(?int $value): void {
        $this->dailyLeadLimit = $value;
    }

    /**
     * Sets the defaultTagIds property value. Tag IDs automatically assigned to leads created by this source.
     * @param array<string>|null $value Value to set for the defaultTagIds property.
    */
    public function setDefaultTagIds(?array $value): void {
        $this->defaultTagIds = $value;
    }

    /**
     * Sets the defaultTagNames property value. Tag names automatically assigned to leads created by this source.
     * @param array<string>|null $value Value to set for the defaultTagNames property.
    */
    public function setDefaultTagNames(?array $value): void {
        $this->defaultTagNames = $value;
    }

    /**
     * Sets the description property value. Human-readable description that explains this lead source request to API users.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the excludedStates property value. US contact-address states rejected during source intake.
     * @param array<string>|null $value Value to set for the excludedStates property.
    */
    public function setExcludedStates(?array $value): void {
        $this->excludedStates = $value;
    }

    /**
     * Sets the name property value. Human-readable source name.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the normalizeIncomingData property value. Whether to normalize capitalization in incoming lead names and cities.
     * @param bool|null $value Value to set for the normalizeIncomingData property.
    */
    public function setNormalizeIncomingData(?bool $value): void {
        $this->normalizeIncomingData = $value;
    }

    /**
     * Sets the requiresTrustedForm property value. Indicates whether leads from this source must include a TrustedForm or Leadping Consent certificate for consent proof.
     * @param bool|null $value Value to set for the requiresTrustedForm property.
    */
    public function setRequiresTrustedForm(?bool $value): void {
        $this->requiresTrustedForm = $value;
    }

}
