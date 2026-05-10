<?php

namespace Tests\Unit;

use App\Models\TutoringRequest;
use PHPUnit\Framework\TestCase;

/**
 * Locks TutoringRequest string constants to the values persisted in `tutoring_requests`
 * and used in queries — refactors must not silently rename these.
 */
class TutoringRequestDomainConstantsTest extends TestCase
{
    public function test_status_constants_match_legacy_database_values(): void
    {
        $this->assertSame('pending', TutoringRequest::STATUS_PENDING);
        $this->assertSame('accepted', TutoringRequest::STATUS_ACCEPTED);
        $this->assertSame('scheduled', TutoringRequest::STATUS_SCHEDULED);
        $this->assertSame('rejected', TutoringRequest::STATUS_REJECTED);
        $this->assertSame('cancelled', TutoringRequest::STATUS_CANCELLED);
    }

    public function test_session_mode_constants_match_legacy_values(): void
    {
        $this->assertSame('online', TutoringRequest::SESSION_ONLINE);
        $this->assertSame('in_person', TutoringRequest::SESSION_IN_PERSON);
    }

    public function test_status_helper_arrays_match_previous_hardcoded_lists(): void
    {
        $this->assertSame(['accepted', 'scheduled'], TutoringRequest::workspaceThreadStatuses());
        $this->assertSame(['pending', 'accepted'], TutoringRequest::pendingOrAcceptedStatuses());
        $this->assertSame(
            ['accepted', 'scheduled', 'cancelled'],
            TutoringRequest::chatThreadStatuses()
        );
    }
}
