<?php

namespace Tests\Unit;

use App\Currency;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CurrencyTest extends TestCase
{
    protected function setUp()
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);

        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');
        Schema::connection('sqlite')->create('currencies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('short_name', 3);
            $table->string('sign')->nullable();
            $table->decimal('exchange_rate_to_eur', 12, 6)->default(1);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
        });

        Currency::forgetDefaultCurrency();
    }

    protected function tearDown()
    {
        Schema::connection('sqlite')->dropIfExists('currencies');
        Currency::forgetDefaultCurrency();

        parent::tearDown();
    }

    public function testItConvertsEurToEur()
    {
        $this->createCurrency('eur', 'EUR', 1, true, true);

        $this->assertEquals(100.00, Currency::convertFromEur(100));
        $this->assertSame('100.00 EUR', Currency::formatFromEur(100));
    }

    public function testItConvertsEurToTheDefaultCurrency()
    {
        $this->createCurrency('uah', 'UAH', 43.50, true, true);

        $this->assertEquals(4350.00, Currency::convertFromEur(100));
        $this->assertSame('4 350.00 UAH', Currency::formatFromEur(100));
    }

    public function testSpecialPriceCanBeConvertedUsingTheSameFormula()
    {
        $this->createCurrency('uah', 'UAH', 43.50, true, true);

        $specialPriceInEur = 90;

        $this->assertEquals(3915.00, Currency::convertFromEur($specialPriceInEur));
    }

    public function testItFallsBackToEurWhenThereIsNoActiveDefaultCurrency()
    {
        $this->createCurrency('uah', 'UAH', 43.50, true, false);
        $this->createCurrency('eur', 'EUR', 1, false, false);

        $this->assertSame('EUR', Currency::curCurrency());
        $this->assertEquals(100.00, Currency::convertFromEur(100));
    }

    public function testStoredOrderCurrencyIsFormattedWithoutUsingTheCurrentCurrency()
    {
        $this->createCurrency('eur', 'EUR', 1, true, true);

        $this->assertSame('4 350.00 UAH', Currency::formatAmount(4350, 'UAH'));
    }

    private function createCurrency($name, $shortName, $rate, $active, $default)
    {
        DB::table('currencies')->insert([
            'name' => $name,
            'short_name' => $shortName,
            'sign' => $shortName,
            'exchange_rate_to_eur' => $rate,
            'is_active' => $active,
            'is_default' => $default,
        ]);
    }
}
