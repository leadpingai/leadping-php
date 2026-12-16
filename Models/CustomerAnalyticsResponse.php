<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Aggregates an organization's lead performance, response speed, communication usage, automation health, and activation insights.
*/
class CustomerAnalyticsResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var CustomerActivationHealth|null $activationHealth Summarizes an organization's progress and blockers across onboarding, billing, telephony, compliance, and launch readiness.
    */
    private ?CustomerActivationHealth $activationHealth = null;
    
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
     * @var DateTime|null $generatedAt Date and time when this Leadping customer analytics was generated.
    */
    private ?DateTime $generatedAt = null;
    
    /**
     * @var bool|null $includesDemoData Whether the report includes demo data, subject to the current display preference.
    */
    private ?bool $includesDemoData = null;
    
    /**
     * @var CustomerLeadOutcomes|null $leadOutcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $leadOutcomes = null;
    
    /**
     * @var array<CustomerLeadSourceBreakdown>|null $leadSources Collection of lead sources included with this Leadping customer analytics.
    */
    private ?array $leadSources = null;
    
    /**
     * @var CustomerLeadTrend|null $leadTrend Measures lead creation, qualification, and conversion activity within one reporting time bucket.
    */
    private ?CustomerLeadTrend $leadTrend = null;
    
    /**
     * @var array<CustomerNeedsAttentionItem>|null $needsAttention Date and time when this Leadping customer analytics was needs attention.
    */
    private ?array $needsAttention = null;
    
    /**
     * @var CommunicationPerformance|null $performance Period totals and daily or weekly communication trends.
    */
    private ?CommunicationPerformance $performance = null;
    
    /**
     * @var CustomerLeadOutcomes|null $previousOutcomes Current outcomes for non-deleted, non-demo leads created in the selected period.
    */
    private ?CustomerLeadOutcomes $previousOutcomes = null;
    
    /**
     * @var AnalyticsDateRange|null $range Defines the inclusive reporting window and comparison window used to calculate Leadping analytics.
    */
    private ?AnalyticsDateRange $range = null;
    
    /**
     * @var CustomerResponseMetrics|null $responseMetrics Measures how quickly and consistently an organization responds to leads across supported communication channels.
    */
    private ?CustomerResponseMetrics $responseMetrics = null;
    
    /**
     * @var array<SourceMetricsRow>|null $sourceMetrics Lead intake and conversions for each configured source.
    */
    private ?array $sourceMetrics = null;
    
    /**
     * @var string|null $sourceName Name of the source when the report covers a single source.
    */
    private ?string $sourceName = null;
    
    /**
     * @var CustomerAnalyticsSummary|null $summary Summarizes an organization's primary lead, response, communication, and conversion KPIs for the selected period.
    */
    private ?CustomerAnalyticsSummary $summary = null;
    
    /**
     * @var array<UserMetricsRow>|null $userMetrics Selected-period lead outcomes by current assignee for each organization user.
    */
    private ?array $userMetrics = null;
    
    /**
     * Instantiates a new CustomerAnalyticsResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerAnalyticsResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerAnalyticsResponse {
        return new CustomerAnalyticsResponse();
    }

    /**
     * Gets the activationHealth property value. Summarizes an organization's progress and blockers across onboarding, billing, telephony, compliance, and launch readiness.
     * @return CustomerActivationHealth|null
    */
    public function getActivationHealth(): ?CustomerActivationHealth {
        return $this->activationHealth;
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
            'activationHealth' => fn(ParseNode $n) => $o->setActivationHealth($n->getObjectValue([CustomerActivationHealth::class, 'createFromDiscriminatorValue'])),
            'automationHealth' => fn(ParseNode $n) => $o->setAutomationHealth($n->getObjectValue([CustomerAutomationHealth::class, 'createFromDiscriminatorValue'])),
            'automationMetrics' => fn(ParseNode $n) => $o->setAutomationMetrics($n->getCollectionOfObjectValues([AutomationMetricsRow::class, 'createFromDiscriminatorValue'])),
            'communicationUsage' => fn(ParseNode $n) => $o->setCommunicationUsage($n->getObjectValue([CustomerCommunicationUsage::class, 'createFromDiscriminatorValue'])),
            'generatedAt' => fn(ParseNode $n) => $o->setGeneratedAt($n->getDateTimeValue()),
            'includesDemoData' => fn(ParseNode $n) => $o->setIncludesDemoData($n->getBooleanValue()),
            'leadOutcomes' => fn(ParseNode $n) => $o->setLeadOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'leadSources' => fn(ParseNode $n) => $o->setLeadSources($n->getCollectionOfObjectValues([CustomerLeadSourceBreakdown::class, 'createFromDiscriminatorValue'])),
            'leadTrend' => fn(ParseNode $n) => $o->setLeadTrend($n->getObjectValue([CustomerLeadTrend::class, 'createFromDiscriminatorValue'])),
            'needsAttention' => fn(ParseNode $n) => $o->setNeedsAttention($n->getCollectionOfObjectValues([CustomerNeedsAttentionItem::class, 'createFromDiscriminatorValue'])),
            'performance' => fn(ParseNode $n) => $o->setPerformance($n->getObjectValue([CommunicationPerformance::class, 'createFromDiscriminatorValue'])),
            'previousOutcomes' => fn(ParseNode $n) => $o->setPreviousOutcomes($n->getObjectValue([CustomerLeadOutcomes::class, 'createFromDiscriminatorValue'])),
            'range' => fn(ParseNode $n) => $o->setRange($n->getObjectValue([AnalyticsDateRange::class, 'createFromDiscriminatorValue'])),
            'responseMetrics' => fn(ParseNode $n) => $o->setResponseMetrics($n->getObjectValue([CustomerResponseMetrics::class, 'createFromDiscriminatorValue'])),
            'sourceMetrics' => fn(ParseNode $n) => $o->setSourceMetrics($n->getCollectionOfObjectValues([SourceMetricsRow::class, 'createFromDiscriminatorValue'])),
            'sourceName' => fn(ParseNode $n) => $o->setSourceName($n->getStringValue()),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getObjectValue([CustomerAnalyticsSummary::class, 'createFromDiscriminatorValue'])),
            'userMetrics' => fn(ParseNode $n) => $o->setUserMetrics($n->getCollectionOfObjectValues([UserMetricsRow::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the generatedAt property value. Date and time when this Leadping customer analytics was generated.
     * @return DateTime|null
    */
    public function getGeneratedAt(): ?DateTime {
        return $this->generatedAt;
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
     * Gets the leadSources property value. Collection of lead sources included with this Leadping customer analytics.
     * @return array<CustomerLeadSourceBreakdown>|null
    */
    public function getLeadSources(): ?array {
        return $this->leadSources;
    }

    /**
     * Gets the leadTrend property value. Measures lead creation, qualification, and conversion activity within one reporting time bucket.
     * @return CustomerLeadTrend|null
    */
    public function getLeadTrend(): ?CustomerLeadTrend {
        return $this->leadTrend;
    }

    /**
     * Gets the needsAttention property value. Date and time when this Leadping customer analytics was needs attention.
     * @return array<CustomerNeedsAttentionItem>|null
    */
    public function getNeedsAttention(): ?array {
        return $this->needsAttention;
    }

    /**
     * Gets the performance property value. Period totals and daily or weekly communication trends.
     * @return CommunicationPerformance|null
    */
    public function getPerformance(): ?CommunicationPerformance {
        return $this->performance;
    }

    /**
     * Gets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @return CustomerLeadOutcomes|null
    */
    public function getPreviousOutcomes(): ?CustomerLeadOutcomes {
        return $this->previousOutcomes;
    }

    /**
     * Gets the range property value. Defines the inclusive reporting window and comparison window used to calculate Leadping analytics.
     * @return AnalyticsDateRange|null
    */
    public function getRange(): ?AnalyticsDateRange {
        return $this->range;
    }

    /**
     * Gets the responseMetrics property value. Measures how quickly and consistently an organization responds to leads across supported communication channels.
     * @return CustomerResponseMetrics|null
    */
    public function getResponseMetrics(): ?CustomerResponseMetrics {
        return $this->responseMetrics;
    }

    /**
     * Gets the sourceMetrics property value. Lead intake and conversions for each configured source.
     * @return array<SourceMetricsRow>|null
    */
    public function getSourceMetrics(): ?array {
        return $this->sourceMetrics;
    }

    /**
     * Gets the sourceName property value. Name of the source when the report covers a single source.
     * @return string|null
    */
    public function getSourceName(): ?string {
        return $this->sourceName;
    }

    /**
     * Gets the summary property value. Summarizes an organization's primary lead, response, communication, and conversion KPIs for the selected period.
     * @return CustomerAnalyticsSummary|null
    */
    public function getSummary(): ?CustomerAnalyticsSummary {
        return $this->summary;
    }

    /**
     * Gets the userMetrics property value. Selected-period lead outcomes by current assignee for each organization user.
     * @return array<UserMetricsRow>|null
    */
    public function getUserMetrics(): ?array {
        return $this->userMetrics;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('activationHealth', $this->getActivationHealth());
        $writer->writeObjectValue('automationHealth', $this->getAutomationHealth());
        $writer->writeCollectionOfObjectValues('automationMetrics', $this->getAutomationMetrics());
        $writer->writeObjectValue('communicationUsage', $this->getCommunicationUsage());
        $writer->writeDateTimeValue('generatedAt', $this->getGeneratedAt());
        $writer->writeBooleanValue('includesDemoData', $this->getIncludesDemoData());
        $writer->writeObjectValue('leadOutcomes', $this->getLeadOutcomes());
        $writer->writeCollectionOfObjectValues('leadSources', $this->getLeadSources());
        $writer->writeObjectValue('leadTrend', $this->getLeadTrend());
        $writer->writeCollectionOfObjectValues('needsAttention', $this->getNeedsAttention());
        $writer->writeObjectValue('performance', $this->getPerformance());
        $writer->writeObjectValue('previousOutcomes', $this->getPreviousOutcomes());
        $writer->writeObjectValue('range', $this->getRange());
        $writer->writeObjectValue('responseMetrics', $this->getResponseMetrics());
        $writer->writeCollectionOfObjectValues('sourceMetrics', $this->getSourceMetrics());
        $writer->writeStringValue('sourceName', $this->getSourceName());
        $writer->writeObjectValue('summary', $this->getSummary());
        $writer->writeCollectionOfObjectValues('userMetrics', $this->getUserMetrics());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activationHealth property value. Summarizes an organization's progress and blockers across onboarding, billing, telephony, compliance, and launch readiness.
     * @param CustomerActivationHealth|null $value Value to set for the activationHealth property.
    */
    public function setActivationHealth(?CustomerActivationHealth $value): void {
        $this->activationHealth = $value;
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
     * Sets the generatedAt property value. Date and time when this Leadping customer analytics was generated.
     * @param DateTime|null $value Value to set for the generatedAt property.
    */
    public function setGeneratedAt(?DateTime $value): void {
        $this->generatedAt = $value;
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
     * Sets the leadSources property value. Collection of lead sources included with this Leadping customer analytics.
     * @param array<CustomerLeadSourceBreakdown>|null $value Value to set for the leadSources property.
    */
    public function setLeadSources(?array $value): void {
        $this->leadSources = $value;
    }

    /**
     * Sets the leadTrend property value. Measures lead creation, qualification, and conversion activity within one reporting time bucket.
     * @param CustomerLeadTrend|null $value Value to set for the leadTrend property.
    */
    public function setLeadTrend(?CustomerLeadTrend $value): void {
        $this->leadTrend = $value;
    }

    /**
     * Sets the needsAttention property value. Date and time when this Leadping customer analytics was needs attention.
     * @param array<CustomerNeedsAttentionItem>|null $value Value to set for the needsAttention property.
    */
    public function setNeedsAttention(?array $value): void {
        $this->needsAttention = $value;
    }

    /**
     * Sets the performance property value. Period totals and daily or weekly communication trends.
     * @param CommunicationPerformance|null $value Value to set for the performance property.
    */
    public function setPerformance(?CommunicationPerformance $value): void {
        $this->performance = $value;
    }

    /**
     * Sets the previousOutcomes property value. Current outcomes for non-deleted, non-demo leads created in the selected period.
     * @param CustomerLeadOutcomes|null $value Value to set for the previousOutcomes property.
    */
    public function setPreviousOutcomes(?CustomerLeadOutcomes $value): void {
        $this->previousOutcomes = $value;
    }

    /**
     * Sets the range property value. Defines the inclusive reporting window and comparison window used to calculate Leadping analytics.
     * @param AnalyticsDateRange|null $value Value to set for the range property.
    */
    public function setRange(?AnalyticsDateRange $value): void {
        $this->range = $value;
    }

    /**
     * Sets the responseMetrics property value. Measures how quickly and consistently an organization responds to leads across supported communication channels.
     * @param CustomerResponseMetrics|null $value Value to set for the responseMetrics property.
    */
    public function setResponseMetrics(?CustomerResponseMetrics $value): void {
        $this->responseMetrics = $value;
    }

    /**
     * Sets the sourceMetrics property value. Lead intake and conversions for each configured source.
     * @param array<SourceMetricsRow>|null $value Value to set for the sourceMetrics property.
    */
    public function setSourceMetrics(?array $value): void {
        $this->sourceMetrics = $value;
    }

    /**
     * Sets the sourceName property value. Name of the source when the report covers a single source.
     * @param string|null $value Value to set for the sourceName property.
    */
    public function setSourceName(?string $value): void {
        $this->sourceName = $value;
    }

    /**
     * Sets the summary property value. Summarizes an organization's primary lead, response, communication, and conversion KPIs for the selected period.
     * @param CustomerAnalyticsSummary|null $value Value to set for the summary property.
    */
    public function setSummary(?CustomerAnalyticsSummary $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the userMetrics property value. Selected-period lead outcomes by current assignee for each organization user.
     * @param array<UserMetricsRow>|null $value Value to set for the userMetrics property.
    */
    public function setUserMetrics(?array $value): void {
        $this->userMetrics = $value;
    }

}
