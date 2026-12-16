
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {

        Schema::table('books', function (Blueprint $table) {
            $table->foreignId('author_id')
                ->nullable()
                ->constrained('authors')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('publisher_id')
                ->nullable()
                ->constrained('publishers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        $books = DB::table('books')->get();

        foreach ($books as $book) {
            $authorId = DB::table('authors')
                ->where('nama_penulis', $book->penulis)
                ->value('id');

            if (!$authorId) {
                $authorId = DB::table('authors')->insertGetId([
                    'nama_penulis' => $book->penulis,
                    'email' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $publisherId = DB::table('publishers')
                ->where('nama_penerbit', $book->penerbit)
                ->value('id');

            if (!$publisherId) {
                $publisherId = DB::table('publishers')->insertGetId([
                    'nama_penerbit' => $book->penerbit,
                    'email' => null,
                    'telepon' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('books')
                ->where('id', $book->id)
                ->update([
                    'author_id' => $authorId,
                    'publisher_id' => $publisherId,
                ]);
        }

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['penulis', 'penerbit']);
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('penulis')->nullable();
            $table->string('penerbit')->nullable();
        });

        $books = DB::table('books')->get();

        foreach ($books as $book) {
            DB::table('books')
                ->where('id', $book->id)
                ->update([
                    'penulis' => DB::table('authors')
                        ->where('id', $book->author_id)
                        ->value('nama_penulis'),

                    'penerbit' => DB::table('publishers')
                        ->where('id', $book->publisher_id)
                        ->value('nama_penerbit'),
                ]);
        }

        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['author_id']);
            $table->dropForeign(['publisher_id']);
            $table->dropColumn(['author_id', 'publisher_id']);
        });
    }
};
