<?php

namespace App\Services;

use App\Models\AiGeneratedExam;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiExamGenerationService
{
    public function generateAndStore(
        int $userId,
        string $topic,
        string $questionType = 'mcq',
        string $difficulty = 'medium',
        int $questionCount = 5
    ): AiGeneratedExam {
        $questionCount = max(
            1,
            min($questionCount, (int) config('ai.exam.max_question_count', 10))
        );

        $inputPayload = [
            'topic' => $topic,
            'question_type' => $questionType,
            'difficulty' => $difficulty,
            'question_count' => $questionCount,
        ];

        $outputPayload = $this->generateExam(
            topic: $topic,
            questionType: $questionType,
            difficulty: $difficulty,
            questionCount: $questionCount
        );

        return AiGeneratedExam::create([
            'user_id' => $userId,
            'topic' => $topic,
            'question_type' => $questionType,
            'difficulty' => $difficulty,
            'question_count' => $questionCount,
            'input_payload' => $inputPayload,
            'output_payload' => $outputPayload,
        ]);
    }

    public function generateExam(
        string $topic,
        string $questionType,
        string $difficulty,
        int $questionCount
    ): array {
        $schema = $this->buildSchema($questionType, $questionCount);

        $payload = [
            'model' => config('ai.ollama.model'),
            'stream' => false,
            'keep_alive' => config('ai.ollama.keep_alive'),
            'format' => $schema,
            'system' => $this->systemPrompt(),
            'prompt' => $this->userPrompt(
                topic: $topic,
                questionType: $questionType,
                difficulty: $difficulty,
                questionCount: $questionCount
            ),
            'options' => [
                'temperature' => config('ai.exam.temperature', 0.1),
                'top_p' => config('ai.exam.top_p', 0.9),
                'repeat_penalty' => config('ai.exam.repeat_penalty', 1.1),
                'num_predict' => config('ai.exam.num_predict', 400),
            ],
        ];

        try {
            $response = Http::baseUrl(config('ai.ollama.base_url'))
                ->connectTimeout(config('ai.ollama.connect_timeout'))
                ->timeout(config('ai.ollama.timeout'))
                ->acceptJson()
                ->asJson()
                ->post('/api/generate', $payload)
                ->throw();

            $json = $response->json();

            if (!isset($json['response']) || !is_string($json['response'])) {
                throw new RuntimeException('The AI model returned an invalid response.');
            }

            $decoded = json_decode($json['response'], true);

            if (!is_array($decoded)) {
                throw new RuntimeException('The AI model did not return valid JSON.');
            }

            return $this->normalizeAndValidateOutput(
                decoded: $decoded,
                questionType: $questionType,
                questionCount: $questionCount,
                topic: $topic,
                difficulty: $difficulty
            );
        } catch (ConnectionException $e) {
            throw new RuntimeException('Could not connect to Ollama. Make sure Ollama is running.', 0, $e);
        } catch (RequestException $e) {
            throw new RuntimeException('AI request failed: ' . $e->getMessage(), 0, $e);
        }
    }

    protected function systemPrompt(): string
    {
        return <<<PROMPT
You are a precise educational exam generator.

Return valid JSON only.
Do not return markdown.
Do not return code fences.
Do not add any text outside the JSON object.

You must return exactly the requested number of questions.

General rules:
- Questions must be clear, concise, and grammatically correct.
- Avoid repeated ideas.
- Match the requested topic and difficulty.

MCQ rules:
- Each question must have exactly 4 options.
- The correct_answer must exactly match one of the option strings.

True/False rules:
- Each question must include exactly 2 options.
- The options must be True and False.
- The correct_answer must be True or False.

Do not include explanations.
PROMPT;
    }

    protected function userPrompt(
        string $topic,
        string $questionType,
        string $difficulty,
        int $questionCount
    ): string {
        return <<<PROMPT
Generate an exam with these settings:

Topic: {$topic}
Question type: {$questionType}
Difficulty: {$difficulty}
Number of questions: {$questionCount}

Hard requirements:
- Return exactly {$questionCount} questions.
- Return JSON only.
- Do not include explanations.
PROMPT;
    }

    protected function buildSchema(string $questionType, int $questionCount): array
    {
        $base = [
            'type' => 'object',
            'properties' => [
                'title' => ['type' => 'string'],
                'topic' => ['type' => 'string'],
                'difficulty' => ['type' => 'string'],
                'question_type' => ['type' => 'string'],
                'questions' => [
                    'type' => 'array',
                    'minItems' => $questionCount,
                    'maxItems' => $questionCount,
                ],
            ],
            'required' => ['questions'],
        ];

        if ($questionType === 'mcq') {
            $base['properties']['questions']['items'] = [
                'type' => 'object',
                'properties' => [
                    'question' => ['type' => 'string'],
                    'options' => [
                        'type' => 'array',
                        'minItems' => 4,
                        'maxItems' => 4,
                        'items' => ['type' => 'string'],
                    ],
                    'correct_answer' => ['type' => 'string'],
                ],
                'required' => ['question', 'options', 'correct_answer'],
            ];

            return $base;
        }

        if ($questionType === 'true_false') {
            $base['properties']['questions']['items'] = [
                'type' => 'object',
                'properties' => [
                    'question' => ['type' => 'string'],
                    'options' => [
                        'type' => 'array',
                        'minItems' => 2,
                        'maxItems' => 2,
                        'items' => ['type' => 'string'],
                    ],
                    'correct_answer' => ['type' => 'string'],
                ],
                'required' => ['question', 'correct_answer'],
            ];

            return $base;
        }

        throw new RuntimeException('Unsupported question type.');
    }

    protected function normalizeAndValidateOutput(
        array $decoded,
        string $questionType,
        int $questionCount,
        string $topic,
        string $difficulty
    ): array {
        if (!isset($decoded['questions']) || !is_array($decoded['questions'])) {
            throw new RuntimeException('The AI response is missing the questions array.');
        }

        if (count($decoded['questions']) !== $questionCount) {
            throw new RuntimeException('The AI response returned an incorrect number of questions.');
        }

        foreach ($decoded['questions'] as $index => $question) {
            if (!is_array($question)) {
                throw new RuntimeException('The AI response contains an invalid question.');
            }

            $normalizedQuestionText = trim((string) ($question['question'] ?? ''));

            if ($normalizedQuestionText === '') {
                throw new RuntimeException('The AI response contains an empty question.');
            }

            if ($questionType === 'mcq') {
                $options = $question['options'] ?? null;

                if (!is_array($options) || count($options) !== 4) {
                    throw new RuntimeException('An MCQ question does not contain exactly 4 options.');
                }

                $cleanOptions = array_values(array_map(
                    fn($value) => trim((string) $value),
                    $options
                ));

                $correctAnswer = trim((string) ($question['correct_answer'] ?? ''));

                if ($correctAnswer === '' || !in_array($correctAnswer, $cleanOptions, true)) {
                    throw new RuntimeException('An MCQ correct answer does not match any option.');
                }

                $decoded['questions'][$index] = [
                    'question' => $normalizedQuestionText,
                    'options' => $cleanOptions,
                    'correct_answer' => $correctAnswer,
                ];

                continue;
            }

            if ($questionType === 'true_false') {
                $correctAnswer = $this->normalizeTrueFalseValue($question['correct_answer'] ?? null);

                if ($correctAnswer === null) {
                    throw new RuntimeException('A true/false correct answer must be True or False.');
                }

                $decoded['questions'][$index] = [
                    'question' => $normalizedQuestionText,
                    'options' => ['True', 'False'],
                    'correct_answer' => $correctAnswer,
                ];

                continue;
            }
        }

        return [
            'title' => isset($decoded['title']) && is_string($decoded['title']) && trim($decoded['title']) !== ''
                ? trim($decoded['title'])
                : 'Generated Exam',
            'topic' => isset($decoded['topic']) && is_string($decoded['topic']) && trim($decoded['topic']) !== ''
                ? trim($decoded['topic'])
                : $topic,
            'difficulty' => isset($decoded['difficulty']) && is_string($decoded['difficulty']) && trim($decoded['difficulty']) !== ''
                ? trim($decoded['difficulty'])
                : $difficulty,
            'question_type' => $questionType,
            'questions' => array_values($decoded['questions']),
        ];
    }

    protected function normalizeTrueFalseValue(mixed $value): ?string
    {
        $value = strtolower(trim((string) $value));

        return match ($value) {
            'true', 't', '1' => 'True',
            'false', 'f', '0' => 'False',
            default => null,
        };
    }
}
