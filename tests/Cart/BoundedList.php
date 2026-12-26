<?php

declare(strict_types=1);

namespace Tests\Cart;

use Eris\Generator;
use Eris\Generator\GeneratedValue;
use Eris\Generator\SequenceGenerator;
use Eris\Random\RandomRange;

/**
 * 要素数が0件から $max 件までのリストを作るジェネレーター。
 *
 * Eris の seq() は、試行が進むにつれてリストの要素数の上限を増やす。最初のうちは空のリストばかりになる。
 * 空のリストではバグを見つけにくい。たとえば空のカートは、行をどう分けても合計が0円なので、
 * 端数処理が間違っていてもテストが成功する。
 * そこで要素数の上限を固定して、どの試行でも0〜$max 件のリストを作るようにしている。
 *
 * 縮小は seq() と同じで、要素を1件ずつ減らし、残った要素も小さくする
 *
 * @implements Generator<list<mixed>>
 */
final class BoundedList implements Generator
{
    private SequenceGenerator $sequence;

    public function __construct(Generator $element, private int $max)
    {
        $this->sequence = new SequenceGenerator($element);
    }

    public function __invoke($size, RandomRange $rand)
    {
        return $this->sequence->__invoke($this->max, $rand);
    }

    public function shrink(GeneratedValue $element)
    {
        return $this->sequence->shrink($element);
    }
}
