<?php
/**
 * Exercise Recommendation System
 * Analyzes user messages and suggests relevant mindfulness exercises
 */

class ExerciseRecommender {
    
    private static $exercises = [
        'breathing' => [
            'name' => 'Breathing Circle (4-7-8)',
            'description' => 'A calming breath cycle to slow your nervous system',
            'url' => 'exercise_breathing.php',
            'keywords' => ['anxious', 'anxiety', 'panic', 'overwhelmed', 'stressed', 'nervous', 'worried', 'tense', 'breathe', 'breathing'],
            'icon' => '🫁'
        ],
        'grounding' => [
            'name' => 'Grounding 5-4-3-2-1',
            'description' => 'Use your senses to return to the present',
            'url' => 'exercise_grounding.php',
            'keywords' => ['panic', 'dissociation', 'overwhelmed', 'racing thoughts', 'scattered', 'unfocused', 'dizzy', 'unreal'],
            'icon' => '🌱'
        ],
        'box' => [
            'name' => 'Box Breathing',
            'description' => 'Steady 4-4-4-4 breathing for clarity',
            'url' => 'exercise_box.php',
            'keywords' => ['focus', 'concentration', 'clarity', 'confused', 'scattered', 'distracted'],
            'icon' => '📦'
        ],
        'bodyscan' => [
            'name' => 'Body Scan',
            'description' => 'Gently notice each body part and release tension',
            'url' => 'exercise_bodyscan.php',
            'keywords' => ['tension', 'tight', 'sore', 'pain', 'headache', 'stiff', 'muscle', 'body', 'physical'],
            'icon' => '🧘'
        ],
        'pmr' => [
            'name' => 'Muscle Relaxation',
            'description' => 'Tense and release muscle groups to ease the body',
            'url' => 'exercise_pmr.php',
            'keywords' => ['tension', 'tight', 'stiff', 'muscle', 'physical', 'sore', 'ache', 'stress'],
            'icon' => '💪'
        ],
        'visual' => [
            'name' => 'Calm Visualization',
            'description' => 'Imagine a peaceful place and breathe',
            'url' => 'exercise_visual.php',
            'keywords' => ['escape', 'overwhelmed', 'chaotic', 'busy', 'noisy', 'peaceful', 'calm', 'quiet'],
            'icon' => '🌅'
        ],
        'positive' => [
            'name' => 'Positive Mind',
            'description' => 'Inspiring prompts to broaden your perspective',
            'url' => 'exercise_positive.php',
            'keywords' => ['negative', 'pessimistic', 'hopeless', 'worthless', 'failure', 'bad', 'terrible', 'awful'],
            'icon' => '✨'
        ],
        'affirm' => [
            'name' => 'Affirmations',
            'description' => 'Short phrases to anchor calm',
            'url' => 'exercise_affirm.php',
            'keywords' => ['confidence', 'self-doubt', 'insecure', 'worthless', 'inadequate', 'not good enough'],
            'icon' => '💫'
        ],
        'minute' => [
            'name' => 'Mindful Minute',
            'description' => 'One minute of focused breathing',
            'url' => 'exercise_minute.php',
            'keywords' => ['quick', 'busy', 'no time', 'rushed', 'hurry', 'short break'],
            'icon' => '⏱️'
        ]
    ];
    
    /**
     * Analyze user message and recommend relevant exercises
     */
    public static function getRecommendations($message, $maxRecommendations = 2) {
        $message = strtolower($message);
        $recommendations = [];
        $scores = [];
        
        foreach (self::$exercises as $key => $exercise) {
            $score = 0;
            
            // Check for keyword matches
            foreach ($exercise['keywords'] as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    // Give higher score for exact matches
                    $score += (strlen($keyword) > 4) ? 2 : 1;
                }
            }
            
            if ($score > 0) {
                $scores[$key] = $score;
            }
        }
        
        // Sort by score (highest first)
        arsort($scores);
        
        // Get top recommendations
        $count = 0;
        foreach ($scores as $key => $score) {
            if ($count >= $maxRecommendations) break;
            
            $recommendations[] = [
                'key' => $key,
                'name' => self::$exercises[$key]['name'],
                'description' => self::$exercises[$key]['description'],
                'url' => self::$exercises[$key]['url'],
                'icon' => self::$exercises[$key]['icon'],
                'score' => $score
            ];
            $count++;
        }
        
        return $recommendations;
    }
    
    /**
     * Get all available exercises
     */
    public static function getAllExercises() {
        $exercises = [];
        foreach (self::$exercises as $key => $exercise) {
            $exercises[] = [
                'key' => $key,
                'name' => $exercise['name'],
                'description' => $exercise['description'],
                'url' => $exercise['url'],
                'icon' => $exercise['icon']
            ];
        }
        return $exercises;
    }
    
    /**
     * Check if message indicates crisis/emergency
     */
    public static function isCrisisMessage($message) {
        $message = strtolower($message);
        $crisisKeywords = [
            'suicide', 'kill myself', 'end it all', 'want to die', 'not worth living',
            'hurt myself', 'self harm', 'cutting', 'overdose', 'end my life'
        ];
        
        foreach ($crisisKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }
}
?>
