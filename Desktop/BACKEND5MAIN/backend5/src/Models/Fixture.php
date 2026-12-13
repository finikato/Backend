<?php
namespace Models;

use Core\Database;//Импортируем класс Database(для работы с БД)
use Faker\Factory;//Импортируем фабрику Faker(для генерации случайных данных)
use PHPlot;//Импортируем класс PHPlot(для построения графиков)

//Подключаем библиотеку PHPlot
require_once __DIR__ . '/../lib/phplot.php';

class Fixture {//Объявляем класс Fixture
    const WATERMARK = 'Fin&Co/Grigorev K.A.';//Константа с текстом водяного знака

    //Генерация 60 фикстур через Faker
    public static function generate(int $count = 60): int {
        $db = Database::getConnection();//Получаем соединение с БД
        $faker = Factory::create('ru_RU');//Создаем Faker с русской локализацией
        $categories = ['Финансы', 'IT', 'Логистика', 'Маркетинг', 'Образование'];//Список категорий для случайного выбора
        
        $db->query("TRUNCATE TABLE fixtures");//Очищаем таблицу перед генерацией
        //Готовим SQL-запрос на вставку 7 полей
        $stmt = $db->prepare("INSERT INTO fixtures (full_name,email,city,company,amount,order_date,category) VALUES (?,?,?,?,?,?,?)");
        
        for ($i = 0; $i < $count; $i++) {//Цикл на 60 итераций
            $name = $faker->name();//Генерируем случайное ФИО
            $email = $faker->unique()->safeEmail();//Генерируем уникальный email
            $city = $faker->city();// Генерируем город
            $company = $faker->company();//Генерируем  название компании
            $amount = $faker->randomFloat(2, 100, 100000); //Генерируем случайную сумму
            $date = $faker->date('Y-m-d', 'now');//Генерируем дату до текущего момента
            $category = $faker->randomElement($categories);//Выбираем случайную категорию из массива

            $stmt->bind_param('ssssdss', $name, $email, $city, $company, $amount, $date, $category);
            $stmt->execute();
        }
        return $count;//Возвращаем количество созданных записей
    }

    //Получение статистики из БД
    public static function getStats(): array {
        $db = Database::getConnection();//Получаем соединение с БД
        return [//Возвращаем ассоциативный массив с 4 запросами
            //Общее количество записей в таблице
            'total'    => (int)$db->query("SELECT COUNT(*) c FROM fixtures")->fetch_assoc()['c'],
            //Суммы по категориям (сортируем по алфавиту)
            'by_cat'   => $db->query("SELECT category, COUNT(*) c, SUM(amount) s FROM fixtures GROUP BY category ORDER BY category")->fetch_all(MYSQLI_ASSOC),
            //Суммы по месяцам
            'by_month' => $db->query("SELECT DATE_FORMAT(order_date,'%Y-%m') m, SUM(amount) s FROM fixtures GROUP BY m ORDER BY m")->fetch_all(MYSQLI_ASSOC),
            //Топ-8 городов по количеству заказов
            'by_city'  => $db->query("SELECT city, COUNT(*) c FROM fixtures GROUP BY city ORDER BY c DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC),
        ];
    }

    //Отрисовка графика (bar, line, pie) + наложение водяного знака
    public static function renderChart(string $type): string {
        $stats = self::getStats();//Получаем статистику из БД
        if ($stats['total'] === 0) {//Если данных нет - выбрасываем исключение
            throw new \RuntimeException('Сначала сгенерируйте фикстуры');
        }

        ob_start();//Включаем буферизацию вывода (чтобы PHPlot не вывел мусор в браузер раньше времени)
        
        $plot = new PHPlot(700, 420);//Создаем объект графика размером 700x420
        $plot->SetIsInline(true);//Включаем inline-режим - отдаем картинку прямо в браузер, а не в файл
        $plot->SetOutputFile('php://output');//указываем, куда выводить
        $plot->SetImageBorderType('plain');//убираем рамку вокруг картинки
        $plot->SetPlotBgColor('#ffffff');//устанавливаем белый фон графика
        
        switch ($type) {//выбираем тип графика
            case 'bar':
                $data = [];//массив для данных
                foreach ($stats['by_cat'] as $i => $r) {//Проходим по категориям
                    $data[] = ['Cat ' . ($i + 1), (float)$r['s']];//Добавляем пару (название, сумма)
                }
                $plot->SetDataType('text-data');//Тип данных: текст + число
                $plot->SetDataValues($data);//Передаем данные
                $plot->SetPlotType('bars');//Рисуем столбики
                break;

            case 'line':
                $data = [];
                foreach ($stats['by_month'] as $r) {//Проходим по месяцам
                    $data[] = [$r['m'], (float)$r['s']];//Добавляем пару (месяц, сумма)
                }
                $plot->SetDataType('text-data');
                $plot->SetDataValues($data);
                $plot->SetPlotType('lines');//Рисуем линию
                
                $plot->SetXTickIncrement(5);//показываем каждую 5-ю метку
                $plot->SetXLabelAngle(45);//наклоняем подписи на 45 градусов, чтобы не слипались 
                break;

            case 'pie':
                $data = [];
                foreach ($stats['by_city'] as $i => $r) {//Проходим по городам
                    $data[] = ['City ' . ($i + 1), (int)$r['c']];//Добавляем пару
                }
                $plot->SetDataType('text-data-single');//тип данных: текст + одно значение
                $plot->SetDataValues($data);
                $plot->SetPlotType('pie');//Рисуем круговую диаграмму
                $plot->SetDataColors([// Задаем цвета для секторов
                    '#4e79a7','#f28e2b','#e15759','#76b7b2',
                    '#59a14f','#edc949','#af7aa1','#ff9da7'
                ]);
                break;

            default:
                ob_end_clean();//если передан неизвестный тип - очищаем буфер и выбрасываем ошибку
                throw new \InvalidArgumentException('Неизвестный тип графика');
        }

        $plot->DrawGraph();//отрисовываем график
        
        $png = ob_get_clean();//забираем PNG-картинку из буфера

        return self::applyWatermark($png, self::WATERMARK);//накладываем водяной знак и возвращаем результат
    }

    //Наложение полупрозрачного водяного знака на PNG через GD.
    private static function applyWatermark(string $pngData, string $text): string {
        //Отрезаем всё до первого вхождения заголовка PNG
        $pos = strpos($pngData, "\x89PNG\r\n\x1a\n");//отрезаем всё, что было до заголовка
        if ($pos !== false) {
            $pngData = substr($pngData, $pos);
        } else {
            return $pngData;//если заголовка нет — возвращаем как есть
        }

        $img = @imagecreatefromstring($pngData);//пытаемся создать картинку из бинарных данных
        if (!$img) {
            return $pngData;//если GD не смогла прочитать — возвращаем исходные данные
        }

        if (!imageistruecolor($img)) {//Если картинка палитровая (не truecolor) — конвертируем в truecolor
            $w = imagesx($img);
            $h = imagesy($img);
            $true = imagecreatetruecolor($w, $h);
            imagecopy($true, $img, 0, 0, 0, 0, $w, $h);
            imagedestroy($img);
            $img = $true;
        }
        //получаем ширину и высоту картинки
        $w = imagesx($img);
        $h = imagesy($img);

        $layer = imagecreatetruecolor($w, $h);//Создаем прозрачный слой для водяного знака
        imagealphablending($layer, false);//Отключаем смешивание альфа-канала
        imagesavealpha($layer, true);//Сохраняем альфа-канал
        $transparent = imagecolorallocatealpha($layer, 0, 0, 0, 127);//заливаем слой полностью прозрачным цветом
        imagefill($layer, 0, 0, $transparent);//Включаем смешивание (чтобы текст накладывался с прозрачностью)
        imagealphablending($layer, true);

        $white = imagecolorallocatealpha($layer, 255, 255, 255, 75);//Создаем полупрозрачный белый цвет 
        $font = 4;//Размер встроенного шрифта
        $tw = imagefontwidth($font) * strlen($text);//Ширина текста в пикселях
        $th = imagefontheight($font);//Высота текста в пикселях

        for ($y = 20; $y < $h; $y += $th + 60) {//Проходим по вертикали с шагом (высота текста + 60)
            for ($x = -$tw; $x < $w; $x += $tw + 60) {//Проходим по горизонтали с шагом (ширина текста + 60)
                imagestring($layer, $font, $x + 20, $y + 20, $text, $white);//Рисуем текст на прозрачном слое
            }
        }

        imagealphablending($img, true);//Включаем смешивание на основной картинке
        imagecopy($img, $layer, 0, 0, 0, 0, $w, $h);//Копируем слой с водяным знаком на основную картинку
        imagedestroy($layer);//Уничтожаем слой

        ob_start();//Начинаем буферизацию
        imagepng($img);//Выводим картинку в формате PNG
        $out = ob_get_clean();//Забираем результат из буфера
        imagedestroy($img);//Уничтожаем картинку 
        return $out;//Возвращаем бинарные данные PNG
    }
}