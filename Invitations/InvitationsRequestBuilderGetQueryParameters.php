<?php

namespace Leadping\OpenApiClient\Invitations;

/**
 * List open, unexpired organization invitations for the signed-in recipient’s verified email address, or use an invitation token to look up one invite.
*/
class InvitationsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $token The optional invitation link token for the recipient.
    */
    public ?string $token = null;
    
    /**
     * Instantiates a new InvitationsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $token The optional invitation link token for the recipient.
    */
    public function __construct(?string $token = null) {
        $this->token = $token;
    }

}
