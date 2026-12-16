<?php

namespace Leadping\OpenApiClient\Appointments\BookedTimes;

/**
 * Returns Leadping bookings and external busy intervals for the selected assignee. External intervals contain no calendar event details.
*/
class BookedTimesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $appointmentId The appointment to exclude when rescheduling.
    */
    public ?string $appointmentId = null;
    
    /**
     * @var string|null $leadId The lead identifier.
    */
    public ?string $leadId = null;
    
    /**
     * @var string|null $ownerId The assignee whose schedule to check. Defaults to the lead assignee or current user.
    */
    public ?string $ownerId = null;
    
    /**
     * Instantiates a new BookedTimesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $appointmentId The appointment to exclude when rescheduling.
     * @param string|null $leadId The lead identifier.
     * @param string|null $ownerId The assignee whose schedule to check. Defaults to the lead assignee or current user.
    */
    public function __construct(?string $appointmentId = null, ?string $leadId = null, ?string $ownerId = null) {
        $this->appointmentId = $appointmentId;
        $this->leadId = $leadId;
        $this->ownerId = $ownerId;
    }

}
