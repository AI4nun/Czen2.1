<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('frames', function (Blueprint $table) {
            $table->string('border_color')->nullable()->after('url');
            $table->unsignedInteger('slot_w')->default(600)->after('border_color');
            $table->unsignedInteger('slot_h')->default(180)->after('slot_w');
            $table->unsignedInteger('pad_x')->default(100)->after('slot_h');
            $table->unsignedInteger('pad_y')->default(80)->after('pad_x');
            $table->unsignedInteger('gap')->default(14)->after('pad_y');
            $table->unsignedInteger('cols')->default(1)->after('gap');
            $table->unsignedInteger('rows')->default(4)->after('cols');
            $table->unsignedInteger('slots')->default(4)->after('rows');
            $table->unsignedInteger('canvas_w')->default(800)->after('slots');
            $table->unsignedInteger('canvas_h')->default(1000)->after('canvas_w');
        });
    }

    public function down(): void
    {
        Schema::table('frames', function (Blueprint $table) {
            $table->dropColumn([
                'border_color', 'slot_w', 'slot_h', 'pad_x', 'pad_y',
                'gap', 'cols', 'rows', 'slots', 'canvas_w', 'canvas_h',
            ]);
        });
    }
};
