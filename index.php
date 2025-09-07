<?php

class Game
{
    protected $player1;
    protected $player2;
    protected $flips = 1;

    public function __construct($player1, $player2)
    {
        $this->player1 = $player1;
        $this->player2 = $player2;
    }

    public function flip()
    {
        return rand(0, 1) ? "орёл" : "решка";
    }

    public function gameTime() {
        $time = round($this->flips / 86400, 1) . " дня";
        $timeToGameOver = date("Y-m-d H:i:s", time() + $this->flips);
        return [$time, $timeToGameOver];
    }

    public function start() {
        echo <<<EOT
            {$this->player1->name} шансы: {$this->player1->odds($this->player2)};
            {$this->player2->name} шансы: {$this->player2->odds($this->player1)};
            EOT;

        $this->play();
    }

    public function play()
    {
        /**
         * Подбросить монету.
         * Если орёл, п1 получает монету, п2 теряет.
         * Если решка, п2 теряет монету, п2 получает.
         * Если у кого-то кол-во монет будет равно 0, то игра окончена. Победитель тот, у кого больше монет.
         */


        while (true) {
            if ($this->flip() == "орёл") {
                $this->player1->point($this->player2);
            } else {
                $this->player2->point($this->player1);
            }

            if ($this->player1->bankrupt() || $this->player2->bankrupt()) {
                return $this->end();
            }

            $this->flips++;
        }
    }

    public function winner()
    {
        return $this->player1->bank() > $this->player2->bank() ? $this->player1 : $this->player2;
    }

    public function end()
    {
        [$time, $timeGameOver] = $this->gameTime();
        echo <<<EOT
            Game over.
            {$this->player1->name}: {$this->player1->bank()}
            {$this->player2->name}: {$this->player2->bank()}

            Количество раз подбрасывания монеты: {$this->flips}.
            
            Время потрачено на игру: {$time}.
            Игра закончится: {$timeGameOver}.

            Победитель: {$this->winner()->name}.

        EOT;
    }
}

class Player
{
    public $name;
    public $coins;

    public function __construct($name, $coins)
    {
        $this->name = $name;
        $this->coins = $coins;
    }

    public function point($player)
    {
        $this->coins++;
        $player->coins--;
    }

    public function bankrupt()
    {
        return $this->coins == 0;
    }

    public function bank()
    {
        return $this->coins;
    }

    public function odds($player) {
        return round($this->bank() / ($this->bank() + $player->bank()), 2) * 100 . "%";
    }
}


$game = new Game(
    new Player("John", 1000),
    new Player("Jane", 500)
);

$game->start();
