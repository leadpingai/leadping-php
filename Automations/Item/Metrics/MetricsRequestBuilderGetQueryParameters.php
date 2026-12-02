<?php

namespace Leadping\OpenApiClient\Automations\Item\Metrics;

use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Get daily execution metrics for an automation over the selected local dates.
*/
class MetricsRequestBuilderGetQueryParameters 
{
    /**
     * @var Date|null $end 
    */
    public ?Date $end = null;
    
    /**
     * @var Date|null $start 
    */
    public ?Date $start = null;
    
    /**
     * @var string|null $timeZoneId 
    */
    public ?string $timeZoneId = null;
    
    /**
     * Instantiates a new MetricsRequestBuilderGetQueryParameters and sets the default values.
     * @param Date|null $end 
     * @param Date|null $start 
     * @param string|null $timeZoneId 
    */
    public function __construct(?Date $end = null, ?Date $start = null, ?string $timeZoneId = null) {
        $this->end = $end;
        $this->start = $start;
        $this->timeZoneId = $timeZoneId;
    }

}
