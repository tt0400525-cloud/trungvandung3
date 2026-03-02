<?php

$students = [];
for ($i = 1; $i <= 20; $i++) {
    $students[] = [
        "hoTen" => "Sinh Vien $i",
        "ngaySinh" => "2000-01-" . str_pad($i, 2, "0", STR_PAD_LEFT),
        "gioiTinh" => ($i % 2 == 0) ? "Nu" : "Nam",
        "toan" => rand(5, 10),
        "van" => rand(5, 10),
        "anh" => rand(5, 10)
    ];
}
function tinhDiemTB(&$students) {
    foreach ($students as &$sv) {
        $sv["diemTB"] = round(($sv["toan"] + $sv["van"] + $sv["anh"]) / 3, 2);
    }
}

tinhDiemTB($students);

function sapXepTheoTen(&$students) {
    usort($students, function($a, $b) {
        return strcmp($a["hoTen"], $b["hoTen"]);
    });
}
function danhSachNu($students) {
    $ketQua = [];
    foreach ($students as $sv) {
        if ($sv["gioiTinh"] == "Nu") {
            $ketQua[] = $sv;
        }
    }
    return $ketQua;
}
function sinhVienGioi($students) {
    $ketQua = [];
    foreach ($students as $sv) {
        if ($sv["diemTB"] >= 8) {
            $ketQua[] = $sv;
        }
    }
    return $ketQua;
}

function nuDiemCaoNhat($students) {
    $max = null;
    foreach ($students as $sv) {
        if ($sv["gioiTinh"] == "Nu") {
            if ($max == null || $sv["diemTB"] > $max["diemTB"]) {
                $max = $sv;
            }
        }
    }
    return $max;
}
sapXepTheoTen($students);
echo "<pre>";
print_r($students);
echo "\nDanh sách nữ:\n";
print_r(danhSachNu($students));

echo "\nSinh viên TB >= 8:\n";
print_r(sinhVienGioi($students));

echo "\nNữ điểm cao nhất:\n";
print_r(nuDiemCaoNhat($students));
echo "</pre>";
?>