<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collectible_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('icon_class', 128)->nullable();
            $table->string('rarity', 32)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('profile_frames', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            /** CSS class applied to avatar wrapper on profile (decorative ring) */
            $table->string('avatar_wrapper_class', 128);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tutor_collectible_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('collectible_card_id')->constrained('collectible_cards')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->unique(['user_id', 'collectible_card_id']);
        });

        Schema::create('tutor_profile_frames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('profile_frame_id')->constrained('profile_frames')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'profile_frame_id']);
        });

        Schema::create('tutor_chests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('milestone_index');
            $table->timestamp('opened_at')->nullable();
            $table->string('reward_kind', 32)->nullable();
            $table->unsignedSmallInteger('xp_reward_amount')->nullable();
            $table->foreignId('collectible_card_id')->nullable()->constrained('collectible_cards')->nullOnDelete();
            $table->foreignId('profile_frame_id')->nullable()->constrained('profile_frames')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tutor_user_id', 'milestone_index']);
        });

        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->foreignId('equipped_profile_frame_id')
                ->nullable()
                ->after('last_opened_at')
                ->constrained('profile_frames')
                ->nullOnDelete();
        });

        $now = now();

        DB::table('collectible_cards')->insert([
            [
                'name' => 'Session Spark',
                'slug' => 'session-spark',
                'description' => 'Every session lights a small spark.',
                'icon_class' => 'bi-lightning-charge-fill',
                'rarity' => 'common',
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Study Buddy',
                'slug' => 'study-buddy',
                'description' => 'Learning is better together.',
                'icon_class' => 'bi-people-fill',
                'rarity' => 'common',
                'sort_order' => 20,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Concept Cartographer',
                'slug' => 'concept-cartographer',
                'description' => 'You map ideas clearly.',
                'icon_class' => 'bi-map-fill',
                'rarity' => 'rare',
                'sort_order' => 30,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Calm Coach',
                'slug' => 'calm-coach',
                'description' => 'Steady energy wins the day.',
                'icon_class' => 'bi-heart-fill',
                'rarity' => 'rare',
                'sort_order' => 40,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Legendary Mentor',
                'slug' => 'legendary-mentor',
                'description' => 'Rare dedication to student success.',
                'icon_class' => 'bi-star-fill',
                'rarity' => 'legendary',
                'sort_order' => 50,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('profile_frames')->insert([
            [
                'name' => 'Aurora Ring',
                'slug' => 'aurora-ring',
                'avatar_wrapper_class' => 'tutor-frame-aurora',
                'sort_order' => 10,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Sunset Glow',
                'slug' => 'sunset-glow',
                'avatar_wrapper_class' => 'tutor-frame-sunset',
                'sort_order' => 20,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Mint Pulse',
                'slug' => 'mint-pulse',
                'avatar_wrapper_class' => 'tutor-frame-mint',
                'sort_order' => 30,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Royal Edge',
                'slug' => 'royal-edge',
                'avatar_wrapper_class' => 'tutor-frame-royal',
                'sort_order' => 40,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->dropForeign(['equipped_profile_frame_id']);
            $table->dropColumn('equipped_profile_frame_id');
        });

        Schema::dropIfExists('tutor_chests');
        Schema::dropIfExists('tutor_profile_frames');
        Schema::dropIfExists('tutor_collectible_cards');
        Schema::dropIfExists('profile_frames');
        Schema::dropIfExists('collectible_cards');
    }
};
