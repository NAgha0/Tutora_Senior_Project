<?php

namespace Tests\Unit;

use App\Models\TutorApplication;
use PHPUnit\Framework\TestCase;

/**
 * Locks TutorApplication status strings to migration defaults.
 */
class TutorApplicationDomainConstantsTest extends TestCase
{
    public function test_status_constants_match_migration_defaults(): void
    {
        $this->assertSame('pending', TutorApplication::STATUS_PENDING);
        $this->assertSame('approved', TutorApplication::STATUS_APPROVED);
        $this->assertSame('rejected', TutorApplication::STATUS_REJECTED);
    }
}
