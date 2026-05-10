<?php

namespace App\Http\Controllers;

use App\Models\AiGeneratedExam;
use App\Services\AiExamGenerationService;
use App\Support\AiExamContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class AiGeneratedExamController extends Controller
{
    public function create(Request $request)
    {
        $aiCtx = AiExamContext::resolve($request->query('ctx'));

        return view('ai.exams.create', compact('aiCtx'));
    }

    public function store(Request $request, AiExamGenerationService $service)
    {
        set_time_limit(config('ai.ollama.timeout', 120) + 30); 
        $validated = $request->validate([
            'topic' => ['required', 'string', 'max:255'],
            'question_type' => ['required', 'in:mcq,true_false,short_answer'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'question_count' => ['required', 'integer', 'min:1', 'max:'.config('ai.exam.max_question_count', 5)],
            'ctx' => ['nullable', 'in:tutor,student'],
        ]);

        $aiCtx = AiExamContext::resolve($validated['ctx'] ?? $request->query('ctx'));

        try {
            $exam = $service->generateAndStore(
                userId: Auth::id(),
                topic: $validated['topic'],
                questionType: $validated['question_type'],
                difficulty: $validated['difficulty'],
                questionCount: (int) $validated['question_count']
            );

            return redirect()
                ->route('ai.exams.create', AiExamContext::query($aiCtx))
                ->with('generatedExam', $exam);
        } catch (RuntimeException $e) {
            return redirect()
                ->route('ai.exams.create', AiExamContext::query($aiCtx))
                ->withInput()
                ->withErrors([
                    'ai' => $e->getMessage(),
                ]);
        }
    }

    public function show(Request $request, AiGeneratedExam $aiGeneratedExam)
    {
        abort_unless($aiGeneratedExam->user_id === Auth::id(), 403);

        $aiCtx = AiExamContext::resolve($request->query('ctx'));

        return view('ai.exams.show', [
            'exam' => $aiGeneratedExam,
            'payload' => $aiGeneratedExam->output_payload,
            'aiCtx' => $aiCtx,
        ]);
    }

    public function index(Request $request)
    {
        $aiCtx = AiExamContext::resolve($request->query('ctx'));

        $exams = AiGeneratedExam::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('ai.exams.index', compact('exams', 'aiCtx'));
    }
}
