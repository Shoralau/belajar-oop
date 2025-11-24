<?php
class Question {
    private string $id;
    private string $quest;
    private $options = [];
    private int $correctOption;
    private int $score;

    public function __construct(string $id, string $quest, array $options = [], int $correctOption, int $score) {
        $this->id = $id;
        $this->quest = $quest;
        $this->options = $options;
        $this->correctOption = $correctOption;
        $this->score = $score;
    }

    public function checkAnswer(int $answer): bool {
        return $answer === $this->correctOption;
    }

    public function showQuestion() {
        echo $this->quest . "\n\n";
        foreach ($this->options as $op) {
            echo $op . "\n";
        }
    }
}
?>