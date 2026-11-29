<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ربط حسابات السوشيال (Meta أولاً):
 *  • social_ad_insights — أداء كل حملة يوماً بيوم كما تُرجعه المنصّة.
 *  • campaigns.external_* — ربط حملة السيستم بحملة المنصّة.
 *  • leads.external_id   — منع تكرار Lead مسحوب من فورم الإعلان.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_ad_insights', function (Blueprint $table) {
            $table->id();
            $table->string('platform', 20);              // meta
            $table->string('external_campaign_id', 64);
            $table->string('campaign_name')->nullable();
            $table->date('date');
            $table->decimal('spend', 12, 2)->default(0);
            $table->unsignedBigInteger('impressions')->default(0);
            $table->unsignedBigInteger('reach')->default(0);
            $table->unsignedBigInteger('clicks')->default(0);
            $table->unsignedInteger('leads')->default(0);  // Leads حسب المنصّة
            $table->timestamps();

            $table->unique(['platform', 'external_campaign_id', 'date'], 'social_insights_unique');
            $table->index('date');
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->string('platform', 20)->nullable()->after('name');
            $table->string('external_campaign_id', 64)->nullable()->after('platform')->index();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->string('external_id', 64)->nullable()->after('source')->unique();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropUnique(['external_id']);
            $table->dropColumn('external_id');
        });
        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropIndex(['external_campaign_id']);
            $table->dropColumn(['platform', 'external_campaign_id']);
        });
        Schema::dropIfExists('social_ad_insights');
    }
};
