<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Lead contact details, source attribution and current workflow status.
*/
class LeadResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt UTC timestamp when this record was archived.
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var string|null $archivedByUserId User ID of the person who archived this record.
    */
    private ?string $archivedByUserId = null;
    
    /**
     * @var string|null $archiveNote Optional note explaining why the lead was archived.
    */
    private ?string $archiveNote = null;
    
    /**
     * @var int|null $archiveReason Defines why a lead was removed from the active working pipeline.
    */
    private ?int $archiveReason = null;
    
    /**
     * @var LeadResponse_assignedTo|null $assignedTo Provides a compact API reference to another resource using its stable identifier and human-readable display name.
    */
    private ?LeadResponse_assignedTo $assignedTo = null;
    
    /**
     * @var string|null $assignedToUserId Leadping user currently responsible for this lead, or null when it is in the unassigned queue.
    */
    private ?string $assignedToUserId = null;
    
    /**
     * @var array<string>|null $automationNames Names of the distinct automations in which this lead is currently enrolled.
    */
    private ?array $automationNames = null;
    
    /**
     * @var LeadResponse_company|null $company Business information for the company represented by a lead contact.
    */
    private ?LeadResponse_company $company = null;
    
    /**
     * @var LeadContact|null $contact Public Leadping API schema for lead contact profile data.
    */
    private ?LeadContact $contact = null;
    
    /**
     * @var LeadResponse_contactPreferences|null $contactPreferences Preferred contact language, channel, and callback windows; does not grant consent.
    */
    private ?LeadResponse_contactPreferences $contactPreferences = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when the resource was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var LeadResponse_currentLeadStatus|null $currentLeadStatus Summary schema for Leadping API current lead status change summary data used in dashboards and reports.
    */
    private ?LeadResponse_currentLeadStatus $currentLeadStatus = null;
    
    /**
     * @var LeadResponse_customFields|null $customFields Industry-specific JSON scalar or scalar-array answers; keys are stable field identifiers.
    */
    private ?LeadResponse_customFields $customFields = null;
    
    /**
     * @var DateTime|null $deletedAt UTC timestamp when this lead was soft deleted.
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var string|null $deletedByUserId User ID of the person who soft deleted this lead.
    */
    private ?string $deletedByUserId = null;
    
    /**
     * @var bool|null $enabled Whether the lead is enabled.
    */
    private ?bool $enabled = null;
    
    /**
     * @var bool|null $hasAdminSourceConsent Whether a platform admin approved source consent specifically for this lead and phone.
    */
    private ?bool $hasAdminSourceConsent = null;
    
    /**
     * @var bool|null $hasFileAttestation Whether the uploader attested to automated quote texts for this phone.
    */
    private ?bool $hasFileAttestation = null;
    
    /**
     * @var bool|null $hasSourceSmsConsent Whether the source provides consent for manual quote calls and manual or automated quote texts to this recipient.
    */
    private ?bool $hasSourceSmsConsent = null;
    
    /**
     * @var string|null $id Stable unique identifier of the resource.
    */
    private ?string $id = null;
    
    /**
     * @var LeadResponse_inquiry|null $inquiry Details of the service or purchase requested by a lead.
    */
    private ?LeadResponse_inquiry $inquiry = null;
    
    /**
     * @var bool|null $isArchived Indicates whether the lead has been archived in Leadping.
    */
    private ?bool $isArchived = null;
    
    /**
     * @var bool|null $isDemo Whether this record belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var LeadMetadata|null $metadata Public Leadping API schema for lead attribution metadata data.
    */
    private ?LeadMetadata $metadata = null;
    
    /**
     * @var DateTime|null $modifiedAt UTC timestamp when the resource was last modified, or null when it has not been updated.
    */
    private ?DateTime $modifiedAt = null;
    
    /**
     * @var LeadResponse_phoneIdentity|null $phoneIdentity Describes Leadping's canonical identity for a phone number, including normalization, carrier, line type, reputation, and lookup history.
    */
    private ?LeadResponse_phoneIdentity $phoneIdentity = null;
    
    /**
     * @var LeadResponse_possibleDuplicate|null $possibleDuplicate An intake match. Earlier lead details are supplied only when visible to the viewer.
    */
    private ?LeadResponse_possibleDuplicate $possibleDuplicate = null;
    
    /**
     * @var LeadResponse_processingStatus|null $processingStatus Defines the asynchronous verification and enrichment lifecycle for a lead.
    */
    private ?LeadResponse_processingStatus $processingStatus = null;
    
    /**
     * @var DateTime|null $processingStatusChangedAt UTC timestamp when the processing stage last changed.
    */
    private ?DateTime $processingStatusChangedAt = null;
    
    /**
     * @var string|null $processingStatusReason Explanation when asynchronous lead processing is blocked or fails.
    */
    private ?string $processingStatusReason = null;
    
    /**
     * @var LeadResponse_profile|null $profile Public Leadping API schema for lead demographic profile data.
    */
    private ?LeadResponse_profile $profile = null;
    
    /**
     * @var LeadResponse_serviceAddress|null $serviceAddress Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
    */
    private ?LeadResponse_serviceAddress $serviceAddress = null;
    
    /**
     * @var array<TagSummary>|null $tags Tags currently attached to this lead, source, or record.
    */
    private ?array $tags = null;
    
    /**
     * Instantiates a new LeadResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LeadResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LeadResponse {
        return new LeadResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. UTC timestamp when this record was archived.
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archivedByUserId property value. User ID of the person who archived this record.
     * @return string|null
    */
    public function getArchivedByUserId(): ?string {
        return $this->archivedByUserId;
    }

    /**
     * Gets the archiveNote property value. Optional note explaining why the lead was archived.
     * @return string|null
    */
    public function getArchiveNote(): ?string {
        return $this->archiveNote;
    }

    /**
     * Gets the archiveReason property value. Defines why a lead was removed from the active working pipeline.
     * @return int|null
    */
    public function getArchiveReason(): ?int {
        return $this->archiveReason;
    }

    /**
     * Gets the assignedTo property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @return LeadResponse_assignedTo|null
    */
    public function getAssignedTo(): ?LeadResponse_assignedTo {
        return $this->assignedTo;
    }

    /**
     * Gets the assignedToUserId property value. Leadping user currently responsible for this lead, or null when it is in the unassigned queue.
     * @return string|null
    */
    public function getAssignedToUserId(): ?string {
        return $this->assignedToUserId;
    }

    /**
     * Gets the automationNames property value. Names of the distinct automations in which this lead is currently enrolled.
     * @return array<string>|null
    */
    public function getAutomationNames(): ?array {
        return $this->automationNames;
    }

    /**
     * Gets the company property value. Business information for the company represented by a lead contact.
     * @return LeadResponse_company|null
    */
    public function getCompany(): ?LeadResponse_company {
        return $this->company;
    }

    /**
     * Gets the contact property value. Public Leadping API schema for lead contact profile data.
     * @return LeadContact|null
    */
    public function getContact(): ?LeadContact {
        return $this->contact;
    }

    /**
     * Gets the contactPreferences property value. Preferred contact language, channel, and callback windows; does not grant consent.
     * @return LeadResponse_contactPreferences|null
    */
    public function getContactPreferences(): ?LeadResponse_contactPreferences {
        return $this->contactPreferences;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when the resource was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the currentLeadStatus property value. Summary schema for Leadping API current lead status change summary data used in dashboards and reports.
     * @return LeadResponse_currentLeadStatus|null
    */
    public function getCurrentLeadStatus(): ?LeadResponse_currentLeadStatus {
        return $this->currentLeadStatus;
    }

    /**
     * Gets the customFields property value. Industry-specific JSON scalar or scalar-array answers; keys are stable field identifiers.
     * @return LeadResponse_customFields|null
    */
    public function getCustomFields(): ?LeadResponse_customFields {
        return $this->customFields;
    }

    /**
     * Gets the deletedAt property value. UTC timestamp when this lead was soft deleted.
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
    }

    /**
     * Gets the deletedByUserId property value. User ID of the person who soft deleted this lead.
     * @return string|null
    */
    public function getDeletedByUserId(): ?string {
        return $this->deletedByUserId;
    }

    /**
     * Gets the enabled property value. Whether the lead is enabled.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedByUserId' => fn(ParseNode $n) => $o->setArchivedByUserId($n->getStringValue()),
            'archiveNote' => fn(ParseNode $n) => $o->setArchiveNote($n->getStringValue()),
            'archiveReason' => fn(ParseNode $n) => $o->setArchiveReason($n->getIntegerValue()),
            'assignedTo' => fn(ParseNode $n) => $o->setAssignedTo($n->getObjectValue([LeadResponse_assignedTo::class, 'createFromDiscriminatorValue'])),
            'assignedToUserId' => fn(ParseNode $n) => $o->setAssignedToUserId($n->getStringValue()),
            'automationNames' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAutomationNames($val);
            },
            'company' => fn(ParseNode $n) => $o->setCompany($n->getObjectValue([LeadResponse_company::class, 'createFromDiscriminatorValue'])),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([LeadContact::class, 'createFromDiscriminatorValue'])),
            'contactPreferences' => fn(ParseNode $n) => $o->setContactPreferences($n->getObjectValue([LeadResponse_contactPreferences::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currentLeadStatus' => fn(ParseNode $n) => $o->setCurrentLeadStatus($n->getObjectValue([LeadResponse_currentLeadStatus::class, 'createFromDiscriminatorValue'])),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([LeadResponse_customFields::class, 'createFromDiscriminatorValue'])),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedByUserId' => fn(ParseNode $n) => $o->setDeletedByUserId($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'hasAdminSourceConsent' => fn(ParseNode $n) => $o->setHasAdminSourceConsent($n->getBooleanValue()),
            'hasFileAttestation' => fn(ParseNode $n) => $o->setHasFileAttestation($n->getBooleanValue()),
            'hasSourceSmsConsent' => fn(ParseNode $n) => $o->setHasSourceSmsConsent($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inquiry' => fn(ParseNode $n) => $o->setInquiry($n->getObjectValue([LeadResponse_inquiry::class, 'createFromDiscriminatorValue'])),
            'isArchived' => fn(ParseNode $n) => $o->setIsArchived($n->getBooleanValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([LeadMetadata::class, 'createFromDiscriminatorValue'])),
            'modifiedAt' => fn(ParseNode $n) => $o->setModifiedAt($n->getDateTimeValue()),
            'phoneIdentity' => fn(ParseNode $n) => $o->setPhoneIdentity($n->getObjectValue([LeadResponse_phoneIdentity::class, 'createFromDiscriminatorValue'])),
            'possibleDuplicate' => fn(ParseNode $n) => $o->setPossibleDuplicate($n->getObjectValue([LeadResponse_possibleDuplicate::class, 'createFromDiscriminatorValue'])),
            'processingStatus' => fn(ParseNode $n) => $o->setProcessingStatus($n->getEnumValue(LeadResponse_processingStatus::class)),
            'processingStatusChangedAt' => fn(ParseNode $n) => $o->setProcessingStatusChangedAt($n->getDateTimeValue()),
            'processingStatusReason' => fn(ParseNode $n) => $o->setProcessingStatusReason($n->getStringValue()),
            'profile' => fn(ParseNode $n) => $o->setProfile($n->getObjectValue([LeadResponse_profile::class, 'createFromDiscriminatorValue'])),
            'serviceAddress' => fn(ParseNode $n) => $o->setServiceAddress($n->getObjectValue([LeadResponse_serviceAddress::class, 'createFromDiscriminatorValue'])),
            'tags' => fn(ParseNode $n) => $o->setTags($n->getCollectionOfObjectValues([TagSummary::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the hasAdminSourceConsent property value. Whether a platform admin approved source consent specifically for this lead and phone.
     * @return bool|null
    */
    public function getHasAdminSourceConsent(): ?bool {
        return $this->hasAdminSourceConsent;
    }

    /**
     * Gets the hasFileAttestation property value. Whether the uploader attested to automated quote texts for this phone.
     * @return bool|null
    */
    public function getHasFileAttestation(): ?bool {
        return $this->hasFileAttestation;
    }

    /**
     * Gets the hasSourceSmsConsent property value. Whether the source provides consent for manual quote calls and manual or automated quote texts to this recipient.
     * @return bool|null
    */
    public function getHasSourceSmsConsent(): ?bool {
        return $this->hasSourceSmsConsent;
    }

    /**
     * Gets the id property value. Stable unique identifier of the resource.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the inquiry property value. Details of the service or purchase requested by a lead.
     * @return LeadResponse_inquiry|null
    */
    public function getInquiry(): ?LeadResponse_inquiry {
        return $this->inquiry;
    }

    /**
     * Gets the isArchived property value. Indicates whether the lead has been archived in Leadping.
     * @return bool|null
    */
    public function getIsArchived(): ?bool {
        return $this->isArchived;
    }

    /**
     * Gets the isDemo property value. Whether this record belongs to demo data.
     * @return bool|null
    */
    public function getIsDemo(): ?bool {
        return $this->isDemo;
    }

    /**
     * Gets the metadata property value. Public Leadping API schema for lead attribution metadata data.
     * @return LeadMetadata|null
    */
    public function getMetadata(): ?LeadMetadata {
        return $this->metadata;
    }

    /**
     * Gets the modifiedAt property value. UTC timestamp when the resource was last modified, or null when it has not been updated.
     * @return DateTime|null
    */
    public function getModifiedAt(): ?DateTime {
        return $this->modifiedAt;
    }

    /**
     * Gets the phoneIdentity property value. Describes Leadping's canonical identity for a phone number, including normalization, carrier, line type, reputation, and lookup history.
     * @return LeadResponse_phoneIdentity|null
    */
    public function getPhoneIdentity(): ?LeadResponse_phoneIdentity {
        return $this->phoneIdentity;
    }

    /**
     * Gets the possibleDuplicate property value. An intake match. Earlier lead details are supplied only when visible to the viewer.
     * @return LeadResponse_possibleDuplicate|null
    */
    public function getPossibleDuplicate(): ?LeadResponse_possibleDuplicate {
        return $this->possibleDuplicate;
    }

    /**
     * Gets the processingStatus property value. Defines the asynchronous verification and enrichment lifecycle for a lead.
     * @return LeadResponse_processingStatus|null
    */
    public function getProcessingStatus(): ?LeadResponse_processingStatus {
        return $this->processingStatus;
    }

    /**
     * Gets the processingStatusChangedAt property value. UTC timestamp when the processing stage last changed.
     * @return DateTime|null
    */
    public function getProcessingStatusChangedAt(): ?DateTime {
        return $this->processingStatusChangedAt;
    }

    /**
     * Gets the processingStatusReason property value. Explanation when asynchronous lead processing is blocked or fails.
     * @return string|null
    */
    public function getProcessingStatusReason(): ?string {
        return $this->processingStatusReason;
    }

    /**
     * Gets the profile property value. Public Leadping API schema for lead demographic profile data.
     * @return LeadResponse_profile|null
    */
    public function getProfile(): ?LeadResponse_profile {
        return $this->profile;
    }

    /**
     * Gets the serviceAddress property value. Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
     * @return LeadResponse_serviceAddress|null
    */
    public function getServiceAddress(): ?LeadResponse_serviceAddress {
        return $this->serviceAddress;
    }

    /**
     * Gets the tags property value. Tags currently attached to this lead, source, or record.
     * @return array<TagSummary>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedByUserId', $this->getArchivedByUserId());
        $writer->writeStringValue('archiveNote', $this->getArchiveNote());
        $writer->writeIntegerValue('archiveReason', $this->getArchiveReason());
        $writer->writeObjectValue('assignedTo', $this->getAssignedTo());
        $writer->writeStringValue('assignedToUserId', $this->getAssignedToUserId());
        $writer->writeCollectionOfPrimitiveValues('automationNames', $this->getAutomationNames());
        $writer->writeObjectValue('company', $this->getCompany());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeObjectValue('contactPreferences', $this->getContactPreferences());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('currentLeadStatus', $this->getCurrentLeadStatus());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedByUserId', $this->getDeletedByUserId());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeBooleanValue('hasAdminSourceConsent', $this->getHasAdminSourceConsent());
        $writer->writeBooleanValue('hasFileAttestation', $this->getHasFileAttestation());
        $writer->writeBooleanValue('hasSourceSmsConsent', $this->getHasSourceSmsConsent());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('inquiry', $this->getInquiry());
        $writer->writeBooleanValue('isArchived', $this->getIsArchived());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeDateTimeValue('modifiedAt', $this->getModifiedAt());
        $writer->writeObjectValue('phoneIdentity', $this->getPhoneIdentity());
        $writer->writeObjectValue('possibleDuplicate', $this->getPossibleDuplicate());
        $writer->writeEnumValue('processingStatus', $this->getProcessingStatus());
        $writer->writeDateTimeValue('processingStatusChangedAt', $this->getProcessingStatusChangedAt());
        $writer->writeStringValue('processingStatusReason', $this->getProcessingStatusReason());
        $writer->writeObjectValue('profile', $this->getProfile());
        $writer->writeObjectValue('serviceAddress', $this->getServiceAddress());
        $writer->writeCollectionOfObjectValues('tags', $this->getTags());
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
     * Sets the archivedAt property value. UTC timestamp when this record was archived.
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archivedByUserId property value. User ID of the person who archived this record.
     * @param string|null $value Value to set for the archivedByUserId property.
    */
    public function setArchivedByUserId(?string $value): void {
        $this->archivedByUserId = $value;
    }

    /**
     * Sets the archiveNote property value. Optional note explaining why the lead was archived.
     * @param string|null $value Value to set for the archiveNote property.
    */
    public function setArchiveNote(?string $value): void {
        $this->archiveNote = $value;
    }

    /**
     * Sets the archiveReason property value. Defines why a lead was removed from the active working pipeline.
     * @param int|null $value Value to set for the archiveReason property.
    */
    public function setArchiveReason(?int $value): void {
        $this->archiveReason = $value;
    }

    /**
     * Sets the assignedTo property value. Provides a compact API reference to another resource using its stable identifier and human-readable display name.
     * @param LeadResponse_assignedTo|null $value Value to set for the assignedTo property.
    */
    public function setAssignedTo(?LeadResponse_assignedTo $value): void {
        $this->assignedTo = $value;
    }

    /**
     * Sets the assignedToUserId property value. Leadping user currently responsible for this lead, or null when it is in the unassigned queue.
     * @param string|null $value Value to set for the assignedToUserId property.
    */
    public function setAssignedToUserId(?string $value): void {
        $this->assignedToUserId = $value;
    }

    /**
     * Sets the automationNames property value. Names of the distinct automations in which this lead is currently enrolled.
     * @param array<string>|null $value Value to set for the automationNames property.
    */
    public function setAutomationNames(?array $value): void {
        $this->automationNames = $value;
    }

    /**
     * Sets the company property value. Business information for the company represented by a lead contact.
     * @param LeadResponse_company|null $value Value to set for the company property.
    */
    public function setCompany(?LeadResponse_company $value): void {
        $this->company = $value;
    }

    /**
     * Sets the contact property value. Public Leadping API schema for lead contact profile data.
     * @param LeadContact|null $value Value to set for the contact property.
    */
    public function setContact(?LeadContact $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the contactPreferences property value. Preferred contact language, channel, and callback windows; does not grant consent.
     * @param LeadResponse_contactPreferences|null $value Value to set for the contactPreferences property.
    */
    public function setContactPreferences(?LeadResponse_contactPreferences $value): void {
        $this->contactPreferences = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when the resource was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the currentLeadStatus property value. Summary schema for Leadping API current lead status change summary data used in dashboards and reports.
     * @param LeadResponse_currentLeadStatus|null $value Value to set for the currentLeadStatus property.
    */
    public function setCurrentLeadStatus(?LeadResponse_currentLeadStatus $value): void {
        $this->currentLeadStatus = $value;
    }

    /**
     * Sets the customFields property value. Industry-specific JSON scalar or scalar-array answers; keys are stable field identifiers.
     * @param LeadResponse_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?LeadResponse_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the deletedAt property value. UTC timestamp when this lead was soft deleted.
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the deletedByUserId property value. User ID of the person who soft deleted this lead.
     * @param string|null $value Value to set for the deletedByUserId property.
    */
    public function setDeletedByUserId(?string $value): void {
        $this->deletedByUserId = $value;
    }

    /**
     * Sets the enabled property value. Whether the lead is enabled.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the hasAdminSourceConsent property value. Whether a platform admin approved source consent specifically for this lead and phone.
     * @param bool|null $value Value to set for the hasAdminSourceConsent property.
    */
    public function setHasAdminSourceConsent(?bool $value): void {
        $this->hasAdminSourceConsent = $value;
    }

    /**
     * Sets the hasFileAttestation property value. Whether the uploader attested to automated quote texts for this phone.
     * @param bool|null $value Value to set for the hasFileAttestation property.
    */
    public function setHasFileAttestation(?bool $value): void {
        $this->hasFileAttestation = $value;
    }

    /**
     * Sets the hasSourceSmsConsent property value. Whether the source provides consent for manual quote calls and manual or automated quote texts to this recipient.
     * @param bool|null $value Value to set for the hasSourceSmsConsent property.
    */
    public function setHasSourceSmsConsent(?bool $value): void {
        $this->hasSourceSmsConsent = $value;
    }

    /**
     * Sets the id property value. Stable unique identifier of the resource.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inquiry property value. Details of the service or purchase requested by a lead.
     * @param LeadResponse_inquiry|null $value Value to set for the inquiry property.
    */
    public function setInquiry(?LeadResponse_inquiry $value): void {
        $this->inquiry = $value;
    }

    /**
     * Sets the isArchived property value. Indicates whether the lead has been archived in Leadping.
     * @param bool|null $value Value to set for the isArchived property.
    */
    public function setIsArchived(?bool $value): void {
        $this->isArchived = $value;
    }

    /**
     * Sets the isDemo property value. Whether this record belongs to demo data.
     * @param bool|null $value Value to set for the isDemo property.
    */
    public function setIsDemo(?bool $value): void {
        $this->isDemo = $value;
    }

    /**
     * Sets the metadata property value. Public Leadping API schema for lead attribution metadata data.
     * @param LeadMetadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?LeadMetadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the modifiedAt property value. UTC timestamp when the resource was last modified, or null when it has not been updated.
     * @param DateTime|null $value Value to set for the modifiedAt property.
    */
    public function setModifiedAt(?DateTime $value): void {
        $this->modifiedAt = $value;
    }

    /**
     * Sets the phoneIdentity property value. Describes Leadping's canonical identity for a phone number, including normalization, carrier, line type, reputation, and lookup history.
     * @param LeadResponse_phoneIdentity|null $value Value to set for the phoneIdentity property.
    */
    public function setPhoneIdentity(?LeadResponse_phoneIdentity $value): void {
        $this->phoneIdentity = $value;
    }

    /**
     * Sets the possibleDuplicate property value. An intake match. Earlier lead details are supplied only when visible to the viewer.
     * @param LeadResponse_possibleDuplicate|null $value Value to set for the possibleDuplicate property.
    */
    public function setPossibleDuplicate(?LeadResponse_possibleDuplicate $value): void {
        $this->possibleDuplicate = $value;
    }

    /**
     * Sets the processingStatus property value. Defines the asynchronous verification and enrichment lifecycle for a lead.
     * @param LeadResponse_processingStatus|null $value Value to set for the processingStatus property.
    */
    public function setProcessingStatus(?LeadResponse_processingStatus $value): void {
        $this->processingStatus = $value;
    }

    /**
     * Sets the processingStatusChangedAt property value. UTC timestamp when the processing stage last changed.
     * @param DateTime|null $value Value to set for the processingStatusChangedAt property.
    */
    public function setProcessingStatusChangedAt(?DateTime $value): void {
        $this->processingStatusChangedAt = $value;
    }

    /**
     * Sets the processingStatusReason property value. Explanation when asynchronous lead processing is blocked or fails.
     * @param string|null $value Value to set for the processingStatusReason property.
    */
    public function setProcessingStatusReason(?string $value): void {
        $this->processingStatusReason = $value;
    }

    /**
     * Sets the profile property value. Public Leadping API schema for lead demographic profile data.
     * @param LeadResponse_profile|null $value Value to set for the profile property.
    */
    public function setProfile(?LeadResponse_profile $value): void {
        $this->profile = $value;
    }

    /**
     * Sets the serviceAddress property value. Describes a physical or mailing address using international locality, administrative-area, postal-code, and country fields.
     * @param LeadResponse_serviceAddress|null $value Value to set for the serviceAddress property.
    */
    public function setServiceAddress(?LeadResponse_serviceAddress $value): void {
        $this->serviceAddress = $value;
    }

    /**
     * Sets the tags property value. Tags currently attached to this lead, source, or record.
     * @param array<TagSummary>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

}
