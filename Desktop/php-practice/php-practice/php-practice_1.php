<?php
// Q1 変数と文字列
$name = ”田中";
echo "私の名前は「{$name}」です。\n";

// Q2 四則演算
$x = 5;
$y = 4;
$num = $x * $y;

echo $num . "\n";
echo $num / 2 ."\n";

// Q3 日付操作
$currentTimestamp = time();
echo date("現在時刻は、Y年m月d日 H時i分s秒です。\n", $currentTimestamp); 

// Q4 条件分岐-1 if文
$device = 'windows'; // 任意の文字列

if ($device === 'windows') {
    echo "使用OSは、windowsです。\n";
} else {
    if ($device === 'mac') {
        echo "使用OSは、macです。\n";
    } else {
        echo "どちらでもありません。\n";
    }
}

// Q5 条件分岐-2 三項演算子
$age = 18;
$message = ($age < 18 ) ? '未成年です。' : '成人です。';
echo "$message\n";


// Q6 配列
$kanto = ['東京都', '神奈川県', '茨城県', '栃木県', '千葉県','埼玉県','群馬県'];
echo "{$kanto[3]}と{$kanto[4]}は関東の都道府県です。\n";

// Q7 連想配列-1
$capitals = ['東京都' => '新宿区','神奈川県' => '横浜市','千葉県' => '千葉市','埼玉県' => 'さいたま市','栃木県' => '宇都宮市','群馬県' => '前橋市','茨城県' => '水戸市',];
foreach ($capitals as $x => $y) {
    echo $y ."\n";
}

// echo $capitals['東京都'],$capitals['神奈川県'],$capitals['千葉県'],$capitals['埼玉県'],$capitals['栃木県'],$capitals['群馬県'],$capitals['茨城県'];

// Q8 連想配列-2
foreach ($capitals as $x => $y) {
    if($x = '埼玉県') {
    } elseif ($y = 'さいたま市') {
        echo $x . 'の県庁所在地は' . $y .'です。'."\n";
    }
}
// echo "{$capitals[4]}の県庁所在地は{$capitals[埼玉県]}です。\n";

// Q9 連想配列-3
$capitals['長野県'] = '長野市';
$capitals['岩手県'] = '盛岡市';
foreach ($capitals as $x => $y) {
    if($x = '長野県' || $x = '岩手県') {
        echo $x . 'は関東地方ではありません。'."\n";
    } else {
        echo $x . 'の県庁所在地は' . $y .'です。'."\n";
    }
}

// Q10 関数-1
function hello($name)
{
    echo $name . "さん、こんにちは。\n";
}

hello('金谷');// hello関数の引数$nameに'金谷'という値を渡して実行
hello('安藤');

// Q11 関数-2
// 税抜き価格を引数に受け取って税込価格に変換して返す関数
// 税込み価格は、税抜き価格×1.10倍
function calcTaxInPrice($price)
{
    // 税抜き価格×1.10倍
$taxInPrice = $price * (1 + 0.10);
echo "{$price}円の商品の税込価格は{$taxInPrice}円です。\n";
};

calcTaxInPrice(1000);// calcTaxInPrice関数の引数○○に変数$priceを渡して実行

// echo ~~~~~

// Q12 関数とif文
function distinguishNum($num);
{
    if($num % 2 == 1) {
        return "{$num}は奇数です。\n";
    }
    elseif($num % 2 == 0) {
        return "1numは偶数です。\n";
    }
};
echo distinguishNum(11);
echo distinguishNum(24);

// Q13 関数とswitch文
function evaluateGrade($grades)
{
switch ($grades) {
    case 'A':
    case 'B':
        return "合格です。\n";
        break;
    case 'C':
        return "合格ですが追加課題があります。\n";
        break;
    case 'D':
        return "不合格です。\n";
        break;
    default:
        return "判定不明です。講師に問い合わせてください。\n";
    }
}
echo evaluateGrade('A');
echo evaluateGrade('F');
?>