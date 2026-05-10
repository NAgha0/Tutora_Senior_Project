<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
final class AiExamContext
{
    public const TUTOR = 'tutor';

    public const STUDENT = 'student';

    /**
     * @return array<string, string>
     */
    public static function query(string $ctx): array
    {
        return ['ctx' => $ctx];
    }

    public static function resolve(?string $ctx): string
    {
        $user = Auth::user();

        if ($ctx === self::TUTOR && $user && $user->isTutor()) {
            return self::TUTOR;
        }

        if ($ctx === self::STUDENT && $user && $user->isStudent()) {
            return self::STUDENT;
        }

        return self::STUDENT;
    }
}
