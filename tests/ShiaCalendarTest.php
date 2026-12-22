<?php

use Pasoonate\Calendars\ShiaCalendar;
use Pasoonate\Pasoonate;
use PHPUnit\Framework\TestCase;

class ShiaCalendarTest extends TestCase
{
    /**
     * @dataProvider officialDateProvider
     */
    public function testOfficialDates($jalali, $shia)
    {
        $this->assertEquals($shia, Pasoonate::make(0, 0)->jalali()->parse('yyyy/MM/dd', $jalali)->shia()->format('yyyy/MM/dd'));
        $this->assertEquals($jalali, Pasoonate::make(0, 0)->shia()->parse('yyyy/MM/dd', $shia)->jalali()->format('yyyy/MM/dd'));
    }

    public function officialDateProvider()
    {
        return [
            ['1294/01/10', '1333/05/15'],
            ['1398/01/20', '1440/08/03'],
            ['1398/02/17', '1440/09/01'],
            ['1398/03/15', '1440/10/01'],
            ['1401/01/14', '1443/09/01'],
            ['1401/02/13', '1443/10/01'],
            ['1401/04/19', '1443/12/10'],
            ['1406/01/19', '1448/11/01'],
            ['1406/02/18', '1448/12/01'],
            ['1450/01/01', '1494/02/19'],
        ];
    }

    public function testEveryDayFollowsThePreviousOne()
    {
        $calendar = new ShiaCalendar();
        $julianDay = $calendar->dateToJulianDay(1300, 1, 1, 12, 0, 0);

        for ($year = 1300; $year < 1600; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                $daysInMonth = $calendar->daysInMonth($year, $month);

                for ($day = 1; $day <= $daysInMonth; $day++, $julianDay++) {
                    $date = $calendar->julianDayToDate($julianDay);

                    $this->assertEquals([$year, $month, $day], [$date->year, $date->month, $date->day]);
                    $this->assertEquals($julianDay, $calendar->dateToJulianDay($year, $month, $day, 12, 0, 0));
                }
            }
        }

        $this->assertEquals($julianDay, $calendar->dateToJulianDay(1600, 1, 1, 12, 0, 0));
    }
}
