<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * An appointment visible to the current user, with history populated on detail requests.
*/
class AppointmentResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $assignedToName Assigned to name.
    */
    private ?string $assignedToName = null;
    
    /**
     * @var string|null $assignedToUserId Identifier of the assigned to user.
    */
    private ?string $assignedToUserId = null;
    
    /**
     * @var DateTime|null $createdAt When the appointment was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $dismissedAt Timestamp for dismissed on the appointment.
    */
    private ?DateTime $dismissedAt = null;
    
    /**
     * @var DateTime|null $endAt Timestamp for end on the appointment.
    */
    private ?DateTime $endAt = null;
    
    /**
     * @var array<AppointmentActivity>|null $history History.
    */
    private ?array $history = null;
    
    /**
     * @var string|null $id Identifier for the appointment.
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDemo Whether the appointment belongs to demo data.
    */
    private ?bool $isDemo = null;
    
    /**
     * @var string|null $leadAvatarUrl Lead avatar URL.
    */
    private ?string $leadAvatarUrl = null;
    
    /**
     * @var string|null $leadEmail Lead email.
    */
    private ?string $leadEmail = null;
    
    /**
     * @var string|null $leadFirstName Lead first name.
    */
    private ?string $leadFirstName = null;
    
    /**
     * @var string|null $leadId Identifier of the lead.
    */
    private ?string $leadId = null;
    
    /**
     * @var string|null $leadLastName Lead last name.
    */
    private ?string $leadLastName = null;
    
    /**
     * @var string|null $leadName Lead name.
    */
    private ?string $leadName = null;
    
    /**
     * @var DateTime|null $modifiedAt When the appointment was modified.
    */
    private ?DateTime $modifiedAt = null;
    
    /**
     * @var string|null $notes Notes.
    */
    private ?string $notes = null;
    
    /**
     * @var string|null $organizationId Identifier of the organization.
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationName Organization name.
    */
    private ?string $organizationName = null;
    
    /**
     * @var DateTime|null $reminderAt Timestamp for reminder on the appointment.
    */
    private ?DateTime $reminderAt = null;
    
    /**
     * @var int|null $revision Revision.
    */
    private ?int $revision = null;
    
    /**
     * @var DateTime|null $startAt Timestamp for start on the appointment.
    */
    private ?DateTime $startAt = null;
    
    /**
     * @var string|null $status Status for the appointment.
    */
    private ?string $status = null;
    
    /**
     * @var string|null $timeZoneId Time zone identifier used to interpret local times.
    */
    private ?string $timeZoneId = null;
    
    /**
     * @var string|null $title Title for the appointment.
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new AppointmentResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AppointmentResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AppointmentResponse {
        return new AppointmentResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assignedToName property value. Assigned to name.
     * @return string|null
    */
    public function getAssignedToName(): ?string {
        return $this->assignedToName;
    }

    /**
     * Gets the assignedToUserId property value. Identifier of the assigned to user.
     * @return string|null
    */
    public function getAssignedToUserId(): ?string {
        return $this->assignedToUserId;
    }

    /**
     * Gets the createdAt property value. When the appointment was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the dismissedAt property value. Timestamp for dismissed on the appointment.
     * @return DateTime|null
    */
    public function getDismissedAt(): ?DateTime {
        return $this->dismissedAt;
    }

    /**
     * Gets the endAt property value. Timestamp for end on the appointment.
     * @return DateTime|null
    */
    public function getEndAt(): ?DateTime {
        return $this->endAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'assignedToName' => fn(ParseNode $n) => $o->setAssignedToName($n->getStringValue()),
            'assignedToUserId' => fn(ParseNode $n) => $o->setAssignedToUserId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'dismissedAt' => fn(ParseNode $n) => $o->setDismissedAt($n->getDateTimeValue()),
            'endAt' => fn(ParseNode $n) => $o->setEndAt($n->getDateTimeValue()),
            'history' => fn(ParseNode $n) => $o->setHistory($n->getCollectionOfObjectValues([AppointmentActivity::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'leadAvatarUrl' => fn(ParseNode $n) => $o->setLeadAvatarUrl($n->getStringValue()),
            'leadEmail' => fn(ParseNode $n) => $o->setLeadEmail($n->getStringValue()),
            'leadFirstName' => fn(ParseNode $n) => $o->setLeadFirstName($n->getStringValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'leadLastName' => fn(ParseNode $n) => $o->setLeadLastName($n->getStringValue()),
            'leadName' => fn(ParseNode $n) => $o->setLeadName($n->getStringValue()),
            'modifiedAt' => fn(ParseNode $n) => $o->setModifiedAt($n->getDateTimeValue()),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'reminderAt' => fn(ParseNode $n) => $o->setReminderAt($n->getDateTimeValue()),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getIntegerValue()),
            'startAt' => fn(ParseNode $n) => $o->setStartAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'timeZoneId' => fn(ParseNode $n) => $o->setTimeZoneId($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the history property value. History.
     * @return array<AppointmentActivity>|null
    */
    public function getHistory(): ?array {
        return $this->history;
    }

    /**
     * Gets the id property value. Identifier for the appointment.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isDemo property value. Whether the appointment belongs to demo data.
     * @return bool|null
    */
    public function getIsDemo(): ?bool {
        return $this->isDemo;
    }

    /**
     * Gets the leadAvatarUrl property value. Lead avatar URL.
     * @return string|null
    */
    public function getLeadAvatarUrl(): ?string {
        return $this->leadAvatarUrl;
    }

    /**
     * Gets the leadEmail property value. Lead email.
     * @return string|null
    */
    public function getLeadEmail(): ?string {
        return $this->leadEmail;
    }

    /**
     * Gets the leadFirstName property value. Lead first name.
     * @return string|null
    */
    public function getLeadFirstName(): ?string {
        return $this->leadFirstName;
    }

    /**
     * Gets the leadId property value. Identifier of the lead.
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the leadLastName property value. Lead last name.
     * @return string|null
    */
    public function getLeadLastName(): ?string {
        return $this->leadLastName;
    }

    /**
     * Gets the leadName property value. Lead name.
     * @return string|null
    */
    public function getLeadName(): ?string {
        return $this->leadName;
    }

    /**
     * Gets the modifiedAt property value. When the appointment was modified.
     * @return DateTime|null
    */
    public function getModifiedAt(): ?DateTime {
        return $this->modifiedAt;
    }

    /**
     * Gets the notes property value. Notes.
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
    }

    /**
     * Gets the organizationId property value. Identifier of the organization.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the organizationName property value. Organization name.
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the reminderAt property value. Timestamp for reminder on the appointment.
     * @return DateTime|null
    */
    public function getReminderAt(): ?DateTime {
        return $this->reminderAt;
    }

    /**
     * Gets the revision property value. Revision.
     * @return int|null
    */
    public function getRevision(): ?int {
        return $this->revision;
    }

    /**
     * Gets the startAt property value. Timestamp for start on the appointment.
     * @return DateTime|null
    */
    public function getStartAt(): ?DateTime {
        return $this->startAt;
    }

    /**
     * Gets the status property value. Status for the appointment.
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Gets the timeZoneId property value. Time zone identifier used to interpret local times.
     * @return string|null
    */
    public function getTimeZoneId(): ?string {
        return $this->timeZoneId;
    }

    /**
     * Gets the title property value. Title for the appointment.
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('assignedToName', $this->getAssignedToName());
        $writer->writeStringValue('assignedToUserId', $this->getAssignedToUserId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('dismissedAt', $this->getDismissedAt());
        $writer->writeDateTimeValue('endAt', $this->getEndAt());
        $writer->writeCollectionOfObjectValues('history', $this->getHistory());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeStringValue('leadAvatarUrl', $this->getLeadAvatarUrl());
        $writer->writeStringValue('leadEmail', $this->getLeadEmail());
        $writer->writeStringValue('leadFirstName', $this->getLeadFirstName());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeStringValue('leadLastName', $this->getLeadLastName());
        $writer->writeStringValue('leadName', $this->getLeadName());
        $writer->writeDateTimeValue('modifiedAt', $this->getModifiedAt());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeDateTimeValue('reminderAt', $this->getReminderAt());
        $writer->writeIntegerValue('revision', $this->getRevision());
        $writer->writeDateTimeValue('startAt', $this->getStartAt());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeStringValue('timeZoneId', $this->getTimeZoneId());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the assignedToName property value. Assigned to name.
     * @param string|null $value Value to set for the assignedToName property.
    */
    public function setAssignedToName(?string $value): void {
        $this->assignedToName = $value;
    }

    /**
     * Sets the assignedToUserId property value. Identifier of the assigned to user.
     * @param string|null $value Value to set for the assignedToUserId property.
    */
    public function setAssignedToUserId(?string $value): void {
        $this->assignedToUserId = $value;
    }

    /**
     * Sets the createdAt property value. When the appointment was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the dismissedAt property value. Timestamp for dismissed on the appointment.
     * @param DateTime|null $value Value to set for the dismissedAt property.
    */
    public function setDismissedAt(?DateTime $value): void {
        $this->dismissedAt = $value;
    }

    /**
     * Sets the endAt property value. Timestamp for end on the appointment.
     * @param DateTime|null $value Value to set for the endAt property.
    */
    public function setEndAt(?DateTime $value): void {
        $this->endAt = $value;
    }

    /**
     * Sets the history property value. History.
     * @param array<AppointmentActivity>|null $value Value to set for the history property.
    */
    public function setHistory(?array $value): void {
        $this->history = $value;
    }

    /**
     * Sets the id property value. Identifier for the appointment.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isDemo property value. Whether the appointment belongs to demo data.
     * @param bool|null $value Value to set for the isDemo property.
    */
    public function setIsDemo(?bool $value): void {
        $this->isDemo = $value;
    }

    /**
     * Sets the leadAvatarUrl property value. Lead avatar URL.
     * @param string|null $value Value to set for the leadAvatarUrl property.
    */
    public function setLeadAvatarUrl(?string $value): void {
        $this->leadAvatarUrl = $value;
    }

    /**
     * Sets the leadEmail property value. Lead email.
     * @param string|null $value Value to set for the leadEmail property.
    */
    public function setLeadEmail(?string $value): void {
        $this->leadEmail = $value;
    }

    /**
     * Sets the leadFirstName property value. Lead first name.
     * @param string|null $value Value to set for the leadFirstName property.
    */
    public function setLeadFirstName(?string $value): void {
        $this->leadFirstName = $value;
    }

    /**
     * Sets the leadId property value. Identifier of the lead.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the leadLastName property value. Lead last name.
     * @param string|null $value Value to set for the leadLastName property.
    */
    public function setLeadLastName(?string $value): void {
        $this->leadLastName = $value;
    }

    /**
     * Sets the leadName property value. Lead name.
     * @param string|null $value Value to set for the leadName property.
    */
    public function setLeadName(?string $value): void {
        $this->leadName = $value;
    }

    /**
     * Sets the modifiedAt property value. When the appointment was modified.
     * @param DateTime|null $value Value to set for the modifiedAt property.
    */
    public function setModifiedAt(?DateTime $value): void {
        $this->modifiedAt = $value;
    }

    /**
     * Sets the notes property value. Notes.
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the organizationId property value. Identifier of the organization.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the organizationName property value. Organization name.
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the reminderAt property value. Timestamp for reminder on the appointment.
     * @param DateTime|null $value Value to set for the reminderAt property.
    */
    public function setReminderAt(?DateTime $value): void {
        $this->reminderAt = $value;
    }

    /**
     * Sets the revision property value. Revision.
     * @param int|null $value Value to set for the revision property.
    */
    public function setRevision(?int $value): void {
        $this->revision = $value;
    }

    /**
     * Sets the startAt property value. Timestamp for start on the appointment.
     * @param DateTime|null $value Value to set for the startAt property.
    */
    public function setStartAt(?DateTime $value): void {
        $this->startAt = $value;
    }

    /**
     * Sets the status property value. Status for the appointment.
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the timeZoneId property value. Time zone identifier used to interpret local times.
     * @param string|null $value Value to set for the timeZoneId property.
    */
    public function setTimeZoneId(?string $value): void {
        $this->timeZoneId = $value;
    }

    /**
     * Sets the title property value. Title for the appointment.
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
