<?php

namespace Leadping\OpenApiClient\GoogleCalendar\Callback;

/**
 * Validates the browser authorization state and redirects to Account Settings → Connections with the connection result in the calendar query parameter.
*/
class CallbackRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $code Authorization code returned by Google after consent.
    */
    public ?string $code = null;
    
    /**
     * @var string|null $state Correlation value issued when authorization started.
    */
    public ?string $state = null;
    
    /**
     * Instantiates a new CallbackRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $code Authorization code returned by Google after consent.
     * @param string|null $state Correlation value issued when authorization started.
    */
    public function __construct(?string $code = null, ?string $state = null) {
        $this->code = $code;
        $this->state = $state;
    }

}
