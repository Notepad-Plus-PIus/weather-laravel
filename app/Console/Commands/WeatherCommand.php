<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use function Laravel\Prompts\text;

#[Signature('weather:show {city?}')]
#[Description('Просмотр погоды на неделю')]
class WeatherCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Получение аргумента города из командной строки или запрос ввода у пользователя
        $city = $this->argument('city') ?? text('Введите название города');
        // Поиск города
        $geo = Http::get('https://geocoding-api.open-meteo.com/v1/search', [
            'name' => $city,
            'count' => 1,
            'language' => 'ru'
        ]);
        $coordinates = $geo->json('results.0');

        if ($coordinates == null) {
            echo "Город не найден \n";
        } else {
            // Поиск прогноза погоды на неделю в найденном городе
            $response = Http::get('https://api.open-meteo.com/v1/forecast?latitude=' . $coordinates['latitude'] . '&longitude=' . $coordinates['longitude'] . '&daily=temperature_2m_min,temperature_2m_max&timezone=auto&forecast_days=7');

            echo "Погода на неделю в городе $city:\n";
            foreach ($response['daily']['time'] as $i => $date) {
                $min = $response["daily"]["temperature_2m_min"][$i];
                $max = $response["daily"]["temperature_2m_max"][$i];
                echo "$date: от $min до $max °C \n";
            }
        }
    }
}
