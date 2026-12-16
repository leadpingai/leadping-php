<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Lead outcomes and channel activity for the selected organization or source.
*/
class MetricsDashboardResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CustomerAutomationHealth|null $automationHealth Summarizes automation coverage, execution success, failures, and workflows requiring organization attention.
    */
    private ?CustomerAutomationHealth $automationHealth = null;
    
    /**
     * @var array<AutomationMetricsRow>|null $automationMetrics Lead cohorts grouped by automation run during each intake period.
    */
    private ?array $automationMetrics = null;
    
    /**
     * @var CustomerCommunicationUsage|null $communicationUsage Aggregates an organization's SMS, MMS, and calling activity, delivery outcomes, and billable usage over time.
    */
    private ?CustomerCommunicationUsage $communicationUsage = null;
    
    /**
     * @var bool|null $includesDemoData Whether the report includes demo data, subject to the current display preference.
    */
    private ?bool $includesDemoData = null;
    
    /**
     * @var CustomerLeadOutcomes|null $leadOutcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $leadOutcomes = null;
    
    /**
     * @var CustomerLeadTrend|null $leadTrend Measures lead creation, qualification, and conversion activity within one reporting time bucket.
    */
    private ?CustomerLeadTrend $leadTrend = null;
    
    /**
     * @var CustomerLeadOutcomes|null $previousOutcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $previousOutcomes = null;
    
    /**
     * @var string|null $sourceName Name of the source when the report covers a single source.
    */
    private ?string $sourceName = null;
    
    /**
     * Instantiates a new MetricsDashboardResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetricsDashboardResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetricsDashboardResponse {
        return new MetricsDashboardResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the automationHealth property value. Summarizes automation coverage, execution success, failures, and workflows requiring organization attention.
     * @return CustomerAutomationHealth|null
    */
    public function getAutomationHealth(): ?CustomerAutomationHealth {
        return $this->automationHealth;
    }

    /**
     * Gets the automationMetrics property value. Lead cohorts grouped by automation run during each intake period.
     * @return array<AutomationMetricsRow>|null
    */
    public function getAutomationMetrics(): ?array {
        return $this->automationMetrics;
    }

    /**
     * Gets the communicationUsage property value. Aggregates an organization's SMS, MMS, and calling activity, delivery outcomes, and billable usage over time.
     * @return CustomerCommunicationUsage|null
    */
    public function getCommunicationUsage(): ?CustomerCommunicationUsage {
        return $this->communicationUsage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'automationHealth' => fn(ParseNode $n) => $o->setAutomationHealth($n->getObjectValue([CustomerAutomationHealth::class, 'createFromDiscriminatorValue'])),
            'automationMetrics' => fn(ParseNode $n) => $o->setAutomationMetrics($n->getCollectionOfObjectValues([AutomationMetricsRow::class, 'createFromDiscriminatorValue'])),
            'communicationUsage' => fn(ParseNode $n) => $o->setCommunicationUsage($n->getObjectValue([CustomerCommunicationUsage::class, 'createFromDiscriminatorValue'])),
            'includesDemoData' => fn(ParseNode $n) => $o->setIncludesDemoData($n->getBooleanValue()),
            'leadOutcomes' => fn(ParseNode $n) => $o->setLeadOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'leadTrend' => fn(ParseNode $n) => $o->setLeadTrend($n->getObjectValue([CustomerLeadTrend::class, 'createFromDiscriminatorValue'])),
            'previousOutcomes' => fn(ParseNode $n) => $o->setPreviousOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'sourceName' => fn(ParseNode $n) => $o->setSourceName($n->getStringValue()),
        ];
    }

    /**
     * Gets the includesDemoData property value. Whether the report includes demo data, subject to the current display preference.
     * @return bool|null
    */
    public function getIncludesDemoData(): ?bool {
        return $this->includesDemoData;
    }

    /**
     * Gets the leadOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @return CustomerLeadOutcomes|null
    */
    public function getLeadOutcomes(): ?CustomerLeadOutcomes {
        return $this->leadOutcomes;
    }

    /**
     * Gets the leadTrend property value. Measures lead creation, qualification, and conversion activity within one reporting time bucket.
     * @return CustomerLeadTrend|null
    */
    public function getLeadTrend(): ?CustomerLeadTrend {
        return $this->leadTrend;
    }

    /**
     * Gets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @return CustomerLeadOutcomes|null
    */
    public function getPreviousOutcomes(): ?CustomerLeadOutcomes {
        return $this->previousOutcomes;
    }

    /**
     * Gets the sourceName property value. Name of the source when the report covers a single source.
     * @return string|null
    */
    public function getSourceName(): ?string {
        return $this->sourceName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('automationHealth', $this->getAutomationHealth());
        $writer->writeCollectionOfObjectValues('automationMetrics', $this->getAutomationMetrics());
        $writer->writeObjectValue('communicationUsage', $this->getCommunicationUsage());
        $writer->writeBooleanValue('includesDemoData', $this->getIncludesDemoData());
        $writer->writeObjectValue('leadOutcomes', $this->getLeadOutcomes());
        $writer->writeObjectValue('leadTrend', $this->getLeadTrend());
        $writer->writeObjectValue('previousOutcomes', $this->getPreviousOutcomes());
        $writer->writeStringValue('sourceName', $this->getSourceName());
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
     * Sets the automationHealth property value. Summarizes automation coverage, execution success, failures, and workflows requiring organization attention.
     * @param CustomerAutomationHealth|null $value Value to set for the automationHealth property.
    */
    public function setAutomationHealth(?CustomerAutomationHealth $value): void {
        $this->automationHealth = $value;
    }

    /**
     * Sets the automationMetrics property value. Lead cohorts grouped by automation run during each intake period.
     * @param array<AutomationMetricsRow>|null $value Value to set for the automationMetrics property.
    */
    public function setAutomationMetrics(?array $value): void {
        $this->automationMetrics = $value;
    }

    /**
     * Sets the communicationUsage property value. Aggregates an organization's SMS, MMS, and calling activity, delivery outcomes, and billable usage over time.
     * @param CustomerCommunicationUsage|null $value Value to set for the communicationUsage property.
    */
    public function setCommunicationUsage(?CustomerCommunicationUsage $value): void {
        $this->communicationUsage = $value;
    }

    /**
     * Sets the includesDemoData property value. Whether the report includes demo data, subject to the current display preference.
     * @param bool|null $value Value to set for the includesDemoData property.
    */
    public function setIncludesDemoData(?bool $value): void {
        $this->includesDemoData = $value;
    }

    /**
     * Sets the leadOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @param CustomerLeadOutcomes|null $value Value to set for the leadOutcomes property.
    */
    public function setLeadOutcomes(?CustomerLeadOutcomes $value): void {
        $this->leadOutcomes = $value;
    }

    /**
     * Sets the leadTrend property value. Measures lead creation, qualification, and conversion activity within one reporting time bucket.
     * @param CustomerLeadTrend|null $value Value to set for the leadTrend property.
    */
    public function setLeadTrend(?CustomerLeadTrend $value): void {
        $this->leadTrend = $value;
    }

    /**
     * Sets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @param CustomerLeadOutcomes|null $value Value to set for the previousOutcomes property.
    */
    public function setPreviousOutcomes(?CustomerLeadOutcomes $value): void {
        $this->previousOutcomes = $value;
    }

    /**
     * Sets the sourceName property value. Name of the source when the report covers a single source.
     * @param string|null $value Value to set for the sourceName property.
    */
    public function setSourceName(?string $value): void {
        $this->sourceName = $value;
    }

}
