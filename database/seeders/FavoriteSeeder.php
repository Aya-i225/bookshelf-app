<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $favoritesPerUser = [
            'yamada@example.com' => 3,
            'suzuki@example.com' => 4,
            'tanaka@example.com' => 5,
            'sato@example.com' => 3,
            'takahashi@example.com' => 4,
        ];

        $bookIds = [];
        foreach ([
            '9784101010014', // 吾輩は猫である
            '9784422100524', // 人を動かす
            '9784873115658', // リーダブルコード
            '9784863940246', // 7つの習慣
            '9784101010021', // 坊っちゃん
        ] as $isbn) {
            $bookIds[] = Book::where('isbn', $isbn)->firstOrFail()->id;
        }

        $offset = 0;

        foreach ($favoritesPerUser as $email => $count) {
            $user = User::where('email', $email)->firstOrFail();

            // ユーザーごとに選ぶ本の組み合わせを変える
            $selectedIds = array_slice(
                array_merge($bookIds, $bookIds),
                $offset,
                $count
            );

            $user->favoriteBooks()->syncWithoutDetaching($selectedIds);
            $offset++;
        }

    }
}
