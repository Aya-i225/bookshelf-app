<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'yamada@example.com')->firstOrFail();

        // タイトル、著者、ISBN、出版日、ジャンル、説明
        $books = [
            ['吾輩は猫である', '夏目漱石', '9784101010014', '1905-01-01', ['小説'], '猫の視点から人間の日常を描いた小説。'],
            ['人を動かす', 'D・カーネギー', '9784422100524', '1936-10-01', ['ビジネス', '自己啓発'], '人間関係を築くための考え方を紹介する本。'],
            ['リーダブルコード', 'Dustin Boswell', '9784873115658', '2012-06-23', ['技術書'], '読みやすいコードを書くための工夫を学べる本。'],
            ['7つの習慣', 'スティーブン・R・コヴィー', '9784863940246', '2013-08-30', ['ビジネス', '自己啓発'], '日々の行動を見直すための7つの習慣を紹介する本。'],
            ['坊っちゃん', '夏目漱石', '9784101010021', '1906-04-01', ['小説'], '赴任先の学校で起きる出来事を描いた小説。'],
            ['サピエンス全史', 'ユヴァル・ノア・ハラリ', '9784309226712', '2016-09-08', ['歴史', '科学'], '人類が社会を築いてきた歴史をたどる本。'],
            ['Clean Code', 'Robert C. Martin', '9784048930598', '2017-12-18', ['技術書'], '読みやすく保守しやすいコードの書き方を解説する本。'],
            ['嫌われる勇気', '岸見一郎・古賀史健', '9784478025819', '2013-12-13', ['自己啓発'], 'アドラー心理学の考え方を対話形式で紹介する本。'],
            ['火花', '又吉直樹', '9784163902302', '2015-03-11', ['小説'], '芸人たちの交流と葛藤を描いた小説。'],
            ['FACTFULNESS', 'ハンス・ロスリング', '9784822289607', '2019-01-11', ['ビジネス', '科学'], 'データをもとに世界についての思い込みを見直す本。'],
            ['コンテナ物語', 'マルク・レビンソン', '9784822251468', '2007-01-18', ['ビジネス', '歴史'], '輸送用コンテナが世界の物流を変えた歴史をたどる本。'],
        ];

        foreach ($books as $index => [$title, $author, $isbn, $date, $genres, $description]) {
            $number = $index + 1;

            $book = Book::firstOrCreate(
                ['isbn' => $isbn],
                [
                    'title' => $title,
                    'author' => $author,
                    'published_date' => $date,
                    'description' => $description,
                    'image_url' => "https://placehold.co/200x300/e2e8f0/475569?text={$number}",
                    'user_id' => $user->id,
                ]
            );

            $genreIds = Genre::whereIn('name', $genres)->pluck('id')->all();
            $book->genres()->sync($genreIds);
        }
    }
}
