<?php

namespace Leadping\OpenApiClient\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Current outcomes for non-deleted, non-demo leads created in the selected period.
*/
class CustomerLeadOutcomes implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $appointmentsBooked All bookings, including repeat appointments.
    */
    private ?int $appointmentsBooked = null;
    
    /**
     * @var int|null $bookedLeads Distinct leads with at least one booking.
    */
    private ?int $bookedLeads = null;
    
    /**
     * @var int|null $cancelledAppointments Cancelled appointments.
    */
    private ?int $cancelledAppointments = null;
    
    /**
     * @var int|null $completedAppointments Appointments explicitly marked complete.
    */
    private ?int $completedAppointments = null;
    
    /**
     * @var int|null $contactedLeads Distinct leads with a prospect reply or answered call since creation, through generation time.
    */
    private ?int $contactedLeads = null;
    
    /**
     * @var int|null $contactedThenBookedLeads Leads with a booking at or after first contact.
    */
    private ?int $contactedThenBookedLeads = null;
    
    /**
     * @var int|null $convertedLeads Leads whose current status category is Converted.
    */
    private ?int $convertedLeads = null;
    
    /**
     * @var float|null $medianBookingMinutes Median minutes from intake to first booking among booked leads.
    */
    private ?float $medianBookingMinutes = null;
    
    /**
     * @var float|null $medianFirstAttemptMinutes Median time to the first manual SMS send attempt or placed outbound call, among attempted leads only.
    */
    private ?float $medianFirstAttemptMinutes = null;
    
    /**
     * @var int|null $needsFollowUpLeads Enabled, unarchived open or qualified leads with an overdue incomplete follow-up, or neither a manual attempt nor contact.
    */
    private ?int $needsFollowUpLeads = null;
    
    /**
     * @var int|null $noShowAppointments Appointments explicitly marked as no-shows.
    */
    private ?int $noShowAppointments = null;
    
    /**
     * @var int|null $qualifiedLeads Leads currently marked qualified.
    */
    private ?int $qualifiedLeads = null;
    
    /**
     * @var int|null $totalLeads Number of non-deleted, non-demo leads created in the selected period.
    */
    private ?int $totalLeads = null;
    
    /**
     * Instantiates a new CustomerLeadOutcomes and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerLeadOutcomes
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerLeadOutcomes {
        return new CustomerLeadOutcomes();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appointmentsBooked property value. All bookings, including repeat appointments.
     * @return int|null
    */
    public function getAppointmentsBooked(): ?int {
        return $this->appointmentsBooked;
    }

    /**
     * Gets the bookedLeads property value. Distinct leads with at least one booking.
     * @return int|null
    */
    public function getBookedLeads(): ?int {
        return $this->bookedLeads;
    }

    /**
     * Gets the cancelledAppointments property value. Cancelled appointments.
     * @return int|null
    */
    public function getCancelledAppointments(): ?int {
        return $this->cancelledAppointments;
    }

    /**
     * Gets the completedAppointments property value. Appointments explicitly marked complete.
     * @return int|null
    */
    public function getCompletedAppointments(): ?int {
        return $this->completedAppointments;
    }

    /**
     * Gets the contactedLeads property value. Distinct leads with a prospect reply or answered call since creation, through generation time.
     * @return int|null
    */
    public function getContactedLeads(): ?int {
        return $this->contactedLeads;
    }

    /**
     * Gets the contactedThenBookedLeads property value. Leads with a booking at or after first contact.
     * @return int|null
    */
    public function getContactedThenBookedLeads(): ?int {
        return $this->contactedThenBookedLeads;
    }

    /**
     * Gets the convertedLeads property value. Leads whose current status category is Converted.
     * @return int|null
    */
    public function getConvertedLeads(): ?int {
        return $this->convertedLeads;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'appointmentsBooked' => fn(ParseNode $n) => $o->setAppointmentsBooked($n->getIntegerValue()),
            'bookedLeads' => fn(ParseNode $n) => $o->setBookedLeads($n->getIntegerValue()),
            'cancelledAppointments' => fn(ParseNode $n) => $o->setCancelledAppointments($n->getIntegerValue()),
            'completedAppointments' => fn(ParseNode $n) => $o->setCompletedAppointments($n->getIntegerValue()),
            'contactedLeads' => fn(ParseNode $n) => $o->setContactedLeads($n->getIntegerValue()),
            'contactedThenBookedLeads' => fn(ParseNode $n) => $o->setContactedThenBookedLeads($n->getIntegerValue()),
            'convertedLeads' => fn(ParseNode $n) => $o->setConvertedLeads($n->getIntegerValue()),
            'medianBookingMinutes' => fn(ParseNode $n) => $o->setMedianBookingMinutes($n->getFloatValue()),
            'medianFirstAttemptMinutes' => fn(ParseNode $n) => $o->setMedianFirstAttemptMinutes($n->getFloatValue()),
            'needsFollowUpLeads' => fn(ParseNode $n) => $o->setNeedsFollowUpLeads($n->getIntegerValue()),
            'noShowAppointments' => fn(ParseNode $n) => $o->setNoShowAppointments($n->getIntegerValue()),
            'qualifiedLeads' => fn(ParseNode $n) => $o->setQualifiedLeads($n->getIntegerValue()),
            'totalLeads' => fn(ParseNode $n) => $o->setTotalLeads($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the medianBookingMinutes property value. Median minutes from intake to first booking among booked leads.
     * @return float|null
    */
    public function getMedianBookingMinutes(): ?float {
        return $this->medianBookingMinutes;
    }

    /**
     * Gets the medianFirstAttemptMinutes property value. Median time to the first manual SMS send attempt or placed outbound call, among attempted leads only.
     * @return float|null
    */
    public function getMedianFirstAttemptMinutes(): ?float {
        return $this->medianFirstAttemptMinutes;
    }

    /**
     * Gets the needsFollowUpLeads property value. Enabled, unarchived open or qualified leads with an overdue incomplete follow-up, or neither a manual attempt nor contact.
     * @return int|null
    */
    public function getNeedsFollowUpLeads(): ?int {
        return $this->needsFollowUpLeads;
    }

    /**
     * Gets the noShowAppointments property value. Appointments explicitly marked as no-shows.
     * @return int|null
    */
    public function getNoShowAppointments(): ?int {
        return $this->noShowAppointments;
    }

    /**
     * Gets the qualifiedLeads property value. Leads currently marked qualified.
     * @return int|null
    */
    public function getQualifiedLeads(): ?int {
        return $this->qualifiedLeads;
    }

    /**
     * Gets the totalLeads property value. Number of non-deleted, non-demo leads created in the selected period.
     * @return int|null
    */
    public function getTotalLeads(): ?int {
        return $this->totalLeads;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('appointmentsBooked', $this->getAppointmentsBooked());
        $writer->writeIntegerValue('bookedLeads', $this->getBookedLeads());
        $writer->writeIntegerValue('cancelledAppointments', $this->getCancelledAppointments());
        $writer->writeIntegerValue('completedAppointments', $this->getCompletedAppointments());
        $writer->writeIntegerValue('contactedLeads', $this->getContactedLeads());
        $writer->writeIntegerValue('contactedThenBookedLeads', $this->getContactedThenBookedLeads());
        $writer->writeIntegerValue('convertedLeads', $this->getConvertedLeads());
        $writer->writeFloatValue('medianBookingMinutes', $this->getMedianBookingMinutes());
        $writer->writeFloatValue('medianFirstAttemptMinutes', $this->getMedianFirstAttemptMinutes());
        $writer->writeIntegerValue('needsFollowUpLeads', $this->getNeedsFollowUpLeads());
        $writer->writeIntegerValue('noShowAppointments', $this->getNoShowAppointments());
        $writer->writeIntegerValue('qualifiedLeads', $this->getQualifiedLeads());
        $writer->writeIntegerValue('totalLeads', $this->getTotalLeads());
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
     * Sets the appointmentsBooked property value. All bookings, including repeat appointments.
     * @param int|null $value Value to set for the appointmentsBooked property.
    */
    public function setAppointmentsBooked(?int $value): void {
        $this->appointmentsBooked = $value;
    }

    /**
     * Sets the bookedLeads property value. Distinct leads with at least one booking.
     * @param int|null $value Value to set for the bookedLeads property.
    */
    public function setBookedLeads(?int $value): void {
        $this->bookedLeads = $value;
    }

    /**
     * Sets the cancelledAppointments property value. Cancelled appointments.
     * @param int|null $value Value to set for the cancelledAppointments property.
    */
    public function setCancelledAppointments(?int $value): void {
        $this->cancelledAppointments = $value;
    }

    /**
     * Sets the completedAppointments property value. Appointments explicitly marked complete.
     * @param int|null $value Value to set for the completedAppointments property.
    */
    public function setCompletedAppointments(?int $value): void {
        $this->completedAppointments = $value;
    }

    /**
     * Sets the contactedLeads property value. Distinct leads with a prospect reply or answered call since creation, through generation time.
     * @param int|null $value Value to set for the contactedLeads property.
    */
    public function setContactedLeads(?int $value): void {
        $this->contactedLeads = $value;
    }

    /**
     * Sets the contactedThenBookedLeads property value. Leads with a booking at or after first contact.
     * @param int|null $value Value to set for the contactedThenBookedLeads property.
    */
    public function setContactedThenBookedLeads(?int $value): void {
        $this->contactedThenBookedLeads = $value;
    }

    /**
     * Sets the convertedLeads property value. Leads whose current status category is Converted.
     * @param int|null $value Value to set for the convertedLeads property.
    */
    public function setConvertedLeads(?int $value): void {
        $this->convertedLeads = $value;
    }

    /**
     * Sets the medianBookingMinutes property value. Median minutes from intake to first booking among booked leads.
     * @param float|null $value Value to set for the medianBookingMinutes property.
    */
    public function setMedianBookingMinutes(?float $value): void {
        $this->medianBookingMinutes = $value;
    }

    /**
     * Sets the medianFirstAttemptMinutes property value. Median time to the first manual SMS send attempt or placed outbound call, among attempted leads only.
     * @param float|null $value Value to set for the medianFirstAttemptMinutes property.
    */
    public function setMedianFirstAttemptMinutes(?float $value): void {
        $this->medianFirstAttemptMinutes = $value;
    }

    /**
     * Sets the needsFollowUpLeads property value. Enabled, unarchived open or qualified leads with an overdue incomplete follow-up, or neither a manual attempt nor contact.
     * @param int|null $value Value to set for the needsFollowUpLeads property.
    */
    public function setNeedsFollowUpLeads(?int $value): void {
        $this->needsFollowUpLeads = $value;
    }

    /**
     * Sets the noShowAppointments property value. Appointments explicitly marked as no-shows.
     * @param int|null $value Value to set for the noShowAppointments property.
    */
    public function setNoShowAppointments(?int $value): void {
        $this->noShowAppointments = $value;
    }

    /**
     * Sets the qualifiedLeads property value. Leads currently marked qualified.
     * @param int|null $value Value to set for the qualifiedLeads property.
    */
    public function setQualifiedLeads(?int $value): void {
        $this->qualifiedLeads = $value;
    }

    /**
     * Sets the totalLeads property value. Number of non-deleted, non-demo leads created in the selected period.
     * @param int|null $value Value to set for the totalLeads property.
    */
    public function setTotalLeads(?int $value): void {
        $this->totalLeads = $value;
    }

}
