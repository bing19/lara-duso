<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentCurrencyToDeals extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('deals')) {
            return;
        }

        $addPaymentCurrency = !Schema::hasColumn('deals', 'payment_currency');
        $addPaymentCurrencyRate = !Schema::hasColumn('deals', 'payment_currency_rate');

        if ($addPaymentCurrency || $addPaymentCurrencyRate) {
            Schema::table('deals', function (Blueprint $table) use ($addPaymentCurrency, $addPaymentCurrencyRate) {
                if ($addPaymentCurrency) {
                    $table->string('payment_currency', 3)->nullable();
                }

                if ($addPaymentCurrencyRate) {
                    $table->decimal('payment_currency_rate', 12, 6)->nullable();
                }
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('deals')) {
            return;
        }

        Schema::table('deals', function (Blueprint $table) {
            if (Schema::hasColumn('deals', 'payment_currency_rate')) {
                $table->dropColumn('payment_currency_rate');
            }

            if (Schema::hasColumn('deals', 'payment_currency')) {
                $table->dropColumn('payment_currency');
            }
        });
    }
}
