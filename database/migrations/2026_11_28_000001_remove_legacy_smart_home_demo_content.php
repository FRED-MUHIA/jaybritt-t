<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('testimonials')->whereIn('quote', [
            'The lighting scenes and gate automation made the home feel premium immediately.',
            'The team delivered a clean office installation with reliable network coverage.',
            'Remote monitoring gives us confidence when the holiday home is empty.',
        ])->delete();

        DB::table('blog_posts')->whereIn('title', [
            'How Smart Lighting Changes Daily Living',
            'Planning CCTV and Access Control for a New Home',
            'Energy Monitoring for Kenyan Properties',
        ])->delete();
    }

    public function down(): void
    {
        // Removed rows were demo content and should not be recreated on rollback.
    }
};
