<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Selected-period intake and conversions attributed to one configured source.
*/
class SourceMetricsRow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $converted Converted.
    */
    private ?int $converted = null;
    
    /**
     * @var int|null $errors Errors.
    */
    private ?int $errors = null;
    
    /**
     * @var int|null $leads Leads.
    */
    private ?int $leads = null;
    
    /**
     * @var string|null $name Name for the lead metrics row.
    */
    private ?string $name = null;
    
    /**
     * @var CustomerLeadOutcomes|null $outcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $outcomes = null;
    
    /**
     * @var CustomerLeadOutcomes|null $previousOutcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $previousOutcomes = null;
    
    /**
     * @var string|null $sourceId Identifier of the source.
    */
    private ?string $sourceId = null;
    
    /**
     * Instantiates a new SourceMetricsRow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceMetricsRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceMetricsRow {
        return new SourceMetricsRow();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the converted property value. Converted.
     * @return int|null
    */
    public function getConverted(): ?int {
        return $this->converted;
    }

    /**
     * Gets the errors property value. Errors.
     * @return int|null
    */
    public function getErrors(): ?int {
        return $this->errors;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'converted' => fn(ParseNode $n) => $o->setConverted($n->getIntegerValue()),
            'errors' => fn(ParseNode $n) => $o->setErrors($n->getIntegerValue()),
            'leads' => fn(ParseNode $n) => $o->setLeads($n->getIntegerValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'outcomes' => fn(ParseNode $n) => $o->setOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'previousOutcomes' => fn(ParseNode $n) => $o->setPreviousOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'sourceId' => fn(ParseNode $n) => $o->setSourceId($n->getStringValue()),
        ];
    }

    /**
     * Gets the leads property value. Leads.
     * @return int|null
    */
    public function getLeads(): ?int {
        return $this->leads;
    }

    /**
     * Gets the name property value. Name for the lead metrics row.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the outcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @return CustomerLeadOutcomes|null
    */
    public function getOutcomes(): ?CustomerLeadOutcomes {
        return $this->outcomes;
    }

    /**
     * Gets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @return CustomerLeadOutcomes|null
    */
    public function getPreviousOutcomes(): ?CustomerLeadOutcomes {
        return $this->previousOutcomes;
    }

    /**
     * Gets the sourceId property value. Identifier of the source.
     * @return string|null
    */
    public function getSourceId(): ?string {
        return $this->sourceId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('converted', $this->getConverted());
        $writer->writeIntegerValue('errors', $this->getErrors());
        $writer->writeIntegerValue('leads', $this->getLeads());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('outcomes', $this->getOutcomes());
        $writer->writeObjectValue('previousOutcomes', $this->getPreviousOutcomes());
        $writer->writeStringValue('sourceId', $this->getSourceId());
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
     * Sets the converted property value. Converted.
     * @param int|null $value Value to set for the converted property.
    */
    public function setConverted(?int $value): void {
        $this->converted = $value;
    }

    /**
     * Sets the errors property value. Errors.
     * @param int|null $value Value to set for the errors property.
    */
    public function setErrors(?int $value): void {
        $this->errors = $value;
    }

    /**
     * Sets the leads property value. Leads.
     * @param int|null $value Value to set for the leads property.
    */
    public function setLeads(?int $value): void {
        $this->leads = $value;
    }

    /**
     * Sets the name property value. Name for the lead metrics row.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the outcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @param CustomerLeadOutcomes|null $value Value to set for the outcomes property.
    */
    public function setOutcomes(?CustomerLeadOutcomes $value): void {
        $this->outcomes = $value;
    }

    /**
     * Sets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @param CustomerLeadOutcomes|null $value Value to set for the previousOutcomes property.
    */
    public function setPreviousOutcomes(?CustomerLeadOutcomes $value): void {
        $this->previousOutcomes = $value;
    }

    /**
     * Sets the sourceId property value. Identifier of the source.
     * @param string|null $value Value to set for the sourceId property.
    */
    public function setSourceId(?string $value): void {
        $this->sourceId = $value;
    }

}
