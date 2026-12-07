<?php

declare(strict_types = 1);

namespace App\Models;

use App\Contracts\CanBeActive;
use App\Contracts\HasPrincipals;
use App\Contracts\HasSessions;
use App\Contracts\HasTokensValidAfter;
use App\Contracts\HasVerifiableIdentifiers;
use App\Contracts\Identity;
use App\Contracts\MfaIdentity;
use App\Contracts\Versioned;
use App\Foundation\BaseUser;
use Illuminate\Contracts\Translation\HasLocalePreference;

/**
 * A person who signs in.
 *
 * @author      Ben Carey <bdmc@sinemacula.co.uk>
 * @copyright   2026 Sine Macula Limited
 */
final class User extends BaseUser implements
    CanBeActive,
    HasLocalePreference,
    HasPrincipals,
    HasSessions,
    HasTokensValidAfter,
    HasVerifiableIdentifiers,
    Identity,
    MfaIdentity,
    Versioned
{
    /** The table the model reads from. */
    private const string TABLE = 'users';
}
