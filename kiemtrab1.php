<?php
// Câu 8. Viết function giải phương trình bậc 2.
function giaiPTBac2($a, $b, $c) {
    if ($a == 0) {
        return $b == 0 ? ($c == 0 ? "Vô số nghiệm" : "Vô nghiệm") : "Nghiệm: x = " . (-$c / $b);
    }
    $delta = $b * $b - 4 * $a * $c;
    if ($delta < 0) return "Phương trình vô nghiệm";
    if ($delta == 0) return "Nghiệm kép: x = " . (-$b / (2 * $a));
    $x1 = (-$b + sqrt($delta)) / (2 * $a);
    $x2 = (-$b - sqrt($delta)) / (2 * $a);
    return "Nghiệm x1 = $x1, x2 = $x2";
}

// ví dụ câu 8
echo "<h2>Câu 8</h2>";
echo "Phương trình (1)x² - (5)x + (6) = 0 <br>";
echo "Kết quả: " . giaiPTBac2(1, -5, 6) . "<br><br>";
echo "Phương trình (1)x² + (2)x + (1) = 0 <br>";
echo "Kết quả: " . giaiPTBac2(1, 2, 1) . "<br><br>";


// Câu 9. Viết function in ra màn hình chữ nhật rỗng có kích thước 5x7.
function inChuNhatRong($rows = 5, $cols = 7) {
    for ($i = 1; $i <= $rows; $i++) {
        for ($j = 1; $j <= $cols; $j++) {
            if ($i == 1 || $i == $rows || $j == 1 || $j == $cols) {
                echo "*";
            } else {
                echo " ";
            }
        }
        echo "\n";
    }
}

// ví dụ câu 9
echo "<h2>Câu 9</h2>";
echo "<div style='font-family: monospace; white-space: pre;'>";
inChuNhatRong();
echo "</div>";


// Câu 10. Viết function tính trung bình cộng của mảng.
function tinhTrungBinhMang($arr) {
    if (empty($arr)) return 0;
    return array_sum($arr) / count($arr);
}

// ví dụ câu 10
echo "<h2>Câu 10</h2>";
$arr1 = [1, 2, 3, 4, 5];
echo "Mảng [" . implode(", ", $arr1) . "] ";
echo "=> Trung bình: " . tinhTrungBinhMang($arr1) . "<br>";

$arr2 = [10, -5, 7];
echo "Mảng [" . implode(", ", $arr2) . "] ";
echo "=> Trung bình: " . tinhTrungBinhMang($arr2) . "<br>";
?>
