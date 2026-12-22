<?php

use Pasoonate\Calendars\JalaliCalendar;
use Pasoonate\Pasoonate;
use PHPUnit\Framework\TestCase;

class JalaliCalendarTest extends TestCase
{
    public function testLeapYear()
    {
        $pasoonate = Pasoonate::make();

        $date = $pasoonate->gregorian()->parse('yyyy/MM/dd HH:mm:ss', '2025/03/20 00:00:00')->jalali()->format('yyyy/MM/dd HH:mm:ss');
        $this->assertEquals($date, '1403/12/30 00:00:00', 'Jalali leap year is ok');
    }

    public function testStartOfMonth()
    {
        $pasoonate = Pasoonate::make();
        
        $date = $pasoonate->gregorian()->parse('yyyy/MM/dd HH:mm:ss', '2024/12/21 00:00:00')->jalali()->format('yyyy/MM/dd HH:mm:ss');
        $this->assertEquals($date, '1403/10/01 00:00:00', 'Jalali start month is ok');

        $date = $pasoonate->gregorian()->parse('yyyy/MM/dd HH:mm:ss', '2025/01/20 00:00:00')->jalali()->format('yyyy/MM/dd HH:mm:ss');
        $this->assertEquals($date, '1403/11/01 00:00:00', 'Jalali start month is ok');

        $date = $pasoonate->gregorian()->parse('yyyy/MM/dd HH:mm:ss', '2025/02/19 00:00:00')->jalali()->format('yyyy/MM/dd HH:mm:ss');
        $this->assertEquals($date, '1403/12/01 00:00:00', 'Jalali start month is ok');

        $date = $pasoonate->gregorian()->parse('yyyy/MM/dd HH:mm:ss', '2025/03/21 00:00:00')->jalali()->format('yyyy/MM/dd HH:mm:ss');
        $this->assertEquals($date, '1404/01/01 00:00:00', 'Jalali start month is ok');

        $date = $pasoonate->gregorian()->parse('yyyy/MM/dd HH:mm:ss', '2025/04/21 00:00:00')->jalali()->format('yyyy/MM/dd HH:mm:ss');
        $this->assertEquals($date, '1404/02/01 00:00:00', 'Jalali start month is ok');
    }

    /**
     * @dataProvider yearBoundaryProvider
     */
    public function testYearBoundaries($jalali, $gregorian)
    {
        $this->assertEquals($jalali, Pasoonate::make(0, 0)->gregorian()->parse('yyyy/MM/dd', $gregorian)->jalali()->format('yyyy/MM/dd'));
        $this->assertEquals($gregorian, Pasoonate::make(0, 0)->jalali()->parse('yyyy/MM/dd', $jalali)->gregorian()->format('yyyy/MM/dd'));
    }

    public function yearBoundaryProvider()
    {
        return [
            ['1375/12/30', '1997/03/20'],
            ['1376/01/01', '1997/03/21'],
            ['1376/12/29', '1998/03/20'],
            ['1377/01/01', '1998/03/21'],
            ['1403/12/30', '2025/03/20'],
            ['1404/01/01', '2025/03/21'],
            ['1408/01/01', '2029/03/20'],
            ['1408/12/30', '2030/03/20'],
            ['1409/01/01', '2030/03/21'],
            ['1409/07/01', '2030/09/23'],
            ['1409/12/29', '2031/03/20'],
            ['1410/01/01', '2031/03/21'],
            ['1441/12/30', '2063/03/20'],
            ['1442/01/01', '2063/03/21'],
        ];
    }

    public function testEveryDayFollowsThePreviousOne()
    {
        $calendar = new JalaliCalendar();
        $julianDay = $calendar->dateToJulianDay(1200, 1, 1, 12, 0, 0);

        for ($year = 1200; $year < 1600; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                $daysInMonth = $calendar->daysInMonth($year, $month);

                for ($day = 1; $day <= $daysInMonth; $day++, $julianDay++) {
                    $date = $calendar->julianDayToDate($julianDay);

                    if ([$date->year, $date->month, $date->day] !== [$year, $month, $day] || $calendar->dateToJulianDay($year, $month, $day, 12, 0, 0) != $julianDay) {
                        $this->fail("{$year}/{$month}/{$day} became {$date->year}/{$date->month}/{$date->day}");
                    }
                }
            }
        }

        $this->assertEquals([1600, 1, 1], [$calendar->julianDayToDate($julianDay)->year, $calendar->julianDayToDate($julianDay)->month, $calendar->julianDayToDate($julianDay)->day]);
    }

    public function testSetJulianDayNumberDoesNotOverflowFromLongerMonth()
    {
        $julianDay = Pasoonate::make(0, 0)->jalali()->setDateTime(1405, 7, 1, 10, 20, 30)->getJulianDayNumber();
        $date = Pasoonate::make(0, 0)->jalali()->setDateTime(1405, 3, 31, 0, 0, 0)->setJulianDayNumber($julianDay);
        $this->assertEquals('1405/07/01', $date->format('yyyy/MM/dd'));

        $julianDay = Pasoonate::make(0, 0)->gregorian()->setDateTime(2026, 2, 10, 12, 0, 0)->getJulianDayNumber();
        $date = Pasoonate::make(0, 0)->gregorian()->setDateTime(2026, 1, 31, 0, 0, 0)->setJulianDayNumber($julianDay);
        $this->assertEquals('2026/02/10', $date->format('yyyy/MM/dd'));
    }
}
