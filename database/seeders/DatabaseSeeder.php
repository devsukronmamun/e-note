<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Note;
use App\Models\NoteShare;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus data lama untuk menghindari duplikasi saat seeding ulang
        User::query()->delete();
        Note::query()->delete();
        Comment::query()->delete();
        NoteShare::query()->delete();

        // 1. Buat satu user utama yang bisa Anda gunakan untuk login dan testing
        $mainUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Buat 10 user lainnya
        $otherUsers = User::factory(10)->create();
        $allUsers = $otherUsers->push($mainUser);

        // 3. Buat 50 catatan (notes) yang dimiliki oleh user-user acak
        $notes = Note::factory(50)->make()->each(function ($note) use ($allUsers) {
            $note->user_id = $allUsers->random()->id;
            $note->save();
        });

        // 4. Buat komentar untuk setiap catatan
        // Setiap catatan akan memiliki 0 hingga 5 komentar dari user acak
        $notes->each(function ($note) use ($allUsers) {
            Comment::factory(rand(0, 5))->make()->each(function ($comment) use ($note, $allUsers) {
                $comment->note_id = $note->id;
                $comment->user_id = $allUsers->random()->id;
                $comment->save();
            });
        });

        // 5. Bagikan (share) beberapa catatan yang bersifat privat
        $privateNotes = $notes->where('is_public', false);

        // Ambil 10 catatan privat secara acak untuk dibagikan
        $privateNotes->random(min(10, $privateNotes->count()))->each(function ($note) use ($allUsers) {
            // Cari user untuk dibagikan yang BUKAN pemilik catatan
            $shareToUser = $allUsers->where('id', '!=', $note->user_id)->random();

            // Buat record di note_shares
            NoteShare::factory()->create([
                'note_id' => $note->id,
                'shared_to_user_id' => $shareToUser->id,
            ]);
        });
    }
}
